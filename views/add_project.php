<?php ob_start(); ?>

<section class="page-head">
    <span class="section-index">Administration · Projets</span>
    <div class="page-head-row">
        <h1>Ajouter un projet</h1>
        <div class="page-head-actions">
            <a href="<?= url('admin') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                Retour
            </a>
        </div>
    </div>
</section>

<?php if (isset($_SESSION['errors'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0 ps-3">
            <?php foreach ($_SESSION['errors'] as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
    </div>
    <?php unset($_SESSION['errors']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <span><?= htmlspecialchars($_SESSION['error']) ?></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<form method="POST" action="<?= url('admin/add-project') ?>" enctype="multipart/form-data" class="card">
    <?= csrfField() ?>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label" for="projectName">Nom du projet *</label>
                <input type="text" id="projectName" name="projectName" class="form-control" required
                       value="<?= htmlspecialchars($_SESSION['form_data']['projectName'] ?? '') ?>">
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="projectStatus" value="visible"
                           id="projectStatus"
                           <?= (($_SESSION['form_data']['projectStatus'] ?? 'visible') === 'visible') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="projectStatus">Visible sur le site</label>
                </div>
            </div>

            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <label class="form-label mb-0" for="projectDescription">Description *</label>
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" name="is_markdown" value="1" id="is_markdown"
                               <?= !empty($_SESSION['form_data']['is_markdown']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="is_markdown" style="font-size: 13px;">Markdown</label>
                    </div>
                </div>
                <textarea id="projectDescription" name="projectDescription" class="form-control code-textarea" rows="6" required><?= htmlspecialchars($_SESSION['form_data']['projectDescription'] ?? '') ?></textarea>
                <div class="form-text">Si « Markdown » est coché : **gras**, [lien](url), listes, titres `#`, code, paragraphes.</div>
            </div>

            <div class="col-md-6">
                <label class="form-label" for="projectLink">Lien du projet</label>
                <input type="url" id="projectLink" name="projectLink" class="form-control"
                       value="<?= htmlspecialchars($_SESSION['form_data']['projectLink'] ?? '') ?>"
                       placeholder="https://github.com/...">
            </div>
            <div class="col-md-6">
                <?php partial('_tag_input', [
                    'field'       => 'projectLanguage',
                    'label'       => 'Langages et outils',
                    'value'       => $_SESSION['form_data']['projectLanguage'] ?? '',
                    'known'       => $knownTools ?? [],
                    'required'    => true,
                    'placeholder' => 'PHP, MySQL, Docker',
                    'hint'        => 'Utilisé pour le filtre sur /projects.',
                ]); ?>
            </div>

            <div class="col-md-6">
                <?php partial('_tag_input', [
                    'field'       => 'categories',
                    'label'       => 'Catégories',
                    'value'       => $_SESSION['form_data']['categories'] ?? '',
                    'known'       => $knownCategories ?? [],
                    'placeholder' => 'Web, Jeu, Scolaire',
                    'hint'        => 'Type de projet, distinct des langages.',
                ]); ?>
            </div>

            <div class="col-12">
                <span class="form-label d-block">Images du projet</span>
                <?php partial('_project_images'); ?>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2 flex-wrap">
            <button type="submit" class="btn btn-primary">Ajouter le projet</button>
            <a href="<?= url('admin') ?>" class="btn btn-secondary">Annuler</a>
        </div>
    </div>
</form>

<script src="/assets/js/admin-project-images.js" defer></script>
<script src="/assets/js/admin-tag-input.js" defer></script>

<?php
unset($_SESSION['form_data']);
$content = ob_get_clean();
include 'layout.php';
?>
