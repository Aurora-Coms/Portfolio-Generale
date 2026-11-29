<?php
/**
 * Accueil, thème « pro ».
 *
 * Variables (HomeController::index) :
 *   $featured     list    projets mis en avant
 *   $categories   list    catégories de ces projets (vide si une seule)
 *   $active       ?string catégorie active (?categorie=)
 *   $timeline     list    3 dernières entrées du parcours
 *   $cvAvailable  bool
 *   $themes       list    SkillTheme::tree() (domaines de compétences)
 *   $projectCount int     nombre de projets publiés
 *   $facts        list    bloc « En bref »
 *   $internship   string  « du 18 mai au 26 juin 2026 » ou ''
 */

declare(strict_types=1);

$featured     = isset($featured) && is_array($featured) ? $featured : [];
$categories   = isset($categories) && is_array($categories) ? $categories : [];
$active       = isset($active) && is_string($active) ? $active : null;
$timeline     = isset($timeline) && is_array($timeline) ? $timeline : [];
$cvAvailable  = (bool) ($cvAvailable ?? false);
$themes       = isset($themes) && is_array($themes) ? $themes : [];
$projectCount = (int) ($projectCount ?? count($featured));
$facts        = isset($facts) && is_array($facts) ? $facts : [];
$internship   = (string) ($internship ?? '');

$siteName = setting('site_name', 'Alexandre Derbez');
$linkedin = setting('linkedin_url');
$github   = setting('github_url');
$isUrl    = static fn (string $u): bool => (bool) preg_match('#^https?://[^\s"<>]+$#i', $u);

// Nombre de compétences (toutes sous-catégories confondues).
$skillCount = 0;
foreach ($themes as $theme) {
    foreach ($theme['categories'] as $category) {
        $skillCount += count($category['skills']);
    }
}

// Chiffres clés. « 6 stages » : nombre de stages de maintenance du Bac Pro
// (même valeur que la page À propos).
$stats = [
    ['value' => '6',                  'label' => 'stages en maintenance informatique'],
    ['value' => (string) $projectCount, 'label' => 'projets présentés'],
    ['value' => (string) $skillCount, 'label' => 'compétences auto-évaluées'],
    ['value' => '1re',                'label' => 'année de BTS CIEL option IR'],
];
if ($skillCount === 0) {
    unset($stats[2]);
}
?>
<section class="hero" aria-labelledby="titre-accueil">
    <div class="wrap hero__grid">
        <div class="hero__content">
<?php if ($internship !== ''): ?>
            <p class="hero__status"><span class="announce__dot" aria-hidden="true"></span>Disponible pour un stage <?= e($internship) ?></p>
<?php endif; ?>
            <h1 class="hero__title" id="titre-accueil"><?= e($siteName) ?></h1>
<?php if (setting('hero_title') !== ''): ?>
            <p class="hero__role"><?= e(setting('hero_title')) ?></p>
<?php endif; ?>
<?php if (setting('hero_tagline') !== ''): ?>
            <p class="hero__lead"><?= e(setting('hero_tagline')) ?></p>
<?php endif; ?>
            <div class="hero__actions">
                <a class="btn btn--primary btn--lg" href="/projets/jeux">Voir mes projets<?= icon('arrow') ?></a>
                <a class="btn btn--outline-light btn--lg" href="/parcours">Mon parcours</a>
<?php if ($cvAvailable): ?>
                <a class="btn btn--ghost-light btn--lg" href="/cv"><?= icon('download') ?>CV (PDF)</a>
<?php endif; ?>
            </div>
<?php if ($isUrl($linkedin) || $isUrl($github)): ?>
            <ul class="hero__social" aria-label="Profils en ligne">
<?php if ($isUrl($linkedin)): ?>
                <li><a href="<?= e($linkedin) ?>" rel="noopener noreferrer"><?= icon('linkedin', 18) ?>LinkedIn</a></li>
<?php endif; ?>
<?php if ($isUrl($github)): ?>
                <li><a href="<?= e($github) ?>" rel="noopener noreferrer"><?= icon('github', 18) ?>GitHub</a></li>
<?php endif; ?>
            </ul>
<?php endif; ?>
        </div>
<?php if ($facts !== []): ?>
        <div class="hero__aside">
<?= partial('site/facts', ['items' => $facts, 'title' => 'En bref', 'class' => 'facts--hero']) ?>
        </div>
<?php endif; ?>
    </div>
    <div class="wrap">
        <ul class="stats" aria-label="Chiffres clés">
