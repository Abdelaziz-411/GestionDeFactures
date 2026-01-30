<?php
$content = '<section><h2>Factures</h2>';
$currentStatus = isset($status) ? $status : (isset($_GET['status']) ? $_GET['status'] : 'all');
$currentSort = isset($sort) ? $sort : (isset($_GET['sort']) ? $_GET['sort'] : 'date_desc');
$currentQ = isset($q) ? $q : (isset($_GET['q']) ? $_GET['q'] : '');
$content .= '<div class="stats">';
$content .= '<span data-label="Total factures">' . ($totals['count'] ?? 0) . '</span>';
$content .= '<span data-label="Montant encaissé">' . number_format($totals['paid_total'] ?? 0, 2, ',', ' ') . ' €</span>';
$content .= '<span data-label="Chiffre d\'affaires">' . number_format($totals['global_total'] ?? 0, 2, ',', ' ') . ' €</span>';
$content .= '<span data-label="Factures impayées">' . ($totals['unpaid_count'] ?? 0) . '</span>';
$content .= '</div>';
$content .= '<form method="get" style="margin:10px 0">';
$content .= '<label>Filtrer: ';
$content .= '<select name="status">';
$content .= '<option value="all"' . ($currentStatus === 'all' ? ' selected' : '') . '>Toutes</option>';
$content .= '<option value="payee"' . ($currentStatus === 'payee' ? ' selected' : '') . '>Payées</option>';
$content .= '<option value="impayee"' . ($currentStatus === 'impayee' ? ' selected' : '') . '>Impayées</option>';
$content .= '</select></label> ';
$content .= '<label>Trier: ';
$content .= '<select name="sort">';
$content .= '<option value="date_desc"' . ($currentSort === 'date_desc' ? ' selected' : '') . '>Date (récent → ancien)</option>';
$content .= '<option value="date_asc"' . ($currentSort === 'date_asc' ? ' selected' : '') . '>Date (ancien → récent)</option>';
$content .= '<option value="price_desc"' . ($currentSort === 'price_desc' ? ' selected' : '') . '>Prix (haut → bas)</option>';
$content .= '<option value="price_asc"' . ($currentSort === 'price_asc' ? ' selected' : '') . '>Prix (bas → haut)</option>';
$content .= '</select></label> ';
$content .= '<label>Par page: ';
$content .= '<select name="per_page">';
$pp = isset($perPage) ? (int)$perPage : (isset($_GET['per_page']) ? (int)$_GET['per_page'] : 10);
$opts = [10,20,50];
foreach ($opts as $o) {
    $content .= '<option value="' . $o . '"' . ($pp === $o ? ' selected' : '') . '>' . $o . '</option>';
}
$content .= '</select></label> ';
$content .= '<label>Recherche: ';
$content .= '<input type="text" name="q" value="' . htmlspecialchars($currentQ) . '" placeholder="Client ou numéro">';
$content .= '</label> ';
$content .= '<button type="submit">Appliquer</button>';
$content .= '</form>';
$content .= '<table><thead><tr><th>Numéro</th><th>Date</th><th>Client</th><th>Total TTC</th><th>Statut</th><th>Date paiement</th><th>Actions</th></tr></thead><tbody>';
foreach ($invoices as $f) {
    $rowClass = (($f['statut'] ?? '') === 'payee') ? 'paid' : 'unpaid';
    $content .= '<tr class="' . $rowClass . '">';
    $content .= '<td><span class="invoice-number">' . htmlspecialchars($f['numero'] ?? '') . '</span></td>';
    $content .= '<td>' . htmlspecialchars($f['date'] ?? '') . '</td>';
    $content .= '<td>' . htmlspecialchars($f['client'] ?? '') . '</td>';
    $content .= '<td><strong>' . htmlspecialchars($f['total_ttc'] ?? '') . ' €</strong></td>';
    $content .= '<td>';
    $statusLabel = (($f['statut'] ?? '') === 'payee') ? 'Payée' : 'Impayée';
    $statusClass = (($f['statut'] ?? '') === 'payee') ? 'badge-success' : 'badge-warning';
    
    $content .= '<form method="post" action="invoice_status.php" class="status-form">';
    $content .= '<input type="hidden" name="id" value="' . ($f['id'] ?? 0) . '">';
    $content .= '<select name="statut" onchange="this.form.submit()" class="status-select ' . $statusClass . '">';
    $content .= '<option value="impayee"' . (($f['statut'] ?? '') === 'impayee' ? ' selected' : '') . '>Impayée</option>';
    $content .= '<option value="payee"' . (($f['statut'] ?? '') === 'payee' ? ' selected' : '') . '>Payée</option>';
    $content .= '</select>';
    $content .= '</form>';
    $content .= '</td>';
    $content .= '<td>' . htmlspecialchars($f['payment_date'] ?? '-') . '</td>';
    $content .= '<td class="actions-cell">';
    $content .= '<a href="invoice_view.php?id=' . ($f['id'] ?? 0) . '" title="Voir">👁️</a>';
    $content .= '<a href="invoice_edit.php?id=' . ($f['id'] ?? 0) . '" title="Modifier">✏️</a>';
    $content .= '<a href="invoice_delete.php?id=' . ($f['id'] ?? 0) . '" title="Supprimer" onclick="return confirm(\'Supprimer cette facture ?\')">🗑️</a>';
    $content .= '<a href="invoice_pdf.php?id=' . ($f['id'] ?? 0) . '" title="PDF">📄</a>';
    $content .= '</td>';
    $content .= '</tr>';
}
$content .= '</tbody></table></section>';
$p = isset($page) ? (int)$page : (isset($_GET['page']) ? (int)$_GET['page'] : 1);
$pagesCount = isset($pages) ? (int)$pages : 1;
$content .= '<div class="pagination">';
if ($p > 1) {
    $prev = $p - 1;
    $content .= '<a href="index.php?status=' . urlencode($currentStatus) . '&sort=' . urlencode($currentSort) . '&per_page=' . $pp . '&q=' . urlencode($currentQ) . '&page=' . $prev . '">« Précédent</a> ';
}
for ($i = 1; $i <= $pagesCount; $i++) {
    if ($i === $p) {
        $content .= '<strong>' . $i . '</strong> ';
    } else {
        $content .= '<a href="index.php?status=' . urlencode($currentStatus) . '&sort=' . urlencode($currentSort) . '&per_page=' . $pp . '&q=' . urlencode($currentQ) . '&page=' . $i . '">' . $i . '</a> ';
    }
}
if ($p < $pagesCount) {
    $next = $p + 1;
    $content .= '<a href="index.php?status=' . urlencode($currentStatus) . '&sort=' . urlencode($currentSort) . '&per_page=' . $pp . '&q=' . urlencode($currentQ) . '&page=' . $next . '">Suivant »</a>';
}
$content .= '</div>';
include __DIR__ . '/layout.php';
