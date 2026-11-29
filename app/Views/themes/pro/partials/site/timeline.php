<?php
/**
 * Frise du parcours, thème « pro » : la période à gauche, la fiche à droite.
 *
 * Variables :
 *   $entries      list  entrées publiées (TimelineEntry::published)
 *   $headingLevel int   2 à 4, défaut 3
 *   $legend       bool  ignoré (le type est écrit sur chaque fiche)
 *   $reveal       bool  apparition au défilement, défaut true
 *   $compact      bool  sans description (aperçu de l'accueil)
 */

declare(strict_types=1);

$entries      = isset($entries) && is_array($entries) ? $entries : [];
$headingLevel = max(2, min(4, (int) ($headingLevel ?? 3)));
$reveal       = (bool) ($reveal ?? true);
$compact      = (bool) ($compact ?? false);

if ($entries === []) {
    return;
}
$types = ['education' => 'education', 'internship' => 'internship', 'other' => 'other'];
$icons = ['education' => 'book', 'internship' => 'tools', 'other' => 'star'];
?>
<ol class="tl<?= $compact ? ' tl--compact' : '' ?>">
<?php foreach ($entries as $entry):
    $type      = $types[(string) ($entry['type'] ?? '')] ?? 'other';
    $precision = in_array($entry['date_precision'] ?? '', ['day', 'month', 'year'], true) ? (string) $entry['date_precision'] : 'month';
    $org       = trim((string) ($entry['organization'] ?? ''));
    $location  = trim((string) ($entry['location'] ?? ''));
    $period    = period_fr($entry['start_date'] ?? null, $entry['end_date'] ?? null, $precision);
    $desc      = $compact ? '' : trim((string) ($entry['description'] ?? ''));
?>
    <li class="tl__item tl__item--<?= e($type) ?>"<?= $compact ? '' : ' id="etape-' . (int) ($entry['id'] ?? 0) . '"' ?><?= $reveal ? ' data-reveal' : '' ?>>
        <p class="tl__date"><?= e(mb_strtoupper(mb_substr($period, 0, 1)) . mb_substr($period, 1)) ?></p>
        <span class="tl__marker" aria-hidden="true"><?= icon($icons[$type], 16) ?></span>
        <div class="tl__card">
            <p class="tl__type"><?= e(timeline_type_label($type)) ?></p>
            <h<?= $headingLevel ?> class="tl__title"><?= e((string) ($entry['title'] ?? '')) ?></h<?= $headingLevel ?>>
<?php if ($org !== '' || $location !== ''): ?>
            <p class="tl__org"><?= e($org) ?><?php if ($org !== '' && $location !== ''): ?><span class="tl__sep" aria-hidden="true"> · </span><span class="sr-only">, </span><?php endif; ?><?= e($location) ?></p>
<?php endif; ?>
<?php if ($desc !== ''): ?>
            <div class="tl__desc prose"><?= md($desc) ?></div>
<?php endif; ?>
        </div>
    </li>
<?php endforeach; ?>
</ol>
