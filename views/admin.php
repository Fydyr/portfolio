<?php
ob_start();

function fmtBytes($n) {
    if ($n === null) return '-';
    if ($n < 1024) return $n . ' o';
    if ($n < 1024 * 1024) return number_format($n / 1024, 1, ',', ' ') . ' Ko';
    return number_format($n / (1024 * 1024), 1, ',', ' ') . ' Mo';
}
?>

<section class="page-head enter-subtle">
    <span class="section-index">Administration</span>
    <div class="page-head-row">
        <div>
            <h1>Tableau de bord</h1>
            <p class="page-head-lead">Vue d'ensemble du contenu, de l'audience et des réglages du portfolio</p>
        </div>
        <div class="page-head-actions">
            <a href="<?= url('admin/add-project') ?>" class="btn btn-primary">
                <i class="bi bi-plus-lg" aria-hidden="true"></i>
                Nouveau projet
            </a>
            <a href="<?= homeUrl() ?>" class="btn btn-secondary" target="_blank" rel="noopener noreferrer">
                Voir le site
                <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</section>

<!-- 4 indicateurs compacts (chiffres uniquement) -->
<section class="admin-stats-grid" aria-label="Indicateurs clés">
    <a href="<?= url('admin/projects') ?>" class="stat-tile">
        <span class="stat-tile-label">Projets</span>
        <span class="stat-tile-value"><?= (int)$stats['projects_total'] ?></span>
        <span class="stat-tile-sub"><?= (int)$stats['projects_visible'] ?> visibles · <?= (int)$stats['projects_hidden'] ?> masqués</span>
    </a>

    <div class="stat-tile">
        <span class="stat-tile-label">Visites totales</span>
        <span class="stat-tile-value"><?= number_format((int)$stats['visitors'], 0, ',', ' ') ?></span>
        <span class="stat-tile-sub"><?= number_format((int)($visits30d ?? 0), 0, ',', ' ') ?> sur 30 jours</span>
    </div>

    <a href="<?= url('admin/skills') ?>" class="stat-tile">
        <span class="stat-tile-label">Compétences</span>
        <span class="stat-tile-value"><?= (int)$stats['skills_total'] ?></span>
        <span class="stat-tile-sub"><?= (int)$stats['skill_cats_total'] ?> catégories · <?= (int)$stats['passions_total'] ?> passions</span>
    </a>

    <a href="<?= url('admin/cv') ?>" class="stat-tile">
        <span class="stat-tile-label">CV PDF</span>
        <span class="stat-tile-value"><?= !empty($stats['cv_size']) ? fmtBytes($stats['cv_size']) : 'Absent' ?></span>
        <span class="stat-tile-sub">
            <?= !empty($stats['cv_modified']) ? 'MAJ ' . date('d/m/Y', $stats['cv_modified']) : 'Aucun fichier' ?>
        </span>
    </a>
</section>

