<?php require __DIR__ . '/../layouts/header.php'; ?>
<h1 class="h3 mb-3"><?= $ticket ? 'Modifier' : 'Nouveau' ?> ticket</h1>
<form method="post" action="<?= $ticket ? '/maintenance/update' : '/maintenance/store' ?>">
    <input type="hidden" name="csrf_token" value="<?= e(App\Core\Csrf::token()) ?>">
    <?php if ($ticket): ?>
        <input type="hidden" name="id" value="<?= e((string) $ticket['id']) ?>">
    <?php endif; ?>
    <div class="mb-3">
        <label class="form-label">Appartement</label>
        <select class="form-select" name="apartment_id" required>
            <?php foreach ($apartments as $apartment): ?>
                <option value="<?= e((string) $apartment['id']) ?>" <?= ($ticket['apartment_id'] ?? '') == $apartment['id'] ? 'selected' : '' ?>><?= e($apartment['building_name'] . ' - ' . $apartment['number']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea class="form-control" name="description" required><?= e($ticket['description'] ?? '') ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Priorité</label>
        <select class="form-select" name="priority">
            <?php foreach (['low' => 'Faible', 'medium' => 'Moyenne', 'high' => 'Haute'] as $value => $label): ?>
                <option value="<?= e($value) ?>" <?= ($ticket['priority'] ?? '') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Statut</label>
        <select class="form-select" name="status">
            <?php foreach (['open' => 'Ouvert', 'in_progress' => 'En cours', 'closed' => 'Clos'] as $value => $label): ?>
                <option value="<?= e($value) ?>" <?= ($ticket['status'] ?? '') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Ouvert le</label>
        <input class="form-control" type="date" name="opened_at" value="<?= e($ticket['opened_at'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Clos le</label>
        <input class="form-control" type="date" name="closed_at" value="<?= e($ticket['closed_at'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Coût</label>
        <input class="form-control" name="cost" value="<?= e((string) ($ticket['cost'] ?? '')) ?>">
    </div>
    <button class="btn btn-primary" type="submit">Enregistrer</button>
    <a class="btn btn-outline-secondary" href="/maintenance">Retour</a>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
