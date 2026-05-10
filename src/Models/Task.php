<?php

class Task {
    private PDO $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function all(): array {
        $stmt = $this->db->query("SELECT * FROM tasks ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM tasks WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    public function create(array $data): array {
        $stmt = $this->db->prepare("INSERT INTO tasks (title, description, completed) VALUES (?, ?, ?)");
        $stmt->execute([$data['title'], $data['description'] ?? '', (int) ($data['completed'] ?? false)]);
        $data['id'] = (int) $this->db->lastInsertId();
        $data['created_at'] = date('Y-m-d H:i:s');
        return $data;
    }

    public function update(int $id, array $data): ?array {
        $stmt = $this->db->prepare("UPDATE tasks SET title = ?, description = ?, completed = ? WHERE id = ?");
        $stmt->execute([$data['title'], $data['description'] ?? '', (int) ($data['completed'] ?? false), $id]);
        return $this->find($id);
    }

    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM tasks WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
