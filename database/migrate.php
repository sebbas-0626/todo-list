<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Migrator.php';

$command = $argv[1] ?? 'migrate';

$migrator = new Migrator();

if ($command === 'migrate') {
    $migrator->migrate();
} elseif ($command === 'rollback') {
    $migrator->rollback();
} else {
    echo "Unknown command: {$command}\n";
    echo "Usage: php migrate.php [migrate|rollback]\n";
}
