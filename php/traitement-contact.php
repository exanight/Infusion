<?php
// Traitement du formulaire de contact : enregistre un message en base

// Si la requête n'est pas en POST, rediriger vers la page contact
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../contact.html');
    exit;
}

// Inclut le fichier de connexion à la base de données (fournit $pdo)
require_once '../db.php';

// Prépare la requête d'insertion sécurisée dans la table messages_contact
$stmt = $pdo->prepare("INSERT INTO messages_contact (nom, prenom, email, sujet, message) VALUES (?, ?, ?, ?, ?)");
// Exécute la requête en nettoyant chaque champ (trim) et en échappant les caractères HTML (htmlspecialchars) pour éviter les attaques XSS
$stmt->execute([
    htmlspecialchars(trim($_POST['nom'])),
    htmlspecialchars(trim($_POST['prenom'])),
    htmlspecialchars(trim($_POST['email'])),
    htmlspecialchars(trim($_POST['sujet'])),
    htmlspecialchars(trim($_POST['message']))
]);

// Redirige vers la page de contact avec un paramètre de succès
header('Location: ../contact.html?success=1');
exit;
