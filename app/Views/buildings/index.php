<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Immeubles</h1>
    <a class="btn btn-primary" href="/buildings/create">Ajouter</a>
</div>
<form class="row g-2 mb-3" method="get" action="/buildings">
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
            <th>Adresse</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($buildings as $building): ?>
            <tr>
                <td><?= e($building['name']) ?></td>
                <td><?= e($building['address']) ?></td>
                <td>
                    <a class="btn btn-sm btn-outline-primary" href="/buildings/edit?id=<?= e((string) $building['id']) ?>">Modifier</a>
                    <form method="post" action="/buildings/delete" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?= e(App\Core\Csrf::token()) ?>">
                        <input type="hidden" name="id" value="<?= e((string) $building['id']) ?>">
                        <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
