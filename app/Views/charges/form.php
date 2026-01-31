<?php require __DIR__ . '/../layouts/header.php'; ?>
<h1 class="h3 mb-3"><?= $charge ? 'Modifier' : 'Nouvelle' ?> charge</h1>
<form method="post" action="<?= $charge ? '/charges/update' : '/charges/store' ?>">
    <input type="hidden" name="csrf_token" value="<?= e(App\Core\Csrf::token()) ?>">
    <?php if ($charge): ?>
        <input type="hidden" name="id" value="<?= e((string) $charge['id']) ?>">
    <?php endif; ?>
    <div class="mb-3">
        <label class="form-label">Nom</label>
        <input class="form-control" name="name" value="<?= e($charge['name'] ?? '') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Montant</label>
        <input class="form-control" name="amount" value="<?= e((string) ($charge['amount'] ?? '')) ?>">
    </div>
    <div class="mb-3 form-check">
        <input class="form-check-input" type="checkbox" name="is_fixed" value="1" <?= ($charge['is_fixed'] ?? 0) ? 'checked' : '' ?>>
        <label class="form-check-label">Charge fixe mensuelle</label>
    </div>
    <button class="btn btn-primary" type="submit">Enregistrer</button>
    <a class="btn btn-outline-secondary" href="/charges">Retour</a>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
