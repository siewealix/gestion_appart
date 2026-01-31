<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Csrf;
use App\Core\Flash;
use App\Core\Validator;
use App\Models\AuditLog;
use App\Models\User;

class UsersController extends Controller
{
    public function index(): void
    {
        $users = User::all();
        $this->view('settings/users', ['users' => $users]);
    }

    public function create(): void
    {
        $this->view('settings/user_form', ['user' => null]);
    }

    public function store(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/users');
        }
        $validator = new Validator();
        $validator->required('name', $_POST['name'] ?? null, 'Nom');
        $validator->required('email', $_POST['email'] ?? null, 'Email');
        $validator->required('password', $_POST['password'] ?? null, 'Mot de passe');

        if (!$validator->passes()) {
            Flash::set('error', implode(' ', $validator->errors()));
            $this->redirect('/users/create');
        }

        $id = User::create([
            'name' => trim($_POST['name']),
            'email' => trim($_POST['email']),
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'role' => $_POST['role'] ?? 'manager',
        ]);
        AuditLog::create(Auth::user()['id'], 'create', 'user', $id, $_POST);
        Flash::set('success', 'Utilisateur créé.');
        $this->redirect('/users');
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $user = User::find($id);
        if (!$user) {
            Flash::set('error', 'Utilisateur introuvable.');
            $this->redirect('/users');
        }
        $this->view('settings/user_form', ['user' => $user]);
    }

    public function update(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/users');
        }
        $id = (int) ($_POST['id'] ?? 0);
        User::update($id, [
            'name' => trim($_POST['name']),
            'email' => trim($_POST['email']),
            'role' => $_POST['role'] ?? 'manager',
        ]);
        if (!empty($_POST['password'])) {
            User::updatePassword($id, password_hash($_POST['password'], PASSWORD_DEFAULT));
        }
        AuditLog::create(Auth::user()['id'], 'update', 'user', $id, $_POST);
        Flash::set('success', 'Utilisateur mis à jour.');
        $this->redirect('/users');
    }

    public function delete(): void
    {
        if (!Csrf::validate($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('/users');
        }
        $id = (int) ($_POST['id'] ?? 0);
        User::delete($id);
        AuditLog::create(Auth::user()['id'], 'delete', 'user', $id, []);
        Flash::set('success', 'Utilisateur supprimé.');
        $this->redirect('/users');
    }
}
