<?php require __DIR__ . '/../layouts/header.php'; ?>
<h1 class="h3 mb-3">Rapports</h1>
<form class="row g-2 mb-4" method="get" action="/reports">
    <div class="col-md-3">
        <input class="form-control" name="period" value="<?= e($period) ?>" placeholder="YYYY-MM">
    </div>
    <div class="col-md-2">
        <button class="btn btn-outline-secondary" type="submit">Afficher</button>
    </div>
    <div class="col-md-3">
        <a class="btn btn-outline-primary" href="/reports/export?period=<?= e($period) ?>">Exporter CSV</a>
    </div>
</form>
<h2 class="h5">Paiements</h2>
<table class="table table-sm table-striped">
    <thead>
        <tr>
            <th>Locataire</th>
            <th>Appartement</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($payments as $payment): ?>
            <tr>
                <td><?= e($payment['first_name'] . ' ' . $payment['last_name']) ?></td>
                <td><?= e($payment['apartment_number']) ?></td>
                <td><?= e((string) $payment['total_amount']) ?> €</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<h2 class="h5">Revenus par immeuble</h2>
<table class="table table-sm table-striped">
    <thead>
        <tr>
            <th>Immeuble</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($revenues as $row): ?>
            <tr>
                <td><?= e($row['name']) ?></td>
                <td><?= e((string) $row['total']) ?> €</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<h2 class="h5">Impayés (baux actifs)</h2>
<table class="table table-sm table-striped">
    <thead>
        <tr>
            <th>Locataire</th>
            <th>Loyer attendu</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($arrears as $row): ?>
            <tr>
                <td><?= e($row['first_name'] . ' ' . $row['last_name']) ?></td>
                <td><?= e((string) $row['rent']) ?> €</td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