<!-- Graphique principal (2/3) + Liste & Système (1/3) -->
<section class="admin-main-grid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h2>Visites sur 30 jours</h2>
            <span class="mono-meta">Quotidien</span>
        </div>
        <div class="card-body">
            <div class="admin-chart-meta">
                <div>
                    <div class="admin-chart-kpi-label">7 derniers jours</div>
                    <div class="admin-chart-kpi-val is-accent">
                        <?= number_format((int)($visits7d ?? 0), 0, ',', ' ') ?>
                    </div>
                </div>
                <div>
                    <div class="admin-chart-kpi-label">30 derniers jours</div>
                    <div class="admin-chart-kpi-val">
                        <?= number_format((int)($visits30d ?? 0), 0, ',', ' ') ?>
                    </div>
                </div>
                <div class="ms-auto">
                    <div class="admin-chart-kpi-label">Compteur global</div>
                    <div class="admin-chart-kpi-val">
                        <?= number_format((int)$stats['visitors'], 0, ',', ' ') ?>
                    </div>
                </div>
            </div>

            <div style="position: relative; height: 300px;">
                <canvas id="visitsChart"></canvas>
            </div>

            <?php if (empty($visitsByDay) || array_sum($visitsByDay) === 0): ?>
                <p class="text-muted text-center mt-4 mb-0" style="font-size: 13px;">
                    Aucune visite enregistrée sur les 30 derniers jours.
                </p>
            <?php endif; ?>
        </div>
    </div>

    <div class="d-grid gap-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h2>Derniers projets</h2>
                <a href="<?= url('admin/projects') ?>" class="mono-meta">Tous</a>
            </div>
            <div class="card-body">
                <?php if (empty($latestProjects)): ?>
                    <p class="text-muted mb-0" style="font-size: 14px;">Aucun projet enregistré.</p>
                <?php else: ?>
                    <ul class="admin-recent-list">
                        <?php foreach ($latestProjects as $p): ?>
                            <li class="admin-recent-item">
                                <div class="admin-recent-title">
                                    <span class="mono-meta">#<?= (int)$p['id'] ?></span>
                                    <span class="text-truncate"><?= htmlspecialchars($p['title']) ?></span>
                                    <?php if ((int)$p['visibilite'] === 1): ?>
                                        <span class="badge bg-success">Visible</span>
                                    <?php else: ?>
                                        <span class="badge">Masqué</span>
                                    <?php endif; ?>
                                </div>
                                <a href="<?= url('admin/projects/edit-project/' . (int)$p['id']) ?>" class="btn btn-sm btn-secondary" aria-label="Modifier <?= htmlspecialchars($p['title']) ?>">
                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>Système</h2>
            </div>
            <div class="card-body">
                <ul class="manifest-rows mb-0">
                    <li class="manifest-row">
                        <span class="manifest-key">admins</span>
                        <span class="manifest-val mono-figure"><?= (int)$stats['users_total'] ?></span>
                    </li>
                    <li class="manifest-row">
                        <span class="manifest-key">php</span>
                        <span class="manifest-val mono-figure"><?= htmlspecialchars(PHP_VERSION) ?></span>
                    </li>
                    <li class="manifest-row">
                        <span class="manifest-key">tarifs</span>
                        <span class="manifest-val mono-figure"><?= (int)$stats['prices_total'] ?></span>
                    </li>
                    <li class="manifest-row">
                        <span class="manifest-key">migration</span>
                        <span class="manifest-val">
                            <?php if (!empty($stats['last_migration'])): ?>
                                <code><?= htmlspecialchars($stats['last_migration']['filename']) ?></code>
                                <div class="mono-meta mt-1"><?= htmlspecialchars($stats['last_migration']['applied_at']) ?></div>
                            <?php else: ?>
                                <span class="text-muted">Aucune</span>
                            <?php endif; ?>
                        </span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Gestion -->
