<?php

namespace App\Database\Turso;

use PDO;
use PDOStatement;

class TursoPdo extends PDO
{
    private TursoClient $client;

    public function __construct(string $databaseUrl, string $authToken)
    {
        parent::__construct('sqlite::memory:');

        $this->client = new TursoClient($databaseUrl, $authToken);
    }

    public function prepare(string $query, array $options = []): PDOStatement|false
    {
        return new TursoStatement($this->client, $query);
    }

    public function exec(string $statement): int|false
    {
        $result = $this->client->execute($statement);

        return $result['affected_rows'];
    }

    public function query(string $query, ?int $fetchMode = null, mixed ...$fetchModeArgs): PDOStatement|false
    {
        $statement = new TursoStatement($this->client, $query);

        if ($fetchMode !== null) {
            $statement->setFetchMode($fetchMode, ...$fetchModeArgs);
        }

        $statement->execute();

        return $statement;
    }

    public function lastInsertId(?string $name = null): string|false
    {
        return $this->client->lastInsertId();
    }

    public function beginTransaction(): bool
    {
        return $this->client->beginTransaction();
    }

    public function commit(): bool
    {
        return $this->client->commit();
    }

    public function rollBack(): bool
    {
        return $this->client->rollBack();
    }

    public function inTransaction(): bool
    {
        return $this->client->inTransaction();
    }

    public function getAttribute(int $attribute): mixed
    {
        if ($attribute === PDO::ATTR_DRIVER_NAME) {
            return 'sqlite';
        }

        if ($attribute === PDO::ATTR_SERVER_VERSION) {
            return '3.45.0';
        }

        return parent::getAttribute($attribute);
    }
}
