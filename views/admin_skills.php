<?php ob_start(); ?>

<section class="page-head">
    <span class="section-index">Administration</span>
    <div class="page-head-row">
        <h1>Compétences</h1>
        <div class="page-head-actions">
            <a href="<?= url('admin/skills/category/add') ?>" class="btn btn-secondary">
                Nouvelle catégorie
            </a>
            <a href="<?= url('admin/skills/add') ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                Nouvelle compétence
            </a>
            <a href="<?= url('admin') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                Retour
            </a>
        </div>
    </div>
</section>

<?php if (empty($categories)): ?>
    <div class="empty-state">
        <p class="empty-state-description">Aucune catégorie créée pour le moment</p>
    </div>
<?php endif; ?>

<?php foreach ($categories as $cat): ?>
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center gap-3 flex-wrap">
            <h2 class="mb-0">
                <?php if (!empty($cat['icon'])): ?><i class="<?= htmlspecialchars($cat['icon']) ?>" aria-hidden="true"></i><?php endif; ?>
                <span><?= htmlspecialchars($cat['name']) ?></span>
                <?php if (!$cat['visible']): ?><span class="badge ms-2">Masquée</span><?php endif; ?>
            </h2>
            <div class="d-inline-flex gap-1">
                <a href="<?= url('admin/skills/category/edit/' . (int)$cat['id']) ?>" class="btn btn-sm btn-secondary" aria-label="Modifier la catégorie">
                    <i class="bi bi-pencil" aria-hidden="true"></i>
                </a>
                <form method="post" action="<?= url('admin/skills/category/delete') ?>" class="d-inline"
                      onsubmit="return confirm('Supprimer la catégorie et toutes ses compétences ?');">
                    <?= csrfField() ?>
                    <input type="hidden" name="id" value="<?= (int)$cat['id'] ?>">
                    <button type="submit" class="btn btn-sm btn-danger" aria-label="Supprimer la catégorie">
                        <i class="bi bi-trash" aria-hidden="true"></i>
                    </button>
                </form>
            </div>
        </div>
        <div class="card-body p-0">
            <?php $catSkills = array_filter($skills, fn($s) => (int)$s['category_id'] === (int)$cat['id']); ?>
            <?php if (empty($catSkills)): ?>
                <p class="text-muted p-4 mb-0" style="font-size: 14px;">Aucune compétence dans cette catégorie.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Slug</th>
                                <th>Niveau</th>
                                <th>Ordre</th>
                                <th>Visible</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($catSkills as $skill): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($skill['icon'])): ?><i class="<?= htmlspecialchars($skill['icon']) ?> me-2 text-muted" aria-hidden="true"></i><?php endif; ?>
                                        <strong><?= htmlspecialchars($skill['name']) ?></strong>
                                    </td>
                                    <td><code><?= htmlspecialchars($skill['slug']) ?></code></td>
                                    <td><?= htmlspecialchars($skill['level']) ?></td>
                                    <td class="mono-figure"><?= (int)$skill['sort_order'] ?></td>
                                    <td>
                                        <?php if ($skill['visible']): ?>
                                            <span class="badge bg-success">Oui</span>
                                        <?php else: ?>
                                            <span class="badge">Non</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <a href="<?= url('admin/skills/edit/' . (int)$skill['id']) ?>" class="btn btn-sm btn-secondary" aria-label="Modifier">
                                                <i class="bi bi-pencil" aria-hidden="true"></i>
                                            </a>
                                            <form method="post" action="<?= url('admin/skills/delete') ?>" class="d-inline"
                                                  onsubmit="return confirm('Supprimer cette compétence ?');">
                                                <?= csrfField() ?>
                                                <input type="hidden" name="id" value="<?= (int)$skill['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-danger" aria-label="Supprimer">
                                                    <i class="bi bi-trash" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>

<?php $content = ob_get_clean(); include 'layout.php'; ?>
