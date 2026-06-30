<?php
$host = 'localhost';
$db   = 'global_voyage';
$user = 'root'; // Par défaut sur XAMPP
$pass = '';     // Par défaut sur XAMPP

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    session_start();
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>