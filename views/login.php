<?php ob_start(); ?>

<div class="auth-shell enter-subtle">
    <div class="mb-4">
        <span class="section-index">Administration</span>
        <h1>Connexion</h1>
        <p class="text-secondary mb-0">Accès à l'espace de gestion du portfolio</p>
    </div>

    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle" aria-hidden="true"></i>
            <span>Vous êtes déjà connecté.</span>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <?php $recoverSuccess = getFlash('success'); ?>
            <?php if ($recoverSuccess): ?>
                <div class="alert alert-success mt-0">
                    <i class="bi bi-check-circle" aria-hidden="true"></i>
                    <span><?= htmlspecialchars($recoverSuccess) ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger mt-0">
                    <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                    <div><?= implode('<br>', $errors) ?></div>
                </div>
            <?php endif; ?>

            <form action="<?= url('login') ?>" method="post">
                <?= csrfField() ?>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" autocomplete="username" required>
                </div>
                <div class="mb-4">
                    <label for="mdp" class="form-label">Mot de passe</label>
                    <input type="password" class="form-control" id="mdp" name="mdp" autocomplete="current-password" required>
                </div>
                <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
                    <button type="submit" class="btn btn-primary">Se connecter</button>
                    <a href="<?= url('recover') ?>" class="text-muted" style="font-size: 13px;">
                        Compte perdu ?
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $content = ob_get_clean();
include 'layout.php'; ?>
