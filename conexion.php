<?php

$host = "localhost";
$db   = "mi_base";
$user = "parqueadero";
$pass = "mi_password";
$dsn = "pgsql:host=$host;port=5432;dbname=$db;user=$user;password=$pass";

try {
    $pdo = new PDO($dsn);
    echo "✅ Conexión exitosa a PostgreSQL";
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}