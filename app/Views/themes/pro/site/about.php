<?php
/**
 * À propos, thème « pro ».
 *
 * Variables (AboutController) :
 *   $aboutText   string  Markdown (setting about_text)
 *   $interests   list    centres d'intérêt
 *   $facts       list    bloc « En bref »
 *   $internship  string  « du 18 mai au 26 juin 2026 » ou ''
 *   $cvAvailable bool
 */

declare(strict_types=1);

$aboutText   = (string) ($aboutText ?? '');
$interests   = isset($interests) && is_array($interests) ? $interests : [];
$facts       = isset($facts) && is_array($facts) ? $facts : [];
$internship  = (string) ($internship ?? '');
$cvAvailable = (bool) ($cvAvailable ?? false);
?>
<?= partial('site/page-header', [
    'eyebrow'    => 'À propos',
    'title'      => setting('site_name', 'Alexandre Derbez'),
    'lead'       => setting('hero_title'),
    'breadcrumb' => [['label' => 'Accueil', 'href' => '/'], ['label' => 'À propos']],
]) ?>

<div class="band band--tight">
    <div class="wrap detail">
        <div class="detail__main">
<?php if (trim($aboutText) !== ''): ?>
            <div class="prose prose--lead"><?= md($aboutText) ?></div>
<?php else: ?>
            <p class="muted">Présentation en cours de rédaction.</p>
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

<?php if ($interests !== []): ?>
<section class="band band--alt" aria-labelledby="titre-interets">
    <div class="wrap">
<?= partial('site/section-head', [
    'eyebrow' => 'En dehors des cours',
    'title'   => 'Centres d\'intérêt',
    'id'      => 'titre-interets',
]) ?>
        <div class="interest-grid">
<?php foreach ($interests as $interest): ?>
<?= partial('site/interest-card', ['interest' => $interest, 'headingLevel' => 3]) ?>
<?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="cta-band" aria-labelledby="titre-contact">
    <div class="wrap cta-band__inner">
        <div>
            <h2 class="cta-band__title" id="titre-contact"><?= $internship !== '' ? 'Un stage à me proposer ?' : 'Envie d\'échanger ?' ?></h2>
            <p class="cta-band__text"><?= $internship !== ''
                ? e('Je recherche un stage en développement informatique ou en réseaux ' . $internship . '. Écrivez-moi, je vous répondrai dès que possible.')
                : e('Une question sur un projet ou sur mon parcours : écrivez-moi via le formulaire de contact.') ?></p>
        </div>
        <div class="cta-band__actions">
            <a class="btn btn--light btn--lg" href="<?= $internship !== '' ? '/contact?sujet=stage' : '/contact' ?>"><?= icon('mail') ?><?= $internship !== '' ? 'Proposer un stage' : 'Me contacter' ?></a>
<?php if ($cvAvailable): ?>
            <a class="btn btn--outline-light btn--lg" href="/cv"><?= icon('download') ?>CV (PDF)</a>
<?php endif; ?>
        </div>
    </div>
</section>
