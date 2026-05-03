<?php
// Traitement du formulaire d'inscription : crée un nouveau compte client

// Si la requête n'est pas en POST, rediriger vers la page compte
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../compte.html');
    exit;
}

// Inclut le fichier de connexion à la base de données (fournit $pdo)
require_once '../db.php';

// Récupère les deux mots de passe saisis par l'utilisateur
$mdp  = $_POST['mot_de_passe'];
$mdp2 = $_POST['mot_de_passe_confirm'];

// Vérifie que les deux mots de passe correspondent
if ($mdp !== $mdp2) {
    header('Location: ../compte.html?tab=register&erreur=' . urlencode('Les mots de passe ne correspondent pas.'));
    exit;
}
// Vérifie que le mot de passe fait au moins 6 caractères
if (strlen($mdp) < 6) {
    header('Location: ../compte.html?tab=register&erreur=' . urlencode('Minimum 6 caractères.'));
    exit;
}

// Vérifie qu'aucun compte n'existe déjà avec cet email
$check = $pdo->prepare("SELECT id_client FROM clients WHERE email = ?");
$check->execute([trim($_POST['email'])]);
if ($check->fetch()) {
    header('Location: ../compte.html?tab=register&erreur=' . urlencode('Cet email est déjà utilisé.'));
    exit;
}

// Insère le nouveau client en hachant le mot de passe (password_hash) pour la sécurité
$stmt = $pdo->prepare("INSERT INTO clients (nom, prenom, email, mot_de_passe) VALUES (?, ?, ?, ?)");
$stmt->execute([
    htmlspecialchars(trim($_POST['nom'])),
    htmlspecialchars(trim($_POST['prenom'])),
    htmlspecialchars(trim($_POST['email'])),
    password_hash($mdp, PASSWORD_DEFAULT)
]);

// Redirige vers la page compte avec un paramètre confirmant l'inscription
header('Location: ../compte.html?inscrit=1');
exit;
