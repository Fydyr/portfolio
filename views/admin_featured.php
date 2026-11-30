<?php ob_start(); ?>

<section class="page-head">
    <span class="section-index">Administration</span>
    <div class="page-head-row">
        <div>
            <h1>Projets à la une</h1>
            <p class="page-head-lead">
                Ordre des projets affichés sur l'accueil. Sans sélection, les 3 plus récents sont repris automatiquement
            </p>
        </div>
        <div class="page-head-actions">
            <a href="<?= url('admin') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                Retour
            </a>
        </div>
    </div>
</section>

<?php $success = getFlash('success'); ?>
<?php if ($success): ?>
    <div class="alert alert-success">
        <i class="bi bi-check-circle" aria-hidden="true"></i>
        <span><?= htmlspecialchars($success) ?></span>
    </div>
<?php endif; ?>

<form method="post" action="<?= url('admin/featured/save') ?>">
    <?= csrfField() ?>
    <input type="hidden" name="order" id="order-input" value="">

    <div class="card mb-4">
        <div class="card-header">
            <h2>À la une</h2>
        </div>
        <div class="card-body">
            <ul class="feat-list" id="list-featured">
                <?php foreach ($featured as $p): ?>
                    <li class="feat-item" draggable="true" data-id="<?= (int)$p['id'] ?>">
                        <i class="bi bi-grip-vertical feat-handle" aria-hidden="true"></i>
                        <span class="feat-rank"></span>
                        <span class="feat-title">
                            <?= htmlspecialchars($p['title']) ?>
                            <?php if ((int)$p['visibilite'] !== 1): ?>
                                <span class="badge bg-warning ms-2"
                                      title="Ce projet est masqué : il n'apparaîtra pas sur l'accueil.">
                                    Masqué
                                </span>
                            <?php endif; ?>
                        </span>
                        <span class="feat-actions">
                            <button type="button" class="feat-btn js-up" title="Monter" aria-label="Monter">
                                <i class="bi bi-arrow-up" aria-hidden="true"></i>
                            </button>
                            <button type="button" class="feat-btn js-down" title="Descendre" aria-label="Descendre">
                                <i class="bi bi-arrow-down" aria-hidden="true"></i>
                            </button>
                            <button type="button" class="feat-btn is-remove js-remove" title="Retirer de la une" aria-label="Retirer de la une">
                                <i class="bi bi-x-lg" aria-hidden="true"></i>
                            </button>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="feat-empty" id="featured-empty" hidden>
                Aucun projet à la une. L'accueil affichera les 3 plus récents.
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h2>Autres projets</h2>
        </div>
        <div class="card-body">
            <ul class="feat-list" id="list-others">
                <?php foreach ($others as $p): ?>
                    <li class="feat-item" data-id="<?= (int)$p['id'] ?>">
                        <span class="feat-title">
                            <?= htmlspecialchars($p['title']) ?>
                            <?php if ((int)$p['visibilite'] !== 1): ?>
                                <span class="badge ms-2">Masqué</span>
                            <?php endif; ?>
                        </span>
                        <span class="feat-actions">
                            <button type="button" class="feat-btn is-add js-add" title="Mettre à la une" aria-label="Mettre à la une">
                                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                            </button>
                        </span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="feat-empty" id="others-empty" hidden>
                Tous les projets sont à la une.
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer</button>
</form>

<script src="/assets/js/admin-featured.js" defer></script>

<?php $content = ob_get_clean(); include 'layout.php'; ?>
