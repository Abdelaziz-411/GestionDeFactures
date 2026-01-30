<?php
require_once __DIR__ . '/../config/bootstrap.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$invoice = [];
$lines = [];
if ($id > 0) {
    $repo = new \App\Repository\InvoiceRepository($pdo);
    $lineRepo = new \App\Repository\LineItemRepository($pdo);
    $invoice = $repo->findById($id) ?? [];
    $lines = $lineRepo->findByInvoiceId($id);
}

include __DIR__ . '/../templates/invoice_view.php';
