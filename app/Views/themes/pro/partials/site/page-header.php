<?php
/**
 * En-tête de page du thème « pro » : bande pleine largeur avec fil d'Ariane,
 * surtitre, titre, introduction et actions.
 *
 * Variables :
 *   $title      string
 *   $eyebrow    string  (optionnel) surtitre
 *   $lead       string  (optionnel)
 *   $breadcrumb list    (optionnel) éléments du partial site/breadcrumb
 *   $actions    string  (optionnel) HTML déjà échappé (boutons, filtres)
 *   $comment    string  ignoré (commentaire façon code du thème d'origine)
 */

declare(strict_types=1);

$title      = (string) ($title ?? '');
$eyebrow    = (string) ($eyebrow ?? '');
$lead       = (string) ($lead ?? '');
$breadcrumb = isset($breadcrumb) && is_array($breadcrumb) ? $breadcrumb : [];
$actions    = (string) ($actions ?? '');
?>
<header class="page-hero">
    <div class="wrap page-hero__inner">
<?php if ($breadcrumb !== []): ?>
<?= partial('site/breadcrumb', ['items' => $breadcrumb]) ?>
<?php endif; ?>
<?php if ($eyebrow !== ''): ?>
        <p class="eyebrow"><?= e($eyebrow) ?></p>
<?php endif; ?>
        <h1 class="page-hero__title"><?= e($title) ?></h1>
<?php if ($lead !== ''): ?>
        <p class="page-hero__lead"><?= e($lead) ?></p>
<?php endif; ?>
<?php if ($actions !== ''): ?>
        <div class="page-hero__actions"><?= $actions ?></div>
<?php endif; ?>
    </div>
</header>
