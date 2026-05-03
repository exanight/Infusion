<?php
// Fichier de connexion à la base de données MySQL via PDO

// Paramètres de connexion (configuration MAMP par défaut)
$host = 'localhost';
$dbname = 'linux_itech';
$username = 'root';
$password = 'root';

try {
    // Crée une connexion PDO à la base en UTF-8
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);

    // Active le mode d'erreur par exception pour détecter les erreurs SQL
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Arrête le script et affiche un message d'erreur si la connexion échoue
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>
