<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class DashboardController extends Controller
{
    public function index(): void
    {
        $pdo = Database::connection();
        $currentMonth = date('Y-m');

        $revenueStmt = $pdo->prepare('SELECT SUM(total_amount) AS total FROM payments WHERE period = ?');
        $revenueStmt->execute([$currentMonth]);
        $revenue = $revenueStmt->fetch()['total'] ?? 0;

        $arrearsStmt = $pdo->query('SELECT SUM(leases.rent) AS total FROM leases WHERE status = "active"');
        $expected = $arrearsStmt->fetch()['total'] ?? 0;
        $paidStmt = $pdo->prepare('SELECT SUM(total_amount) AS total FROM payments WHERE period = ?');
        $paidStmt->execute([$currentMonth]);
        $paid = $paidStmt->fetch()['total'] ?? 0;
        $arrears = max(0, $expected - $paid);

        $occupancyStmt = $pdo->query('SELECT COUNT(*) AS total FROM apartments');
        $totalApartments = (int) ($occupancyStmt->fetch()['total'] ?? 0);
        $occupiedStmt = $pdo->query('SELECT COUNT(*) AS total FROM apartments WHERE status = "occupied"');
        $occupied = (int) ($occupiedStmt->fetch()['total'] ?? 0);
        $occupancyRate = $totalApartments > 0 ? round(($occupied / $totalApartments) * 100, 2) : 0;

        $ticketsStmt = $pdo->query('SELECT COUNT(*) AS total FROM maintenance_tickets WHERE status IN ("open", "in_progress")');
        $openTickets = (int) ($ticketsStmt->fetch()['total'] ?? 0);

        $this->view('dashboard/index', [
            'revenue' => $revenue,
            'arrears' => $arrears,
            'occupancyRate' => $occupancyRate,
            'openTickets' => $openTickets,
        ]);
    }
}
