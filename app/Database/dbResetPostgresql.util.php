<?php
// app/database/dbResetPostgresql.util.php

$db = new PDO(
    'pgsql:host=db;port=5432;dbname=the4horsemans_db',
    'the4horsemans_mika',
    'katsuragi6767'
);

// Drop all tables (be careful in production!)
$tables = $db->query("
    SELECT tablename FROM pg_tables WHERE schemaname = 'public'
")->fetchAll(PDO::FETCH_COLUMN);

foreach ($tables as $table) {
    $db->exec("DROP TABLE IF EXISTS \"$table\" CASCADE");
    echo "Dropped: $table\n";
}

// Rerun migrations
require __DIR__ . '/dbMigratePostgresql.util.php';