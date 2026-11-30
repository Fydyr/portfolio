<?php ob_start(); ?>

<section class="page-head">
    <span class="section-index">Administration</span>
    <div class="page-head-row">
        <div>
            <h1>Projets</h1>
            <p class="page-head-lead">
                <?= count($projects) ?> projet<?= count($projects) > 1 ? 's' : '' ?> au total ·
                <?= count(array_filter($projects, fn($p) => (int)$p['visibilite'] === 1)) ?> visible<?= count(array_filter($projects, fn($p) => (int)$p['visibilite'] === 1)) > 1 ? 's' : '' ?>
            </p>
        </div>
        <div class="page-head-actions">
            <a href="<?= url('admin/add-project') ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                Nouveau projet
            </a>
            <a href="<?= url('admin') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                Retour
            </a>
        </div>
    </div>
</section>

<?php if (empty($projects)): ?>
    <div class="empty-state">
        <p class="empty-state-description">
            Aucun projet enregistré. <a href="<?= url('admin/add-project') ?>" class="text-accent">Créer le premier</a>
        </p>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table class="table table-dark table-hover align-middle">
            <thead>
                <tr>
                    <th>Aperçu</th>
                    <th>Titre</th>
                    <th>Technologies</th>
                    <th>Visibilité</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($projects as $project): ?>
                    <tr>
                        <td style="width: 96px;">
                            <?php if (!empty($project['img1'])): ?>
                                <img src="/assets/img/projects/<?= htmlspecialchars($project['img1']) ?>"
                                     alt="" style="width: 72px; height: 48px; object-fit: cover; border-radius: 6px; border: 1px solid var(--hairline);">
                            <?php else: ?>
                                <div style="width: 72px; height: 48px; background: var(--bg-deep); border: 1px solid var(--hairline); border-radius: 6px; display: flex; align-items: center; justify-content: center; color: var(--text-muted);">
                                    <i class="bi bi-image" aria-hidden="true"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="mono-meta me-2">#<?= (int)$project['id'] ?></span>
                            <strong class="text-primary"><?= htmlspecialchars($project['title']) ?></strong>
                            <?php if (!empty($project['link'])): ?>
                                <a href="<?= htmlspecialchars($project['link']) ?>" target="_blank" rel="noopener noreferrer"
                                   class="ms-2 text-muted" title="<?= htmlspecialchars($project['link']) ?>" aria-label="Ouvrir le lien du projet">
                                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                                </a>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <?php
                                $langs = preg_split('/[,;\/|]/', $project['languages'] ?? '');
                                foreach ($langs as $lang):
                                    $lang = trim($lang);
                                    if ($lang === '') continue;
                                ?>
                                    <span class="badge"><?= htmlspecialchars($lang) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </td>
                        <td style="width: 170px;">
                            <form action="<?= url('admin/projects') ?>" method="POST" class="d-inline">
                                <?= csrfField() ?>
                                <input type="hidden" name="projectId" value="<?= (int)$project['id'] ?>">
                                <input type="hidden" name="visible" value="0">
                                <div class="form-check form-switch mb-0 d-flex align-items-center gap-2">
                                    <input class="form-check-input" type="checkbox" name="visible" value="1"
                                           id="vis<?= (int)$project['id'] ?>"
                                           <?= (int)$project['visibilite'] === 1 ? 'checked' : '' ?>
                                           onchange="this.form.submit()">
                                    <label class="form-check-label" for="vis<?= (int)$project['id'] ?>">
                                        <?php if ((int)$project['visibilite'] === 1): ?>
                                            <span class="badge bg-success">Visible</span>
                                        <?php else: ?>
                                            <span class="badge">Masqué</span>
                                        <?php endif; ?>
                                    </label>
                                </div>
                            </form>
                        </td>
                        <td class="text-end" style="width: 140px;">
                            <div class="d-inline-flex gap-1">
                                <a href="<?= url('admin/projects/edit-project/' . (int)$project['id']) ?>"
                                   class="btn btn-sm btn-secondary" title="Modifier" aria-label="Modifier">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                </a>
                                <form action="<?= url('admin/projects') ?>" method="POST" class="d-inline"
                                      onsubmit="return confirm('Supprimer le projet \'<?= htmlspecialchars(addslashes($project['title']), ENT_QUOTES) ?>\' ? Cette action est définitive.');">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="projectId" value="<?= (int)$project['id'] ?>">
                                    <input type="hidden" name="delete" value="1">
                                    <button type="submit" class="btn btn-sm btn-danger" title="Supprimer" aria-label="Supprimer">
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
