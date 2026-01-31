<?php require __DIR__ . '/../layouts/header.php'; ?>
<h1 class="h3 mb-3"><?= $user ? 'Modifier' : 'Nouvel' ?> utilisateur</h1>
<form method="post" action="<?= $user ? '/users/update' : '/users/store' ?>">
    <input type="hidden" name="csrf_token" value="<?= e(App\Core\Csrf::token()) ?>">
    <?php if ($user): ?>
        <input type="hidden" name="id" value="<?= e((string) $user['id']) ?>">
    <?php endif; ?>
    <div class="mb-3">
        <label class="form-label">Nom</label>
        <input class="form-control" name="name" value="<?= e($user['name'] ?? '') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input class="form-control" name="email" value="<?= e($user['email'] ?? '') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Rôle</label>
        <select class="form-select" name="role">
            <?php foreach (['admin' => 'Admin', 'manager' => 'Gestionnaire', 'cashier' => 'Caissier'] as $value => $label): ?>
                <option value="<?= e($value) ?>" <?= ($user['role'] ?? '') === $value ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Mot de passe <?= $user ? '(laisser vide pour conserver)' : '' ?></label>
        <input class="form-control" type="password" name="password" <?= $user ? '' : 'required' ?>>
    </div>
    <button class="btn btn-primary" type="submit">Enregistrer</button>
    <a class="btn btn-outline-secondary" href="/users">Retour</a>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
