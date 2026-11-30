<?php ob_start();

// Calcul dynamique de l'âge
$birthDate = new DateTime('2005-03-15');
$today = new DateTime();
$age = $today->diff($birthDate)->y;

$categories       = $categories       ?? [];
$skillsByCategory = $skillsByCategory ?? [];
$passions         = $passions         ?? [];
$languageCount    = $languageCount    ?? 0;
$recentProjects   = $recentProjects   ?? [];

$allSkills = [];
foreach ($skillsByCategory as $list) {
    foreach ($list as $s) {
        $allSkills[] = $s;
    }
}
?>
<?php
partial('home/_hero', compact('age', 'languageCount', 'projectCount', 'recentProjects', 'categories', 'skillsByCategory'));
echo "\n";
partial('home/_stack', compact('categories', 'skillsByCategory'));
echo "\n";
partial('home/_passions', compact('passions'));
echo "\n";
partial('home/_projets', compact('recentProjects'));
echo "\n";
partial('home/_formation');
echo "\n";
partial('home/_cta');
echo "\n";
partial('home/_modales');
echo "\n";
?>
    <script id="tech-data" type="application/json">
        <?php
            $techJs = [];
            foreach ($allSkills as $s) {
                $techJs[$s['slug']] = [
                    'name'        => $s['name'],
                    'description' => $s['description'] ?? '',
                    'type'        => $s['type'] ?? '',
                    'level'       => $s['level'] ?? '',
                    'features'    => $s['features_decoded'] ?? [],
                    'icon'        => $s['icon'] ?: 'bi bi-code-slash',
                    'docUrl'      => $s['doc_url'] ?? '#',
                ];
            }
            echo json_encode($techJs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
        ?>
    </script>

    <script id="passions-data" type="application/json">
        <?php
            $passionJs = [];
            foreach ($passions as $p) {
                $passionJs[$p['slug']] = [
                    'name'        => $p['name'],
                    'description' => $p['long_description'] ?? '',
                    'icon'        => $p['icon'] ?: 'bi bi-bookmark',
                    'likes'       => $p['likes_decoded'] ?? [],
                    'why'         => $p['why'] ?? '',
                ];
            }
            echo json_encode($passionJs, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
        ?>
    </script>

    <script src="/assets/js/home.js" defer></script>

<?php $content = ob_get_clean();
include 'layout.php'; ?>
