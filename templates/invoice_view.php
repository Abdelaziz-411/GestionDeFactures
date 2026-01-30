<?php
$content = '<section class="invoice-view">';
$content .= '<div class="invoice-header" style="display:flex; justify-content:space-between; margin-bottom:3rem;">';
$content .= '<div>';
$content .= '<h2 style="margin-bottom:0.5rem;">FACTURE</h2>';
$content .= '<p class="invoice-number" style="font-size:1.1rem; display:inline-block;">' . htmlspecialchars($invoice['numero'] ?? '') . '</p>';
$content .= '</div>';
$content .= '<div style="text-align:right;">';
$content .= '<p style="font-weight:600;">Date d\'émission</p>';
$content .= '<p>' . htmlspecialchars($invoice['date'] ?? '') . '</p>';
$content .= '</div>';
$content .= '</div>';

$content .= '<div class="invoice-details" style="display:grid; grid-template-columns:1fr 1fr; gap:2rem; margin-bottom:3rem;">';
$content .= '<div>';
$content .= '<p style="text-transform:uppercase; font-size:0.75rem; font-weight:700; color:var(--text-muted); margin-bottom:0.5rem;">Émetteur</p>';
$content .= '<p style="font-weight:600;">Ma Société SAS</p>';
$content .= '<p>123 Rue de la Facture</p>';
$content .= '<p>75000 Paris</p>';
$content .= '</div>';
$content .= '<div>';
$content .= '<p style="text-transform:uppercase; font-size:0.75rem; font-weight:700; color:var(--text-muted); margin-bottom:0.5rem;">Facturé à</p>';
$content .= '<p style="font-weight:600;">' . htmlspecialchars($invoice['nom_client'] ?? '') . '</p>';
$content .= '<p style="white-space: pre-line;">' . htmlspecialchars($invoice['adresse_client'] ?? '') . '</p>';
$content .= '</div>';
$content .= '</div>';

$content .= '<table class="invoice-table" style="margin-bottom:2rem;">';
$content .= '<thead><tr><th>Désignation</th><th style="text-align:center;">Quantité</th><th style="text-align:right;">Prix Unitaire HT</th><th style="text-align:right;">Total HT</th></tr></thead>';
$content .= '<tbody>';
foreach ($lines as $l) {
    $content .= '<tr>';
    $content .= '<td>' . htmlspecialchars($l['designation'] ?? '') . '</td>';
    $content .= '<td style="text-align:center;">' . htmlspecialchars($l['quantite'] ?? '') . '</td>';
    $content .= '<td style="text-align:right;">' . number_format($l['prix_ht'] ?? 0, 2, ',', ' ') . ' €</td>';
    $content .= '<td style="text-align:right;">' . number_format($l['total_ligne'] ?? 0, 2, ',', ' ') . ' €</td>';
    $content .= '</tr>';
}
$content .= '</tbody></table>';

$content .= '<div class="invoice-footer" style="display:flex; justify-content:flex-end;">';
$content .= '<div style="width:300px;">';
$content .= '<div style="display:flex; justify-content:space-between; padding:0.5rem 0; border-bottom:1px solid var(--border);">';
$content .= '<span>Total HT</span>';
$content .= '<span style="font-weight:600;">' . number_format($invoice['total_ht'] ?? 0, 2, ',', ' ') . ' €</span>';
$content .= '</div>';
$content .= '<div style="display:flex; justify-content:space-between; padding:0.5rem 0; border-bottom:1px solid var(--border);">';
$content .= '<span>TVA (' . htmlspecialchars($invoice['tva'] ?? '0') . '%)</span>';
$content .= '<span style="font-weight:600;">' . number_format(($invoice['total_ttc'] ?? 0) - ($invoice['total_ht'] ?? 0), 2, ',', ' ') . ' €</span>';
$content .= '</div>';
$content .= '<div style="display:flex; justify-content:space-between; padding:1rem 0; color:var(--primary); font-size:1.25rem;">';
$content .= '<span style="font-weight:700;">TOTAL TTC</span>';
$content .= '<span style="font-weight:700;">' . number_format($invoice['total_ttc'] ?? 0, 2, ',', ' ') . ' €</span>';
$content .= '</div>';
$content .= '</div>';
$content .= '</div>';

$content .= '<div class="form-actions" style="margin-top:3rem;">';
$content .= '<a href="index.php" class="btn-secondary">Retour</a>';
$content .= '<div>';
$content .= '<a href="invoice_edit.php?id=' . ($invoice['id'] ?? 0) . '" class="btn-secondary" style="margin-right:0.5rem;">Modifier</a>';
$content .= '<a href="invoice_pdf.php?id=' . ($invoice['id'] ?? 0) . '" class="btn-primary">Télécharger PDF</a>';
$content .= '</div>';
$content .= '</div>';
$content .= '</section>';
include __DIR__ . '/layout.php';
