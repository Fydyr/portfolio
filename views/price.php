<?php ob_start(); ?>

<section class="page-head enter-subtle">
    <span class="section-index">Prestations</span>
    <h1>Tarifs</h1>
    <p class="page-head-lead">
        Estimations indicatives selon la nature du projet. Chaque demande fait l'objet d'un devis précis
    </p>
</section>

<div class="legal-shell">
    <?php if (empty($prices ?? [])): ?>
        <div class="empty-state mb-4">
            <p class="empty-state-description">Aucun tarif configuré pour le moment</p>
        </div>
    <?php else: ?>
        <div class="d-grid gap-3 mb-5">
            <?php foreach ($prices as $item): ?>
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-baseline gap-3 flex-wrap mb-2">
                            <div class="d-flex align-items-center gap-3">
                                <?php if (!empty($item['icon'])): ?>
                                    <span class="skill-icon" aria-hidden="true">
                                        <i class="<?= htmlspecialchars($item['icon']) ?>"></i>
                                    </span>
                                <?php endif; ?>
                                <h2 class="mb-0" style="font-size: 18px;"><?= htmlspecialchars($item['title']) ?></h2>
                            </div>
                            <?php if (!empty($item['price'])): ?>
                                <span class="mono-figure text-accent" style="font-size: 16px;">
                                    <?= htmlspecialchars($item['price']) ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($item['description'])): ?>
                            <p class="mb-0 mt-2"><?= nl2br(htmlspecialchars($item['description'])) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h2>Informations complémentaires</h2>
        </div>
        <div class="card-body">
            <p>
                Les tarifs affichés sont des estimations de base et varient selon la complexité, les fonctionnalités demandées et les technologies retenues.
            </p>
            <p>
                Pour un devis précis, passez par le formulaire de <a href="<?= url('contact') ?>" class="text-accent">contact</a> ou écrivez à <a href="mailto:enzofournier.contact@gmail.com" class="text-accent">enzofournier.contact@gmail.com</a>.
            </p>
            <p>
                L'hébergement et le nom de domaine restent à votre charge, mais je peux accompagner leur mise en place.
            </p>
            <div class="mt-4">
                <a class="btn btn-primary" href="<?= url('contact') ?>">Me contacter</a>
            </div>
        </div>
    </div>
</div>

<?php $content = ob_get_clean();
include 'layout.php'; ?>
