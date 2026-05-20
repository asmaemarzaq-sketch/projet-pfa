<?php
$host = 'localhost';
$dbname = 'gestion de stock';
$username = 'root';
$password = '';
$port = 3307;   // ← Change en 3306 si tu n'as pas changé le port

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", 
                   $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>