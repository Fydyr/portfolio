<?php ob_start(); ?>

<div class="error-shell enter-subtle">
    <p class="error-code">HTTP 403</p>
    <h1>Accès interdit</h1>
    <p class="lead">
        Vous n'avez pas l'autorisation d'accéder à cette ressource.
    </p>
    <div class="error-actions">
        <a href="<?= homeUrl() ?>" class="btn btn-primary">Retour à l'accueil</a>
        <a href="javascript:history.back()" class="btn btn-secondary">Page précédente</a>
    </div>
</div>

<?php $content = ob_get_clean();
include 'layout.php'; ?>
