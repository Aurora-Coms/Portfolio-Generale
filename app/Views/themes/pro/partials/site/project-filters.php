<?php
/**
 * Filtres de catégories du thème « pro » (mêmes attributs data-* que l'original :
 * site.js filtre sans recharger, les liens ?categorie= marchent sans JavaScript).
 *
 * Variables : $categories, $active, $basePath, $target, $label, $showCount,
 *             $allLabel (ignoré : « Tout » est toujours affiché).
 */

declare(strict_types=1);

$categories = isset($categories) && is_array($categories) ? $categories : [];
$active     = isset($active) && is_string($active) && $active !== '' ? $active : null;
$basePath   = (string) ($basePath ?? App\Core\Request::path());
$target     = (string) ($target ?? 'projets');
$label      = (string) ($label ?? 'Filtrer les projets par catégorie');
$showCount  = (bool) ($showCount ?? false);

if ($categories === []) {
    return;
}
?>
<nav class="filters" aria-label="<?= e($label) ?>" data-filter-group data-filter-target="<?= e($target) ?>">
    <ul class="filters__list">
        <li><a class="filter" href="<?= e($basePath) ?>" data-filter=""<?= $active === null ? ' aria-current="page"' : '' ?>>Tout</a></li>
<?php foreach ($categories as $cat):
    $slug = (string) ($cat['slug'] ?? '');
?>
        <li><a class="filter" href="<?= e($basePath . '?categorie=' . rawurlencode($slug)) ?>" data-filter="<?= e($slug) ?>"<?= $active === $slug ? ' aria-current="page"' : '' ?>><?= e((string) ($cat['name'] ?? $slug)) ?><?php if ($showCount && isset($cat['project_count'])): ?><span class="filter__count"><?= (int) $cat['project_count'] ?></span><?php endif; ?></a></li>
<?php endforeach; ?>
    </ul>
    <p class="sr-only" aria-live="polite" data-filter-status></p>
</nav>
