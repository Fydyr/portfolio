<?php ob_start(); ?>

<?php
$images = $project['images'] ?? [];
$projectCats = array_filter(array_map('trim', preg_split('/[,;\/|]/', $project['categories'] ?? '')));
$projectLangs = array_filter(array_map('trim', preg_split('/[,;\/|]/', $project['languages'] ?? '')));
?>

<div class="project-detail-shell enter-subtle">
    <nav class="back-nav" aria-label="Fil d'Ariane">
        <a href="<?= url('projects') ?>" class="btn-back">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            Retour aux projets
        </a>
    </nav>

    <header class="page-head">
        <span class="section-index">Projet #<?= (int)$project['id'] ?><?= !empty($projectCats) ? ' · ' . htmlspecialchars(implode(', ', $projectCats)) : '' ?></span>
        <div class="page-head-row">
            <h1><?= htmlspecialchars($project['title']) ?></h1>
            <?php if (!empty($project['link'])): ?>
                <div class="page-head-actions">
                    <a href="<?= htmlspecialchars($project['link']) ?>" class="btn btn-primary" target="_blank" rel="noopener noreferrer">
                        Voir en ligne
                        <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </header>

    <?php if (!empty($images)): ?>
        <div class="project-image-main" onclick="openLightbox(0)" role="button" tabindex="0"
             onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(0);}"
             aria-label="Agrandir l'image principale">
            <img src="/assets/img/projects/<?= htmlspecialchars($images[0]) ?>"
                 alt="<?= htmlspecialchars($project['title']) ?>">
        </div>
    <?php endif; ?>

    <div class="content-section">
        <span class="section-index">01</span>
        <h2>Présentation</h2>
        <div class="section-text">
            <?php
            if (!empty($project['is_markdown'])) {
                require_once __DIR__ . '/../includes/settings.php';
                echo renderMarkdown($project['description'] ?? '');
            } else {
                echo nl2br(htmlspecialchars($project['description'] ?? ''));
            }
            ?>
        </div>
    </div>

    <?php if (!empty($projectLangs)): ?>
        <div class="content-section">
            <span class="section-index">02</span>
            <h2>Technologies utilisées</h2>
            <div class="tech-stack">
                <?php foreach ($projectLangs as $tech): ?>
                    <span class="tech-tag"><?= htmlspecialchars($tech) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (count($images) > 1): ?>
        <div class="content-section">
            <span class="section-index">03</span>
            <h2>Captures</h2>
            <div class="gallery-grid">
                <?php foreach ($images as $i => $img): ?>
                    <div class="gallery-item" onclick="openLightbox(<?= (int)$i ?>)" role="button" tabindex="0"
                         onkeydown="if(event.key==='Enter'||event.key===' '){event.preventDefault();openLightbox(<?= (int)$i ?>);}"
                         aria-label="Agrandir l'image <?= $i + 1 ?>">
                        <img src="/assets/img/projects/<?= htmlspecialchars($img) ?>"
                             alt="<?= htmlspecialchars($project['title']) ?> — capture <?= $i + 1 ?>"
                             loading="lazy" decoding="async">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="project-actions">
        <?php if (!empty($project['link'])): ?>
            <a href="<?= htmlspecialchars($project['link']) ?>" class="btn btn-primary" target="_blank" rel="noopener noreferrer">
                Voir le projet en ligne
                <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
            </a>
        <?php endif; ?>
        <a href="<?= url('projects') ?>" class="btn btn-secondary">
            Tous les projets
        </a>
    </div>
</div>

<!-- Lightbox -->
<div id="lightbox" class="lightbox" role="dialog" aria-modal="true" aria-label="Galerie d'images">
    <button type="button" class="lightbox-btn close" onclick="closeLightbox()" aria-label="Fermer">
        <i class="bi bi-x-lg" aria-hidden="true"></i>
    </button>
    <?php if (count($images) > 1): ?>
        <button type="button" class="lightbox-btn prev" onclick="prevImage()" aria-label="Image précédente">
            <i class="bi bi-chevron-left" aria-hidden="true"></i>
        </button>
        <button type="button" class="lightbox-btn next" onclick="nextImage()" aria-label="Image suivante">
            <i class="bi bi-chevron-right" aria-hidden="true"></i>
        </button>
    <?php endif; ?>
    <img id="lightbox-img" src="" alt="">
</div>

<script>
    const images = <?= json_encode(array_values($images), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    let currentIndex = 0;

    function openLightbox(index) {
        if (!images.length) return;
        currentIndex = index;
        const lightbox = document.getElementById('lightbox');
        const lightboxImg = document.getElementById('lightbox-img');
        lightboxImg.src = `/assets/img/projects/${encodeURIComponent(images[index])}`;
        lightbox.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        document.getElementById('lightbox').style.display = 'none';
        document.body.style.overflow = '';
    }

    function prevImage() {
        currentIndex = (currentIndex - 1 + images.length) % images.length;
        openLightbox(currentIndex);
    }

    function nextImage() {
        currentIndex = (currentIndex + 1) % images.length;
        openLightbox(currentIndex);
    }

    document.getElementById('lightbox').addEventListener('click', (e) => {
        if (e.target.id === 'lightbox') closeLightbox();
    });

    document.addEventListener('keydown', (e) => {
        if (document.getElementById('lightbox').style.display === 'flex') {
            if (e.key === 'ArrowLeft') prevImage();
            if (e.key === 'ArrowRight') nextImage();
            if (e.key === 'Escape') closeLightbox();
        }
    });
</script>

<?php $content = ob_get_clean();
include 'layout.php'; ?>
