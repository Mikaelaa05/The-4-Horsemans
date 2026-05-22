<?php
// app/database/dbMigratePostgresql.util.php

$db = new PDO(
    'pgsql:host=db;port=5432;dbname=the4horsemans_db',
    'the4horsemans_mika',
    'katsuragi6767'
);

$dir = __DIR__;
foreach (glob("$dir/*.sql") as $file) {
    $sql = file_get_contents($file);
    $db->exec($sql);
    echo "Migrated: $file\n";
}