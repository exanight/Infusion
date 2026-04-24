<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../contact.html');
    exit;
}
$nom = htmlspecialchars($_POST['nom']);
$prenom = htmlspecialchars($_POST['prenom']);
$email = htmlspecialchars($_POST['email']);
$sujet = htmlspecialchars($_POST['sujet']);
$message = htmlspecialchars($_POST['message']);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Message envoyé</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header>
        <div class="header-container">
            <div class="logo"><span>&#9752;</span> INFUSION</div>
            <nav>
                <ul>
                    <li><a href="../index.html">Accueil</a></li>
                    <li><a href="../contact.html">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <section class="section">
        <div class="message-box success">
            <div class="icon">&#10004;</div>
            <h2>Message envoyé !</h2>
            <p>Merci <strong><?php echo $prenom; ?></strong>, nous répondrons vite.</p>
        </div>
        <div class="form-container" style="margin-top:30px">
            <p><strong>De :</strong> <?php echo $prenom . ' ' . $nom; ?> | <strong>Sujet :</strong> <?php echo $sujet; ?></p>
            <p style="color:var(--gr);margin-top:10px"><?php echo nl2br($message); ?></p>
        </div>
        <div style="text-align:center;margin-top:30px"><a href="../index.html" class="btn btn-achat">Retour</a></div>
    </section>
    <footer>
        <div class="footer-bottom">&copy; 2026 Infusion</div>
    </footer>
</body>

</html>