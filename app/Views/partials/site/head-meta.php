<?php
/**
 * Balises de référencement et de partage communes aux gabarits du site public
 * (titre, description, canonique, Open Graph, Twitter, données structurées).
 *
 * Variables :
 *   $meta      array   (optionnel) voir layouts/site
 *   $siteName  string  nom du site
 *   $links     array{linkedin:string, github:string}  URL externes déjà validées
 */

declare(strict_types=1);

use App\Core\Request;

$meta     = isset($meta) && is_array($meta) ? $meta : [];
$siteName = isset($siteName) ? (string) $siteName : setting('site_name', 'Alexandre Derbez');
$links    = isset($links) && is_array($links) ? $links : ['linkedin' => '', 'github' => ''];
$path     = Request::path();

// Titre : « Projets · Alexandre Derbez », ou « Alexandre Derbez · Portfolio ».
$pageTitle = trim((string) ($meta['title'] ?? ''));
$fullTitle = $pageTitle !== '' && $pageTitle !== $siteName
    ? $pageTitle . ' · ' . $siteName
    : $siteName . ' · Portfolio';

$description = trim((string) ($meta['description'] ?? ''));
if ($description === '') {
    $description = setting('meta_description');
}
if ($description === '') {
    $description = $siteName . ' : étudiant en BTS CIEL option IR (cybersécurité, informatique et réseaux) à Avignon. '
        . 'Projets réseaux, systèmes et jeux en Lua sur Roblox Studio. Recherche de stage.';
}

$robots    = trim((string) ($meta['robots'] ?? ''));
$noindex   = str_contains($robots, 'noindex');
$canonical = abs_url((string) ($meta['canonical'] ?? $path));

// Image d'aperçu (LinkedIn, etc.) : toujours une URL absolue.
$ogImage = (string) ($meta['og_image'] ?? '/assets/img/og-default.png');
$ogIsDefault = !isset($meta['og_image']);
if (!preg_match('#^https?://#i', $ogImage)) {
    $ogImage = abs_url($ogImage);
}
$ogWidth  = $ogIsDefault ? 1200 : (int) ($meta['og_image_width'] ?? 0);
$ogHeight = $ogIsDefault ? 630 : (int) ($meta['og_image_height'] ?? 0);
$ogAlt    = (string) ($meta['og_image_alt'] ?? ($siteName . ' · ' . setting('hero_title', 'Étudiant BTS CIEL option IR')));
$ogType   = (string) ($meta['og_type'] ?? ($path === '/' ? 'profile' : 'website'));

// Données structurées (schema.org Person).
$sameAs = array_values(array_filter($links));
$school = [
    '@type'   => 'EducationalOrganization',
    'name'    => 'Campus St Jean-Baptiste de La Salle',
    'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Avignon', 'addressCountry' => 'FR'],
];
$person = [
    '@context'    => 'https://schema.org',
    '@type'       => 'Person',
    'name'        => $siteName,
    'jobTitle'    => setting('hero_title', 'Étudiant BTS CIEL option IR'),
    'url'         => abs_url('/'),
    'image'       => abs_url('/assets/img/og-default.png'),
    'alumniOf'    => $school,
    'affiliation' => $school,
];
if ($sameAs !== []) {
    $person['sameAs'] = $sameAs;
}
$jsonLd = (string) json_encode($person, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);

?>
    <title><?= e($fullTitle) ?></title>
    <meta name="description" content="<?= e($description) ?>">
<?php if ($robots !== ''): ?>
    <meta name="robots" content="<?= e($robots) ?>">
<?php endif; ?>
<?php if (!$noindex): ?>
    <link rel="canonical" href="<?= e($canonical) ?>">
<?php endif; ?>
    <meta property="og:type" content="<?= e($ogType) ?>">
    <meta property="og:site_name" content="<?= e($siteName) ?>">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:title" content="<?= e($fullTitle) ?>">
    <meta property="og:description" content="<?= e($description) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
<?php if ($ogWidth > 0 && $ogHeight > 0): ?>
    <meta property="og:image:width" content="<?= $ogWidth ?>">
    <meta property="og:image:height" content="<?= $ogHeight ?>">
<?php endif; ?>
    <meta property="og:image:alt" content="<?= e($ogAlt) ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($fullTitle) ?>">
    <meta name="twitter:description" content="<?= e($description) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">
    <script type="application/ld+json"><?= $jsonLd ?></script>
