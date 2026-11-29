<?php
/**
 * Carte de projet du thème « v3 » : celle du thème « pro », plus le rôle et
 * les preuves disponibles (vidéo, démo, code source).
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
$role    = trim((string) ($project['role'] ?? ''));
$proofs  = [];
if (preg_match('/^[A-Za-z0-9_-]{11}$/', (string) ($project['youtube_id'] ?? '')) === 1) {
    $proofs[] = [icon('play', 14), 'Vidéo'];
}
if (preg_match('#^https?://#i', (string) ($project['external_url'] ?? '')) === 1) {
    $proofs[] = [icon('external', 14), 'Démo'];
}
if (preg_match('#^https?://#i', (string) ($project['repo_url'] ?? '')) === 1) {
    $proofs[] = [icon('github', 14), 'Code'];
}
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
<?php if ($role !== ''): ?>
        <p class="pcard__role"><?= icon('user', 14) ?><span class="sr-only">Rôle : </span><?= e($role) ?></p>
<?php endif; ?>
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
        <div class="pcard__foot">
            <p class="pcard__more" aria-hidden="true">Voir le projet<?= icon('arrow', 16) ?></p>
<?php if ($proofs !== []): ?>
            <ul class="pcard__proofs" aria-label="Preuves disponibles">
<?php foreach ($proofs as [$svg, $label]): ?>
                <li><?= $svg ?><?= e($label) ?></li>
<?php endforeach; ?>
            </ul>
<?php endif; ?>
        </div>
    </div>
</article>
