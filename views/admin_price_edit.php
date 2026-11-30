<?php ob_start(); ?>

<section class="page-head">
    <span class="section-index">Administration · Tarifs</span>
    <div class="page-head-row">
        <h1><?= $price ? 'Modifier' : 'Ajouter' ?> un tarif</h1>
        <div class="page-head-actions">
            <a href="<?= url('admin/prices') ?>" class="btn btn-secondary">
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
                <label class="form-label" for="pr-title">Titre *</label>
                <input type="text" id="pr-title" name="title" class="form-control" value="<?= htmlspecialchars($price['title'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="pr-price">Prix (ex. 180 €, sur devis)</label>
                <input type="text" id="pr-price" name="price" class="form-control" value="<?= htmlspecialchars($price['price'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="pr-icon">Icône</label>
                <input type="text" id="pr-icon" name="icon" class="form-control" value="<?= htmlspecialchars($price['icon'] ?? '') ?>" data-icon-picker placeholder="bi bi-tag">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="pr-order">Ordre</label>
                <input type="number" id="pr-order" name="sort_order" class="form-control" value="<?= (int)($price['sort_order'] ?? 0) ?>">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="visible" value="1" id="visible" <?= !$price || $price['visible'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="visible">Visible</label>
                </div>
            </div>
            <div class="col-12">
                <label class="form-label" for="pr-desc">Description</label>
                <textarea id="pr-desc" name="description" class="form-control" rows="4"><?= htmlspecialchars($price['description'] ?? '') ?></textarea>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="<?= url('admin/prices') ?>" class="btn btn-secondary">Annuler</a>
        </div>
    </div>
</form>

<script src="/assets/js/icon-picker.js"></script>

<?php $content = ob_get_clean(); include 'layout.php'; ?>
