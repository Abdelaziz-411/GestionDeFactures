<?php
require_once __DIR__ . '/../config/bootstrap.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$repo = new \App\Repository\InvoiceRepository($pdo);
$lineRepo = new \App\Repository\LineItemRepository($pdo);
$invoice = $id > 0 ? ($repo->findById($id) ?? []) : [];
$lines = $id > 0 ? $lineRepo->findByInvoiceId($id) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id > 0) {
    $data = [
        'numero' => $_POST['numero'] ?? '',
        'date' => $_POST['date'] ?? date('Y-m-d'),
        'nom_client' => $_POST['nom_client'] ?? '',
        'adresse_client' => $_POST['adresse_client'] ?? '',
        'tva' => (int)($_POST['tva'] ?? 0),
    ];
    $newLines = array_values($_POST['lignes'] ?? []);
    $repo->update($id, $data, $newLines);
    header('Location: invoice_view.php?id=' . $id);
    exit;
}

include __DIR__ . '/../templates/invoice_form.php';
