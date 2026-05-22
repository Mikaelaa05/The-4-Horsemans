<?php
// app/Database/dbSeederPostgresql.util.php

$db = new PDO(
    'pgsql:host=db;port=5432;dbname=the4horsemans_db',
    'the4horsemans_mika',
    'katsuragi6767'
);
$users = require __DIR__ . '/users.staticData.php';

foreach ($users as $user) {
    $stmt = $db->prepare("
        INSERT INTO users (username, email, password_hash, account_type, status)
        VALUES (:username, :email, crypt(:password, gen_salt('bf')), :account_type, :status)
        ON CONFLICT (username) DO NOTHING
    ");
    $stmt->execute([
        ':username' => $user['username'],
        ':email' => $user['email'],
        ':password' => $user['password'],
        ':account_type' => $user['account_type'],
        ':status' => $user['status'],
    ]);
    echo "Seeded user: {$user['username']}\n";
}