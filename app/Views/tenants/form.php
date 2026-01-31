<?php require __DIR__ . '/../layouts/header.php'; ?>
<h1 class="h3 mb-3"><?= $tenant ? 'Modifier' : 'Nouveau' ?> locataire</h1>
<form method="post" action="<?= $tenant ? '/tenants/update' : '/tenants/store' ?>">
    <input type="hidden" name="csrf_token" value="<?= e(App\Core\Csrf::token()) ?>">
    <?php if ($tenant): ?>
        <input type="hidden" name="id" value="<?= e((string) $tenant['id']) ?>">
    <?php endif; ?>
    <div class="mb-3">
        <label class="form-label">Prénom</label>
        <input class="form-control" name="first_name" value="<?= e($tenant['first_name'] ?? '') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Nom</label>
        <input class="form-control" name="last_name" value="<?= e($tenant['last_name'] ?? '') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input class="form-control" name="email" value="<?= e($tenant['email'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Téléphone</label>
        <input class="form-control" name="phone" value="<?= e($tenant['phone'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Pièce d'identité</label>
        <input class="form-control" name="id_number" value="<?= e($tenant['id_number'] ?? '') ?>">
    </div>
    <button class="btn btn-primary" type="submit">Enregistrer</button>
    <a class="btn btn-outline-secondary" href="/tenants">Retour</a>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
