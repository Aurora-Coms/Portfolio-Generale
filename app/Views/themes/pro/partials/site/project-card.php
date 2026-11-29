<?php
/**
 * Carte de projet du thème « pro » : image, statut, titre, résumé, technologies.
 * Mêmes variables et mêmes attributs de filtrage que le partial d'origine.
 *
 * Variables :
 *   $project      array  projet publié (title, slug, section, status, summary,
 *                        categories, tags, cover)
 *   $headingLevel int    2 à 4, défaut 3
 *   $hidden       bool   masqué par le filtre actif (sans JavaScript)
 *   $reveal       bool   apparition au défilement, défaut true
 */

declare(strict_types=1);

$project      = isset($project) && is_array($project) ? $project : [];
$headingLevel = max(2, min(4, (int) ($headingLevel ?? 3)));
$hidden       = (bool) ($hidden ?? false);
$reveal       = (bool) ($reveal ?? true);

$title      = (string) ($project['title'] ?? '');
$slug       = (string) ($project['slug'] ?? '');
$status     = (string) ($project['status'] ?? 'in_progress');
$categories = is_array($project['categories'] ?? null) ? $project['categories'] : [];
$tags       = is_array($project['tags'] ?? null) ? $project['tags'] : [];
$cover      = is_array($project['cover'] ?? null) ? $project['cover'] : null;
$catSlugs   = array_values(array_filter(array_map(static fn ($c): string => (string) ($c['slug'] ?? ''), $categories)));
$catNames   = array_values(array_filter(array_map(static fn ($c): string => (string) ($c['name'] ?? ''), $categories)));

$maxTags = 4;
$titleId = 'projet-' . $slug;
?>
<article class="pcard" data-categories="<?= e(implode(' ', $catSlugs)) ?>"<?= $reveal ? ' data-reveal' : '' ?><?= $hidden ? ' hidden' : '' ?> aria-labelledby="<?= e($titleId) ?>">
    <div class="pcard__media">
<?php if ($cover !== null && (string) ($cover['thumb_filename'] ?? '') !== ''): ?>
        <img src="<?= e(upload_url((string) $cover['thumb_filename'])) ?>" alt="<?= e((string) ($cover['alt_text'] ?? '')) ?>"<?= (int) ($cover['width'] ?? 0) > 0 ? ' width="' . (int) $cover['width'] . '" height="' . (int) $cover['height'] . '"' : '' ?> loading="lazy" decoding="async">
<?php else: ?>
        <div class="pcard__placeholder" aria-hidden="true"><?= icon(($project['section'] ?? 'game') === 'game' ? 'gamepad' : 'terminal', 40) ?></div>
<?php endif; ?>
        <span class="badge badge--<?= status_badge($status) ?> pcard__status"><?= e(status_label($status)) ?></span>
    </div>
    <div class="pcard__body">
<?php if ($catNames !== []): ?>
        <p class="pcard__cats"><?= e(implode(' · ', $catNames)) ?></p>
<?php endif; ?>
        <h<?= $headingLevel ?> class="pcard__title" id="<?= e($titleId) ?>"><a class="pcard__link" href="/projet/<?= e($slug) ?>"><?= e($title) ?></a></h<?= $headingLevel ?>>
        <p class="pcard__summary"><?= e((string) ($project['summary'] ?? '')) ?></p>
<?php if ($tags !== []): ?>
        <ul class="chips pcard__tags" aria-label="Technologies">
<?php foreach (array_slice($tags, 0, $maxTags) as $tag): ?>
            <li class="chip-tag"><?= e((string) ($tag['name'] ?? '')) ?></li>
<?php endforeach; ?>
<?php if (count($tags) > $maxTags): ?>
            <li class="chip-tag chip-tag--more">+<?= count($tags) - $maxTags ?><span class="sr-only"> autres technologies</span></li>
<?php endif; ?>
        </ul>
<?php endif; ?>
        <p class="pcard__more" aria-hidden="true">Voir le projet<?= icon('arrow', 16) ?></p>
    </div>
</article>
