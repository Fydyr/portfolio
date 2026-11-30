<?php ob_start(); ?>

<section class="page-head">
    <span class="section-index">Administration · Compétences</span>
    <div class="page-head-row">
        <h1><?= isset($skill) && $skill ? 'Modifier' : 'Ajouter' ?> une compétence</h1>
        <div class="page-head-actions">
            <a href="<?= url('admin/skills') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                Retour
            </a>
        </div>
    </div>
</section>

<?php
$featuresText = '';
if (!empty($skill['features'])) {
    $arr = json_decode($skill['features'], true);
    if (is_array($arr)) $featuresText = implode("\n", $arr);
}
?>

<form method="post" class="card">
    <?= csrfField() ?>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label" for="skill-cat">Catégorie *</label>
                <select id="skill-cat" name="category_id" class="form-select" required>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int)$cat['id'] ?>" <?= isset($skill) && $skill && (int)$skill['category_id'] === (int)$cat['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="skill-name">Nom *</label>
                <input type="text" id="skill-name" name="name" class="form-control" value="<?= htmlspecialchars($skill['name'] ?? '') ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="skill-slug">Slug (kebab-case) *</label>
                <input type="text" id="skill-slug" name="slug" class="form-control code-textarea" value="<?= htmlspecialchars($skill['slug'] ?? '') ?>" required
                       pattern="[a-z0-9-]+" placeholder="html-css">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="skill-type">Type</label>
                <input type="text" id="skill-type" name="type" class="form-control" value="<?= htmlspecialchars($skill['type'] ?? '') ?>" placeholder="Langage de programmation">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="skill-level">Niveau</label>
                <select id="skill-level" name="level" class="form-select">
                    <?php foreach (['Débutant', 'Intermédiaire', 'Avancé'] as $lvl): ?>
                        <option value="<?= $lvl ?>" <?= ($skill['level'] ?? '') === $lvl ? 'selected' : '' ?>><?= $lvl ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="skill-icon">Icône</label>
                <input type="text" id="skill-icon" name="icon" class="form-control" value="<?= htmlspecialchars($skill['icon'] ?? '') ?>" data-icon-picker placeholder="fab fa-python">
            </div>
            <div class="col-md-6">
                <label class="form-label" for="skill-doc">URL documentation</label>
                <input type="url" id="skill-doc" name="doc_url" class="form-control" value="<?= htmlspecialchars($skill['doc_url'] ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="skill-order">Ordre</label>
                <input type="number" id="skill-order" name="sort_order" class="form-control" value="<?= (int)($skill['sort_order'] ?? 0) ?>">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" name="visible" value="1" id="visible" <?= !isset($skill) || $skill['visible'] ? 'checked' : '' ?>>
                    <label class="form-check-label" for="visible">Visible</label>
                </div>
            </div>
            <div class="col-12">
                <label class="form-label" for="skill-desc">Description</label>
                <textarea id="skill-desc" name="description" class="form-control" rows="3"><?= htmlspecialchars($skill['description'] ?? '') ?></textarea>
            </div>
            <div class="col-12">
                <label class="form-label" for="skill-features">Cas d'usage (1 par ligne)</label>
                <textarea id="skill-features" name="features" class="form-control" rows="5" placeholder="Manipulation du DOM&#10;Applications web interactives"><?= htmlspecialchars($featuresText) ?></textarea>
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
