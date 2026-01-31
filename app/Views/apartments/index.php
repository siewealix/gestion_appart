<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Appartements</h1>
    <a class="btn btn-primary" href="/apartments/create">Ajouter</a>
</div>
<form class="row g-2 mb-3" method="get" action="/apartments">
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
            <th>Immeuble</th>
            <th>Numéro</th>
            <th>Type</th>
            <th>Surface</th>
            <th>Loyer</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($apartments as $apartment): ?>
            <tr>
                <td><?= e($apartment['building_name']) ?></td>
                <td><?= e($apartment['number']) ?></td>
                <td><?= e($apartment['type']) ?></td>
                <td><?= e((string) $apartment['surface']) ?> m²</td>
                <td><?= e((string) $apartment['base_rent']) ?> €</td>
                <td><?= e($apartment['status']) ?></td>
                <td>
                    <a class="btn btn-sm btn-outline-secondary" href="/apartments/show?id=<?= e((string) $apartment['id']) ?>">Détails</a>
                    <a class="btn btn-sm btn-outline-primary" href="/apartments/edit?id=<?= e((string) $apartment['id']) ?>">Modifier</a>
                    <form method="post" action="/apartments/delete" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?= e(App\Core\Csrf::token()) ?>">
                        <input type="hidden" name="id" value="<?= e((string) $apartment['id']) ?>">
                        <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
