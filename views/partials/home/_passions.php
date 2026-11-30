    <section class="home-section" id="passions">
        <div class="section-head">
            <div class="section-head-text">
                <span class="section-index">02</span>
                <h2 class="section-title">En dehors du code</h2>
                <p class="section-description">
                    Stratégie, réflexion et univers qui nourrissent ma pratique
                </p>
            </div>
        </div>

        <div class="passions-grid">
            <?php foreach ($passions as $p): ?>
                <button type="button" class="passion-card" data-passion="<?= htmlspecialchars($p['slug']) ?>">
                    <div class="passion-card-top">
                        <span class="passion-icon" aria-hidden="true">
                            <i class="<?= htmlspecialchars($p['icon'] ?: 'bi bi-bookmark') ?>"></i>
                        </span>
                        <i class="bi bi-arrow-right passion-arrow" aria-hidden="true"></i>
                    </div>
                    <h3 class="passion-title"><?= htmlspecialchars($p['name']) ?></h3>
                    <p class="passion-description"><?= htmlspecialchars($p['short_description'] ?? '') ?></p>
                </button>
            <?php endforeach; ?>
        </div>
    </section>
