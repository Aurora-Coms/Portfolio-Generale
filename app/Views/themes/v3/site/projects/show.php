<?php
/**
 * Fiche d'un projet, thème « v3 » : celle du thème « pro » avec, en tête,
 * les repères d'étude de cas (rôle, durée, résultat) et les preuves
 * (vidéo, démo, code source).
 *
 * Variables (ProjectController::show) :
 *   $project     array   projet publié (avec categories, tags, images)
 *   $section     string  'game' | 'tech'
 *   $sectionPath string
 *   $sectionName string
 *   $externalUrl string  lien externe validé (http/https) ou ''
 */

declare(strict_types=1);

$project     = isset($project) && is_array($project) ? $project : [];
$section     = (string) ($section ?? 'game');
$sectionPath = (string) ($sectionPath ?? '/projets/jeux');
$sectionName = (string) ($sectionName ?? 'Projets');
$externalUrl = (string) ($externalUrl ?? '');

$title      = (string) $project['title'];
$status     = (string) $project['status'];
$categories = is_array($project['categories'] ?? null) ? $project['categories'] : [];
$tags       = is_array($project['tags'] ?? null) ? $project['tags'] : [];
$images     = is_array($project['images'] ?? null) ? $project['images'] : [];
$date       = date_fr($project['project_date'] ?? null, 'month');
$extLabel   = trim((string) ($project['external_label'] ?? ''));
$extLabel   = $extLabel !== '' ? $extLabel : 'Voir le projet';

$blocks = [
    ['id' => 'contexte',       'title' => 'Contexte',           'text' => (string) ($project['context'] ?? '')],
    ['id' => 'realisation',    'title' => 'Ce que j\'ai fait',  'text' => (string) ($project['work_done'] ?? '')],
    ['id' => 'apprentissages', 'title' => 'Ce que j\'ai appris', 'text' => (string) ($project['learnings'] ?? '')],
];
$blocks = array_values(array_filter($blocks, static fn (array $b): bool => trim($b['text']) !== ''));
$badge  = '<span class="badge badge--' . status_badge($status) . '">' . e(status_label($status)) . '</span>';

// Repères d'étude de cas (champs facultatifs) et preuves vérifiables.
$isUrl   = static fn (string $u): bool => (bool) preg_match('#^https?://[^\s"<>]+$#i', $u);
$repoUrl = trim((string) ($project['repo_url'] ?? ''));
$repoUrl = $isUrl($repoUrl) ? $repoUrl : '';
$hasVideo = preg_match('/^[A-Za-z0-9_-]{11}$/', (string) ($project['youtube_id'] ?? '')) === 1;
$facts = array_values(array_filter([
    ['label' => 'Rôle',     'value' => trim((string) ($project['role'] ?? ''))],
    ['label' => 'Durée',    'value' => trim((string) ($project['duration'] ?? ''))],
    ['label' => 'Résultat', 'value' => trim((string) ($project['outcome'] ?? ''))],
], static fn (array $f): bool => $f['value'] !== ''));
$proofs = [];
if ($hasVideo) {
    $proofs[] = '<a href="#video">' . icon('play', 16) . 'Vidéo</a>';
}
if ($externalUrl !== '') {
    $proofs[] = '<a href="' . e($externalUrl) . '" rel="noopener noreferrer">' . icon('external', 16) . e($extLabel) . '</a>';
}
if ($repoUrl !== '') {
    $proofs[] = '<a href="' . e($repoUrl) . '" rel="noopener noreferrer">' . icon('github', 16) . 'Code source</a>';
}
// Le bloc n'est affiché que s'il apporte quelque chose de plus que la galerie
// juste en dessous (rôle, durée, résultat, vidéo, lien ou code source).
$showCase = $facts !== [] || $proofs !== [];
if ($images !== []) {
    $proofs[] = '<a href="#galerie">' . icon('image', 16) . count($images) . ' visuel' . (count($images) > 1 ? 's' : '') . '</a>';
}
?>
<article aria-labelledby="titre-projet">
    <header class="page-hero page-hero--project">
        <div class="wrap page-hero__inner">
<?= partial('site/breadcrumb', ['items' => [
    ['label' => 'Accueil', 'href' => '/'],
    ['label' => $sectionName, 'href' => $sectionPath],
    ['label' => $title],
]]) ?>
            <div class="page-hero__meta">
                <?= $badge ?>
<?php if ($categories !== []): ?>
                <span class="meta-item"><?= icon('folder', 16) ?><span class="sr-only">Catégories : </span><?= e(implode(' · ', array_map(static fn ($c): string => (string) $c['name'], $categories))) ?></span>
<?php endif; ?>
<?php if ($date !== ''): ?>
                <span class="meta-item"><?= icon('calendar', 16) ?><span class="sr-only">Date : </span><?= e($date) ?></span>
