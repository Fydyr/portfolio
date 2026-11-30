<?php
/**
 * Carte projet partagée entre la page d'accueil et /projects.
 * Attend un tableau $project contenant : id, title, img1, excerpt, tags, cats.
 */
?>
<a href="<?= url('project-detail/' . (int)$project['id']) ?>" class="project-card">
    <div class="project-image">
        <?php if (!empty($project['img1'])): ?>
            <img src="/assets/img/projects/<?= htmlspecialchars($project['img1']) ?>"
                 alt="<?= htmlspecialchars($project['title']) ?>"
                 loading="lazy" width="400" height="250">
        <?php endif; ?>
    </div>
    <div class="project-body">
        <div class="project-card-head">
            <h3 class="project-title"><?= htmlspecialchars($project['title']) ?></h3>
            <i class="bi bi-arrow-up-right project-card-arrow" aria-hidden="true"></i>
        </div>
        <p class="project-description">
            <?= htmlspecialchars($project['excerpt'] ?? '') ?>
        </p>
        <?php if (!empty($project['cats']) || !empty($project['tags'])): ?>
            <div class="project-meta">
                <?php foreach ($project['cats'] as $c): ?>
                    <span class="project-badge is-cat"><?= htmlspecialchars($c) ?></span>
                <?php endforeach; ?>
                <?php foreach ($project['tags'] as $t): ?>
                    <span class="project-badge is-tag"><?= htmlspecialchars($t) ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</a>
