<?php
// db.php

$config = require('config.php');
/*
$host = 'localhost';
$db   = 'flohmarkt'; // Name deiner Datenbank
$user = 'root';    // Dein Datenbank-User
$pass = '';        // Dein Datenbank-Passwort
*/
$charset = 'utf8mb4';

$dsn = "mysql:host={$config['host']};dbname={$config['db']};charset=$utf8mb4";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Wirft Fehler bei Problemen
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Gibt Arrays zurück
    PDO::ATTR_EMULATE_PREPARES   => false,                  // Erhöht Sicherheit gegen SQL-Injection
];

try {
    $pdo = new PDO($dsn, $config['user'], $config['pass'], $options);
} catch (PDOException $e) {
    throw new PDOException($e->getMessage(), (int)$e->getCode());
}
?>