<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
require dirname(__DIR__) . '/config/database.php';

require_admin();

$lignes = [];
$erreurBd = false;

try {
    $pdo = db();
    $stmt = $pdo->query(
        'SELECT id, nom, prenom, date_naissance, numero_inscription, faculte, departement, cree_le
         FROM demandes_moodle
         ORDER BY cree_le DESC'
    );
    $lignes = $stmt->fetchAll();
} catch (PDOException $e) {
    $erreurBd = true;
}

$nombre = count($lignes);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des demandes — Administration</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="page page--wide">
        <header class="header header--row">
            <div>
                <h1>Demandes Moodle</h1>
                <p class="subtitle"><?= $nombre ?> enregistrement(s)</p>
            </div>
            <nav class="toolbar">
                <a class="btn btn--secondary" href="export.php">Exporter CSV</a>
                <a class="btn btn--ghost" href="logout.php">Déconnexion</a>
            </nav>
        </header>

        <?php if ($erreurBd): ?>
            <div class="alert alert--error" role="alert">
                Impossible de lire la base de données. Vérifiez l’import SQL et <code>config/database.php</code>.
            </div>
        <?php elseif ($nombre === 0): ?>
            <div class="card card--empty">
                <p>Aucune demande pour le moment.</p>
                <p><a href="../index.php">Formulaire public</a></p>
            </div>
        <?php else: ?>
            <div class="table-wrap card card--flush">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Naissance</th>
                            <th>N° inscription</th>
                            <th>Faculté</th>
                            <th>Département</th>
                            <th>Date envoi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lignes as $row): ?>
                            <tr>
                                <td><?= (int) $row['id'] ?></td>
                                <td><?= htmlspecialchars((string) $row['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $row['prenom'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $row['date_naissance'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $row['numero_inscription'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $row['faculte'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $row['departement'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string) $row['cree_le'], ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <footer class="footer">
            <small><a href="../index.php">Formulaire public</a></small>
        </footer>
    </div>
</body>
</html>
