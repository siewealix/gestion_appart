<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Locataires</h1>
    <a class="btn btn-primary" href="/tenants/create">Ajouter</a>
</div>
<form class="row g-2 mb-3" method="get" action="/tenants">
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
            <th>Nom</th>
            <th>Email</th>
            <th>Téléphone</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($tenants as $tenant): ?>
            <tr>
                <td><?= e($tenant['first_name'] . ' ' . $tenant['last_name']) ?></td>
                <td><?= e($tenant['email']) ?></td>
                <td><?= e($tenant['phone']) ?></td>
                <td>
                    <a class="btn btn-sm btn-outline-primary" href="/tenants/edit?id=<?= e((string) $tenant['id']) ?>">Modifier</a>
                    <form method="post" action="/tenants/delete" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?= e(App\Core\Csrf::token()) ?>">
                        <input type="hidden" name="id" value="<?= e((string) $tenant['id']) ?>">
                        <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
