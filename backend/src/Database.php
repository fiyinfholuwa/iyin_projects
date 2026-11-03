<?php
declare(strict_types=1);

namespace FraudGuard;

final class Database
{
    private \PDO $pdo;

    public function __construct()
    {
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = getenv('DB_PORT') ?: '8889';
        $name = getenv('DB_NAME') ?: 'fraudguard';
        $user = getenv('DB_USER') ?: 'root';
        $password = getenv('DB_PASSWORD') ?: 'root';
        $charset = getenv('DB_CHARSET') ?: 'utf8mb4';

        $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=%s', $host, $port, $name, $charset);
        $this->pdo = new \PDO($dsn, $user, $password, [
            \PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);
    }

    public function pdo(): \PDO
    {
        return $this->pdo;
    }

    public function initialise(string $schemaPath): void
    {
        $schema = (string) file_get_contents($schemaPath);
        foreach (array_filter(array_map('trim', explode(';', $schema))) as $statement) {
            $this->pdo->exec($statement);
        }
        // Keep databases created before password-based login was added compatible.
        try {
            $this->pdo->exec('ALTER TABLE analysts ADD COLUMN password_hash VARCHAR(255) NULL');
        } catch (\PDOException) {
            // The column already exists.
        }
    }

    public function one(string $sql, array $params = []): ?array
    {
        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);
        $row = $statement->fetch();
        return $row === false ? null : $row;
    }

    public function all(string $sql, array $params = []): array
    {
        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    public function execute(string $sql, array $params = []): int
    {
        $statement = $this->pdo->prepare($sql);
        $statement->execute($params);
        return $statement->rowCount();
    }

    public function insert(string $sql, array $params = []): int
    {
        $this->execute($sql, $params);
        return (int) $this->pdo->lastInsertId();
    }

    public function transaction(callable $callback): mixed
    {
        $this->pdo->beginTransaction();
        try {
            $result = $callback($this);
            $this->pdo->commit();
            return $result;
        } catch (\Throwable $exception) {
            $this->pdo->rollBack();
            throw $exception;
        }
    }
}

