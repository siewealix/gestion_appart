<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Maintenance</h1>
    <a class="btn btn-primary" href="/maintenance/create">Ajouter</a>
</div>
<form class="row g-2 mb-3" method="get" action="/maintenance">
    <div class="col-md-4">
        <select class="form-select" name="status">
            <option value="">Tous les statuts</option>
            <?php foreach (['open' => 'Ouvert', 'in_progress' => 'En cours', 'closed' => 'Clos'] as $value => $label): ?>
                <option value="<?= e($value) ?>" <?= $status === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-outline-secondary" type="submit">Filtrer</button>
    </div>
</form>
<table class="table table-striped">
    <thead>
        <tr>
            <th>Appartement</th>
            <th>Priorité</th>
            <th>Statut</th>
            <th>Ouvert le</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($tickets as $ticket): ?>
            <tr>
                <td><?= e($ticket['apartment_number']) ?></td>
                <td><?= e($ticket['priority']) ?></td>
                <td><?= e($ticket['status']) ?></td>
                <td><?= e($ticket['opened_at']) ?></td>
                <td>
                    <a class="btn btn-sm btn-outline-primary" href="/maintenance/edit?id=<?= e((string) $ticket['id']) ?>">Modifier</a>
                    <form method="post" action="/maintenance/delete" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?= e(App\Core\Csrf::token()) ?>">
                        <input type="hidden" name="id" value="<?= e((string) $ticket['id']) ?>">
                        <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
