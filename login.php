<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

if (admin_logged_in()) {
    header('Location: index.php');
    exit;
}

$erreur = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $motDePasse = (string) ($_POST['password'] ?? '');
    if (hash_equals(MOODLE_COMPTE_ADMIN_PASSWORD, $motDePasse)) {
        session_regenerate_id(true);
        $_SESSION[MOODLE_COMPTE_ADMIN_SESSION_KEY] = true;
        header('Location: index.php');
        exit;
    }
    $erreur = true;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion administration</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="page page--narrow">
        <header class="header">
            <h1>Administration</h1>
            <p class="subtitle">Demandes de compte Moodle</p>
        </header>

        <?php if ($erreur): ?>
            <div class="alert alert--error" role="alert">Mot de passe incorrect.</div>
        <?php endif; ?>

        <main class="card">
            <form class="form" method="post" action="login.php" autocomplete="current-password">
                <label class="field">
                    <span class="label">Mot de passe</span>
                    <input type="password" name="password" required autofocus>
                </label>
                <button type="submit" class="btn">Se connecter</button>
            </form>
        </main>

        <p class="footer"><a class="link-muted" href="../index.php">← Retour au formulaire</a></p>
    </div>
</body>
</html>
