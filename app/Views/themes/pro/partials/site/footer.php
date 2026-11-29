<?php
/**
 * Pied de page du thème « pro » : présentation, plan du site, liens, contact.
 *
 * Variables :
 *   $siteName string
 *   $links    array{linkedin:string, github:string}  URL déjà validées (ou '')
 */

declare(strict_types=1);

$siteName = isset($siteName) ? (string) $siteName : setting('site_name', 'Alexandre Derbez');
$links    = isset($links) && is_array($links) ? $links : ['linkedin' => '', 'github' => ''];
$location = setting('location');
$cv       = App\Core\PdfUpload::exists();

$initials = '';
foreach (array_slice(preg_split('/\s+/u', trim($siteName)) ?: [], 0, 2) as $word) {
    $initials .= mb_strtoupper(mb_substr($word, 0, 1));
}

// Les dates de stage ne sont pas répétées ici : elles sont dans le bandeau.
$email = filter_var(setting('contact_email'), FILTER_VALIDATE_EMAIL) ? setting('contact_email') : '';

$pages = [
    'Accueil'     => '/',
    'Projets de jeux' => '/projets/jeux',
    'Projets techniques' => '/projets/techniques',
    'Parcours'    => '/parcours',
    'Compétences' => '/competences',
    'À propos'    => '/a-propos',
];
?>
<footer class="footer">
    <div class="wrap footer__grid">
        <div class="footer__about">
            <a class="logo logo--light" href="/">
                <span class="logo__mark" aria-hidden="true"><?= e($initials !== '' ? $initials : 'P') ?></span>
                <span class="logo__text">
                    <span class="logo__name"><?= e($siteName) ?></span>
                    <span class="logo__role"><?= e(setting('site_class', 'BTS CIEL · IR')) ?></span>
                </span>
            </a>
<?php if (setting('hero_title') !== ''): ?>
            <p class="footer__text"><?= e(setting('hero_title')) ?><?= $location !== '' ? ', ' . e($location) : '' ?>.</p>
<?php endif; ?>
        </div>

        <nav class="footer__col" aria-labelledby="pied-pages">
            <p class="footer__title" id="pied-pages">Pages</p>
            <ul class="footer__list">
<?php foreach ($pages as $label => $href): ?>
                <li><a href="<?= e($href) ?>"><?= e($label) ?></a></li>
<?php endforeach; ?>
            </ul>
        </nav>

        <div class="footer__col">
            <p class="footer__title" id="pied-liens">Liens</p>
            <ul class="footer__list" aria-labelledby="pied-liens">
<?php if ($links['linkedin'] !== ''): ?>
                <li><a href="<?= e($links['linkedin']) ?>" rel="noopener noreferrer"><?= icon('linkedin', 16) ?>LinkedIn</a></li>
<?php endif; ?>
<?php if ($links['github'] !== ''): ?>
                <li><a href="<?= e($links['github']) ?>" rel="noopener noreferrer"><?= icon('github', 16) ?>GitHub</a></li>
<?php endif; ?>
<?php if ($cv): ?>
                <li><a href="/cv"><?= icon('download', 16) ?>CV (PDF)</a></li>
<?php endif; ?>
                <li><a href="/mentions-legales"><?= icon('file', 16) ?>Mentions légales</a></li>
            </ul>
        </div>

        <div class="footer__col">
            <p class="footer__title">Contact</p>
            <p class="footer__text">Une proposition de stage ou une question sur un projet ?</p>
<?php if ($email !== ''): ?>
            <p class="footer__text"><a class="footer__email" href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p>
<?php endif; ?>
            <a class="btn btn--light btn--sm" href="/contact"><?= icon('mail', 16) ?>Me contacter</a>
        </div>
    </div>
    <div class="wrap footer__bottom">
        <p>© <?= e(date('Y')) ?> <?= e($siteName) ?>. Tous droits réservés.<?php if (setting('dev_notice') === '1'): ?> Site en cours de développement : des pages et des contenus vont encore évoluer.<?php endif; ?></p>
        <p><a href="/mentions-legales">Mentions légales</a></p>
    </div>
</footer>
