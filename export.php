<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';
require dirname(__DIR__) . '/config/database.php';

require_admin();

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="demandes_moodle_' . date('Y-m-d') . '.csv"');

$out = fopen('php://output', 'wb');
if ($out === false) {
    http_response_code(500);
    exit;
}

fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

$colonnes = ['id', 'nom', 'prenom', 'date_naissance', 'numero_inscription', 'faculte', 'departement', 'cree_le'];
fputcsv($out, $colonnes, ';');

try {
    $pdo = db();
    $stmt = $pdo->query(
        'SELECT id, nom, prenom, date_naissance, numero_inscription, faculte, departement, cree_le
         FROM demandes_moodle
         ORDER BY cree_le DESC'
    );
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($out, [
            $row['id'],
            $row['nom'],
            $row['prenom'],
            $row['date_naissance'],
            $row['numero_inscription'],
            $row['faculte'],
            $row['departement'],
            $row['cree_le'],
        ], ';');
    }
} catch (PDOException $e) {
    fclose($out);
    http_response_code(500);
    exit;
}

fclose($out);
exit;
