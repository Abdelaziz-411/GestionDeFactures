<?php
namespace App\Service;

use App\Repository\InvoiceRepository;

class InvoiceService
{
    private InvoiceRepository $repo;

    public function __construct(?InvoiceRepository $repo = null)
    {
        $this->repo = $repo ?? new InvoiceRepository();
    }

    public function calculateTotals(array $lines, int $tvaRate): array
    {
        $totalHt = 0.0;
        foreach ($lines as $l) {
            $designation = trim($l['designation'] ?? '');
            $quantite = (int)($l['quantite'] ?? 0);
            $prixHt = (float)($l['prix_ht'] ?? 0);
            if ($designation !== '' && $quantite > 0 && $prixHt >= 0) {
                $totalHt += $quantite * $prixHt;
            }
        }
        $totalHt = round($totalHt, 2);
        $tva = round($totalHt * ($tvaRate / 100), 2);
        $totalTtc = round($totalHt + $tva, 2);
        return [
            'total_ht' => $totalHt,
            'tva' => $tva,
            'total_ttc' => $totalTtc,
        ];
    }
}
