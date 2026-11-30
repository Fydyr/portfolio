    <section class="home-section" id="projets">
        <div class="section-head">
            <div class="section-head-text">
                <span class="section-index">03</span>
                <h2 class="section-title">Projets à la une</h2>
                <p class="section-description">
                    Sélection de travaux récents, du backend aux applications complètes
                </p>
            </div>
            <?php if (!empty($recentProjects)): ?>
                <a href="<?= url('projects') ?>" class="section-link">
                    Voir tous les projets
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            <?php endif; ?>
        </div>

        <?php if (empty($recentProjects)): ?>
            <div class="empty-state">
                <p class="empty-state-description">Aucun projet publié pour le moment</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($recentProjects as $project): ?>
                    <div class="col-md-6 col-lg-4">
                        <?php partial('_project_card', ['project' => $project]); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
