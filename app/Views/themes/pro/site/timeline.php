<?php
/**
 * Parcours, thème « pro ».
 *
 * Variables (TimelineController::index) :
 *   $entries     list  entrées publiées, de la plus récente à la plus ancienne
 *   $facts       list  bloc « En bref »
 *   $cvAvailable bool
 */

declare(strict_types=1);

$entries     = isset($entries) && is_array($entries) ? $entries : [];
$facts       = isset($facts) && is_array($facts) ? $facts : [];
$cvAvailable = (bool) ($cvAvailable ?? false);
?>
<?= partial('site/page-header', [
    'eyebrow'    => 'Parcours',
    'title'      => 'Formation et expériences',
    'lead'       => 'Mes études et mes stages, du plus récent au plus ancien.',
    'breadcrumb' => [['label' => 'Accueil', 'href' => '/'], ['label' => 'Parcours']],
]) ?>

<div class="band band--tight">
    <div class="wrap detail">
        <div class="detail__main">
<?php if ($entries === []): ?>
<?= partial('site/empty-state', [
    'title' => 'Parcours en cours de rédaction',
    'text'  => 'Les étapes de mon parcours seront bientôt détaillées ici.',
    'icon'  => 'book',
]) ?>
<?php else: ?>
<?= partial('site/timeline', ['entries' => $entries, 'headingLevel' => 2]) ?>
<?php endif; ?>
        </div>
        <aside class="detail__aside" aria-label="En bref">
<?= partial('site/facts', ['items' => $facts]) ?>
<?php if ($cvAvailable): ?>
            <a class="btn btn--secondary btn--block" href="/cv"><?= icon('download') ?>Télécharger mon CV (PDF)</a>
<?php endif; ?>
        </aside>
    </div>
</div>

<section class="cta-band" aria-labelledby="titre-suite">
    <div class="wrap cta-band__inner">
        <div>
            <h2 class="cta-band__title" id="titre-suite">Compétences et projets</h2>
            <p class="cta-band__text">Ce que j'ai appris en formation et en stage se retrouve dans mes compétences et dans mes projets.</p>
        </div>
        <div class="cta-band__actions">
            <a class="btn btn--light btn--lg" href="/competences">Mes compétences<?= icon('arrow') ?></a>
            <a class="btn btn--outline-light btn--lg" href="/contact"><?= icon('mail') ?>Me contacter</a>
        </div>
    </div>
</section>
