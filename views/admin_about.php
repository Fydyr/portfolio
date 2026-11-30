<?php ob_start(); ?>

<section class="page-head">
    <span class="section-index">Administration</span>
    <div class="page-head-row">
        <h1>Page À propos</h1>
        <div class="page-head-actions">
            <a href="<?= url('about') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">
                Aperçu
                <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
            </a>
            <a href="<?= url('admin') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                Retour
            </a>
        </div>
    </div>
</section>

<div class="card mb-5">
    <div class="card-header">
        <h2>Contenu principal</h2>
    </div>
    <div class="card-body">
        <form method="post" action="<?= url('admin/about/save') ?>">
            <?= csrfField() ?>
            <?php foreach ($settingsDef as $key => $def):
                $value = $stored[$key]['value'] ?? '';
                $rows  = $def['markdown'] ? 10 : 3;
            ?>
                <div class="mb-4">
                    <label class="form-label d-flex align-items-center gap-2" for="setting-<?= htmlspecialchars($key) ?>">
                        <span><?= htmlspecialchars($def['label']) ?></span>
                        <?php if (!empty($def['markdown'])): ?>
                            <span class="badge bg-info">Markdown</span>
                        <?php endif; ?>
                    </label>
                    <textarea id="setting-<?= htmlspecialchars($key) ?>" name="<?= htmlspecialchars($key) ?>"
                              class="form-control<?= !empty($def['markdown']) ? ' code-textarea' : '' ?>"
                              rows="<?= $rows ?>"><?= htmlspecialchars($value) ?></textarea>
                    <?php if (!empty($def['hint'])): ?>
                        <div class="form-text"><?= htmlspecialchars($def['hint']) ?></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </form>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center gap-3 flex-wrap mb-3">
    <h2 class="mb-0">Sections « Ce que je cherche »</h2>
    <a href="<?= url('admin/about/section/add') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg" aria-hidden="true"></i>
        Nouvelle section
    </a>
</div>

<?php if (empty($sections)): ?>
    <div class="empty-state">
        <p class="empty-state-description">Aucune section configurée</p>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table class="table table-dark table-hover align-middle">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Slug</th>
                    <th>Ordre</th>
                    <th>Visible</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($sections as $s): ?>
                    <tr>
                        <td>
                            <?php if (!empty($s['icon'])): ?><i class="<?= htmlspecialchars($s['icon']) ?> me-2 text-muted" aria-hidden="true"></i><?php endif; ?>
                            <strong><?= htmlspecialchars($s['title']) ?></strong>
                        </td>
                        <td><code><?= htmlspecialchars($s['slug']) ?></code></td>
                        <td class="mono-figure"><?= (int)$s['sort_order'] ?></td>
                        <td>
                            <?php if ($s['visible']): ?>
                                <span class="badge bg-success">Oui</span>
                            <?php else: ?>
                                <span class="badge">Non</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="<?= url('admin/about/section/edit/' . (int)$s['id']) ?>" class="btn btn-sm btn-secondary" aria-label="Modifier">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                </a>
                                <form method="post" action="<?= url('admin/about/section/delete') ?>" class="d-inline"
                                      onsubmit="return confirm('Supprimer cette section ?');">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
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
