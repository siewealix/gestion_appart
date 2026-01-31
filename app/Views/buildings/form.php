<?php require __DIR__ . '/../layouts/header.php'; ?>
<h1 class="h3 mb-3"><?= $building ? 'Modifier' : 'Nouvel' ?> immeuble</h1>
<form method="post" action="<?= $building ? '/buildings/update' : '/buildings/store' ?>">
    <input type="hidden" name="csrf_token" value="<?= e(App\Core\Csrf::token()) ?>">
    <?php if ($building): ?>
        <input type="hidden" name="id" value="<?= e((string) $building['id']) ?>">
    <?php endif; ?>
    <div class="mb-3">
        <label class="form-label">Nom</label>
        <input class="form-control" name="name" value="<?= e($building['name'] ?? '') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Adresse</label>
        <textarea class="form-control" name="address" required><?= e($building['address'] ?? '') ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Notes</label>
        <textarea class="form-control" name="notes"><?= e($building['notes'] ?? '') ?></textarea>
    </div>
    <button class="btn btn-primary" type="submit">Enregistrer</button>
    <a class="btn btn-outline-secondary" href="/buildings">Retour</a>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
