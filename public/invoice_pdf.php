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

ob_start();
include __DIR__ . '/../templates/pdf_template.php';
$html = ob_get_clean();

$pdf = (new \App\Service\PdfService())->render($html);

header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="facture.pdf"');
echo $pdf;
