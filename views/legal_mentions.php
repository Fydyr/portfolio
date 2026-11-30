<?php ob_start(); ?>

<section class="page-head enter-subtle">
    <span class="section-index">Informations légales</span>
    <h1>Mentions légales</h1>
    <p class="page-head-lead">
        Éditeur, hébergement, données personnelles et droits applicables à ce site
    </p>
</section>

<div class="legal-shell">
    <section class="legal-block">
        <h2>Éditeur du site</h2>
        <p>
            <strong>Enzo Fournier</strong> — Directeur de la publication<br>
            Email : <a href="mailto:enzofournier.contact@gmail.com" class="text-accent">enzofournier.contact@gmail.com</a>
        </p>
    </section>

    <section class="legal-block">
        <h2>Hébergement</h2>
        <p>
            <strong>IONOS SARL</strong><br>
            7 place de la Gare, 57200 Sarreguemines, France<br>
            <a href="https://www.ionos.fr" target="_blank" rel="noopener noreferrer" class="text-accent">https://www.ionos.fr</a>
        </p>
    </section>

    <section class="legal-block">
        <h2>Propriété intellectuelle</h2>
        <p>
            L'ensemble de ce site relève de la législation française et internationale sur le droit d'auteur et la propriété intellectuelle. Tous les droits de reproduction sont réservés, y compris pour les documents téléchargeables et les représentations iconographiques et photographiques.
        </p>
        <div class="legal-callout">
            La reproduction de tout ou partie de ce site sur un support électronique quel qu'il soit est interdite sans autorisation expresse du directeur de la publication.
        </div>
    </section>

    <section class="legal-block">
        <h2>Protection des données personnelles</h2>
        <p>
            Ce site limite la collecte de données au strict minimum. Les seules données traitées sont :
        </p>
        <ul class="section-text mb-3">
            <li><strong>Compteur de visiteurs :</strong> statistique globale et anonyme conservée côté serveur, sans information personnelle identifiable.</li>
            <li><strong>Formulaire de contact :</strong> nom, email et message, uniquement lorsque vous choisissez d'envoyer un message, conservés le temps de traiter votre demande.</li>
            <li><strong>Journaux d'authentification admin :</strong> adresse IP et identifiant lors des tentatives de connexion à l'administration, conservés 24 heures à des fins de sécurité (limitation de tentatives). Aucune IP n'est enregistrée lors de la navigation publique.</li>
        </ul>
        <p>
            Responsable du traitement : <strong>Enzo Fournier</strong>. Conformément au RGPD, vous disposez d'un droit d'accès, de rectification et de suppression en écrivant à <a href="mailto:enzofournier.contact@gmail.com" class="text-accent">enzofournier.contact@gmail.com</a>.
        </p>
    </section>

    <section class="legal-block">
        <h2>Cookies</h2>
        <p>
            Ce site n'utilise aucun cookie publicitaire ni outil tiers de mesure d'audience. Seul un cookie technique de session (<code>PHPSESSID</code>) est utilisé pour le fonctionnement du compteur de session et de l'administration ; il expire à la fermeture du navigateur et ne contient aucune donnée personnelle.
        </p>
    </section>

    <section class="legal-block">
        <h2>Limitation de responsabilité</h2>
        <p>
            Les informations publiées sur ce site sont mises à jour régulièrement mais peuvent contenir des inexactitudes ou des omissions. Enzo Fournier ne peut être tenu responsable des dommages résultant de l'utilisation des informations ou documents disponibles sur ce site.
        </p>
    </section>

    <section class="legal-block">
        <h2>Droit applicable</h2>
        <p>
            Les présentes mentions légales sont régies par le droit français. En cas de litige, les tribunaux français sont seuls compétents.
        </p>
        <p class="mono-meta mt-4">Dernière mise à jour : 19 juin 2026</p>
    </section>

    <div class="mt-4">
        <a href="<?= homeUrl() ?>" class="btn btn-secondary">
            <i class="bi bi-arrow-left" aria-hidden="true"></i>
            Retour à l'accueil
        </a>
    </div>
</div>

<?php $content = ob_get_clean();
include 'layout.php'; ?>
