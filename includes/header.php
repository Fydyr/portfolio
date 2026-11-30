<?php
// Import BDD et métadonnées
include_once __DIR__ . '/db.php';
include_once __DIR__ . '/meta-config.php';
global $pdo;

// Démarrer la session (no-op si déjà démarrée par index.php)
include_once __DIR__ . '/session.php';
startSecureSession();

// Nombre de projets visibles pour le footer
$stmt = $pdo->prepare("SELECT COUNT(*) FROM projects WHERE visibilite = 1");
$stmt->execute();
$project_count = (int)$stmt->fetchColumn();

// Configuration du site
$site_title = "Enzo Fournier";

// Détecte la page courante depuis le path de l'URL
$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$requestPath = rtrim($requestPath, '/');
if ($requestPath === '' || $requestPath === '/index.php') {
    $current_page = 'index';
} elseif (preg_match('#^/project-detail/\d+#', $requestPath)) {
    $current_page = 'project-detail';
} else {
    $segments = explode('/', ltrim($requestPath, '/'));
    $current_page = $segments[0] ?: 'index';
}

$is_admin_page = ($current_page === 'admin');

// Récupérer les meta tags pour la page
if (!isset($page_meta)) {
    $page_meta = getPageMeta($current_page);
}
$page_title = isset($page_meta['title']) ? $page_meta['title'] : $site_title;

// Liens de navigation (icônes linéaires homogènes, aucun emoji)
$nav_items = [
    'index'    => ['title' => 'Accueil',  'icon' => 'bi-house',       'url' => homeUrl()],
    'about'    => ['title' => 'À propos', 'icon' => 'bi-person',      'url' => url('about')],
    'projects' => ['title' => 'Projets',  'icon' => 'bi-folder2',     'url' => url('projects')],
    'contact'  => ['title' => 'Contact',  'icon' => 'bi-envelope',    'url' => url('contact')],
];

if (isset($_SESSION['user_id'])) {
    $nav_items['admin']  = ['title' => 'Admin',       'icon' => 'bi-sliders',            'url' => url('admin')];
    $nav_items['logout'] = ['title' => 'Déconnexion', 'icon' => 'bi-box-arrow-right',    'url' => url('logout')];
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($page_title); ?></title>

    <?php renderMetaTags($page_meta); ?>

    <?php
        if (function_exists('renderJsonLd')) {
            $jsonLdContext = $jsonLdContext ?? [];
            renderJsonLd($current_page, $jsonLdContext);
        }
    ?>

    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Bootstrap Grid & Components -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons (chrome principal) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Font Awesome (compatibilité des icônes dynamiques enregistrées en base) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Typographie : IBM Plex Sans (interface) + IBM Plex Mono (repères et chiffres) -->
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=IBM+Plex+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="icon" type="image/x-icon" href="/assets/img/logo_site.ico">
    <link href="/assets/css/style.css" rel="stylesheet">
</head>

<body class="<?php echo htmlspecialchars($current_page); ?>-page<?php echo $is_admin_page ? ' is-admin' : ''; ?>">

    <header class="site-header">
        <nav class="navbar navbar-expand-lg" aria-label="Navigation principale">
            <div class="container">
                <a class="site-brand" href="<?= homeUrl() ?>">
                    <svg class="brand-mark" width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <rect x="1.5" y="1.5" width="17" height="17" rx="4" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M6.5 7.5L9.5 10L6.5 12.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M11 12.5H14" stroke="var(--accent)" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    <span class="brand-name"><?php echo htmlspecialchars($site_title); ?></span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Ouvrir le menu">
                    <i class="bi bi-list" aria-hidden="true"></i>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <?php foreach ($nav_items as $page => $item): ?>
                            <?php
                            $is_active = ($current_page === $page)
                                || ($current_page === 'project-detail' && $page === 'projects');
                            ?>
                            <li class="nav-item">
                                <a class="nav-link <?php echo $is_active ? 'active' : ''; ?>"
                                   href="<?php echo htmlspecialchars($item['url']); ?>"
                                   <?php echo $is_active ? 'aria-current="page"' : ''; ?>>
                                    <i class="bi <?php echo htmlspecialchars($item['icon']); ?> nav-icon" aria-hidden="true"></i>
                                    <span class="nav-text"><?php echo htmlspecialchars($item['title']); ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="main-content">
        <div class="container">
            <?php if (function_exists('getFlash') && $success = getFlash('success')): ?>
                <div class="alert alert-success" role="status">
                    <i class="bi bi-check-circle" aria-hidden="true"></i>
                    <span><?= htmlspecialchars($success) ?></span>
                </div>
            <?php endif; ?>

            <?php if (function_exists('getFlash') && $error = getFlash('error')): ?>
                <div class="alert alert-error" role="alert">
                    <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>
