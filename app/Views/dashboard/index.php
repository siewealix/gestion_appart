<?php require __DIR__ . '/../layouts/header.php'; ?>
<h1 class="h3 mb-4">Tableau de bord</h1>
<div class="row g-3">
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted">Revenus (mois)</div>
                <div class="h4"><?= e(number_format((float) $revenue, 2, ',', ' ')) ?> €</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted">Impayés</div>
                <div class="h4"><?= e(number_format((float) $arrears, 2, ',', ' ')) ?> €</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted">Taux d'occupation</div>
                <div class="h4"><?= e((string) $occupancyRate) ?> %</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted">Tickets ouverts</div>
                <div class="h4"><?= e((string) $openTickets) ?></div>
            </div>
        </div>
    </div>
</div>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
