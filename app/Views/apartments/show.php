<?php require __DIR__ . '/../layouts/header.php'; ?>
<h1 class="h3 mb-3">Appartement <?= e($apartment['number']) ?></h1>
<div class="card mb-3">
    <div class="card-body">
        <p><strong>Immeuble:</strong> <?= e($apartment['building_name']) ?></p>
        <p><strong>Surface:</strong> <?= e((string) $apartment['surface']) ?> m²</p>
        <p><strong>Loyer base:</strong> <?= e((string) $apartment['base_rent']) ?> €</p>
        <p><strong>Statut:</strong> <?= e($apartment['status']) ?></p>
    </div>
</div>
<h2 class="h5">Bail actif</h2>
<?php if ($activeLease): ?>
    <div class="card mb-3">
        <div class="card-body">
            <p><?= e($activeLease['first_name'] . ' ' . $activeLease['last_name']) ?></p>
            <p>Début: <?= e($activeLease['start_date']) ?></p>
        </div>
    </div>
<?php else: ?>
    <p>Aucun bail actif.</p>
<?php endif; ?>
<h2 class="h5">Historique</h2>
<table class="table table-sm">
    <thead>
        <tr>
            <th>Locataire</th>
            <th>Début</th>
            <th>Fin</th>
            <th>Statut</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($history as $lease): ?>
            <tr>
                <td><?= e($lease['first_name'] . ' ' . $lease['last_name']) ?></td>
                <td><?= e($lease['start_date']) ?></td>
                <td><?= e($lease['end_date'] ?? '-') ?></td>
                <td><?= e($lease['status']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<a class="btn btn-outline-secondary" href="/apartments">Retour</a>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
