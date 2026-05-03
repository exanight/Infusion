<?php
// Traitement du formulaire de connexion : authentifie un client et ouvre une session

// Si la requête n'est pas en POST, rediriger vers la page compte
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../compte.html');
    exit;
}

// Démarre la session pour pouvoir y stocker les infos du client connecté
session_start();
// Inclut le fichier de connexion à la base de données (fournit $pdo)
require_once '../db.php';

// Récupère et nettoie les données du formulaire
$email = trim($_POST['email']);
$mdp   = $_POST['mot_de_passe'];

// Vérifie que les champs ne sont pas vides
if (empty($email) || empty($mdp)) {
    header('Location: ../compte.html?erreur=' . urlencode('Veuillez remplir tous les champs.'));
    exit;
}

// Cherche le client correspondant à l'email en base
$stmt = $pdo->prepare("SELECT * FROM clients WHERE email = ?");
$stmt->execute([$email]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);

// Vérifie que le client existe et que le mot de passe correspond au hash stocké
if (!$client || !password_verify($mdp, $client['mot_de_passe'])) {
    header('Location: ../compte.html?erreur=' . urlencode('Email ou mot de passe incorrect.'));
    exit;
}

// Stocke les informations du client dans la session pour les réutiliser sur les autres pages
$_SESSION['client'] = [
    'id'     => $client['id_client'],
    'prenom' => $client['prenom'],
    'nom'    => $client['nom'],
    'email'  => $client['email'],
    'role'   => $client['role'],
];

// Redirige vers le catalogue une fois connecté
header('Location: ../catalogue.html');
exit;
