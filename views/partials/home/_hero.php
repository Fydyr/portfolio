<?php
// Aperçu des principales compétences et du projet mis en avant pour le panneau technique
$featuredProject = !empty($recentProjects) ? $recentProjects[0] : null;
$topSkills = [];
foreach (($skillsByCategory ?? []) as $list) {
    foreach ($list as $s) {
        if (count($topSkills) < 5) {
            $topSkills[] = $s['name'];
        }
    }
}
?>
    <section class="hero-section enter-subtle">
        <div class="hero-grid">
            <div class="hero-copy">
                <div class="hero-eyebrow">
                    <span class="accent-dot" aria-hidden="true"></span>
                    <span>Enzo Fournier · Hauts-de-France</span>
                </div>

                <h1 class="hero-title">
                    Développeur backend et applications web
                </h1>

                <p class="hero-subtitle">
                    Diplômé du BUT Informatique à l'IUT de Calais. Je conçois des APIs, des bases de données et des applications web déployées en production.
                </p>

                <div class="hero-actions">
                    <a href="<?= url('projects') ?>" class="btn btn-primary btn-hero">
                        Voir les projets
                        <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    </a>
                    <a href="<?= url('contact') ?>" class="btn btn-secondary btn-hero">
                        Me contacter
                    </a>
                </div>

                <div class="hero-links">
                    <a href="https://github.com/Fydyr" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-github" aria-hidden="true"></i>
                        GitHub
                    </a>
                    <a href="https://www.linkedin.com/in/enzo-fournier-2746ba2b3/" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-linkedin" aria-hidden="true"></i>
                        LinkedIn
                    </a>
                    <a href="/assets/docs/mon_cv.pdf" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-file-earmark-text" aria-hidden="true"></i>
                        CV (PDF)
                    </a>
                </div>
            </div>

            <aside class="hero-panel" aria-label="Fiche technique">
                <div class="hero-panel-bar">
                    <span>profil.manifest</span>
                    <span class="hero-panel-status">
                        <span class="status-dot-static" aria-hidden="true"></span>
                        Ouvert au CDI
                    </span>
                </div>

                <div class="hero-panel-body">
                    <ul class="manifest-rows">
                        <li class="manifest-row">
                            <span class="manifest-key">spécialité</span>
                            <span class="manifest-val">Backend, APIs REST, DevOps</span>
                        </li>
                        <li class="manifest-row">
                            <span class="manifest-key">diplôme</span>
                            <span class="manifest-val">BUT Informatique · IUT de Calais (2026)</span>
                        </li>
                        <?php if (!empty($topSkills)): ?>
                            <li class="manifest-row">
                                <span class="manifest-key">stack</span>
                                <span class="manifest-val"><?= htmlspecialchars(implode(', ', $topSkills)) ?></span>
                            </li>
                        <?php endif; ?>
                        <?php if ($featuredProject): ?>
                            <li class="manifest-row">
                                <span class="manifest-key">à la une</span>
                                <span class="manifest-val">
                                    <a href="<?= url('project-detail/' . (int)$featuredProject['id']) ?>">
                                        <?= htmlspecialchars($featuredProject['title']) ?>
                                    </a>
                                </span>
                            </li>
                        <?php endif; ?>
                    </ul>

                    <div class="hero-metrics">
                        <div class="hero-metric">
                            <span class="hero-metric-value"><?= (int)$age ?></span>
                            <span class="hero-metric-label">Ans</span>
                        </div>
                        <a href="#langages" class="hero-metric">
                            <span class="hero-metric-value"><?= (int)$languageCount ?></span>
                            <span class="hero-metric-label">Langages</span>
                        </a>
                        <a href="<?= url('projects') ?>" class="hero-metric">
                            <span class="hero-metric-value"><?= (int)($projectCount ?? 0) ?></span>
                            <span class="hero-metric-label">Projets visibles</span>
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </section>
