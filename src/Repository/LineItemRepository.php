<?php
namespace App\Repository;

use App\Database;

class LineItemRepository
{
    private \PDO $pdo;

    public function __construct(?\PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    public function findByInvoiceId(int $invoiceId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT id, facture_id, designation, quantite, prix_ht, total_ligne
            FROM lignes_facture
            WHERE facture_id = :fid
            ORDER BY id ASC
        ");
        $stmt->execute([':fid' => $invoiceId]);
        return $stmt->fetchAll();
    }
}
