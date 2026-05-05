<?php

declare(strict_types=1);

require __DIR__ . '/config/database.php';

function redirect(string $query): void
{
    header('Location: index.php' . $query);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('');
}

$nom = trim((string) ($_POST['nom'] ?? ''));
$prenom = trim((string) ($_POST['prenom'] ?? ''));
$dateNaissance = trim((string) ($_POST['date_naissance'] ?? ''));
$numeroInscription = trim((string) ($_POST['numero_inscription'] ?? ''));
$faculte = trim((string) ($_POST['faculte'] ?? ''));
$departement = trim((string) ($_POST['departement'] ?? ''));

if ($nom === '' || $prenom === '' || $dateNaissance === '' || $numeroInscription === '' || $faculte === '' || $departement === '') {
    redirect('?erreur=champs');
}

$d = DateTime::createFromFormat('Y-m-d', $dateNaissance);
if (!$d || $d->format('Y-m-d') !== $dateNaissance) {
    redirect('?erreur=date');
}

$today = new DateTimeImmutable('today');
if ($d > $today) {
    redirect('?erreur=future');
}

try {
    $pdo = db();
    $stmt = $pdo->prepare(
        'INSERT INTO demandes_moodle (nom, prenom, date_naissance, numero_inscription, faculte, departement)
         VALUES (:nom, :prenom, :date_naissance, :numero_inscription, :faculte, :departement)'
    );
    $stmt->execute([
        ':nom' => $nom,
        ':prenom' => $prenom,
        ':date_naissance' => $dateNaissance,
        ':numero_inscription' => $numeroInscription,
        ':faculte' => $faculte,
        ':departement' => $departement,
    ]);
} catch (PDOException $e) {
    redirect('?erreur=bd');
}

redirect('?succes=1');
