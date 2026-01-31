<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Flash;
use App\Core\Validator;
use App\Models\AuditLog;
use App\Models\Charge;

class ChargesController extends Controller
{
    public function index(): void
    {
        $charges = Charge::all();
        $this->view('charges/index', ['charges' => $charges]);
    }

    public function create(): void
    {
        $this->view('charges/form', ['charge' => null]);
    }

    public function store(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/charges');
        }
        $validator = new Validator();
        $validator->required('name', $_POST['name'] ?? null, 'Nom');
        $validator->numeric('amount', $_POST['amount'] ?? null, 'Montant');

        if (!$validator->passes()) {
            Flash::set('error', implode(' ', $validator->errors()));
            $this->redirect('/charges/create');
        }

        $id = Charge::create([
            'name' => trim($_POST['name']),
            'amount' => (float) ($_POST['amount'] ?? 0),
            'is_fixed' => isset($_POST['is_fixed']) ? 1 : 0,
        ]);
        AuditLog::create(Auth::user()['id'], 'create', 'charge', $id, $_POST);
        Flash::set('success', 'Charge créée.');
        $this->redirect('/charges');
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $charge = Charge::find($id);
        if (!$charge) {
            Flash::set('error', 'Charge introuvable.');
            $this->redirect('/charges');
        }
        $this->view('charges/form', ['charge' => $charge]);
    }

    public function update(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/charges');
        }
        $id = (int) ($_POST['id'] ?? 0);
        Charge::update($id, [
            'name' => trim($_POST['name']),
            'amount' => (float) ($_POST['amount'] ?? 0),
            'is_fixed' => isset($_POST['is_fixed']) ? 1 : 0,
        ]);
        AuditLog::create(Auth::user()['id'], 'update', 'charge', $id, $_POST);
        Flash::set('success', 'Charge mise à jour.');
        $this->redirect('/charges');
    }

    public function delete(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/charges');
        }
        $id = (int) ($_POST['id'] ?? 0);
        Charge::delete($id);
        AuditLog::create(Auth::user()['id'], 'delete', 'charge', $id, []);
        Flash::set('success', 'Charge supprimée.');
        $this->redirect('/charges');
    }
}
