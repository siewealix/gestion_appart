<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Flash;
use App\Core\Validator;
use App\Models\Apartment;
use App\Models\AuditLog;
use App\Models\Lease;
use App\Models\Tenant;

class LeasesController extends Controller
{
    public function index(): void
    {
        $search = trim($_GET['q'] ?? '');
        $leases = Lease::all($search);
        $this->view('leases/index', ['leases' => $leases, 'search' => $search]);
    }

    public function create(): void
    {
        $apartments = Apartment::all();
        $tenants = Tenant::all();
        $this->view('leases/form', ['lease' => null, 'apartments' => $apartments, 'tenants' => $tenants]);
    }

    public function store(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/leases');
        }

        $validator = new Validator();
        $validator->required('apartment_id', $_POST['apartment_id'] ?? null, 'Appartement');
        $validator->required('tenant_id', $_POST['tenant_id'] ?? null, 'Locataire');
        $validator->date('start_date', $_POST['start_date'] ?? null, 'Date de début');

        if (!$validator->passes()) {
            Flash::set('error', implode(' ', $validator->errors()));
            $this->redirect('/leases/create');
        }

        $apartmentId = (int) $_POST['apartment_id'];
        Lease::closeOtherActive($apartmentId);

        $id = Lease::create([
            'apartment_id' => $apartmentId,
            'tenant_id' => (int) $_POST['tenant_id'],
            'start_date' => $_POST['start_date'],
            'end_date' => $_POST['end_date'] ?? null,
            'rent' => (float) ($_POST['rent'] ?? 0),
            'deposit' => (float) ($_POST['deposit'] ?? 0),
            'status' => $_POST['status'] ?? 'active',
        ]);
        $status = $_POST['status'] ?? 'active';
        Apartment::updateStatus($apartmentId, $status === 'active' ? 'occupied' : 'available');
        AuditLog::create(Auth::user()['id'], 'create', 'lease', $id, $_POST);
        Flash::set('success', 'Bail enregistré.');
        $this->redirect('/leases');
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $lease = Lease::find($id);
        if (!$lease) {
            Flash::set('error', 'Bail introuvable.');
            $this->redirect('/leases');
        }
        $apartments = Apartment::all();
        $tenants = Tenant::all();
        $this->view('leases/form', ['lease' => $lease, 'apartments' => $apartments, 'tenants' => $tenants]);
    }

    public function update(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/leases');
        }
        $id = (int) ($_POST['id'] ?? 0);
        Lease::update($id, [
            'apartment_id' => (int) $_POST['apartment_id'],
            'tenant_id' => (int) $_POST['tenant_id'],
            'start_date' => $_POST['start_date'],
            'end_date' => $_POST['end_date'] ?? null,
            'rent' => (float) ($_POST['rent'] ?? 0),
            'deposit' => (float) ($_POST['deposit'] ?? 0),
            'status' => $_POST['status'] ?? 'active',
        ]);
        $status = $_POST['status'] ?? 'active';
        Apartment::updateStatus((int) $_POST['apartment_id'], $status === 'active' ? 'occupied' : 'available');
        AuditLog::create(Auth::user()['id'], 'update', 'lease', $id, $_POST);
        Flash::set('success', 'Bail mis à jour.');
        $this->redirect('/leases');
    }

    public function delete(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/leases');
        }
        $id = (int) ($_POST['id'] ?? 0);
        Lease::delete($id);
        AuditLog::create(Auth::user()['id'], 'delete', 'lease', $id, []);
        Flash::set('success', 'Bail supprimé.');
        $this->redirect('/leases');
    }
}
