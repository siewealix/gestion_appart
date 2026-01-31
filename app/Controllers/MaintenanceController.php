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
use App\Models\MaintenanceTicket;

class MaintenanceController extends Controller
{
    public function index(): void
    {
        $status = trim($_GET['status'] ?? '');
        $tickets = MaintenanceTicket::all($status);
        $this->view('maintenance/index', ['tickets' => $tickets, 'status' => $status]);
    }

    public function create(): void
    {
        $apartments = Apartment::all();
        $this->view('maintenance/form', ['ticket' => null, 'apartments' => $apartments]);
    }

    public function store(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/maintenance');
        }
        $validator = new Validator();
        $validator->required('apartment_id', $_POST['apartment_id'] ?? null, 'Appartement');
        $validator->required('description', $_POST['description'] ?? null, 'Description');

        if (!$validator->passes()) {
            Flash::set('error', implode(' ', $validator->errors()));
            $this->redirect('/maintenance/create');
        }

        $id = MaintenanceTicket::create([
            'apartment_id' => (int) $_POST['apartment_id'],
            'description' => trim($_POST['description']),
            'priority' => $_POST['priority'] ?? 'medium',
            'status' => $_POST['status'] ?? 'open',
            'opened_at' => $_POST['opened_at'] ?? date('Y-m-d'),
            'cost' => (float) ($_POST['cost'] ?? 0),
        ]);
        AuditLog::create(Auth::user()['id'], 'create', 'maintenance', $id, $_POST);
        Flash::set('success', 'Ticket créé.');
        $this->redirect('/maintenance');
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $ticket = MaintenanceTicket::find($id);
        if (!$ticket) {
            Flash::set('error', 'Ticket introuvable.');
            $this->redirect('/maintenance');
        }
        $apartments = Apartment::all();
        $this->view('maintenance/form', ['ticket' => $ticket, 'apartments' => $apartments]);
    }

    public function update(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/maintenance');
        }
        $id = (int) ($_POST['id'] ?? 0);
        MaintenanceTicket::update($id, [
            'apartment_id' => (int) $_POST['apartment_id'],
            'description' => trim($_POST['description']),
            'priority' => $_POST['priority'] ?? 'medium',
            'status' => $_POST['status'] ?? 'open',
            'opened_at' => $_POST['opened_at'] ?? date('Y-m-d'),
            'closed_at' => $_POST['closed_at'] ?? null,
            'cost' => (float) ($_POST['cost'] ?? 0),
        ]);
        AuditLog::create(Auth::user()['id'], 'update', 'maintenance', $id, $_POST);
        Flash::set('success', 'Ticket mis à jour.');
        $this->redirect('/maintenance');
    }

    public function delete(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/maintenance');
        }
        $id = (int) ($_POST['id'] ?? 0);
        MaintenanceTicket::delete($id);
        AuditLog::create(Auth::user()['id'], 'delete', 'maintenance', $id, []);
        Flash::set('success', 'Ticket supprimé.');
        $this->redirect('/maintenance');
    }
}
