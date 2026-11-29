<?php
/**
 * Gabarit du site public.
 *
 * Variables :
 *   $content    string  HTML de la page (fourni par View::render)
 *   $meta       array   (optionnel) title, description, canonical, og_image,
 *                       og_image_width, og_image_height, og_image_alt, og_type, robots
 *   $bodyClass  string  (optionnel) classe(s) ajoutée(s) à <body>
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
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<?php if (static_site()): ?>
    <?php /* Hébergement statique (GitHub Pages) : pas d'en-têtes HTTP personnalisables, la CSP passe par une balise meta. */ ?>
    <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:; font-src 'self'; connect-src 'self'; media-src 'self'; frame-src https://www.youtube-nocookie.com; object-src 'none'; base-uri 'self'; form-action 'self'; upgrade-insecure-requests">
    <meta name="referrer" content="strict-origin-when-cross-origin">
<?php endif; ?>
<?= partial('site/head-meta', ['meta' => $meta, 'siteName' => $siteName, 'links' => $links]) ?>
    <meta name="theme-color" content="#0F1016">
    <meta name="color-scheme" content="dark">
<?= partial('site/favicons') ?>

    <link rel="preload" href="/assets/fonts/inter-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/jetbrains-mono-latin-700-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
    <script src="<?= e(asset('js/site.js')) ?>" defer></script>
</head>
<body<?= $bodyClass !== '' ? ' class="' . e($bodyClass) . '"' : '' ?>>
<a class="skip-link" href="#contenu">Aller au contenu</a>

<?= partial('site/header', ['siteName' => $siteName, 'links' => $links]) ?>

<main id="contenu" class="site-main" tabindex="-1">
    <div class="container">
<?= partial('site/banner') ?>
<?= partial('site/flashes') ?>
<?= $content ?>
    </div>
</main>

<?= partial('site/footer', ['siteName' => $siteName, 'links' => $links]) ?>
</body>
</html>
