<?php
require_once __DIR__ . '/../config/bootstrap.php';

$repo = new \App\Repository\InvoiceRepository($pdo);
$status = isset($_GET['status']) ? $_GET['status'] : ($_SESSION['status'] ?? 'all');
$sort = isset($_GET['sort']) ? $_GET['sort'] : ($_SESSION['sort'] ?? 'date_desc');
$q = isset($_GET['q']) ? $_GET['q'] : ($_SESSION['q'] ?? '');
$page = isset($_GET['page']) ? (int)$_GET['page'] : (isset($_SESSION['page']) ? (int)$_SESSION['page'] : 1);
$perPage = isset($_GET['per_page']) ? (int)$_GET['per_page'] : (isset($_SESSION['per_page']) ? (int)$_SESSION['per_page'] : 10);
$page = max(1, $page);
$perPage = max(1, $perPage);
$_SESSION['status'] = $status;
$_SESSION['sort'] = $sort;
$_SESSION['q'] = $q;
$_SESSION['page'] = $page;
$_SESSION['per_page'] = $perPage;
$totalCount = $repo->countFiltered($status, $q);
$pages = max(1, (int)ceil($totalCount / $perPage));
if ($page > $pages) { $page = $pages; $_SESSION['page'] = $page; }
$offset = ($page - 1) * $perPage;
$invoices = $repo->listFiltered($status, $sort, $perPage, $offset, $q);
$totals = $repo->totals();

include __DIR__ . '/../templates/invoices_list.php';