<?php endif; ?>
            </div>
            <h1 class="page-hero__title" id="titre-projet"><?= e($title) ?></h1>
            <p class="page-hero__lead"><?= e((string) $project['summary']) ?></p>
<?php if ($showCase): ?>
            <dl class="case-facts">
<?php foreach ($facts as $fact): ?>
                <div class="case-facts__item"><dt><?= e($fact['label']) ?></dt><dd><?= e($fact['value']) ?></dd></div>
<?php endforeach; ?>
<?php if ($proofs !== []): ?>
                <div class="case-facts__item case-facts__item--proofs"><dt>Preuves</dt><dd><ul class="proof-links"><?php foreach ($proofs as $p): ?><li><?= $p ?></li><?php endforeach; ?></ul></dd></div>
<?php endif; ?>
            </dl>
<?php endif; ?>
        </div>
    </header>

    <div class="band band--tight">
        <div class="wrap detail">
            <div class="detail__main">
<?php if ($images !== []): ?>
                <div id="galerie" class="anchor-target"><?= partial('site/gallery', ['images' => $images, 'title' => $title]) ?></div>
<?php endif; ?>
<?php if ($hasVideo): ?>
                <div id="video" class="anchor-target"><?= partial('site/youtube', ['id' => (string) $project['youtube_id'], 'title' => $title]) ?></div>
<?php endif; ?>
<?php if (count($blocks) > 1): ?>
                <nav class="toc" aria-label="Sommaire du projet">
                    <ul class="toc__list">
<?php foreach ($blocks as $block): ?>
                        <li><a class="toc__link" href="#<?= e($block['id']) ?>"><?= e($block['title']) ?></a></li>
<?php endforeach; ?>
                    </ul>
                </nav>
<?php endif; ?>
<?php foreach ($blocks as $block): ?>
                <section class="detail__block" id="<?= e($block['id']) ?>" aria-labelledby="titre-<?= e($block['id']) ?>">
                    <h2 class="detail__title" id="titre-<?= e($block['id']) ?>"><?= e($block['title']) ?></h2>
                    <div class="prose"><?= md($block['text']) ?></div>
                </section>
<?php endforeach; ?>
            </div>

            <aside class="detail__aside" aria-labelledby="titre-infos">
                <div class="card card--pad info-card">
                    <h2 class="info-card__title" id="titre-infos">Informations</h2>
                    <dl class="info-card__list">
                        <div><dt>Statut</dt><dd><?= $badge ?></dd></div>
<?php if ($date !== ''): ?>
                        <div><dt>Date</dt><dd><?= e($date) ?></dd></div>
<?php endif; ?>
                        <div><dt>Section</dt><dd><a href="<?= e($sectionPath) ?>"><?= e($sectionName) ?></a></dd></div>
<?php if ($categories !== []): ?>
                        <div>
                            <dt>Catégories</dt>
                            <dd>
                                <ul class="inline-links">
<?php foreach ($categories as $cat): ?>
                                    <li><a href="<?= e($sectionPath . '?categorie=' . rawurlencode((string) $cat['slug'])) ?>"><?= e((string) $cat['name']) ?></a></li>
<?php endforeach; ?>
                                </ul>
                            </dd>
                        </div>
<?php endif; ?>
<?php if ($tags !== []): ?>
                        <div>
                            <dt>Technologies</dt>
                            <dd>
                                <ul class="chips">
<?php foreach ($tags as $tag): ?>
                                    <li class="chip-tag"><?= e((string) $tag['name']) ?></li>
<?php endforeach; ?>
                                </ul>
                            </dd>
                        </div>
<?php endif; ?>
                    </dl>
                    <div class="info-card__actions">
<?php if ($externalUrl !== ''): ?>
                        <a class="btn btn--primary btn--block" href="<?= e($externalUrl) ?>" rel="noopener noreferrer"><?= icon('external') ?><?= e($extLabel) ?></a>
<?php endif; ?>
<?php if ($repoUrl !== ''): ?>
                        <a class="btn btn--secondary btn--block" href="<?= e($repoUrl) ?>" rel="noopener noreferrer"><?= icon('github') ?>Voir le code source</a>
<?php endif; ?>
                        <a class="btn btn--secondary btn--block" href="<?= e($sectionPath) ?>"><?= icon('arrow-left') ?>Retour aux <?= e(mb_strtolower($sectionName)) ?></a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</article>

<section class="cta-band" aria-labelledby="titre-contact-projet">
    <div class="wrap cta-band__inner">
        <div>
            <h2 class="cta-band__title" id="titre-contact-projet">Une question sur ce projet ?</h2>
            <p class="cta-band__text">Je peux vous en dire plus, ou échanger sur une proposition de stage.</p>
        </div>
        <div class="cta-band__actions">
            <a class="btn btn--light btn--lg" href="/contact"><?= icon('mail') ?>Me contacter</a>
        </div>
    </div>
</section>
