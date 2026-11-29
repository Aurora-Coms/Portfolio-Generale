<?php
/**
 * À propos, thème « pro ».
 *
 * Variables (AboutController) :
 *   $aboutText   string  Markdown (setting about_text)
 *   $interests   list    centres d'intérêt
 *   $facts       list    bloc « En bref »
 *   $internship  string  « du 17 mai au 25 juin 2027 » ou ''
 *   $cvAvailable bool
 */

declare(strict_types=1);

$aboutText   = (string) ($aboutText ?? '');
$interests   = isset($interests) && is_array($interests) ? $interests : [];
$facts       = isset($facts) && is_array($facts) ? $facts : [];
$internship  = (string) ($internship ?? '');
$cvAvailable = (bool) ($cvAvailable ?? false);
$siteName    = setting('site_name', 'Alexandre Derbez');
$photoFile   = defined('PUBLIC_PATH') ? PUBLIC_PATH . '/assets/img/profile.webp' : '';
$photo       = $photoFile !== '' && is_file($photoFile) ? (getimagesize($photoFile) ?: null) : null;
?>
<?= partial('site/page-header', [
    'title'      => $siteName,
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
<?php if ($photo !== null): ?>
            <img class="about-photo" src="<?= e(asset('img/profile.webp')) ?>" alt="Photo de <?= e($siteName) ?>" width="<?= (int) $photo[0] ?>" height="<?= (int) $photo[1] ?>">
<?php endif; ?>
<?= partial('site/facts', ['items' => $facts]) ?>
<?php if ($cvAvailable): ?>
            <a class="btn btn--secondary btn--block" href="/cv"><?= icon('download') ?>Télécharger mon CV (PDF)</a>
<?php endif; ?>
        </aside>
    </div>
</div>

<?php if ($interests !== []): ?>
<section class="band band--alt band--tight" aria-labelledby="titre-interets">
    <div class="wrap">
        <h2 class="interest-heading" id="titre-interets">En dehors des cours</h2>
        <ul class="interest-list">
<?php foreach ($interests as $interest): ?>
            <li><strong><?= e((string) $interest['label']) ?></strong><?php if (trim((string) ($interest['description'] ?? '')) !== ''): ?> : <?php $desc = rtrim(trim((string) $interest['description']), '.'); ?><?= e(mb_strtolower(mb_substr($desc, 0, 1)) . mb_substr($desc, 1)) ?><?php endif; ?></li>
<?php endforeach; ?>
        </ul>
    </div>
</section>
<?php endif; ?>

<section class="cta-band" aria-labelledby="titre-contact">
    <div class="wrap cta-band__inner">
        <div>
            <h2 class="cta-band__title" id="titre-contact"><?= $internship !== '' ? 'Un stage à me proposer ?' : 'Envie d\'échanger ?' ?></h2>
            <p class="cta-band__text"><?= $internship !== ''
                ? e('Je cherche un stage en développement informatique ou en réseaux.')
                : e('Une question sur un projet ou sur mon parcours : écrivez-moi.') ?></p>
        </div>
        <div class="cta-band__actions">
            <a class="btn btn--light btn--lg" href="<?= $internship !== '' ? '/contact?sujet=stage' : '/contact' ?>"><?= icon('mail') ?><?= $internship !== '' ? 'Proposer un stage' : 'Me contacter' ?></a>
<?php if ($cvAvailable): ?>
            <a class="btn btn--outline-light btn--lg" href="/cv"><?= icon('download') ?>CV (PDF)</a>
<?php endif; ?>
        </div>
    </div>
</section>
