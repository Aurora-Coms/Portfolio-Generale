<?php
/**
 * Gabarit du site public, thème « pro » (version 2 : sobre, pleine largeur).
 *
 * Contrairement au thème d'origine, le contenu n'est pas enfermé dans un
 * conteneur central : chaque page compose ses propres bandes pleine largeur
 * (.band) dont le contenu est aligné par .wrap.
 *
 * Variables : voir app/Views/layouts/site.php.
 *
 * @var string $content
 */

declare(strict_types=1);

$meta     = isset($meta) && is_array($meta) ? $meta : [];
$siteName = setting('site_name', 'Alexandre Derbez');

// Liens externes : uniquement http(s) (jamais « javascript: »).
$safeUrl = static fn (string $url): string => preg_match('#^https?://[^\s"<>]+$#i', $url) ? $url : '';
$links = [
    'linkedin' => $safeUrl(setting('linkedin_url')),
    'github'   => $safeUrl(setting('github_url')),
];

$bodyClass = isset($bodyClass) && is_string($bodyClass) ? trim($bodyClass) : '';
$flashes   = partial('site/flashes');
?>
<!doctype html>
<html lang="fr"<?= accent() !== 'indigo' ? ' data-accent="' . e(accent()) . '"' : '' ?>>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<?php if (static_site()): ?>
    <?php /* Hébergement statique (GitHub Pages) : la CSP passe par une balise meta. */ ?>
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; font-src 'self'; connect-src 'self'; media-src 'self'; frame-src https://www.youtube-nocookie.com; object-src 'none'; base-uri 'self'; form-action 'self'; upgrade-insecure-requests">
    <meta name="referrer" content="strict-origin-when-cross-origin">
<?php endif; ?>
<?= partial('site/head-meta', ['meta' => $meta, 'siteName' => $siteName, 'links' => $links]) ?>
    <meta name="theme-color" content="#FFFFFF">
    <meta name="color-scheme" content="light">
<?= partial('site/favicons') ?>

    <link rel="preload" href="/assets/fonts/inter-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/inter-latin-700-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset('css/pro.css')) ?>">
<?php if (theme() === 'v3'): ?>
    <link rel="stylesheet" href="<?= e(asset('css/v3.css')) ?>">
<?php endif; ?>
    <script src="<?= e(asset('js/site.js')) ?>" defer></script>
</head>
<body class="<?= e(trim('pro ' . $bodyClass)) ?>">
<a class="skip-link" href="#contenu">Aller au contenu</a>

<?= partial('site/banner') ?>
<?= partial('site/header', ['siteName' => $siteName, 'links' => $links]) ?>

<main id="contenu" class="main" tabindex="-1">
<?php if (trim($flashes) !== ''): ?>
    <div class="wrap flash-zone"><?= $flashes ?></div>
<?php endif; ?>
<?= $content ?>
</main>

<?= partial('site/footer', ['siteName' => $siteName, 'links' => $links]) ?>
</body>
</html>
