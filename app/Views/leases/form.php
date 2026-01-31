<?php require __DIR__ . '/../layouts/header.php'; ?>
<h1 class="h3 mb-3"><?= $lease ? 'Modifier' : 'Nouveau' ?> bail</h1>
<form method="post" action="<?= $lease ? '/leases/update' : '/leases/store' ?>">
    <input type="hidden" name="csrf_token" value="<?= e(App\Core\Csrf::token()) ?>">
    <?php if ($lease): ?>
        <input type="hidden" name="id" value="<?= e((string) $lease['id']) ?>">
    <?php endif; ?>
    <div class="mb-3">
        <label class="form-label">Appartement</label>
        <select class="form-select" name="apartment_id" required>
            <?php foreach ($apartments as $apartment): ?>
                <option value="<?= e((string) $apartment['id']) ?>" <?= ($lease['apartment_id'] ?? '') == $apartment['id'] ? 'selected' : '' ?>><?= e($apartment['building_name'] . ' - ' . $apartment['number']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Locataire</label>
        <select class="form-select" name="tenant_id" required>
            <?php foreach ($tenants as $tenant): ?>
                <option value="<?= e((string) $tenant['id']) ?>" <?= ($lease['tenant_id'] ?? '') == $tenant['id'] ? 'selected' : '' ?>><?= e($tenant['first_name'] . ' ' . $tenant['last_name']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Date début</label>
        <input class="form-control" type="date" name="start_date" value="<?= e($lease['start_date'] ?? '') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Date fin</label>
        <input class="form-control" type="date" name="end_date" value="<?= e($lease['end_date'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Loyer</label>
        <input class="form-control" name="rent" value="<?= e((string) ($lease['rent'] ?? '')) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Dépôt</label>
        <input class="form-control" name="deposit" value="<?= e((string) ($lease['deposit'] ?? '')) ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Statut</label>
        <select class="form-select" name="status">
            <?php foreach (['active' => 'Actif', 'terminated' => 'Terminé', 'cancelled' => 'Résilié'] as $value => $label): ?>
                <option value="<?= e($value) ?>" <?= ($lease['status'] ?? '') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button class="btn btn-primary" type="submit">Enregistrer</button>
    <a class="btn btn-outline-secondary" href="/leases">Retour</a>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
