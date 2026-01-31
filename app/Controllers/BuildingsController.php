<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Flash;
use App\Core\Validator;
use App\Models\AuditLog;
use App\Models\Building;

class BuildingsController extends Controller
{
    public function index(): void
    {
        $search = trim($_GET['q'] ?? '');
        $buildings = Building::all($search);
        $this->view('buildings/index', ['buildings' => $buildings, 'search' => $search]);
    }

    public function create(): void
    {
        $this->view('buildings/form', ['building' => null]);
    }

    public function store(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/buildings');
        }

        $validator = new Validator();
        $validator->required('name', $_POST['name'] ?? null, 'Nom');
        $validator->required('address', $_POST['address'] ?? null, 'Adresse');

        if (!$validator->passes()) {
            Flash::set('error', implode(' ', $validator->errors()));
            $this->redirect('/buildings/create');
        }

        $id = Building::create([
            'name' => trim($_POST['name']),
            'address' => trim($_POST['address']),
            'notes' => trim($_POST['notes'] ?? ''),
        ]);
        AuditLog::create(Auth::user()['id'], 'create', 'building', $id, $_POST);
        Flash::set('success', 'Immeuble créé.');
        $this->redirect('/buildings');
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $building = Building::find($id);
        if (!$building) {
            Flash::set('error', 'Immeuble introuvable.');
            $this->redirect('/buildings');
        }
        $this->view('buildings/form', ['building' => $building]);
    }

    public function update(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/buildings');
        }
        $id = (int) ($_POST['id'] ?? 0);
        Building::update($id, [
            'name' => trim($_POST['name']),
            'address' => trim($_POST['address']),
            'notes' => trim($_POST['notes'] ?? ''),
        ]);
        AuditLog::create(Auth::user()['id'], 'update', 'building', $id, $_POST);
        Flash::set('success', 'Immeuble mis à jour.');
        $this->redirect('/buildings');
    }

    public function delete(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/buildings');
        }
        $id = (int) ($_POST['id'] ?? 0);
        Building::delete($id);
        AuditLog::create(Auth::user()['id'], 'delete', 'building', $id, []);
        Flash::set('success', 'Immeuble supprimé.');
        $this->redirect('/buildings');
    }
}
