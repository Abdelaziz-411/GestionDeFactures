<?php
session_start();
require_once __DIR__ . '/../vendor/autoload.php';

$pdo = \App\Database::getConnection();
// Migration légère : ajouter la colonne payment_date si manquante
try {
    $pdo->exec("ALTER TABLE factures ADD COLUMN IF NOT EXISTS payment_date DATE NULL DEFAULT NULL");
} catch (\Throwable $e) {
    // Ignorer si la base ne supporte pas IF NOT EXISTS; tenter approche alternative
    try {
        $pdo->query("SELECT payment_date FROM factures LIMIT 1");
    } catch (\Throwable $e2) {
        $pdo->exec("ALTER TABLE factures ADD COLUMN payment_date DATE NULL DEFAULT NULL");
    }
}
