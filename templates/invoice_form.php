<?php
$numero = htmlspecialchars($invoice['numero'] ?? '');
$date = htmlspecialchars($invoice['date'] ?? '');
$nomClient = htmlspecialchars($invoice['nom_client'] ?? '');
$adresseClient = htmlspecialchars($invoice['adresse_client'] ?? '');
$tva = (int)($invoice['tva'] ?? 20);
$existingLines = $lines ?? [];

$content = '<section><h2>📄 Détails de la facture</h2>';
$content .= '<form method="post" class="modern-form">';
$content .= '<div class="form-grid">';
$content .= '<div class="form-group"><label>Numéro de facture</label><input name="numero" value="' . $numero . '" placeholder="Ex: FAC-2026-001"></div>';
$content .= '<div class="form-group"><label>Date d\'émission</label><input type="date" name="date" value="' . $date . '"></div>';
$content .= '<div class="form-group"><label>Nom du client</label><input name="nom_client" value="' . $nomClient . '" placeholder="Nom ou Entreprise"></div>';
$content .= '<div class="form-group"><label>TVA (%)</label><input type="number" name="tva" min="0" max="100" step="1" value="' . $tva . '"></div>';
$content .= '</div>';
$content .= '<div class="form-group" style="margin-bottom: 2rem;"><label>Adresse du client</label><input name="adresse_client" value="' . $adresseClient . '" placeholder="Adresse complète"></div>';

$content .= '<div class="section-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">';
$content .= '<h3>Lignes de facturation</h3>';
$content .= '<button type="button" id="add-line" class="btn-secondary">+ Ajouter une ligne</button>';
$content .= '</div>';

$lineCount = max(1, count($existingLines));
$content .= '<div id="lines-container">';
for ($i = 0; $i < $lineCount; $i++) {
    $l = $existingLines[$i] ?? [];
    $designation = htmlspecialchars($l['designation'] ?? '');
    $quantite = htmlspecialchars((string)($l['quantite'] ?? ''));
    $prix = htmlspecialchars((string)($l['prix_ht'] ?? ''));
    $content .= '<fieldset class="line-item">';
    $content .= '<legend>Ligne ' . ($i + 1) . '</legend>';
    $content .= '<div class="form-group"><label>Désignation</label><input name="lignes[' . $i . '][designation]" placeholder="Description de l\'article" value="' . $designation . '"></div>';
    $content .= '<div class="form-group"><label>Quantité</label><input type="number" step="1" min="0" name="lignes[' . $i . '][quantite]" placeholder="0" value="' . $quantite . '"></div>';
    $content .= '<div class="form-group"><label>Prix HT</label><input type="number" step="0.01" min="0" name="lignes[' . $i . '][prix_ht]" placeholder="0.00" value="' . $prix . '"></div>';
    $content .= '<button type="button" class="remove-line" title="Supprimer">✕</button>';
    $content .= '</fieldset>';
}
$content .= '</div>';

$content .= '<div id="line-template" style="display:none">';
$content .= '<fieldset class="line-item">';
$content .= '<legend>Ligne __INDEX_DISPLAY__</legend>';
$content .= '<div class="form-group"><label>Désignation</label><input name="lignes[__INDEX__][designation]" placeholder="Description de l\'article"></div>';
$content .= '<div class="form-group"><label>Quantité</label><input type="number" step="1" min="0" name="lignes[__INDEX__][quantite]" placeholder="0"></div>';
$content .= '<div class="form-group"><label>Prix HT</label><input type="number" step="0.01" min="0" name="lignes[__INDEX__][prix_ht]" placeholder="0.00"></div>';
$content .= '<button type="button" class="remove-line" title="Supprimer">✕</button>';
$content .= '</fieldset>';
$content .= '</div>';

$content .= '<div class="form-actions">';
$content .= '<a href="index.php" class="nav-link btn-secondary" style="padding: 0.5rem 1rem; border-radius: var(--radius);">Annuler</a>';
$content .= '<button type="submit" class="btn-primary">Enregistrer la facture</button>';
$content .= '</div>';
$content .= '</form></section>';
include __DIR__ . '/layout.php';
