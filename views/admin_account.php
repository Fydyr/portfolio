<?php ob_start(); ?>

<section class="page-head">
    <span class="section-index">Administration</span>
    <div class="page-head-row">
        <div>
            <h1>Mon compte</h1>
            <p class="page-head-lead">Connecté en tant que <code><?= htmlspecialchars($userMail) ?></code></p>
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

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
        <div>
            <?php foreach ($errors as $e): ?>
                <div><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>
        </div>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <h2>Changer le mot de passe</h2>
            </div>
            <div class="card-body">
                <form method="post" action="<?= url('admin/account/password') ?>">
                    <?= csrfField() ?>
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Mot de passe actuel</label>
                        <input type="password" name="current_password" id="current_password"
                               class="form-control" required autocomplete="current-password">
                    </div>
                    <div class="mb-3">
                        <label for="new_password" class="form-label">Nouveau mot de passe</label>
                        <input type="password" name="new_password" id="new_password"
                               class="form-control" required autocomplete="new-password"
                               minlength="<?= PASSWORD_MIN_LENGTH ?>">
                        <div class="form-text">
                            <?= PASSWORD_MIN_LENGTH ?> caractères minimum. Une phrase longue vaut mieux qu'un mot court.
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="confirm_password" class="form-label">Confirmer le nouveau mot de passe</label>
                        <input type="password" name="confirm_password" id="confirm_password"
                               class="form-control" required autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn btn-primary">Mettre à jour</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <h2>Codes de secours</h2>
            </div>
            <div class="card-body">
                <?php if (!empty($plainCodes)): ?>
                    <div class="alert alert-warning mt-0">
                        <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                        <div>
                            <strong>Notez ces codes maintenant.</strong> Ils sont stockés sous forme chiffrée et ne seront plus affichés après fermeture de l'onglet.
                        </div>
                    </div>
                    <pre class="mb-3"><?php
                        foreach ($plainCodes as $c) {
                            echo htmlspecialchars($c), "\n";
                        }
                    ?></pre>
                    <p class="form-text mb-4">
                        Usage unique sur <code><?= htmlspecialchars(url('recover')) ?></code>.
                    </p>
                <?php endif; ?>

                <?php if ($remainingCodes === 0): ?>
                    <div class="alert alert-secondary mt-0">
                        <i class="bi bi-info-circle" aria-hidden="true"></i>
                        <span>Aucun code de secours actif. Sans code, la reprise en main passe par le serveur.</span>
                    </div>
                <?php elseif ($remainingCodes <= 2): ?>
                    <div class="alert alert-warning mt-0">
                        <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                        <span>Il reste <strong><?= (int)$remainingCodes ?></strong> code(s) de secours. Pensez à régénérer un lot.</span>
                    </div>
                <?php else: ?>
                    <p class="mb-4">
                        <strong class="mono-figure"><?= (int)$remainingCodes ?></strong> / <span class="mono-figure"><?= RECOVERY_CODE_COUNT ?></span> codes de secours encore utilisables.
                    </p>
                <?php endif; ?>

                <form method="post" action="<?= url('admin/account/recovery-codes') ?>"
                      onsubmit="return confirm('Générer un nouveau lot invalide immédiatement tous les codes précédents. Continuer ?');">
                    <?= csrfField() ?>
                    <button type="submit" class="btn btn-secondary">
                        Générer <?= RECOVERY_CODE_COUNT ?> nouveaux codes
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); include 'layout.php'; ?>
