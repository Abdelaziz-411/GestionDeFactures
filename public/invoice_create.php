<?php
require_once __DIR__ . '/../config/bootstrap.php';

$invoice = [];
$lines = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'numero' => $_POST['numero'] ?? '',
        'date' => $_POST['date'] ?? date('Y-m-d'),
        'nom_client' => $_POST['nom_client'] ?? '',
        'adresse_client' => $_POST['adresse_client'] ?? '',
        'tva' => (int)($_POST['tva'] ?? 0),
    ];
    $lines = array_values($_POST['lignes'] ?? []);
    $repo = new \App\Repository\InvoiceRepository($pdo);
    $id = $repo->create($data, $lines);
    header('Location: invoice_view.php?id=' . $id);
    exit;
}

include __DIR__ . '/../templates/invoice_form.php';
