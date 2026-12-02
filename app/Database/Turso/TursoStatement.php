<?php

namespace App\Database\Turso;

use PDO;
use PDOStatement;

class TursoStatement extends PDOStatement
{
    /** @var array<int|string, mixed> */
    private array $bindings = [];

    /** @var array<int, string> */
    private array $columns = [];

    /** @var array<int, array<int, mixed>> */
    private array $rows = [];

    private int $cursor = 0;

    private int $affectedRows = 0;

    private int $fetchMode = PDO::FETCH_OBJ;

    public function __construct(
        private readonly TursoClient $client,
        private readonly string $sql,
    ) {}

    public function bindValue(string|int $param, mixed $value, int $type = PDO::PARAM_STR): bool
    {
        if (is_int($param)) {
            $this->bindings[$param - 1] = $this->castByType($value, $type);
        } else {
            $this->bindings[$param] = $this->castByType($value, $type);
        }

        return true;
    }

    public function bindParam(
        string|int $param,
        mixed &$var,
        int $type = PDO::PARAM_STR,
        int $maxLength = 0,
        mixed $driverOptions = null,
    ): bool {
        return $this->bindValue($param, $var, $type);
    }

    public function execute(?array $params = null): bool
    {
        $bindings = $params !== null ? array_values($params) : $this->orderedBindings();
        $result = $this->client->execute($this->sql, $bindings);

        $this->columns = $result['columns'];
        $this->rows = $result['rows'];
        $this->affectedRows = $result['affected_rows'];
        $this->cursor = 0;

        return true;
    }

    public function setFetchMode(int $mode, mixed ...$args): bool
    {
        $this->fetchMode = $mode;

        return true;
    }

    public function fetch(int $mode = PDO::FETCH_DEFAULT, int $cursorOrientation = PDO::FETCH_ORI_NEXT, int $cursorOffset = 0): mixed
    {
        if (! isset($this->rows[$this->cursor])) {
            return false;
        }

        $row = $this->rows[$this->cursor];
        $this->cursor++;

        $effectiveMode = $mode === PDO::FETCH_DEFAULT ? $this->fetchMode : $mode;

        return $this->formatRow($row, $effectiveMode);
    }

    /**
     * @return array<int, mixed>
     */
    public function fetchAll(int $mode = PDO::FETCH_DEFAULT, mixed ...$args): array
    {
        $effectiveMode = $mode === PDO::FETCH_DEFAULT ? $this->fetchMode : $mode;
        $remaining = array_slice($this->rows, $this->cursor);
        $this->cursor = count($this->rows);

        if ($effectiveMode === PDO::FETCH_COLUMN) {
            $colIndex = (int) ($args[0] ?? 0);

            return array_map(static fn (array $row): mixed => $row[$colIndex] ?? null, $remaining);
        }

        return array_map(fn (array $row): mixed => $this->formatRow($row, $effectiveMode), $remaining);
    }

    public function fetchColumn(int $column = 0): mixed
    {
        if (! isset($this->rows[$this->cursor])) {
            return false;
        }

        $row = $this->rows[$this->cursor];
        $this->cursor++;

        return $row[$column] ?? null;
    }

    public function rowCount(): int
    {
        return $this->affectedRows;
    }

    public function columnCount(): int
    {
        return count($this->columns);
    }

    public function closeCursor(): bool
    {
        $this->cursor = count($this->rows);

        return true;
    }

    /**
     * @param  array<int, mixed>  $row
     */
    private function formatRow(array $row, int $mode): mixed
    {
        $assoc = [];
        foreach ($this->columns as $index => $name) {
            $assoc[$name] = $row[$index] ?? null;
        }

        return match ($mode) {
            PDO::FETCH_ASSOC => $assoc,
            PDO::FETCH_NUM => array_values($row),
            PDO::FETCH_BOTH => array_merge($assoc, array_values($row)),
            PDO::FETCH_COLUMN => $row[0] ?? null,
            default => (object) $assoc,
        };
    }

    /**
     * @return array<int|string, mixed>
     */
    private function orderedBindings(): array
    {
        if ($this->bindings === []) {
            return [];
        }

        $hasNamed = false;
        foreach (array_keys($this->bindings) as $key) {
            if (! is_int($key)) {
                $hasNamed = true;
                break;
            }
        }

        if ($hasNamed) {
            return $this->bindings;
        }

        ksort($this->bindings);

        return array_values($this->bindings);
    }

    private function castByType(mixed $value, int $type): mixed
    {
        if ($value === null || $type === PDO::PARAM_NULL) {
            return null;
        }

        return match ($type) {
            PDO::PARAM_INT => (int) $value,
            PDO::PARAM_BOOL => (bool) $value,
            default => $value,
        };
    }
}
