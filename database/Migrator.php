<?php

class Migrator {
    private PDO $db;
    private string $migrationsPath;

    public function __construct() {
        $this->db = Database::connect();
        $this->migrationsPath = __DIR__ . '/migrations';
    }

    public function migrate(): void {
        $this->createMigrationsTable();
        
        foreach (glob($this->migrationsPath . '/*.php') as $file) {
            $name = pathinfo($file, PATHINFO_FILENAME);
            
            if ($this->isMigrated($name)) {
                continue;
            }

            require_once $file;
            $migration = require $file;
            $migration->up();
            
            $stmt = $this->db->prepare("INSERT INTO migrations (name) VALUES (?)");
            $stmt->execute([$name]);
            
            echo "Migrated: {$name}\n";
        }
    }

    public function rollback(): void {
        $files = glob($this->migrationsPath . '/*.php');
        rsort($files);

        foreach ($files as $file) {
            $name = pathinfo($file, PATHINFO_FILENAME);
            
            if (!$this->isMigrated($name)) {
                continue;
            }

            require_once $file;
            $migration = require $file;
            $migration->down();
            
            $stmt = $this->db->prepare("DELETE FROM migrations WHERE name = ?");
            $stmt->execute([$name]);
            
            echo "Rolled back: {$name}\n";
        }
    }

    private function createMigrationsTable(): void {
        $this->db->exec("
            CREATE TABLE IF NOT EXISTS migrations (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                migrated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
    }

    private function isMigrated(string $name): bool {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM migrations WHERE name = ?");
        $stmt->execute([$name]);
        return (bool) $stmt->fetchColumn();
    }
}
