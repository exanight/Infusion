<?php
// Traitement du formulaire de commande : calcule le total et enregistre la commande en base

// Si la requête n'est pas en POST, rediriger vers la page commande
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../commande.html');
    exit;
}

// Démarre la session pour accéder aux données du client connecté
session_start();
// Inclut le fichier de connexion à la base de données (fournit $pdo)
require_once '../db.php';

// Récupération des données envoyées par le formulaire
$livraison  = $_POST['livraison'];                // Mode de livraison choisi
$code_promo = $_POST['code_promo'] ?? '';         // Code promo (optionnel)

// Calcul des frais de livraison selon le mode choisi
$frais      = ($livraison === 'express') ? 9.90 : (($livraison === 'standard') ? 4.90 : 0);
// Montant fixe du panier (valeur de démonstration)
$montant    = 25.30;
// Applique une remise de 10% si le code promo "BIENVENUE10" est utilisé
$remise     = (strtoupper($code_promo) === 'BIENVENUE10') ? $montant * 0.10 : 0;
// Total final de la commande
$total      = $montant - $remise + $frais;
// Génère un numéro de commande unique au format INF-ANNÉE-XXXX
$num        = 'INF-' . date('Y') . '-' . rand(1000, 9999);

// Si le client est connecté, enregistre la commande dans la base
if (isset($_SESSION['client'])) {
    // Prépare la requête SQL sécurisée (protection contre les injections SQL)
    $stmt = $pdo->prepare("INSERT INTO commandes (numero_commande, id_client, mode_livraison, frais_livraison, total) VALUES (?, ?, ?, ?, ?)");
    // Exécute la requête avec les valeurs de la commande
    $stmt->execute([$num, $_SESSION['client']['id'], $livraison, $frais, $total]);
}

// Redirige vers la page de confirmation avec le numéro et le total en paramètres
header("Location: ../confirmation.html?num=$num&total=" . number_format($total, 2, '.', ''));
exit;
