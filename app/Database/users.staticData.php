<?php
// app/Database/users.staticData.php

return [
    [
        'username' => 'admin',
        'email' => 'admin@example.com',
        'password' => 'adminpass', // plaintext, will be hashed
        'account_type' => 'admin',
        'status' => 'active',
    ],
    [
        'username' => 'user1',
        'email' => 'user1@example.com',
        'password' => 'userpass', // plaintext, will be hashed
        'account_type' => 'user',
        'status' => 'active',
    ],
];