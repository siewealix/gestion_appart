<?php require __DIR__ . '/../layouts/header.php'; ?>
<h1 class="h3 mb-3"><?= $apartment ? 'Modifier' : 'Nouvel' ?> appartement</h1>
<form method="post" action="<?= $apartment ? '/apartments/update' : '/apartments/store' ?>">
    <input type="hidden" name="csrf_token" value="<?= e(App\Core\Csrf::token()) ?>">
    <?php if ($apartment): ?>
        <input type="hidden" name="id" value="<?= e((string) $apartment['id']) ?>">
    <?php endif; ?>
    <div class="mb-3">
        <label class="form-label">Immeuble</label>
        <select class="form-select" name="building_id" required>
            <?php foreach ($buildings as $building): ?>
                <option value="<?= e((string) $building['id']) ?>" <?= ($apartment['building_id'] ?? '') == $building['id'] ? 'selected' : '' ?>><?= e($building['name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Numéro</label>
        <input class="form-control" name="number" value="<?= e($apartment['number'] ?? '') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Étage</label>
        <input class="form-control" name="floor" value="<?= e($apartment['floor'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Type</label>
        <input class="form-control" name="type" value="<?= e($apartment['type'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Surface</label>
        <input class="form-control" name="surface" value="<?= e((string) ($apartment['surface'] ?? '')) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Loyer base</label>
        <input class="form-control" name="base_rent" value="<?= e((string) ($apartment['base_rent'] ?? '')) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Statut</label>
        <select class="form-select" name="status">
            <?php foreach (['available' => 'Libre', 'occupied' => 'Occupé', 'maintenance' => 'Maintenance'] as $value => $label): ?>
                <option value="<?= e($value) ?>" <?= ($apartment['status'] ?? '') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button class="btn btn-primary" type="submit">Enregistrer</button>
    <a class="btn btn-outline-secondary" href="/apartments">Retour</a>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