<?php foreach ($stats as $stat): ?>
            <li class="stats__item"><span class="stats__value"><?= e($stat['value']) ?></span><span class="stats__label"><?= e($stat['label']) ?></span></li>
<?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="band" aria-labelledby="titre-projets">
    <div class="wrap">
<?= partial('site/section-head', [
    'eyebrow' => 'Réalisations',
    'title'   => 'Projets mis en avant',
    'id'      => 'titre-projets',
    'lead'    => 'Jeux scriptés en Lua sur Roblox Studio et projets techniques autour des systèmes et des réseaux.',
    'actions' => '<a class="link-arrow" href="/projets/jeux">Tous les projets' . icon('arrow', 16) . '</a>',
]) ?>
<?= partial('site/project-filters', [
    'categories' => $categories,
    'active'     => $active,
    'basePath'   => '/',
    'target'     => 'projets-vedette',
    'label'      => 'Filtrer les projets mis en avant par catégorie',
]) ?>
<?= partial('site/project-grid', [
    'projects'   => $featured,
    'id'         => 'projets-vedette',
    'active'     => $active,
    'emptyTitle' => 'Projets en cours de publication',
    'emptyText'  => 'Les premiers projets seront bientôt en ligne.',
]) ?>
    </div>
</section>

<?php if ($themes !== []): ?>
<section class="band band--alt" aria-labelledby="titre-domaines">
    <div class="wrap">
<?= partial('site/section-head', [
    'eyebrow' => 'Compétences',
    'title'   => 'Domaines de compétences',
    'id'      => 'titre-domaines',
    'lead'    => 'Les savoir-faire acquis en formation, en stage et sur mes projets personnels.',
    'actions' => '<a class="link-arrow" href="/competences">Toutes les compétences' . icon('arrow', 16) . '</a>',
]) ?>
        <ul class="domains">
<?php foreach ($themes as $theme):
    $names = [];
    $count = 0;
    foreach ($theme['categories'] as $category) {
        foreach ($category['skills'] as $skill) {
            $count++;
            $names[] = (string) $skill['name'];
        }
    }
    $iconSvg = icon((string) ($theme['icon'] ?? ''), 22);
    if ($iconSvg === '') {
        $iconSvg = icon('code', 22);
    }
?>
            <li class="domain" data-reveal>
                <span class="domain__icon"><?= $iconSvg ?></span>
                <h3 class="domain__title"><a href="/competences#theme-<?= e((string) $theme['slug']) ?>"><?= e((string) $theme['name']) ?></a></h3>
                <p class="domain__count"><?= $count ?> compétence<?= $count > 1 ? 's' : '' ?></p>
                <p class="domain__list"><?= e(implode(' · ', array_slice($names, 0, 5))) ?><?= count($names) > 5 ? '…' : '' ?></p>
            </li>
<?php endforeach; ?>
        </ul>
    </div>
</section>
<?php endif; ?>

<?php if ($timeline !== []): ?>
<section class="band" aria-labelledby="titre-parcours">
    <div class="wrap split">
        <div class="split__intro">
<?= partial('site/section-head', [
    'eyebrow' => 'Parcours',
    'title'   => 'Formation et expériences',
    'id'      => 'titre-parcours',
    'lead'    => 'Un Bac Pro Systèmes Numériques, six stages en maintenance informatique et aujourd\'hui un BTS orienté cybersécurité et réseaux.',
]) ?>
            <a class="btn btn--secondary" href="/parcours">Voir tout le parcours<?= icon('arrow') ?></a>
        </div>
        <div class="split__main">
<?= partial('site/timeline', ['entries' => $timeline, 'compact' => true]) ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="cta-band" aria-labelledby="titre-cta">
    <div class="wrap cta-band__inner">
        <div>
            <h2 class="cta-band__title" id="titre-cta"><?= $internship !== '' ? 'Vous proposez un stage ' . e($internship) . ' ?' : 'Envie d\'échanger ?' ?></h2>
            <p class="cta-band__text"><?= $internship !== ''
                ? 'Je recherche un stage en développement informatique ou en réseaux. Écrivez-moi, je vous réponds rapidement.'
                : 'Une proposition de stage, une question sur un projet ou sur mon parcours : écrivez-moi, je vous réponds rapidement.' ?></p>
        </div>
        <div class="cta-band__actions">
            <a class="btn btn--light btn--lg" href="/contact?sujet=stage"><?= icon('mail') ?>Me contacter</a>
<?php if ($cvAvailable): ?>
            <a class="btn btn--outline-light btn--lg" href="/cv"><?= icon('download') ?>Télécharger le CV</a>
<?php endif; ?>
        </div>
    </div>
</section>
