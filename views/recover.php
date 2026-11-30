<?php ob_start(); ?>

<div class="auth-shell enter-subtle">
    <div class="mb-4">
        <span class="section-index">Administration</span>
        <h1>Récupération de compte</h1>
        <p class="text-secondary mb-0">Réinitialisation par code de secours à usage unique</p>
    </div>

    <div class="card">
        <div class="card-body">
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger mt-0">
                    <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                    <div>
                        <?php foreach ($errors as $e): ?>
                            <div><?= htmlspecialchars($e) ?></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <form action="<?= url('recover') ?>" method="post">
                <?= csrfField() ?>
                <div class="mb-3">
                    <label for="email" class="form-label">Adresse e-mail du compte</label>
                    <input type="email" class="form-control" id="email" name="email" required autocomplete="username">
                </div>
                <div class="mb-3">
                    <label for="code" class="form-label">Code de secours</label>
                    <input type="text" class="form-control code-textarea" id="code" name="code"
                           required autocomplete="off" spellcheck="false"
                           placeholder="XXXX-XXXX-XXXX">
                    <div class="form-text">
                        Tirets, espaces et casse sont ignorés. Chaque code ne fonctionne qu'une seule fois.
                    </div>
                </div>
                <div class="mb-3">
                    <label for="new_password" class="form-label">Nouveau mot de passe</label>
                    <input type="password" class="form-control" id="new_password"
                           name="new_password" required autocomplete="new-password"
                           minlength="<?= PASSWORD_MIN_LENGTH ?>">
                    <div class="form-text"><?= PASSWORD_MIN_LENGTH ?> caractères minimum.</div>
                </div>
                <div class="mb-4">
                    <label for="confirm_password" class="form-label">Confirmer le nouveau mot de passe</label>
                    <input type="password" class="form-control" id="confirm_password"
                           name="confirm_password" required autocomplete="new-password">
                </div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <button type="submit" class="btn btn-primary">Réinitialiser</button>
                    <a href="<?= url('login') ?>" class="btn btn-secondary">Retour</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $content = ob_get_clean();
include 'layout.php'; ?>
