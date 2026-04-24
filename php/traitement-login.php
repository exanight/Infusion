<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../compte.html');
    exit;
}
$email = htmlspecialchars($_POST['email']);
$mdp = $_POST['mot_de_passe'];
$erreur = (empty($email) || empty($mdp)) ? "Veuillez remplir tous les champs." : null;
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Connexion</title>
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
        <?php if ($erreur): ?>
            <div class="message-box error">
                <div class="icon">&#10060;</div>
                <h2>Erreur</h2>
                <p><?php echo $erreur; ?></p><a href="../compte.html" class="btn btn-achat"
                    style="margin-top:15px">Réessayer</a>
            </div>
        <?php else: ?>
            <div class="message-box success">
                <div class="icon">&#10004;</div>
                <h2>Connecté !</h2>
                <p>Bienvenue, <?php echo $email; ?></p><a href="../catalogue.html" class="btn btn-achat"
                    style="margin-top:15px">Catalogue</a>
            </div>
        <?php endif; ?>
    </section>
    <footer>
        <div class="footer-bottom">&copy; 2026 Infusion</div>
    </footer>
</body>

</html>