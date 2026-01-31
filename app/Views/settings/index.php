<?php require __DIR__ . '/../layouts/header.php'; ?>
<h1 class="h3 mb-3">Paramètres agence</h1>
<form method="post" action="/settings/update">
    <input type="hidden" name="csrf_token" value="<?= e(App\Core\Csrf::token()) ?>">
    <div class="mb-3">
        <label class="form-label">Nom</label>
        <input class="form-control" name="name" value="<?= e($settings['name'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Adresse</label>
        <textarea class="form-control" name="address"><?= e($settings['address'] ?? '') ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Téléphone</label>
        <input class="form-control" name="phone" value="<?= e($settings['phone'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input class="form-control" name="email" value="<?= e($settings['email'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Logo (URL)</label>
        <input class="form-control" name="logo" value="<?= e($settings['logo'] ?? '') ?>">
    </div>
    <button class="btn btn-primary" type="submit">Enregistrer</button>
</form>
<hr>
<a class="btn btn-outline-primary" href="/users">Gérer les utilisateurs</a>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
