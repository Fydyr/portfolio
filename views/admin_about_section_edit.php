<?php ob_start(); ?>

<section class="page-head">
    <span class="section-index">Administration · Page À propos</span>
    <div class="page-head-row">
        <h1><?= $section ? 'Modifier' : 'Ajouter' ?> une section</h1>
        <div class="page-head-actions">
            <a href="<?= url('admin/about') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                Retour
            </a>
        </div>
    </div>
</section>

<form method="post" class="card">
    <?= csrfField() ?>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="sec-slug">Slug (kebab-case) *</label>
                <input type="text" id="sec-slug" name="slug" class="form-control code-textarea" required pattern="[a-z0-9-]+"
                       value="<?= htmlspecialchars($section['slug'] ?? '') ?>" placeholder="opportunite-pro">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="sec-title">Titre *</label>
                <input type="text" id="sec-title" name="title" class="form-control" required
                       value="<?= htmlspecialchars($section['title'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="sec-icon">Icône</label>
                <input type="text" id="sec-icon" name="icon" class="form-control" data-icon-picker
                       value="<?= htmlspecialchars($section['icon'] ?? '') ?>" placeholder="bi bi-code-square">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="sec-order">Ordre</label>
                <input type="number" id="sec-order" name="sort_order" class="form-control" value="<?= (int)($section['sort_order'] ?? 0) ?>">
            </div>
            <div class="col-md-3 d-flex flex-column justify-content-end gap-1">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="visible" value="1" id="visible"
                           <?= !$section || $section['visible'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="visible">Visible</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_markdown" value="1" id="is_markdown"
                           <?= !$section || $section['is_markdown'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="is_markdown">Markdown</label>
                </div>
            </div>
            <div class="col-12">
                <label class="form-label" for="sec-content">Contenu</label>
                <textarea id="sec-content" name="content" class="form-control code-textarea" rows="6"><?= htmlspecialchars($section['content'] ?? '') ?></textarea>
                <div class="form-text">Si « Markdown » est coché : **gras**, [lien](url), listes.</div>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="<?= url('admin/about') ?>" class="btn btn-secondary">Annuler</a>
        </div>
    </div>
</form>

<script src="/assets/js/icon-picker.js"></script>

<?php $content = ob_get_clean(); include 'layout.php'; ?>
