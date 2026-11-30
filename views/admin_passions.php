<?php ob_start(); ?>

<section class="page-head">
    <span class="section-index">Administration</span>
    <div class="page-head-row">
        <h1>Passions</h1>
        <div class="page-head-actions">
            <a href="<?= url('admin/passions/add') ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                Ajouter
            </a>
            <a href="<?= url('admin') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                Retour
            </a>
        </div>
    </div>
</section>

<?php if (empty($passions)): ?>
    <div class="empty-state">
        <p class="empty-state-description">Aucune passion enregistrée</p>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table class="table table-dark table-hover align-middle">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Slug</th>
                    <th>Description courte</th>
                    <th>Ordre</th>
                    <th>Visible</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($passions as $p): ?>
                    <tr>
                        <td>
                            <?php if (!empty($p['icon'])): ?><i class="<?= htmlspecialchars($p['icon']) ?> me-2 text-muted" aria-hidden="true"></i><?php endif; ?>
                            <strong><?= htmlspecialchars($p['name']) ?></strong>
                        </td>
                        <td><code><?= htmlspecialchars($p['slug']) ?></code></td>
                        <td><?= htmlspecialchars($p['short_description'] ?? '') ?></td>
                        <td class="mono-figure"><?= (int)$p['sort_order'] ?></td>
                        <td>
                            <?php if ($p['visible']): ?>
                                <span class="badge bg-success">Oui</span>
                            <?php else: ?>
                                <span class="badge">Non</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="<?= url('admin/passions/edit/' . (int)$p['id']) ?>" class="btn btn-sm btn-secondary" aria-label="Modifier">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                </a>
                                <form method="post" action="<?= url('admin/passions/delete') ?>" class="d-inline"
                                      onsubmit="return confirm('Supprimer cette passion ?');">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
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

<?php $content = ob_get_clean(); include 'layout.php'; ?>
