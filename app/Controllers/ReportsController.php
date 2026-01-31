<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class ReportsController extends Controller
{
    public function index(): void
    {
        $period = $_GET['period'] ?? date('Y-m');
        $pdo = Database::connection();

        $paymentsStmt = $pdo->prepare('SELECT payments.*, tenants.first_name, tenants.last_name, apartments.number AS apartment_number FROM payments JOIN leases ON payments.lease_id = leases.id JOIN tenants ON leases.tenant_id = tenants.id JOIN apartments ON leases.apartment_id = apartments.id WHERE payments.period = ?');
        $paymentsStmt->execute([$period]);
        $payments = $paymentsStmt->fetchAll();

        $arrearsStmt = $pdo->prepare('SELECT tenants.first_name, tenants.last_name, leases.rent FROM leases JOIN tenants ON leases.tenant_id = tenants.id WHERE leases.status = "active"');
        $arrearsStmt->execute();
        $arrears = $arrearsStmt->fetchAll();

        $revenueStmt = $pdo->prepare('SELECT buildings.name, SUM(payments.total_amount) AS total FROM payments JOIN leases ON payments.lease_id = leases.id JOIN apartments ON leases.apartment_id = apartments.id JOIN buildings ON apartments.building_id = buildings.id WHERE payments.period = ? GROUP BY buildings.name');
        $revenueStmt->execute([$period]);
        $revenues = $revenueStmt->fetchAll();

        $this->view('reports/index', [
            'period' => $period,
            'payments' => $payments,
            'arrears' => $arrears,
            'revenues' => $revenues,
        ]);
    }

    public function exportCsv(): void
    {
        $period = $_GET['period'] ?? date('Y-m');
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT payments.period, payments.total_amount, tenants.first_name, tenants.last_name, apartments.number AS apartment_number FROM payments JOIN leases ON payments.lease_id = leases.id JOIN tenants ON leases.tenant_id = tenants.id JOIN apartments ON leases.apartment_id = apartments.id WHERE payments.period = ?');
        $stmt->execute([$period]);
        $rows = $stmt->fetchAll();

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="report-' . $period . '.csv"');
        $output = fopen('php://output', 'w');
        fputcsv($output, ['Période', 'Montant total', 'Locataire', 'Appartement']);
        foreach ($rows as $row) {
            fputcsv($output, [
                $row['period'],
                $row['total_amount'],
                $row['first_name'] . ' ' . $row['last_name'],
                $row['apartment_number'],
            ]);
        }
        fclose($output);
    }
}
