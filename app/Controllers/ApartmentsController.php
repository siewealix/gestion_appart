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
use App\Models\Building;

class ApartmentsController extends Controller
{
    public function index(): void
    {
        $search = trim($_GET['q'] ?? '');
        $apartments = Apartment::all($search);
        $this->view('apartments/index', ['apartments' => $apartments, 'search' => $search]);
    }

    public function show(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $apartment = Apartment::find($id);
        if (!$apartment) {
            Flash::set('error', 'Appartement introuvable.');
            $this->redirect('/apartments');
        }
        $activeLease = Apartment::activeLease($id);
        $history = Apartment::history($id);
        $this->view('apartments/show', [
            'apartment' => $apartment,
            'activeLease' => $activeLease,
            'history' => $history,
        ]);
    }

    public function create(): void
    {
        $buildings = Building::all();
        $this->view('apartments/form', ['apartment' => null, 'buildings' => $buildings]);
    }

    public function store(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/apartments');
        }
        $validator = new Validator();
        $validator->required('building_id', $_POST['building_id'] ?? null, 'Immeuble');
        $validator->required('number', $_POST['number'] ?? null, 'Numéro');
        $validator->numeric('base_rent', $_POST['base_rent'] ?? null, 'Loyer');

        if (!$validator->passes()) {
            Flash::set('error', implode(' ', $validator->errors()));
            $this->redirect('/apartments/create');
        }

        $id = Apartment::create([
            'building_id' => (int) $_POST['building_id'],
            'number' => trim($_POST['number']),
            'floor' => trim($_POST['floor'] ?? ''),
            'type' => trim($_POST['type'] ?? ''),
            'surface' => (float) ($_POST['surface'] ?? 0),
            'base_rent' => (float) ($_POST['base_rent'] ?? 0),
            'status' => $_POST['status'] ?? 'available',
        ]);
        AuditLog::create(Auth::user()['id'], 'create', 'apartment', $id, $_POST);
        Flash::set('success', 'Appartement créé.');
        $this->redirect('/apartments');
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $apartment = Apartment::find($id);
        if (!$apartment) {
            Flash::set('error', 'Appartement introuvable.');
            $this->redirect('/apartments');
        }
        $buildings = Building::all();
        $this->view('apartments/form', ['apartment' => $apartment, 'buildings' => $buildings]);
    }

    public function update(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/apartments');
        }
        $id = (int) ($_POST['id'] ?? 0);
        Apartment::update($id, [
            'building_id' => (int) $_POST['building_id'],
            'number' => trim($_POST['number']),
            'floor' => trim($_POST['floor'] ?? ''),
            'type' => trim($_POST['type'] ?? ''),
            'surface' => (float) ($_POST['surface'] ?? 0),
            'base_rent' => (float) ($_POST['base_rent'] ?? 0),
            'status' => $_POST['status'] ?? 'available',
        ]);
        AuditLog::create(Auth::user()['id'], 'update', 'apartment', $id, $_POST);
        Flash::set('success', 'Appartement mis à jour.');
        $this->redirect('/apartments');
    }

    public function delete(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/apartments');
        }
        $id = (int) ($_POST['id'] ?? 0);
        Apartment::delete($id);
        AuditLog::create(Auth::user()['id'], 'delete', 'apartment', $id, []);
        Flash::set('success', 'Appartement supprimé.');
        $this->redirect('/apartments');
    }
}
