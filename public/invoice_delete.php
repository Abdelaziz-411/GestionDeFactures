<?php
require_once __DIR__ . '/../config/bootstrap.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $repo = new \App\Repository\InvoiceRepository($pdo);
    $repo->delete($id);
}
header('Location: index.php');
exit;
