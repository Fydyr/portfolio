<?php ob_start(); ?>

<div class="error-shell enter-subtle">
    <p class="error-code">HTTP 404</p>
    <h1>Page introuvable</h1>
    <p class="lead">
        <?php if (isset($message)): ?>
            <?= htmlspecialchars($message) ?>
        <?php else: ?>
            La page demandée n'existe pas ou a été déplacée.
        <?php endif; ?>
    </p>
    <div class="error-actions">
        <a href="<?= homeUrl() ?>" class="btn btn-primary">Retour à l'accueil</a>
        <a href="javascript:history.back()" class="btn btn-secondary">Page précédente</a>
    </div>
</div>

<?php $content = ob_get_clean();
include 'layout.php'; ?>
