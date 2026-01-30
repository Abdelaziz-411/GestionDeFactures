<?php
?><!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; }
    </style>
    <title>Facture</title>
</head>
<body>
    <h1>Facture</h1>
    <div>Numéro: <?= htmlspecialchars($invoice['numero'] ?? '') ?></div>
    <div>Date: <?= htmlspecialchars($invoice['date'] ?? '') ?></div>
    <div>Client: <?= htmlspecialchars($invoice['nom_client'] ?? '') ?></div>
    <div>Adresse: <?= htmlspecialchars($invoice['adresse_client'] ?? '') ?></div>
    <table>
        <thead>
        <tr><th>Désignation</th><th>Quantité</th><th>PU HT</th><th>Total</th></tr>
        </thead>
        <tbody>
        <?php foreach ($lines as $l): ?>
            <tr>
                <td><?= htmlspecialchars($l['designation'] ?? '') ?></td>
                <td><?= htmlspecialchars($l['quantite'] ?? '') ?></td>
                <td><?= htmlspecialchars($l['prix_ht'] ?? '') ?></td>
                <td><?= htmlspecialchars($l['total_ligne'] ?? '') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div>Total HT: <?= htmlspecialchars($invoice['total_ht'] ?? '') ?></div>
    <div>TVA: <?= htmlspecialchars($invoice['tva'] ?? '') ?>%</div>
    <div>Total TTC: <?= htmlspecialchars($invoice['total_ttc'] ?? '') ?></div>
</body>
</html>
