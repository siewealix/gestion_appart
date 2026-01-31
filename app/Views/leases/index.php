<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Baux</h1>
    <a class="btn btn-primary" href="/leases/create">Ajouter</a>
</div>
<form class="row g-2 mb-3" method="get" action="/leases">
    <div class="col-md-4">
        <input class="form-control" type="text" name="q" placeholder="Recherche" value="<?= e($search) ?>">
    </div>
    <div class="col-md-2">
        <button class="btn btn-outline-secondary" type="submit">Rechercher</button>
    </div>
</form>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Locataire</th>
            <th>Appartement</th>
            <th>Début</th>
            <th>Fin</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($leases as $lease): ?>
            <tr>
                <td><?= e($lease['first_name'] . ' ' . $lease['last_name']) ?></td>
                <td><?= e($lease['building_name'] . ' - ' . $lease['apartment_number']) ?></td>
                <td><?= e($lease['start_date']) ?></td>
                <td><?= e($lease['end_date'] ?? '-') ?></td>
                <td><?= e($lease['status']) ?></td>
                <td>
                    <a class="btn btn-sm btn-outline-primary" href="/leases/edit?id=<?= e((string) $lease['id']) ?>">Modifier</a>
                    <form method="post" action="/leases/delete" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?= e(App\Core\Csrf::token()) ?>">
                        <input type="hidden" name="id" value="<?= e((string) $lease['id']) ?>">
                        <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
