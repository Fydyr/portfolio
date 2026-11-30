<?php ob_start(); ?>

<div class="error-shell enter-subtle">
    <p class="error-code">HTTP 500</p>
    <h1><?= htmlspecialchars($title ?? 'Erreur serveur') ?></h1>
    <p class="lead">
        <?= htmlspecialchars($message ?? 'Une erreur interne est survenue.') ?>
    </p>
    <div class="error-actions">
        <a href="<?= homeUrl() ?>" class="btn btn-primary">Retour à l'accueil</a>
        <a href="javascript:history.back()" class="btn btn-secondary">Page précédente</a>
    </div>
</div>

<?php $content = ob_get_clean();
include 'layout.php'; ?>
