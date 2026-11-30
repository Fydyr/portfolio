<?php ob_start(); ?>

<section class="page-head">
    <span class="section-index">Administration · Compétences</span>
    <div class="page-head-row">
        <h1><?= $category ? 'Modifier' : 'Ajouter' ?> une catégorie</h1>
        <div class="page-head-actions">
            <a href="<?= url('admin/skills') ?>" class="btn btn-secondary">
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
                <label class="form-label" for="cat-name">Nom *</label>
                <input type="text" id="cat-name" name="name" class="form-control" value="<?= htmlspecialchars($category['name'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="cat-desc">Description</label>
                <input type="text" id="cat-desc" name="description" class="form-control" value="<?= htmlspecialchars($category['description'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="cat-icon">Icône</label>
                <input type="text" id="cat-icon" name="icon" class="form-control" value="<?= htmlspecialchars($category['icon'] ?? '') ?>" data-icon-picker placeholder="bi bi-code-slash">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="cat-bg">Fond de l'icône (optionnel)</label>
                <input type="text" id="cat-bg" name="icon_bg" class="form-control" value="<?= htmlspecialchars($category['icon_bg'] ?? '') ?>" placeholder="Laisser vide pour le style par défaut">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="cat-order">Ordre</label>
                <input type="number" id="cat-order" name="sort_order" class="form-control" value="<?= (int)($category['sort_order'] ?? 0) ?>">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="visible" value="1" id="visible" <?= !$category || $category['visible'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="visible">Visible</label>
                </div>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="<?= url('admin/skills') ?>" class="btn btn-secondary">Annuler</a>
        </div>
    </div>
</form>

<script src="/assets/js/icon-picker.js"></script>

<?php $content = ob_get_clean(); include 'layout.php'; ?>
