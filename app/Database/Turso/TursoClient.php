<?php

namespace App\Database\Turso;

use PDOException;

class TursoClient
{
    private string $endpoint;

    private ?string $baton = null;

    private ?string $baseUrl = null;

    private bool $inTransaction = false;

    private string $lastInsertId = '0';

    public function __construct(
        string $databaseUrl,
        private readonly string $authToken,
    ) {
        $httpUrl = preg_replace('#^libsql://#i', 'https://', trim($databaseUrl)) ?? trim($databaseUrl);
        $this->endpoint = rtrim($httpUrl, '/').'/v2/pipeline';
    }

    /**
     * Eksekusi satu statement SQL melalui Turso Hrana v2 HTTP API.
     *
     * @param  array<int|string, mixed>  $bindings
     * @return array{columns: array<int, string>, rows: array<int, array<int, mixed>>, affected_rows: int, last_insert_id: string|null}
     */
    public function execute(string $sql, array $bindings = []): array
    {
        $stmt = ['sql' => $sql];

        if ($bindings !== []) {
            $args = [];
            $namedArgs = [];

            foreach ($bindings as $key => $value) {
                $encoded = $this->encodeValue($value);

                if (is_int($key)) {
                    $args[] = $encoded;
                } else {
                    $namedArgs[] = [
                        'name' => ltrim((string) $key, ':'),
                        'value' => $encoded,
                    ];
                }
            }

            if ($args !== []) {
                $stmt['args'] = $args;
            }

            if ($namedArgs !== []) {
                $stmt['named_args'] = $namedArgs;
            }
        }

        $requests = [
            ['type' => 'execute', 'stmt' => $stmt],
        ];

        if (! $this->inTransaction) {
            $requests[] = ['type' => 'close'];
        }

        $response = $this->sendPipeline($requests);
        $firstResult = $response['results'][0] ?? null;

        if (! is_array($firstResult) || ($firstResult['type'] ?? null) !== 'ok') {
            $message = $firstResult['error']['message'] ?? 'Turso query execution failed.';
            throw new PDOException($message);
        }

        $result = $firstResult['response']['result'] ?? [];
        $columns = array_map(
            static fn (array $col): string => (string) ($col['name'] ?? ''),
            $result['cols'] ?? [],
        );

        $rows = [];
        foreach ($result['rows'] ?? [] as $rawRow) {
            $decodedRow = [];
            foreach ($rawRow as $cell) {
                $decodedRow[] = $this->decodeValue($cell);
            }
            $rows[] = $decodedRow;
        }

        $lastId = $result['last_insert_rowid'] ?? null;
        if ($lastId !== null) {
            $this->lastInsertId = (string) $lastId;
        }

        return [
            'columns' => $columns,
            'rows' => $rows,
            'affected_rows' => (int) ($result['affected_row_count'] ?? 0),
            'last_insert_id' => $lastId !== null ? (string) $lastId : null,
        ];
    }

    public function beginTransaction(): bool
    {
        if ($this->inTransaction) {
            return true;
        }

        $this->inTransaction = true;
        $this->baton = null;
        $this->baseUrl = null;

        try {
            $this->execute('BEGIN');

            return true;
        } catch (PDOException $exception) {
            $this->inTransaction = false;
            $this->baton = null;
            $this->baseUrl = null;
            throw $exception;
        }
    }

    public function commit(): bool
    {
        if (! $this->inTransaction) {
            return false;
        }

        try {
            $this->sendPipeline([
                ['type' => 'execute', 'stmt' => ['sql' => 'COMMIT']],
                ['type' => 'close'],
            ]);

            return true;
        } finally {
            $this->inTransaction = false;
            $this->baton = null;
            $this->baseUrl = null;
        }
    }

    public function rollBack(): bool
    {
        if (! $this->inTransaction) {
            return false;
        }

        try {
            $this->sendPipeline([
                ['type' => 'execute', 'stmt' => ['sql' => 'ROLLBACK']],
                ['type' => 'close'],
            ]);

            return true;
        } finally {
            $this->inTransaction = false;
            $this->baton = null;
            $this->baseUrl = null;
        }
    }

    public function inTransaction(): bool
    {
        return $this->inTransaction;
    }

    public function lastInsertId(): string
    {
        return $this->lastInsertId;
    }

    /**
     * Kirim pipeline request ke Turso Hrana v2 endpoint.
     *
     * @param  array<int, array<string, mixed>>  $requests
     * @return array<string, mixed>
     */
    private function sendPipeline(array $requests): array
    {
        $url = $this->baseUrl !== null
            ? rtrim($this->baseUrl, '/').'/v2/pipeline'
            : $this->endpoint;

        $payload = ['requests' => $requests];
        if ($this->baton !== null) {
            $payload['baton'] = $this->baton;
        }

        $ch = curl_init($url);
        if ($ch === false) {
            throw new PDOException('Unable to initialize cURL for Turso connection.');
        }

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer '.$this->authToken,
                'Content-Type: application/json',
            ],
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_THROW_ON_ERROR),
        ]);

        $rawResponse = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($rawResponse === false || $curlError !== '') {
            throw new PDOException("Turso HTTP connection error: {$curlError}");
        }

        if ($httpCode < 200 || $httpCode >= 300) {
            throw new PDOException("Turso HTTP error ({$httpCode}): {$rawResponse}");
        }

        /** @var array<string, mixed> $decoded */
        $decoded = json_decode($rawResponse, true, 512, JSON_THROW_ON_ERROR);

        if ($this->inTransaction) {
            $this->baton = isset($decoded['baton']) ? (string) $decoded['baton'] : null;
            if (! empty($decoded['base_url'])) {
                $this->baseUrl = (string) $decoded['base_url'];
            }
        }

        return $decoded;
    }

    /**
     * @return array<string, mixed>
     */
    private function encodeValue(mixed $value): array
    {
        if ($value === null) {
            return ['type' => 'null'];
        }

        if (is_bool($value)) {
            return ['type' => 'integer', 'value' => $value ? '1' : '0'];
        }

        if (is_int($value)) {
            return ['type' => 'integer', 'value' => (string) $value];
        }

        if (is_float($value)) {
            return ['type' => 'float', 'value' => $value];
        }

        return ['type' => 'text', 'value' => (string) $value];
    }

    /**
     * @param  array<string, mixed>  $cell
     */
    private function decodeValue(array $cell): mixed
    {
        return match ($cell['type'] ?? 'null') {
            'integer' => (int) $cell['value'],
            'float' => (float) $cell['value'],
            'text' => (string) $cell['value'],
            'blob' => base64_decode((string) ($cell['base64'] ?? ''), true),
            default => null,
        };
    }
}
