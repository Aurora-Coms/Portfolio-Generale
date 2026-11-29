<?php
/**
 * Titre de section du thème « pro ».
 *
 * Variables :
 *   $title   string
 *   $id      string  (optionnel) id du titre (aria-labelledby)
 *   $level   int     (optionnel) 2 à 4, défaut 2
 *   $eyebrow string  (optionnel) surtitre
 *   $lead    string  (optionnel) phrase d'introduction
 *   $actions string  (optionnel) HTML déjà échappé, aligné à droite
 *   $comment string  ignoré (thème d'origine)
 */

declare(strict_types=1);

$title   = (string) ($title ?? '');
$id      = (string) ($id ?? '');
$level   = max(2, min(4, (int) ($level ?? 2)));
$eyebrow = (string) ($eyebrow ?? '');
$lead    = (string) ($lead ?? '');
$actions = (string) ($actions ?? '');
?>
<div class="section-head">
    <div class="section-head__text">
<?php if ($eyebrow !== ''): ?>
        <p class="eyebrow"><?= e($eyebrow) ?></p>
<?php endif; ?>
        <h<?= $level ?> class="section-head__title"<?= $id !== '' ? ' id="' . e($id) . '"' : '' ?>><?= e($title) ?></h<?= $level ?>>
<?php if ($lead !== ''): ?>
        <p class="section-head__lead"><?= e($lead) ?></p>
<?php endif; ?>
    </div>
<?php if ($actions !== ''): ?>
    <div class="section-head__actions"><?= $actions ?></div>
<?php endif; ?>
</div>
