<?php
/**
 * Compétences, thème « pro ».
 *
 * Variables (SkillController) :
 *   $themes list  SkillTheme::tree() : thèmes > sous-catégories > compétences
 */

declare(strict_types=1);

$themes = isset($themes) && is_array($themes) ? $themes : [];

$hasLevels = false;
$total     = 0;
foreach ($themes as &$theme) {
    $theme['skill_count'] = 0;
    foreach ($theme['categories'] as $category) {
        foreach ($category['skills'] as $skill) {
            $theme['skill_count']++;
            $total++;
            if (($skill['level'] ?? null) !== null) {
                $hasLevels = true;
            }
        }
    }
}
unset($theme);
?>
<?= partial('site/page-header', [
    'eyebrow'    => 'Compétences',
    'title'      => 'Ce que je sais faire',
    'lead'       => 'Mes compétences rangées par grands thèmes. Les niveaux de 1 à 5 sont auto-évalués et mis à jour au fil de la formation.',
    'breadcrumb' => [['label' => 'Accueil', 'href' => '/'], ['label' => 'Compétences']],
]) ?>

<?php if ($themes === []): ?>
<section class="band" aria-label="Compétences">
    <div class="wrap">
<?= partial('site/empty-state', [
    'title' => 'Compétences en cours de rédaction',
    'text'  => 'La liste de mes compétences sera bientôt disponible.',
    'icon'  => 'tools',
]) ?>
    </div>
</section>
<?php else: ?>
<div class="subnav">
    <nav class="wrap subnav__inner" aria-label="Thèmes de compétences">
        <ul class="subnav__list">
<?php foreach ($themes as $theme): ?>
            <li><a class="subnav__link" href="#theme-<?= e((string) $theme['slug']) ?>"><?= icon((string) ($theme['icon'] ?? ''), 16) ?><?= e((string) $theme['name']) ?><span class="subnav__count"><?= (int) $theme['skill_count'] ?><span class="sr-only"> compétence<?= (int) $theme['skill_count'] > 1 ? 's' : '' ?></span></span></a></li>
<?php endforeach; ?>
        </ul>
    </nav>
</div>

<div class="band band--tight">
    <div class="wrap">
<?php if ($hasLevels): ?>
        <section class="scale" aria-labelledby="titre-echelle">
            <h2 class="scale__title" id="titre-echelle">Échelle des niveaux</h2>
            <ol class="scale__list">
<?php for ($level = 1; $level <= 5; $level++): ?>
                <li class="scale__item">
                    <span class="meter level-<?= $level ?>" aria-hidden="true"><span class="meter__seg"></span><span class="meter__seg"></span><span class="meter__seg"></span><span class="meter__seg"></span><span class="meter__seg"></span></span>
                    <span><strong><?= $level ?></strong> <?= e(level_label($level)) ?></span>
                </li>
<?php endfor; ?>
            </ol>
        </section>
<?php endif; ?>

<?php foreach ($themes as $theme):
    $slug       = (string) $theme['slug'];
    $titleId    = 'titre-theme-' . $slug;
    $categories = $theme['categories'];
    $solo = count($categories) === 1
        && mb_strtolower(trim((string) $categories[0]['name'])) === mb_strtolower(trim((string) $theme['name']));
    $themeIcon = icon((string) ($theme['icon'] ?? ''), 22);
    if ($themeIcon === '') {
        $themeIcon = icon('code', 22);
    }
    $count = (int) $theme['skill_count'];
?>
        <section class="skill-theme" id="theme-<?= e($slug) ?>" aria-labelledby="<?= e($titleId) ?>">
            <div class="skill-theme__head">
                <span class="skill-theme__icon"><?= $themeIcon ?></span>
                <h2 class="skill-theme__title" id="<?= e($titleId) ?>"><?= e((string) $theme['name']) ?></h2>
                <span class="skill-theme__count"><?= $count ?> compétence<?= $count > 1 ? 's' : '' ?></span>
            </div>
<?php if ($solo): ?>
<?= partial('site/skill-category', ['category' => $categories[0], 'showTitle' => false, 'wide' => true]) ?>
<?php else: ?>
            <div class="skill-grid">
<?php foreach ($categories as $category): ?>
<?= partial('site/skill-category', ['category' => $category, 'headingLevel' => 3]) ?>
<?php endforeach; ?>
            </div>
<?php endif; ?>
        </section>
<?php endforeach; ?>
    </div>
</div>
<?php endif; ?>
