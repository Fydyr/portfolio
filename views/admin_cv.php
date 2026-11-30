<?php ob_start(); ?>

<section class="page-head">
    <span class="section-index">Administration</span>
    <div class="page-head-row">
        <h1>CV PDF</h1>
        <div class="page-head-actions">
            <a href="<?= url('admin') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                Retour
            </a>
        </div>
    </div>
</section>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <h2>Fichier actuel</h2>
            </div>
            <div class="card-body">
                <?php if (!empty($cv['exists'])): ?>
                    <ul class="manifest-rows mb-4">
                        <li class="manifest-row">
                            <span class="manifest-key">fichier</span>
                            <span class="manifest-val"><code>mon_cv.pdf</code></span>
                        </li>
                        <li class="manifest-row">
                            <span class="manifest-key">taille</span>
                            <span class="manifest-val mono-figure"><?= number_format($cv['size'] / 1024, 1, ',', ' ') ?> Ko</span>
                        </li>
                        <li class="manifest-row">
                            <span class="manifest-key">modifié</span>
                            <span class="manifest-val mono-figure"><?= date('d/m/Y H:i', $cv['modified']) ?></span>
                        </li>
                    </ul>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="/assets/docs/mon_cv.pdf" class="btn btn-primary" target="_blank" rel="noopener noreferrer">
                            Aperçu
                        </a>
                        <a href="/assets/docs/mon_cv.pdf" class="btn btn-secondary" download>
                            Télécharger
                        </a>
                        <form method="post" action="<?= url('admin/cv/delete') ?>" class="d-inline"
                              onsubmit="return confirm('Supprimer le CV actuel ? Le lien public renverra 404 tant qu\'un nouveau fichier n\'est pas envoyé.');">
                            <?= csrfField() ?>
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                    </div>
                <?php else: ?>
                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-exclamation-triangle" aria-hidden="true"></i>
                        <span>Aucun CV téléversé. Le lien public sur la page d'accueil renvoie 404.</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <h2><?= !empty($cv['exists']) ? 'Remplacer le CV' : 'Téléverser un CV' ?></h2>
            </div>
            <div class="card-body">
                <form method="post" action="<?= url('admin/cv/upload') ?>" enctype="multipart/form-data">
                    <?= csrfField() ?>
                    <div class="mb-4">
                        <label for="cv" class="form-label">Fichier PDF (max 10 Mo)</label>
                        <input type="file" name="cv" id="cv" class="form-control" accept="application/pdf,.pdf" required>
                        <div class="form-text">
                            Remplace définitivement l'ancien fichier. L'URL publique reste <code>/assets/docs/mon_cv.pdf</code>.
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">Envoyer</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php $content = ob_get_clean(); include 'layout.php'; ?>
