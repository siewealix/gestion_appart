<?php

declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

$host = $_ENV['DB_HOST'] ?? '127.0.0.1';
$db = $_ENV['DB_NAME'] ?? 'gestion_appart';
$user = $_ENV['DB_USER'] ?? 'root';
$pass = $_ENV['DB_PASS'] ?? '';
$charset = $_ENV['DB_CHARSET'] ?? 'utf8mb4';

$pdo = new PDO("mysql:host={$host};dbname={$db};charset={$charset}", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);

$pdo->exec('DELETE FROM audit_logs');
$pdo->exec('DELETE FROM payments');
$pdo->exec('DELETE FROM leases');
$pdo->exec('DELETE FROM maintenance_tickets');
$pdo->exec('DELETE FROM tenants');
$pdo->exec('DELETE FROM apartments');
$pdo->exec('DELETE FROM buildings');
$pdo->exec('DELETE FROM charges');
$pdo->exec('DELETE FROM users');

$users = [
    ['Admin', 'admin@appart.local', password_hash('admin123', PASSWORD_DEFAULT), 'admin'],
    ['Gestionnaire', 'manager@appart.local', password_hash('manager123', PASSWORD_DEFAULT), 'manager'],
    ['Caissier', 'cashier@appart.local', password_hash('cashier123', PASSWORD_DEFAULT), 'cashier'],
];
$stmt = $pdo->prepare('INSERT INTO users (name, email, password, role, created_at) VALUES (?, ?, ?, ?, NOW())');
foreach ($users as $userRow) {
    $stmt->execute($userRow);
}

$pdo->exec("INSERT INTO buildings (name, address, notes, created_at) VALUES
    ('Résidence Atlas', '10 Rue du Soleil, Casablanca', 'Immeuble principal', NOW()),
    ('Résidence Jardin', '25 Avenue des Fleurs, Rabat', 'Immeuble secondaire', NOW())");

$pdo->exec("INSERT INTO apartments (building_id, number, floor, type, surface, base_rent, status, created_at) VALUES
    (1, 'A1', 'RDC', 'T2', 45, 400, 'occupied', NOW()),
    (1, 'A2', '1', 'T3', 65, 550, 'occupied', NOW()),
    (1, 'A3', '2', 'Studio', 30, 300, 'available', NOW()),
    (1, 'A4', '2', 'T4', 80, 700, 'maintenance', NOW()),
    (1, 'A5', '3', 'T2', 50, 420, 'available', NOW()),
    (2, 'B1', 'RDC', 'T2', 48, 380, 'occupied', NOW()),
    (2, 'B2', '1', 'T3', 60, 520, 'occupied', NOW()),
    (2, 'B3', '1', 'Studio', 28, 280, 'available', NOW()),
    (2, 'B4', '2', 'T4', 85, 720, 'available', NOW()),
    (2, 'B5', '3', 'T2', 52, 430, 'available', NOW())");

$pdo->exec("INSERT INTO tenants (first_name, last_name, email, phone, id_number, created_at) VALUES
    ('Leila', 'Benali', 'leila@example.com', '0611111111', 'ID1001', NOW()),
    ('Youssef', 'Karim', 'youssef@example.com', '0622222222', 'ID1002', NOW()),
    ('Sara', 'Ouahbi', 'sara@example.com', '0633333333', 'ID1003', NOW()),
    ('Amine', 'El Idrissi', 'amine@example.com', '0644444444', 'ID1004', NOW()),
    ('Nadia', 'Fassi', 'nadia@example.com', '0655555555', 'ID1005', NOW())");

$pdo->exec("INSERT INTO leases (apartment_id, tenant_id, start_date, end_date, rent, deposit, status, created_at) VALUES
    (1, 1, '2023-01-01', NULL, 400, 800, 'active', NOW()),
    (2, 2, '2022-06-01', NULL, 550, 1100, 'active', NOW()),
    (6, 3, '2023-03-01', NULL, 380, 760, 'active', NOW()),
    (7, 4, '2022-01-01', '2023-12-31', 520, 1040, 'terminated', NOW()),
    (7, 5, '2024-01-01', NULL, 520, 1040, 'active', NOW())");

$pdo->exec("INSERT INTO payments (lease_id, period, rent_amount, charge_amount, total_amount, payment_date, payment_method, reference, created_at) VALUES
    (1, '2024-05', 400, 50, 450, '2024-05-05', 'virement', 'REF001', NOW()),
    (1, '2024-06', 400, 50, 450, '2024-06-05', 'virement', 'REF002', NOW()),
    (2, '2024-06', 550, 60, 610, '2024-06-06', 'espèces', 'REF003', NOW()),
    (3, '2024-05', 380, 40, 420, '2024-05-07', 'virement', 'REF004', NOW())");

$pdo->exec("INSERT INTO charges (name, amount, is_fixed, created_at) VALUES
    ('Syndic', 30, 1, NOW()),
    ('Eau', 20, 0, NOW()),
    ('Entretien', 15, 1, NOW())");

$pdo->exec("INSERT INTO maintenance_tickets (apartment_id, description, priority, status, opened_at, cost, created_at) VALUES
    (4, 'Réparer fuite plafond', 'high', 'open', '2024-06-01', 120, NOW()),
    (1, 'Remplacer ampoule couloir', 'low', 'closed', '2024-05-10', 10, NOW()),
    (2, 'Peinture porte entrée', 'medium', 'in_progress', '2024-06-03', 50, NOW()),
    (6, 'Entretien climatisation', 'medium', 'open', '2024-06-05', 80, NOW())");

echo "Seed terminé.\n";
