<?php
/**
 * Bloc « En bref » du thème « pro ». Reçoit les mêmes éléments que le partial
 * d'origine (libellés techniques : formation, lycee, diplome, ville, stage),
 * affichés ici avec des libellés en français courant.
 *
 * Variables :
 *   $items list<array{label:string, value:string}>
 *   $title string (optionnel) défaut « En bref »
 *   $class string (optionnel) classe supplémentaire
 */

declare(strict_types=1);

$items = isset($items) && is_array($items) ? $items : [];
$title = (string) ($title ?? '');
if ($title === '' || str_starts_with($title, '--')) {
    $title = 'En bref';
}
$class = (string) ($class ?? '');
if ($items === []) {
    return;
}
$labels = [
    'formation' => 'Formation',
    'lycee'     => 'Établissement',
    'diplome'   => 'Diplôme',
    'ville'     => 'Localisation',
    'stage'     => 'Stage',
];
$icons = [
    'formation' => 'book',
    'lycee'     => 'home',
    'diplome'   => 'check',
    'ville'     => 'globe',
    'stage'     => 'calendar',
];
?>
<section class="<?= e(trim('card facts ' . $class)) ?>" aria-label="<?= e($title) ?>">
    <p class="facts__title"><?= e($title) ?></p>
    <dl class="facts__list">
<?php foreach ($items as $item):
    $key   = (string) ($item['label'] ?? '');
    $value = (string) ($item['value'] ?? '');
    // « recherché du 18 mai… » devient « Recherché du 18 mai… ».
    $value = mb_strtoupper(mb_substr($value, 0, 1)) . mb_substr($value, 1);
?>
        <div class="facts__row">
            <dt><?= icon($icons[$key] ?? 'info', 16) ?><?= e($labels[$key] ?? ucfirst($key)) ?></dt>
            <dd><?= e($value) ?></dd>
        </div>
<?php endforeach; ?>
    </dl>
</section>
