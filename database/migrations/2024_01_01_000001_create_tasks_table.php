<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\SQLiteConnection;
use Illuminate\Support\Facades\Schema;

return new class {
    public function up(): void {
        Database::connect()->exec("
            CREATE TABLE IF NOT EXISTS tasks (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                description TEXT,
                completed TINYINT(1) DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");
    }

    public function down(): void {
        Database::connect()->exec("DROP TABLE IF EXISTS tasks");
    }
};
