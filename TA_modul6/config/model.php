<?php
require_once __DIR__ . '/../config/database.php';

abstract class Model {
    protected PDO $db;
    protected string $table;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(string $orderBy = 'id', string $direction = 'DESC'): array {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} ORDER BY {$orderBy} {$direction}");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function count(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM {$this->table}");
        return (int)$stmt->fetchColumn();
    }

    public function search(string $column, string $keyword): array {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table} WHERE {$column} LIKE ?");
        $stmt->execute(["%{$keyword}%"]);
        return $stmt->fetchAll();
    }
}