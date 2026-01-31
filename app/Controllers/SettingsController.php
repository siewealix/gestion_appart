<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Flash;
use App\Models\AuditLog;
use App\Models\Setting;

class SettingsController extends Controller
{
    public function index(): void
    {
        $settings = Setting::get();
        $this->view('settings/index', ['settings' => $settings]);
    }

    public function update(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/settings');
        }

        $data = [
            'name' => trim($_POST['name'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'logo' => trim($_POST['logo'] ?? ''),
        ];
        Setting::update($data);
        AuditLog::create(Auth::user()['id'], 'update', 'settings', 1, $data);
        Flash::set('success', 'Paramètres mis à jour.');
        $this->redirect('/settings');
    }
}
