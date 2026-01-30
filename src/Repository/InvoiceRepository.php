<?php
namespace App\Repository;

use App\Database;

class InvoiceRepository
{
    private \PDO $pdo;

    public function __construct(?\PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    public function listAll(): array
    {
        $stmt = $this->pdo->query("
            SELECT id, numero, date, nom_client AS client, total_ttc, statut, payment_date
            FROM factures
            ORDER BY date DESC, id DESC
        ");
        return $stmt->fetchAll();
    }

    public function listFiltered(?string $status = null, ?string $sort = null, ?int $limit = null, ?int $offset = null, ?string $search = null): array
    {
        $allowedStatus = ['payee', 'impayee', 'all', null, ''];
        $allowedSort = ['date_desc', 'date_asc', 'price_desc', 'price_asc', null, ''];
        $status = in_array($status, $allowedStatus, true) ? $status : 'all';
        $sort = in_array($sort, $allowedSort, true) ? $sort : 'date_desc';

        $orderBy = "date DESC, id DESC";
        if ($sort === 'date_asc') {
            $orderBy = "date ASC, id ASC";
        } elseif ($sort === 'price_desc') {
            $orderBy = "total_ttc DESC, id DESC";
        } elseif ($sort === 'price_asc') {
            $orderBy = "total_ttc ASC, id ASC";
        }

        $sql = "
            SELECT id, numero, date, nom_client AS client, total_ttc, statut, payment_date
            FROM factures
        ";
        $params = [];
        $where = [];
        if ($status === 'payee') {
            $where[] = "statut = 'payee'";
        } elseif ($status === 'impayee') {
            $where[] = "statut = 'impayee'";
        }
        if ($search !== null && $search !== '') {
            $where[] = "(nom_client LIKE :q OR numero LIKE :q)";
            $params[':q'] = '%' . $search . '%';
        }
        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }
        $sql .= " ORDER BY $orderBy";
        if ($limit !== null) {
            $sql .= " LIMIT " . (int)$limit;
            if ($offset !== null) {
                $sql .= " OFFSET " . (int)$offset;
            }
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function countFiltered(?string $status = null, ?string $search = null): int
    {
        $allowedStatus = ['payee', 'impayee', 'all', null, ''];
        $status = in_array($status, $allowedStatus, true) ? $status : 'all';
        $sql = "SELECT COUNT(*) FROM factures";
        $params = [];
        $where = [];
        if ($status === 'payee') {
            $where[] = "statut = 'payee'";
        } elseif ($status === 'impayee') {
            $where[] = "statut = 'impayee'";
        }
        if ($search !== null && $search !== '') {
            $where[] = "(nom_client LIKE :q OR numero LIKE :q)";
            $params[':q'] = '%' . $search . '%';
        }
        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("
            SELECT id, numero, date, nom_client, adresse_client, tva, total_ht, total_ttc, statut
            FROM factures
            WHERE id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data, array $lines): int
    {
        $this->pdo->beginTransaction();
        try {
            $numero = $data['numero'] ?? '';
            $date = $data['date'] ?? date('Y-m-d');
            $nomClient = $data['nom_client'] ?? '';
            $adresseClient = $data['adresse_client'] ?? '';
            $tva = (int)($data['tva'] ?? 0);

            $totalHt = 0.0;
            $validLines = [];
            foreach ($lines as $l) {
                $designation = trim($l['designation'] ?? '');
                $quantite = (int)($l['quantite'] ?? 0);
                $prixHt = (float)($l['prix_ht'] ?? 0);
                if ($designation !== '' && $quantite > 0 && $prixHt >= 0) {
                    $ligneTotal = round($quantite * $prixHt, 2);
                    $totalHt += $ligneTotal;
                    $validLines[] = [
                        'designation' => $designation,
                        'quantite' => $quantite,
                        'prix_ht' => $prixHt,
                        'total_ligne' => $ligneTotal,
                    ];
                }
            }
            $tvaAmount = round($totalHt * ($tva / 100), 2);
            $totalTtc = round($totalHt + $tvaAmount, 2);

            $stmt = $this->pdo->prepare("
                INSERT INTO factures (numero, date, nom_client, adresse_client, tva, total_ht, total_ttc, statut)
                VALUES (:numero, :date, :nom_client, :adresse_client, :tva, :total_ht, :total_ttc, 'impayee')
            ");
            $stmt->execute([
                ':numero' => $numero,
                ':date' => $date,
                ':nom_client' => $nomClient,
                ':adresse_client' => $adresseClient,
                ':tva' => $tva,
                ':total_ht' => $totalHt,
                ':total_ttc' => $totalTtc,
            ]);
            $invoiceId = (int)$this->pdo->lastInsertId();

            if (!empty($validLines)) {
                $stmtLine = $this->pdo->prepare("
                    INSERT INTO lignes_facture (facture_id, designation, quantite, prix_ht, total_ligne)
                    VALUES (:facture_id, :designation, :quantite, :prix_ht, :total_ligne)
                ");
                foreach ($validLines as $vl) {
                    $stmtLine->execute([
                        ':facture_id' => $invoiceId,
                        ':designation' => $vl['designation'],
                        ':quantite' => $vl['quantite'],
                        ':prix_ht' => $vl['prix_ht'],
                        ':total_ligne' => $vl['total_ligne'],
                    ]);
                }
            }

            $this->pdo->commit();
            return $invoiceId;
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function update(int $id, array $data, array $lines): void
    {
        $this->pdo->beginTransaction();
        try {
            $numero = $data['numero'] ?? '';
            $date = $data['date'] ?? date('Y-m-d');
            $nomClient = $data['nom_client'] ?? '';
            $adresseClient = $data['adresse_client'] ?? '';
            $tva = (int)($data['tva'] ?? 0);

            $totalHt = 0.0;
            $validLines = [];
            foreach ($lines as $l) {
                $designation = trim($l['designation'] ?? '');
                $quantite = (int)($l['quantite'] ?? 0);
                $prixHt = (float)($l['prix_ht'] ?? 0);
                if ($designation !== '' && $quantite > 0 && $prixHt >= 0) {
                    $ligneTotal = round($quantite * $prixHt, 2);
                    $totalHt += $ligneTotal;
                    $validLines[] = [
                        'designation' => $designation,
                        'quantite' => $quantite,
                        'prix_ht' => $prixHt,
                        'total_ligne' => $ligneTotal,
                    ];
                }
            }
            $tvaAmount = round($totalHt * ($tva / 100), 2);
            $totalTtc = round($totalHt + $tvaAmount, 2);

            $stmt = $this->pdo->prepare("
                UPDATE factures
                SET numero = :numero, date = :date, nom_client = :nom_client, adresse_client = :adresse_client,
                    tva = :tva, total_ht = :total_ht, total_ttc = :total_ttc
                WHERE id = :id
            ");
            $stmt->execute([
                ':numero' => $numero,
                ':date' => $date,
                ':nom_client' => $nomClient,
                ':adresse_client' => $adresseClient,
                ':tva' => $tva,
                ':total_ht' => $totalHt,
                ':total_ttc' => $totalTtc,
                ':id' => $id,
            ]);

            $this->pdo->prepare("DELETE FROM lignes_facture WHERE facture_id = :id")->execute([':id' => $id]);
            if (!empty($validLines)) {
                $stmtLine = $this->pdo->prepare("
                    INSERT INTO lignes_facture (facture_id, designation, quantite, prix_ht, total_ligne)
                    VALUES (:facture_id, :designation, :quantite, :prix_ht, :total_ligne)
                ");
                foreach ($validLines as $vl) {
                    $stmtLine->execute([
                        ':facture_id' => $id,
                        ':designation' => $vl['designation'],
                        ':quantite' => $vl['quantite'],
                        ':prix_ht' => $vl['prix_ht'],
                        ':total_ligne' => $vl['total_ligne'],
                    ]);
                }
            }

            $this->pdo->commit();
        } catch (\Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM factures WHERE id = :id");
        $stmt->execute([':id' => $id]);
    }

    public function setStatus(int $id, string $status): void
    {
        if (!in_array($status, ['payee', 'impayee'], true)) {
            throw new \InvalidArgumentException('Statut invalide');
        }
        if ($status === 'payee') {
            $stmt = $this->pdo->prepare("UPDATE factures SET statut = 'payee', payment_date = :pd WHERE id = :id");
            $stmt->execute([':pd' => date('Y-m-d'), ':id' => $id]);
        } else {
            $stmt = $this->pdo->prepare("UPDATE factures SET statut = 'impayee', payment_date = NULL WHERE id = :id");
            $stmt->execute([':id' => $id]);
        }
    }

    public function totals(): array
    {
        $count = (int)$this->pdo->query("SELECT COUNT(*) FROM factures")->fetchColumn();
        $global = (float)($this->pdo->query("SELECT COALESCE(SUM(total_ttc),0) FROM factures")->fetchColumn() ?: 0);
        $paid = (float)($this->pdo->query("SELECT COALESCE(SUM(total_ttc),0) FROM factures WHERE statut = 'payee'")->fetchColumn() ?: 0);
        $unpaidCount = (int)$this->pdo->query("SELECT COUNT(*) FROM factures WHERE statut = 'impayee'")->fetchColumn();
        return [
            'count' => $count,
            'paid_total' => round($paid, 2),
            'global_total' => round($global, 2),
            'unpaid_count' => $unpaidCount,
        ];
    }
}
