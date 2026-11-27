<?php

declare(strict_types=1);

namespace App\Core;

use App\Config\Database;
use PDO;

/**
 * <<abstract>> BaseModel
 * Provides shared PDO prepared statement helpers and fallback data store access.
 */
abstract class BaseModel
{
    protected Database $database;
    protected ?PDO $db = null;
    protected string $table = '';
    protected string $primaryKey = 'id';

    public function __construct()
    {
        $this->database = Database::getInstance();
        $this->db = $this->database->getConnection();
    }

    protected function isFallback(): bool
    {
        return $this->database->isFallbackMode() || $this->db === null;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function findAll(string $orderBy = ''): array
    {
        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            return $store[$this->table] ?? [];
        }

        $sql = "SELECT * FROM {$this->table}";
        if ($orderBy !== '') {
            $sql .= " ORDER BY {$orderBy}";
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findById(int $id): ?array
    {
        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            foreach ($store[$this->table] ?? [] as $row) {
                if ((int) ($row[$this->primaryKey] ?? 0) === $id) {
                    return $row;
                }
            }
            return null;
        }

        $sql = "SELECT * FROM {$this->table} WHERE {$this->primaryKey} = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row === false ? null : $row;
    }

    public function deleteById(int $id): bool
    {
        if ($this->isFallback()) {
            $store = &$this->database->getFallbackStore();
            $rows = $store[$this->table] ?? [];
            $filtered = array_values(array_filter(
                $rows,
                fn (array $row): bool => (int) ($row[$this->primaryKey] ?? 0) !== $id
            ));
            $changed = count($filtered) !== count($rows);
            $store[$this->table] = $filtered;
            return $changed;
        }

        $sql = "DELETE FROM {$this->table} WHERE {$this->primaryKey} = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
