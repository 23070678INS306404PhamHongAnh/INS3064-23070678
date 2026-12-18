<?php
return [
    'host' => getenv('DB_HOST') ?: 'localhost',
    'dbname' => 'ins3064_e12',
    'user' => getenv('DB_USER') ?: 'root',
    'pass' => getenv('DB_PASS') ?: '',
];
