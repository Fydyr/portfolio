        </div>
    </main>

<?php
// Compteur de visites (sert aux statistiques du panel admin)
$fichier_compteur = __DIR__ . '/../assets/docs/compteur.txt';

function lire_compteur($fichier)
{
    if (file_exists($fichier)) {
        $compteur = file_get_contents($fichier);
        return (int)$compteur;
    }
    return 0;
}

function ecrire_compteur($fichier, $nombre)
{
    file_put_contents($fichier, $nombre);
}

function est_nouveau_visiteur()
{
    if (!isset($_SESSION['visite_comptee'])) {
        $_SESSION['visite_comptee'] = true;
        return true;
    }
    return false;
}

$compteur_actuel = lire_compteur($fichier_compteur);

if (est_nouveau_visiteur()) {
    $compteur_actuel++;
    ecrire_compteur($fichier_compteur, $compteur_actuel);

    if (isset($pdo) && $pdo instanceof PDO) {
        try {
            $pdo->prepare(
                "INSERT INTO daily_visits (day, count) VALUES (CURDATE(), 1)
                 ON DUPLICATE KEY UPDATE count = count + 1"
            )->execute();
        } catch (PDOException $e) {
            // Table absente : le compteur fichier reste actif
        }
    }
}
?>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <a class="site-brand footer-brand-link" href="<?= homeUrl() ?>">
                        <svg class="brand-mark" width="18" height="18" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <rect x="1.5" y="1.5" width="17" height="17" rx="4" stroke="currentColor" stroke-width="1.5"/>
                            <path d="M6.5 7.5L9.5 10L6.5 12.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M11 12.5H14" stroke="var(--accent)" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                        <span class="brand-name"><?= htmlspecialchars($site_title) ?></span>
                    </a>
                    <p class="footer-bio">
                        Développeur backend et applications, diplômé du BUT Informatique. Basé dans les Hauts-de-France.
                    </p>
                    <p class="footer-meta">
                        <span class="mono-figure"><?= (int)$project_count ?></span> projet<?= $project_count > 1 ? 's' : '' ?> en ligne
                    </p>
                </div>

                <div class="footer-col">
                    <p class="footer-heading">Navigation</p>
                    <ul class="footer-list">
                        <li><a href="<?= homeUrl() ?>">Accueil</a></li>
                        <li><a href="<?= url('projects') ?>">Projets</a></li>
                        <li><a href="<?= url('about') ?>">À propos</a></li>
                        <li><a href="<?= url('contact') ?>">Contact</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <p class="footer-heading">Contact</p>
                    <ul class="footer-list">
                        <li>
                            <a href="mailto:enzofournier.contact@gmail.com">
                                <i class="bi bi-envelope" aria-hidden="true"></i>
                                enzofournier.contact@gmail.com
                            </a>
                        </li>
                        <li>
                            <span class="footer-static">
                                <i class="bi bi-geo-alt" aria-hidden="true"></i>
                                Hauts-de-France, France
                            </span>
                        </li>
                        <li>
                            <a href="https://github.com/Fydyr" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-github" aria-hidden="true"></i>
                                github.com/Fydyr
                            </a>
                        </li>
                        <li>
                            <a href="https://www.linkedin.com/in/enzo-fournier-2746ba2b3/" target="_blank" rel="noopener noreferrer">
                                <i class="bi bi-linkedin" aria-hidden="true"></i>
                                LinkedIn
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-bar">
                <p class="footer-copyright">
                    &copy; <?= date('Y') ?> <?= htmlspecialchars($site_title) ?> · Hébergé par <a href="https://www.ionos.fr" target="_blank" rel="noopener noreferrer">IONOS</a>
                </p>
                <div class="footer-legal-links">
                    <a href="<?= url('legal-mention') ?>">Mentions légales</a>
                    <a href="<?= url('login') ?>">Administration</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.main-content > .container > .alert').forEach(function (alert) {
                setTimeout(function () {
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-6px)';
                    setTimeout(function () { alert.remove(); }, 220);
                }, 5000);
            });
        });
    </script>
</body>

</html>
