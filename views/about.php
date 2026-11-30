<?php ob_start(); ?>

<section class="page-head enter-subtle">
    <span class="section-index">01 · Profil</span>
    <div class="page-head-row">
        <div>
            <h1>Enzo Fournier</h1>
            <p class="page-head-lead">
                <?= $heroSubtitle ?>
            </p>
        </div>
        <div class="page-head-actions">
            <?php if ($hasCv): ?>
                <a href="/assets/docs/mon_cv.pdf" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                    <i class="bi bi-download" aria-hidden="true"></i>
                    Mon CV
                </a>
            <?php endif; ?>
            <a href="<?= url('contact') ?>" class="btn btn-secondary">
                Me contacter
            </a>
        </div>
    </div>

    <div class="about-stats-row">
        <div class="about-stat">
            <strong><?= (int)$projectsCount ?></strong>
            <span>projets visibles</span>
        </div>
        <div class="about-stat">
            <strong><?= (int)$skillsCount ?></strong>
            <span>compétences</span>
        </div>
        <div class="about-stat">
            <strong><?= (int)$passionsCount ?></strong>
            <span>centres d'intérêt</span>
        </div>
        <div class="about-stat ms-md-auto">
            <a href="https://github.com/<?= rawurlencode($githubUser) ?>" target="_blank" rel="noopener noreferrer" class="section-link">
                <i class="bi bi-github" aria-hidden="true"></i>
                github.com/<?= htmlspecialchars($githubUser) ?>
            </a>
        </div>
    </div>
</section>

<?php if (!empty($bioHtml)): ?>
    <section class="about-section">
        <div class="about-section-head">
            <div>
                <span class="section-index">02</span>
                <h2>Parcours et approche</h2>
            </div>
        </div>
        <div class="card">
            <div class="card-body">
                <div class="section-text">
                    <?= $bioHtml ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if (!empty($sections)): ?>
    <section class="about-section">
        <div class="about-section-head">
            <div>
                <span class="section-index">03</span>
                <h2>Ce que je cherche</h2>
            </div>
        </div>
        <div class="row g-4">
            <?php foreach ($sections as $sec): ?>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="skill-card-head">
                                <?php if (!empty($sec['icon'])): ?>
                                    <span class="skill-icon" aria-hidden="true">
                                        <i class="<?= htmlspecialchars($sec['icon']) ?>"></i>
                                    </span>
                                <?php endif; ?>
                                <h3 class="skill-title"><?= htmlspecialchars($sec['title']) ?></h3>
                            </div>
                            <div class="card-text mt-2">
                                <?= !empty($sec['is_markdown'])
                                    ? renderMarkdown($sec['content'] ?? '')
                                    : nl2br(htmlspecialchars($sec['content'] ?? '')) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php
$renderReposGrid = function (array $repos, string $fallbackLogin) {
    if (empty($repos)) { ?>
        <div class="empty-repos">
            <p class="mb-2">Impossible de récupérer les dépôts GitHub pour le moment.</p>
            <a href="https://github.com/<?= htmlspecialchars($fallbackLogin) ?>" target="_blank" rel="noopener noreferrer" class="section-link">
                Voir directement sur GitHub
                <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
            </a>
        </div>
    <?php return; }
    ?>
    <div class="repo-grid">
        <?php foreach ($repos as $r): ?>
            <a href="<?= htmlspecialchars($r['html_url']) ?>" target="_blank" rel="noopener noreferrer" class="repo-card">
                <h4>
                    <span><?= htmlspecialchars($r['name']) ?></span>
                    <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                </h4>
                <p class="repo-desc">
                    <?= htmlspecialchars($r['description'] ?: 'Aucune description') ?>
                </p>
                <div class="repo-meta">
                    <?php if (!empty($r['language'])): ?>
                        <span><span class="lang-dot" aria-hidden="true"></span><?= htmlspecialchars($r['language']) ?></span>
                    <?php endif; ?>
                    <span><?= (int)$r['stars'] ?> ★</span>
                    <span><?= (int)$r['forks'] ?> forks</span>
                    <?php if (!empty($r['pushed_at'])): ?>
                        <span class="ms-auto" title="<?= htmlspecialchars($r['pushed_at']) ?>">
                            <?= date('d/m/Y', strtotime($r['pushed_at'])) ?>
                        </span>
                    <?php endif; ?>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php };
?>

<?php if (!empty($githubOrg)): ?>
    <section class="about-section">
        <div class="about-section-head">
            <div>
                <span class="section-index">04</span>
                <h2><?= !empty($githubOrgLabel) ? htmlspecialchars($githubOrgLabel) : 'Projet principal' ?></h2>
            </div>
            <a href="https://github.com/<?= rawurlencode($githubOrg) ?>" target="_blank" rel="noopener noreferrer" class="section-link">
                github.com/<?= htmlspecialchars($githubOrg) ?>
                <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
            </a>
        </div>
        <?php $renderReposGrid($orgRepos, $githubOrg); ?>
    </section>
<?php endif; ?>

<section class="about-section">
    <div class="about-section-head">
        <div>
            <span class="section-index"><?= !empty($githubOrg) ? '05' : '04' ?></span>
            <h2>Activité GitHub récente</h2>
        </div>
        <a href="https://github.com/<?= rawurlencode($githubUser) ?>" target="_blank" rel="noopener noreferrer" class="section-link">
            Voir le profil
            <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
        </a>
    </div>
    <?php $renderReposGrid($repos, $githubUser); ?>
</section>

<?php $content = ob_get_clean();
include 'layout.php'; ?>
