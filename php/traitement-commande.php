<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../commande.html');
    exit;
}
$nom = htmlspecialchars($_POST['nom']);
$prenom = htmlspecialchars($_POST['prenom']);
$email = htmlspecialchars($_POST['email']);
$adresse = htmlspecialchars($_POST['adresse']);
$ville = htmlspecialchars($_POST['ville']);
$livraison = $_POST['livraison'];
$code_promo = $_POST['code_promo'] ?? '';
$frais = ($livraison === 'express') ? 9.90 : (($livraison === 'standard') ? 4.90 : 0);
$montant = 25.30;
$remise = (strtoupper($code_promo) === 'BIENVENUE10') ? $montant * 0.10 : 0;
$total = $montant - $remise + $frais;
$num = "INF-" . date('Y') . "-" . rand(1000, 9999);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Confirmation</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header>
        <div class="header-container">
            <div class="logo"><span>&#9752;</span> INFUSION</div>
            <nav>
                <ul>
                    <li><a href="../index.html">Accueil</a></li>
                    <li><a href="../catalogue.html">Catalogue</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <section class="section">
        <div class="message-box success">
            <div class="icon">&#10004;</div>
            <h2>Commande confirmée !</h2>
            <p>Merci <strong><?php echo $prenom . ' ' . $nom; ?></strong></p>
        </div>
        <div class="form-container" style="margin-top:30px">
            <p><strong>N° :</strong> <?php echo $num; ?> | <strong>Adresse :</strong> <?php echo $adresse . ', ' . $ville; ?>
            </p>
            <p><strong>Sous-total :</strong> <?php echo number_format($montant, 2, ',', ' '); ?> &euro; | <strong>Livraison
                    :</strong> <?php echo number_format($frais, 2, ',', ' '); ?> &euro;<?php if ($remise > 0): ?> |
                    <strong>Remise :</strong> -<?php echo number_format($remise, 2, ',', ' '); ?> &euro;<?php endif; ?></p>
            <p style="font-size:1.3rem;color:var(--vf);margin-top:10px"><strong>Total :
                    <?php echo number_format($total, 2, ',', ' '); ?> &euro;</strong></p>
        </div>
        <div style="text-align:center;margin-top:30px"><a href="../index.html" class="btn btn-achat">Retour</a></div>
    </section>
    <footer>
        <div class="footer-bottom">&copy; 2026 Infusion</div>
    </footer>
</body>

</html>