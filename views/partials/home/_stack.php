    <section class="home-section" id="langages">
        <div class="section-head">
            <div class="section-head-text">
                <span class="section-index">01</span>
                <h2 class="section-title">Stack technique</h2>
                <p class="section-description">
                    Langages, frameworks et outils utilisés au quotidien. Cliquez sur une technologie pour voir son usage
                </p>
            </div>
        </div>

        <div class="skills-grid">
            <?php foreach ($categories as $cat): ?>
                <div class="skill-card">
                    <div class="skill-card-head">
                        <span class="skill-icon" aria-hidden="true">
                            <i class="<?= htmlspecialchars($cat['icon'] ?: 'bi bi-code-slash') ?>"></i>
                        </span>
                        <h3 class="skill-title"><?= htmlspecialchars($cat['name']) ?></h3>
                    </div>
                    <?php if (!empty($cat['description'])): ?>
                        <p class="skill-desc"><?= htmlspecialchars($cat['description']) ?></p>
                    <?php endif; ?>
                    <div class="skill-tags">
                        <?php foreach (($skillsByCategory[(int)$cat['id']] ?? []) as $skill): ?>
                            <button type="button" class="tech-badge" data-tech="<?= htmlspecialchars($skill['slug']) ?>">
                                <?= htmlspecialchars($skill['name']) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
