<?php require __DIR__ . '/../layouts/header.php'; ?>
<h1 class="h3 mb-3"><?= $payment ? 'Modifier' : 'Nouveau' ?> paiement</h1>
<form method="post" action="<?= $payment ? '/payments/update' : '/payments/store' ?>">
    <input type="hidden" name="csrf_token" value="<?= e(App\Core\Csrf::token()) ?>">
    <?php if ($payment): ?>
        <input type="hidden" name="id" value="<?= e((string) $payment['id']) ?>">
    <?php endif; ?>
    <div class="mb-3">
        <label class="form-label">Bail</label>
        <select class="form-select" name="lease_id" required>
            <?php foreach ($leases as $lease): ?>
                <option value="<?= e((string) $lease['id']) ?>" <?= ($payment['lease_id'] ?? '') == $lease['id'] ? 'selected' : '' ?>><?= e($lease['apartment_number'] . ' - ' . $lease['first_name'] . ' ' . $lease['last_name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Période (YYYY-MM)</label>
        <input class="form-control" name="period" value="<?= e($payment['period'] ?? '') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Montant loyer</label>
        <input class="form-control" name="rent_amount" value="<?= e((string) ($payment['rent_amount'] ?? '')) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Montant charges</label>
        <input class="form-control" name="charge_amount" value="<?= e((string) ($payment['charge_amount'] ?? '')) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Date paiement</label>
        <input class="form-control" type="date" name="payment_date" value="<?= e($payment['payment_date'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Mode</label>
        <input class="form-control" name="payment_method" value="<?= e($payment['payment_method'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Référence</label>
        <input class="form-control" name="reference" value="<?= e($payment['reference'] ?? '') ?>">
    </div>
    <button class="btn btn-primary" type="submit">Enregistrer</button>
    <a class="btn btn-outline-secondary" href="/payments">Retour</a>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
