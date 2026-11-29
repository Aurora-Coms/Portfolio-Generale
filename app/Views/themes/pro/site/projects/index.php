<?php
/**
 * Liste des projets d'une section (jeux ou techniques), thème « pro ».
 *
 * Variables (ProjectController::index) :
 *   $section    string  'game' | 'tech'
 *   $config     array   path, title, lead, allLabel… de la section
 *   $other      array   configuration de l'autre section
 *   $sections   array   les deux sections (onglets)
 *   $projects   list    projets publiés
 *   $categories list    catégories (name, slug, project_count)
 *   $active     ?string catégorie active
 */

declare(strict_types=1);

$section    = (string) ($section ?? 'game');
$config     = isset($config) && is_array($config) ? $config : [];
$other      = isset($other) && is_array($other) ? $other : [];
$sections   = isset($sections) && is_array($sections) ? $sections : [];
$projects   = isset($projects) && is_array($projects) ? $projects : [];
$categories = isset($categories) && is_array($categories) ? $categories : [];
$active     = isset($active) && is_string($active) ? $active : null;

$labels = ['game' => 'Jeux', 'tech' => 'Projets techniques'];
ob_start();
?>
<nav class="segmented" aria-label="Sections de projets">
    <ul class="segmented__list">
<?php foreach ($sections as $key => $s): ?>
        <li><a class="segmented__link" href="<?= e((string) $s['path']) ?>"<?= $key === $section ? ' aria-current="page"' : '' ?>><?= icon($key === 'game' ? 'gamepad' : 'terminal', 18) ?><?= e($labels[$key] ?? (string) $s['title']) ?></a></li>
<?php endforeach; ?>
    </ul>
</nav>
<?php
$switch = (string) ob_get_clean();
?>
<?= partial('site/page-header', [
    'eyebrow'    => 'Projets',
    'title'      => (string) $config['title'],
    'lead'       => (string) $config['lead'],
    'breadcrumb' => [['label' => 'Accueil', 'href' => '/'], ['label' => (string) $config['title']]],
    'actions'    => $switch,
]) ?>

<section class="band band--tight" aria-label="<?= e((string) $config['title']) ?>">
    <div class="wrap">
<?php if ($projects === []): ?>
<?= partial('site/empty-state', [
    'title'   => $config['title'] . ' en cours de rédaction',
    'text'    => $section === 'tech'
        ? 'Mes projets réseaux, systèmes et cybersécurité sont en cours de rédaction et seront publiés prochainement. En attendant, découvrez mes projets de jeux.'
        : 'Mes projets de jeux sont en cours de rédaction et seront publiés prochainement.',
    'icon'    => $section === 'tech' ? 'terminal' : 'gamepad',
    'actions' => '<a class="btn btn--secondary btn--sm" href="' . e((string) $other['path']) . '">' . e('Voir les ' . mb_strtolower((string) $other['title'])) . icon('arrow', 16) . '</a>',
]) ?>
<?php else: ?>
        <div class="toolbar">
            <p class="toolbar__count"><?= count($projects) ?> projet<?= count($projects) > 1 ? 's' : '' ?></p>
<?= partial('site/project-filters', [
    'categories' => $categories,
    'active'     => $active,
    'basePath'   => (string) $config['path'],
    'showCount'  => true,
]) ?>
        </div>
<?= partial('site/project-grid', [
    'projects'     => $projects,
    'active'       => $active,
    'headingLevel' => 2,
    'emptyTitle'   => 'Aucun projet dans cette catégorie',
    'emptyText'    => 'Choisissez une autre catégorie ou affichez tous les projets.',
]) ?>
<?php endif; ?>
    </div>
</section>

<?php if ($projects !== []): ?>
<section class="band band--alt band--tight" aria-labelledby="titre-voir-aussi">
    <div class="wrap">
        <div class="next-card">
            <div>
                <p class="eyebrow">Voir aussi</p>
                <h2 class="next-card__title" id="titre-voir-aussi"><?= e((string) $other['title']) ?></h2>
                <p class="next-card__text"><?= e((string) $other['lead']) ?></p>
            </div>
            <a class="btn btn--secondary" href="<?= e((string) $other['path']) ?>"><?= e('Voir les ' . mb_strtolower((string) $other['title'])) ?><?= icon('arrow') ?></a>
        </div>
    </div>
</section>
<?php endif; ?>
