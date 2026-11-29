<?php
/**
 * Icônes du site, thèmes « pro » et « v3 ».
 *
 * L'icône SVG est générée à la couleur d'accent choisie (réglage accent) et
 * servie en data: (autorisé par la CSP, img-src 'self' data:). Les PNG de
 * secours (anciens navigateurs, écran d'accueil iOS) sont neutres, en ardoise,
 * pour rester justes quelle que soit la couleur choisie.
 */

declare(strict_types=1);

$palette = accents()[accent()] ?? ['', '', '#4C35D4'];
$color   = preg_match('/^#[0-9A-Fa-f]{6}$/', (string) $palette[2]) ? (string) $palette[2] : '#4C35D4';
$svg     = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64">'
         . '<rect width="64" height="64" rx="14" fill="' . $color . '"/>'
         . '<path d="M18 22l11 10-11 10" fill="none" stroke="#fff" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>'
         . '<path d="M33 43h14" fill="none" stroke="#fff" stroke-width="6" stroke-linecap="round"/></svg>';
?>
    <link rel="icon" href="data:image/svg+xml,<?= e(rawurlencode($svg)) ?>" type="image/svg+xml">
    <link rel="icon" href="<?= e(asset('img/favicon-pro-32.png')) ?>" type="image/png" sizes="32x32">
    <link rel="apple-touch-icon" href="<?= e(asset('img/apple-touch-icon-pro.png')) ?>">
