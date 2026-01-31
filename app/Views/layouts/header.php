<?php
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Flash;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion Appartement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="/dashboard">Gestion Appartement</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="/buildings">Immeubles</a></li>
                <li class="nav-item"><a class="nav-link" href="/apartments">Appartements</a></li>
                <li class="nav-item"><a class="nav-link" href="/tenants">Locataires</a></li>
                <li class="nav-item"><a class="nav-link" href="/leases">Baux</a></li>
                <li class="nav-item"><a class="nav-link" href="/payments">Paiements</a></li>
                <li class="nav-item"><a class="nav-link" href="/charges">Charges</a></li>
                <li class="nav-item"><a class="nav-link" href="/maintenance">Maintenance</a></li>
                <li class="nav-item"><a class="nav-link" href="/reports">Rapports</a></li>
                <li class="nav-item"><a class="nav-link" href="/settings">Paramètres</a></li>
            </ul>
            <span class="navbar-text me-3"><?= e(Auth::user()['name'] ?? '') ?></span>
            <a class="btn btn-light" href="/logout">Logout</a>
        </div>
    </div>
</nav>
<div class="container py-4">
    <?php if ($success = Flash::get('success')): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>
    <?php if ($error = Flash::get('error')): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>
