<?php
?><!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion de factures</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="app-container">
    <header>
        <div class="header-content">
            <h1><span class="icon">📄</span> Gestion de factures</h1>
            <nav>
                <a href="index.php" class="nav-link">Liste des factures</a>
                <a href="invoice_create.php" class="nav-link btn-create">Créer une facture</a>
            </nav>
        </div>
    </header>
    <main>
        <?php if (isset($content)) { echo $content; } ?>
    </main>
</div>
<script src="../assets/js/app.js"></script>
</body>
</html>
