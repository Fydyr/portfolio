<?php ob_start(); ?>

<section class="page-head">
    <span class="section-index">Administration · Passions</span>
    <div class="page-head-row">
        <h1><?= $passion ? 'Modifier' : 'Ajouter' ?> une passion</h1>
        <div class="page-head-actions">
            <a href="<?= url('admin/passions') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                Retour
            </a>
        </div>
    </div>
</section>

<?php
$likesText = '';
if (!empty($passion['likes'])) {
    $arr = json_decode($passion['likes'], true);
    if (is_array($arr)) $likesText = implode("\n", $arr);
}
?>

<form method="post" class="card">
    <?= csrfField() ?>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="p-slug">Slug (kebab-case) *</label>
                <input type="text" id="p-slug" name="slug" class="form-control code-textarea" value="<?= htmlspecialchars($passion['slug'] ?? '') ?>" required pattern="[a-z0-9-]+">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="p-name">Nom *</label>
                <input type="text" id="p-name" name="name" class="form-control" value="<?= htmlspecialchars($passion['name'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="p-icon">Icône</label>
                <input type="text" id="p-icon" name="icon" class="form-control" value="<?= htmlspecialchars($passion['icon'] ?? '') ?>" data-icon-picker placeholder="fas fa-gamepad">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="p-order">Ordre</label>
                <input type="number" id="p-order" name="sort_order" class="form-control" value="<?= (int)($passion['sort_order'] ?? 0) ?>">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="visible" value="1" id="visible" <?= !$passion || $passion['visible'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="visible">Visible</label>
                </div>
            </div>
            <div class="col-12">
                <label class="form-label" for="p-short">Description courte (sur la carte)</label>
                <input type="text" id="p-short" name="short_description" class="form-control" value="<?= htmlspecialchars($passion['short_description'] ?? '') ?>">
            </div>
            <div class="col-12">
                <label class="form-label" for="p-long">Description longue (dans la modale)</label>
                <textarea id="p-long" name="long_description" class="form-control" rows="3"><?= htmlspecialchars($passion['long_description'] ?? '') ?></textarea>
            </div>
            <div class="col-12">
                <label class="form-label" for="p-why">Lien avec ma pratique</label>
                <textarea id="p-why" name="why" class="form-control" rows="3"><?= htmlspecialchars($passion['why'] ?? '') ?></textarea>
            </div>
            <div class="col-12">
                <label class="form-label" for="p-likes">Ce qui m'intéresse (1 par ligne)</label>
                <textarea id="p-likes" name="likes" class="form-control" rows="5"><?= htmlspecialchars($likesText) ?></textarea>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="<?= url('admin/passions') ?>" class="btn btn-secondary">Annuler</a>
        </div>
    </div>
</form>

<script src="/assets/js/icon-picker.js"></script>

<?php $content = ob_get_clean(); include 'layout.php'; ?>
