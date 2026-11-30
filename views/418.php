<?php ob_start(); ?>

<div class="error-shell enter-subtle">
    <p class="error-code">HTTP 418</p>
    <h1>Je suis une théière</h1>
    <p class="lead">
        Ce serveur refuse de préparer du café (RFC 2324).
    </p>
    <div class="error-actions">
        <a href="<?= homeUrl() ?>" class="btn btn-primary">Retour à l'accueil</a>
    </div>
</div>

<?php $content = ob_get_clean();
include 'layout.php'; ?>
