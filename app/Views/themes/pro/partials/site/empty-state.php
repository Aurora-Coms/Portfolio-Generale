<?php
/**
 * État vide du thème « pro » (même interface que le partial d'origine,
 * le commentaire façon code est ignoré).
 *
 * Variables : $title, $text, $icon, $actions (HTML déjà échappé), $comment (ignoré).
 */

declare(strict_types=1);

$title    = (string) ($title ?? '');
$text     = (string) ($text ?? '');
$iconName = (string) ($icon ?? 'folder');
$actions  = (string) ($actions ?? '');
?>
<div class="empty-state">
    <span class="empty-state__icon"><?= icon($iconName, 28) ?></span>
    <p class="empty-state__title"><?= e($title) ?></p>
<?php if ($text !== ''): ?>
    <p class="empty-state__text"><?= e($text) ?></p>
<?php endif; ?>
<?php if ($actions !== ''): ?>
    <div class="empty-state__actions"><?= $actions ?></div>
<?php endif; ?>
</div>
