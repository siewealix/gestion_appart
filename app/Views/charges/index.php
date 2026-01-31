<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Charges</h1>
    <a class="btn btn-primary" href="/charges/create">Ajouter</a>
</div>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Montant</th>
            <th>Fixe</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($charges as $charge): ?>
            <tr>
                <td><?= e($charge['name']) ?></td>
                <td><?= e((string) $charge['amount']) ?> €</td>
                <td><?= $charge['is_fixed'] ? 'Oui' : 'Non' ?></td>
                <td>
                    <a class="btn btn-sm btn-outline-primary" href="/charges/edit?id=<?= e((string) $charge['id']) ?>">Modifier</a>
                    <form method="post" action="/charges/delete" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?= e(App\Core\Csrf::token()) ?>">
                        <input type="hidden" name="id" value="<?= e((string) $charge['id']) ?>">
                        <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
