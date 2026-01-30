<?php
require_once __DIR__ . '/../config/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $status = isset($_POST['statut']) ? $_POST['statut'] : '';
    if ($id > 0 && in_array($status, ['payee', 'impayee'], true)) {
        $repo = new \App\Repository\InvoiceRepository($pdo);
        $repo->setStatus($id, $status);
    }
}
header('Location: index.php');
exit;
