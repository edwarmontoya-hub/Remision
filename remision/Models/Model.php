<?php
require_once __DIR__ . '/../Core/Database.php';

class Model
{
    protected Database $db;
    protected string $table;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function findById(int $id): ?array
    {
        $result = $this->db->query("SELECT * FROM {$this->table} WHERE Id = ?", [$id]);
        return $result->fetch_assoc() ?: null;
    }

    public function findAll(array $conditions = [], string $orderBy = 'Id DESC', int $limit = 1000): array
    {
        $sql = "SELECT * FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $column => $value) {
                $where[] = "{$column} = ?";
                $params[] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $where);
        }

        $sql .= " ORDER BY {$orderBy} LIMIT {$limit}";
        return $this->db->fetchAll($sql, $params);
    }

    public function create(array $data): int
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        
        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        return $this->db->insert($sql, array_values($data));
    }

    public function update(int $id, array $data): int
    {
        $set = [];
        foreach (array_keys($data) as $column) {
            $set[] = "{$column} = ?";
        }
        
        $sql = "UPDATE {$this->table} SET " . implode(', ', $set) . " WHERE Id = ?";
        $params = array_values($data);
        $params[] = $id;
        
        return $this->db->execute($sql, $params);
    }

    public function delete(int $id): int
    {
        return $this->db->execute("DELETE FROM {$this->table} WHERE Id = ?", [$id]);
    }

    public function count(array $conditions = []): int
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        $params = [];

        if (!empty($conditions)) {
            $where = [];
            foreach ($conditions as $column => $value) {
                $where[] = "{$column} = ?";
                $params[] = $value;
            }
            $sql .= " WHERE " . implode(' AND ', $where);
        }

        $result = $this->db->fetchOne($sql, $params);
        return (int) ($result['total'] ?? 0);
    }
}
