<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Flash;
use App\Core\Validator;
use App\Models\AuditLog;
use App\Models\Tenant;

class TenantsController extends Controller
{
    public function index(): void
    {
        $search = trim($_GET['q'] ?? '');
        $tenants = Tenant::all($search);
        $this->view('tenants/index', ['tenants' => $tenants, 'search' => $search]);
    }

    public function create(): void
    {
        $this->view('tenants/form', ['tenant' => null]);
    }

    public function store(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/tenants');
        }
        $validator = new Validator();
        $validator->required('first_name', $_POST['first_name'] ?? null, 'Prénom');
        $validator->required('last_name', $_POST['last_name'] ?? null, 'Nom');

        if (!$validator->passes()) {
            Flash::set('error', implode(' ', $validator->errors()));
            $this->redirect('/tenants/create');
        }

        $id = Tenant::create([
            'first_name' => trim($_POST['first_name']),
            'last_name' => trim($_POST['last_name']),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'id_number' => trim($_POST['id_number'] ?? ''),
        ]);
        AuditLog::create(Auth::user()['id'], 'create', 'tenant', $id, $_POST);
        Flash::set('success', 'Locataire ajouté.');
        $this->redirect('/tenants');
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $tenant = Tenant::find($id);
        if (!$tenant) {
            Flash::set('error', 'Locataire introuvable.');
            $this->redirect('/tenants');
        }
        $this->view('tenants/form', ['tenant' => $tenant]);
    }

    public function update(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/tenants');
        }
        $id = (int) ($_POST['id'] ?? 0);
        Tenant::update($id, [
            'first_name' => trim($_POST['first_name']),
            'last_name' => trim($_POST['last_name']),
            'email' => trim($_POST['email'] ?? ''),
            'phone' => trim($_POST['phone'] ?? ''),
            'id_number' => trim($_POST['id_number'] ?? ''),
        ]);
        AuditLog::create(Auth::user()['id'], 'update', 'tenant', $id, $_POST);
        Flash::set('success', 'Locataire mis à jour.');
        $this->redirect('/tenants');
    }

    public function delete(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/tenants');
        }
        $id = (int) ($_POST['id'] ?? 0);
        Tenant::delete($id);
        AuditLog::create(Auth::user()['id'], 'delete', 'tenant', $id, []);
        Flash::set('success', 'Locataire supprimé.');
        $this->redirect('/tenants');
    }
}
