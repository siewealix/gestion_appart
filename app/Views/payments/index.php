<?php require __DIR__ . '/../layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3">Paiements</h1>
    <a class="btn btn-primary" href="/payments/create">Ajouter</a>
</div>
<form class="row g-2 mb-3" method="get" action="/payments">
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
            <th>Période</th>
            <th>Locataire</th>
            <th>Appartement</th>
            <th>Total</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($payments as $payment): ?>
            <tr>
                <td><?= e($payment['period']) ?></td>
                <td><?= e($payment['first_name'] . ' ' . $payment['last_name']) ?></td>
                <td><?= e($payment['apartment_number']) ?></td>
                <td><?= e((string) $payment['total_amount']) ?> €</td>
                <td><?= e($payment['payment_date']) ?></td>
                <td>
                    <a class="btn btn-sm btn-outline-secondary" href="/payments/receipt?id=<?= e((string) $payment['id']) ?>">Quittance</a>
                    <a class="btn btn-sm btn-outline-primary" href="/payments/edit?id=<?= e((string) $payment['id']) ?>">Modifier</a>
                    <form method="post" action="/payments/delete" class="d-inline">
                        <input type="hidden" name="csrf_token" value="<?= e(App\Core\Csrf::token()) ?>">
                        <input type="hidden" name="id" value="<?= e((string) $payment['id']) ?>">
                        <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