<section>
    <h2 class="mb-4">Gestion du site</h2>
    <div class="admin-links-grid">
        <a href="<?= url('admin/projects') ?>" class="admin-link-card">
            <span class="admin-link-icon" aria-hidden="true"><i class="bi bi-folder2"></i></span>
            <div>
                <p class="admin-link-title">Projets</p>
                <p class="admin-link-desc">Modifier, masquer ou supprimer</p>
            </div>
        </a>

        <a href="<?= url('admin/featured') ?>" class="admin-link-card">
            <span class="admin-link-icon" aria-hidden="true"><i class="bi bi-pin-angle"></i></span>
            <div>
                <p class="admin-link-title">Projets à la une</p>
                <p class="admin-link-desc">Ordre affiché sur l'accueil</p>
            </div>
        </a>

        <a href="<?= url('admin/add-project') ?>" class="admin-link-card">
            <span class="admin-link-icon" aria-hidden="true"><i class="bi bi-plus-lg"></i></span>
            <div>
                <p class="admin-link-title">Ajouter un projet</p>
                <p class="admin-link-desc">Nouvelle fiche et galerie</p>
            </div>
        </a>

        <a href="<?= url('admin/skills') ?>" class="admin-link-card">
            <span class="admin-link-icon" aria-hidden="true"><i class="bi bi-code-slash"></i></span>
            <div>
                <p class="admin-link-title">Compétences</p>
                <p class="admin-link-desc">Catégories et technologies</p>
            </div>
        </a>

        <a href="<?= url('admin/passions') ?>" class="admin-link-card">
            <span class="admin-link-icon" aria-hidden="true"><i class="bi bi-bookmark"></i></span>
            <div>
                <p class="admin-link-title">Passions</p>
                <p class="admin-link-desc">Cartes et modales de l'accueil</p>
            </div>
        </a>

        <a href="<?= url('admin/about') ?>" class="admin-link-card">
            <span class="admin-link-icon" aria-hidden="true"><i class="bi bi-person"></i></span>
            <div>
                <p class="admin-link-title">Page À propos</p>
                <p class="admin-link-desc">Bio, sections et dépôts GitHub</p>
            </div>
        </a>

        <a href="<?= url('admin/prices') ?>" class="admin-link-card">
            <span class="admin-link-icon" aria-hidden="true"><i class="bi bi-tag"></i></span>
            <div>
                <p class="admin-link-title">Tarifs</p>
                <p class="admin-link-desc">Prestations et estimations</p>
            </div>
        </a>

        <a href="<?= url('admin/cv') ?>" class="admin-link-card">
            <span class="admin-link-icon" aria-hidden="true"><i class="bi bi-file-earmark-pdf"></i></span>
            <div>
                <p class="admin-link-title">CV PDF</p>
                <p class="admin-link-desc">Téléverser ou remplacer le fichier</p>
            </div>
        </a>

        <a href="<?= url('admin/account') ?>" class="admin-link-card">
            <span class="admin-link-icon" aria-hidden="true"><i class="bi bi-shield-lock"></i></span>
            <div>
                <p class="admin-link-title">Compte</p>
                <p class="admin-link-desc">Mot de passe et codes de secours</p>
            </div>
        </a>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    (function () {
        const canvas = document.getElementById('visitsChart');
        if (!canvas || typeof Chart === 'undefined') return;

        const raw = <?= json_encode($visitsByDay ?? [], JSON_UNESCAPED_UNICODE) ?>;
        const labels = Object.keys(raw).map(d => {
            const [, m, day] = d.split('-');
            return `${day}/${m}`;
        });
        const values = Object.values(raw);

        const cs = getComputedStyle(document.documentElement);
        const accent    = cs.getPropertyValue('--accent').trim() || '#e09145';
        const textMuted = cs.getPropertyValue('--text-muted').trim() || '#788192';
        const surface   = cs.getPropertyValue('--surface').trim() || '#151821';
        const gridColor = 'rgba(238, 240, 244, 0.06)';

        const ctx = canvas.getContext('2d');
        const grad = ctx.createLinearGradient(0, 0, 0, 300);
        grad.addColorStop(0, 'rgba(224, 145, 69, 0.16)');
        grad.addColorStop(1, 'rgba(224, 145, 69, 0.0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Visites',
                    data: values,
                    borderColor: accent,
                    backgroundColor: grad,
                    borderWidth: 2,
                    tension: 0.3,
                    fill: true,
                    pointRadius: 2,
                    pointHoverRadius: 5,
                    pointBackgroundColor: accent,
                    pointBorderColor: surface,
                    pointBorderWidth: 1.5,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0b0d11',
                        titleColor: '#eef0f4',
                        bodyColor: '#a3aab8',
                        borderColor: 'rgba(238, 240, 244, 0.14)',
                        borderWidth: 1,
                        padding: 10,
                        cornerRadius: 8,
                        titleFont: { family: 'IBM Plex Mono, monospace', size: 12 },
                        bodyFont: { family: 'IBM Plex Mono, monospace', size: 12 },
                        callbacks: {
                            label: function (ctx) {
                                const v = ctx.parsed.y;
                                return ` ${v} visite${v > 1 ? 's' : ''}`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { color: gridColor, drawBorder: false },
                        ticks: {
                            color: textMuted,
                            maxRotation: 0,
                            autoSkip: true,
                            maxTicksLimit: 10,
                            font: { family: 'IBM Plex Mono, monospace', size: 11 }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: gridColor, drawBorder: false },
                        ticks: {
                            color: textMuted,
                            precision: 0,
                            font: { family: 'IBM Plex Mono, monospace', size: 11 }
                        }
                    }
                }
            }
        });
    })();
</script>

<?php $content = ob_get_clean(); include 'layout.php'; ?>
