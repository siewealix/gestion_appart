<?php

declare(strict_types=1);

use App\Controllers\ApartmentsController;
use App\Controllers\AuthController;
use App\Controllers\BuildingsController;
use App\Controllers\ChargesController;
use App\Controllers\DashboardController;
use App\Controllers\LeasesController;
use App\Controllers\MaintenanceController;
use App\Controllers\PaymentsController;
use App\Controllers\ReportsController;
use App\Controllers\SettingsController;
use App\Controllers\TenantsController;
use App\Controllers\UsersController;
use App\Core\Router;
use App\Middleware\AdminMiddleware;
use App\Middleware\AuthMiddleware;

require dirname(__DIR__) . '/vendor/autoload.php';
require dirname(__DIR__) . '/app/Core/helpers.php';

$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->safeLoad();

session_set_cookie_params([
    'httponly' => true,
    'secure' => ($_ENV['APP_ENV'] ?? 'local') === 'production',
    'samesite' => 'Lax',
]);

session_start();

$router = new Router();

$router->get('/', [AuthController::class, 'showLogin']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/logout', [AuthController::class, 'logout'], [AuthMiddleware::class]);

$router->get('/dashboard', [DashboardController::class, 'index'], [AuthMiddleware::class]);

$router->get('/buildings', [BuildingsController::class, 'index'], [AuthMiddleware::class]);
$router->get('/buildings/create', [BuildingsController::class, 'create'], [AuthMiddleware::class]);
$router->post('/buildings/store', [BuildingsController::class, 'store'], [AuthMiddleware::class]);
$router->get('/buildings/edit', [BuildingsController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/buildings/update', [BuildingsController::class, 'update'], [AuthMiddleware::class]);
$router->post('/buildings/delete', [BuildingsController::class, 'delete'], [AuthMiddleware::class]);

$router->get('/apartments', [ApartmentsController::class, 'index'], [AuthMiddleware::class]);
$router->get('/apartments/show', [ApartmentsController::class, 'show'], [AuthMiddleware::class]);
$router->get('/apartments/create', [ApartmentsController::class, 'create'], [AuthMiddleware::class]);
$router->post('/apartments/store', [ApartmentsController::class, 'store'], [AuthMiddleware::class]);
$router->get('/apartments/edit', [ApartmentsController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/apartments/update', [ApartmentsController::class, 'update'], [AuthMiddleware::class]);
$router->post('/apartments/delete', [ApartmentsController::class, 'delete'], [AuthMiddleware::class]);

$router->get('/tenants', [TenantsController::class, 'index'], [AuthMiddleware::class]);
$router->get('/tenants/create', [TenantsController::class, 'create'], [AuthMiddleware::class]);
$router->post('/tenants/store', [TenantsController::class, 'store'], [AuthMiddleware::class]);
$router->get('/tenants/edit', [TenantsController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/tenants/update', [TenantsController::class, 'update'], [AuthMiddleware::class]);
$router->post('/tenants/delete', [TenantsController::class, 'delete'], [AuthMiddleware::class]);

$router->get('/leases', [LeasesController::class, 'index'], [AuthMiddleware::class]);
$router->get('/leases/create', [LeasesController::class, 'create'], [AuthMiddleware::class]);
$router->post('/leases/store', [LeasesController::class, 'store'], [AuthMiddleware::class]);
$router->get('/leases/edit', [LeasesController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/leases/update', [LeasesController::class, 'update'], [AuthMiddleware::class]);
$router->post('/leases/delete', [LeasesController::class, 'delete'], [AuthMiddleware::class]);

$router->get('/payments', [PaymentsController::class, 'index'], [AuthMiddleware::class]);
$router->get('/payments/create', [PaymentsController::class, 'create'], [AuthMiddleware::class]);
$router->post('/payments/store', [PaymentsController::class, 'store'], [AuthMiddleware::class]);
$router->get('/payments/edit', [PaymentsController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/payments/update', [PaymentsController::class, 'update'], [AuthMiddleware::class]);
$router->post('/payments/delete', [PaymentsController::class, 'delete'], [AuthMiddleware::class]);
$router->get('/payments/receipt', [PaymentsController::class, 'receipt'], [AuthMiddleware::class]);

$router->get('/charges', [ChargesController::class, 'index'], [AuthMiddleware::class]);
$router->get('/charges/create', [ChargesController::class, 'create'], [AuthMiddleware::class]);
$router->post('/charges/store', [ChargesController::class, 'store'], [AuthMiddleware::class]);
$router->get('/charges/edit', [ChargesController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/charges/update', [ChargesController::class, 'update'], [AuthMiddleware::class]);
$router->post('/charges/delete', [ChargesController::class, 'delete'], [AuthMiddleware::class]);

$router->get('/maintenance', [MaintenanceController::class, 'index'], [AuthMiddleware::class]);
$router->get('/maintenance/create', [MaintenanceController::class, 'create'], [AuthMiddleware::class]);
$router->post('/maintenance/store', [MaintenanceController::class, 'store'], [AuthMiddleware::class]);
$router->get('/maintenance/edit', [MaintenanceController::class, 'edit'], [AuthMiddleware::class]);
$router->post('/maintenance/update', [MaintenanceController::class, 'update'], [AuthMiddleware::class]);
$router->post('/maintenance/delete', [MaintenanceController::class, 'delete'], [AuthMiddleware::class]);

$router->get('/reports', [ReportsController::class, 'index'], [AuthMiddleware::class]);
$router->get('/reports/export', [ReportsController::class, 'exportCsv'], [AuthMiddleware::class]);

$router->get('/settings', [SettingsController::class, 'index'], [AuthMiddleware::class]);
$router->post('/settings/update', [SettingsController::class, 'update'], [AuthMiddleware::class]);

$router->get('/users', [UsersController::class, 'index'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->get('/users/create', [UsersController::class, 'create'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->post('/users/store', [UsersController::class, 'store'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->get('/users/edit', [UsersController::class, 'edit'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->post('/users/update', [UsersController::class, 'update'], [AuthMiddleware::class, AdminMiddleware::class]);
$router->post('/users/delete', [UsersController::class, 'delete'], [AuthMiddleware::class, AdminMiddleware::class]);

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
