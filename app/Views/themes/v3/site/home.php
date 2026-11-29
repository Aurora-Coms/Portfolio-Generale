<?php
/**
 * Accueil, thème « v3 » : celui du thème « pro », avec le bloc « En 30 secondes »
 * à la place de « En bref » et la carte réseau des projets.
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
 *   $gameProjects list    projets de jeux publiés (carte réseau)
 *   $techProjects list    projets techniques publiés (carte réseau)
 *   $labCount     int     projets techniques de la catégorie « TP & CTF »
 *   $timelineAll  list    tout le parcours publié (carte réseau)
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
$gameProjects = isset($gameProjects) && is_array($gameProjects) ? $gameProjects : [];
$techProjects = isset($techProjects) && is_array($techProjects) ? $techProjects : [];
$labCount     = (int) ($labCount ?? 0);
$timelineAll  = isset($timelineAll) && is_array($timelineAll) ? $timelineAll : [];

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
    ['value' => (string) ($projectCount - $labCount), 'label' => 'projets présentés'],
    ['value' => (string) $labCount,   'label' => 'labs et TP documentés'],
    ['value' => (string) $skillCount, 'label' => 'compétences auto-évaluées'],
    ['value' => '1re',                'label' => 'année de BTS CIEL option IR'],
];
$stats = array_values(array_filter($stats, static fn (array $s): bool => $s['value'] !== '0'));
$stats = array_slice($stats, 0, 4);

// --- Bloc « En 30 secondes » ---------------------------------------------------
$formation = '';
foreach ($facts as $fact) {
    if (($fact['label'] ?? '') === 'formation') {
        $formation = (string) $fact['value'];
    }
}
$mobility = setting('mobility');
$place    = $mobility !== '' ? $mobility : setting('location');
$proofs   = array_values(array_filter([
    '6 stages',
    ($projectCount - $labCount) > 0 ? ($projectCount - $labCount) . ' projet' . (($projectCount - $labCount) > 1 ? 's' : '') : '',
    $labCount > 0 ? $labCount . ' lab' . ($labCount > 1 ? 's' : '') : '',
]));
$photoFile = defined('PUBLIC_PATH') ? PUBLIC_PATH . '/uploads/profile/photo.webp' : '';
$photo     = $photoFile !== '' && is_file($photoFile) ? (getimagesize($photoFile) ?: null) : null;
$initials  = '';
foreach (array_slice(preg_split('/\s+/u', trim($siteName)) ?: [], 0, 2) as $word) {
    $initials .= mb_strtoupper(mb_substr($word, 0, 1));
}
$quick = [];
if ($internship !== '') {
    $quick[] = ['Je cherche', 'Un stage ' . (setting('banner_text') !== '' ? setting('banner_text') : 'en informatique ou en réseaux')];
    $quick[] = ['Quand', mb_strtoupper(mb_substr($internship, 0, 1)) . mb_substr($internship, 1)];
}
if ($formation !== '') {
    $quick[] = ['Formation', $formation];
}
if ($place !== '') {
    $quick[] = ['Où', $place];
}
if ($proofs !== []) {
    $quick[] = ['Preuves', implode(' · ', $proofs)];
}
$quick[] = ['Réponse', 'En général sous quelques jours'];

// --- Carte réseau : une « VLAN » par famille, un « hôte » par projet ou étape ----
// Chaque hôte porte une description courte (affichée sur la carte) et une fiche
// détaillée (data-host, JSON) que la console sous la carte affiche au survol.
$statusLed = static fn (string $s): string => 'led--' . status_badge($s);
$clip      = static fn (string $t, int $n): string => mb_strlen($t) > $n ? rtrim(mb_substr($t, 0, $n - 1)) . '…' : $t;
$projectHost = static function (array $p, int $vlanId, string $vlanName) use ($statusLed): array {
    $tags  = array_map(static fn (array $t): string => (string) $t['name'], $p['tags'] ?? []);
    $cats  = array_map(static fn (array $c): string => (string) $c['name'], $p['categories'] ?? []);
    $rows  = [['vlan', $vlanId . ' · ' . $vlanName], ['état', status_label((string) $p['status'])]];
    $date  = date_fr($p['project_date'] ?? null, 'month');
    if ($date !== '') {
        $rows[] = ['date', $date];
    }
    foreach (['role' => 'rôle', 'duration' => 'durée', 'outcome' => 'résultat'] as $field => $label) {
        if (trim((string) ($p[$field] ?? '')) !== '') {
            $rows[] = [$label, trim((string) $p[$field])];
        }
    }
    if ($cats !== []) {
        $rows[] = ['catégories', implode(' · ', $cats)];
    }
    if ($tags !== []) {
        $rows[] = ['technos', implode(', ', $tags)];
    }
    $rows[] = ['résumé', (string) $p['summary']];
    return [
        'label' => (string) $p['title'], 'href' => '/projet/' . $p['slug'], 'led' => $statusLed((string) $p['status']),
        'state' => status_label((string) $p['status']), 'desc' => (string) $p['summary'],
        'tag'   => in_array('tp-ctf', array_column($p['categories'] ?? [], 'slug'), true) ? 'Lab' : '',
        'rows'  => $rows,
    ];
};
$vlans = [];
if ($gameProjects !== []) {
    $vlans[] = ['id' => 10, 'name' => 'Jeux Roblox', 'icon' => 'gamepad',
        'hosts' => array_map(static fn (array $p): array => $projectHost($p, 10, 'Jeux Roblox'), $gameProjects)];
}
if ($techProjects !== []) {
    $vlans[] = ['id' => 20, 'name' => 'Réseau et systèmes', 'icon' => 'network',
        'hosts' => array_map(static fn (array $p): array => $projectHost($p, 20, 'Réseau et systèmes'), $techProjects)];
}
if ($timelineAll !== []) {
    $vlans[] = ['id' => 30, 'name' => 'Parcours', 'icon' => 'book', 'hosts' => array_map(static function (array $t) use ($clip): array {
        $precision = in_array($t['date_precision'] ?? '', ['day', 'month', 'year'], true) ? (string) $t['date_precision'] : 'month';
        $period    = period_fr($t['start_date'] ?? null, $t['end_date'] ?? null, $precision);
        $org       = trim((string) ($t['organization'] ?? ''));
        $where     = trim($org . ($org !== '' && trim((string) ($t['location'] ?? '')) !== '' ? ', ' : '') . trim((string) ($t['location'] ?? '')));
        // Texte brut sans puces de liste : « Missions types : diagnostic… ; remplacement… »
        $plain     = App\Core\Markdown::plain((string) preg_replace('/^\s*[-*]\s+/m', '', (string) ($t['description'] ?? '')));
        $plain     = trim((string) preg_replace('/\s+/u', ' ', $plain));
        $rows      = [['vlan', '30 · Parcours'], ['type', timeline_type_label((string) ($t['type'] ?? 'other'))], ['période', $period]];
        if ($where !== '') {
            $rows[] = ['lieu', $where];
        }
        if ($plain !== '') {
            $rows[] = ['résumé', $clip($plain, 260)];
        }
        return [
            'label' => (string) $t['title'], 'href' => '/parcours#etape-' . (int) $t['id'],
            'led'   => ($t['end_date'] ?? null) === null ? 'led--progress' : 'led--done',
            'state' => $period, 'desc' => $where, 'tag' => '', 'rows' => $rows,
        ];
    }, $timelineAll)];
}
$hostCount = array_sum(array_map(static fn (array $v): int => count($v['hosts']), $vlans));
$gateway = ['cmd' => 'show running-config', 'rows' => array_values(array_filter([
    ['nom', $siteName],
    ['rôle', setting('hero_title')],
    $formation !== '' ? ['formation', $formation] : null,
    // Console : la ville seule (« Avignon (84) » donne « Avignon »).
    ['localisation', trim((string) preg_replace('/\s*\(.*\)\s*$/', '', setting('location')))],
    ['réseau', count($vlans) . ' VLAN · ' . $hostCount . ' machines'],
    ['aide', 'Survolez ou sélectionnez une machine pour afficher sa fiche.'],
], static fn ($r): bool => $r !== null && $r[1] !== ''))];
$json = static fn (array $d): string => (string) json_encode($d, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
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
        <div class="hero__aside quick">
            <div class="quick__head">
<?php if ($photo !== null): ?>
                <img class="quick__photo" src="/uploads/profile/photo.webp" alt="Photo de <?= e($siteName) ?>" width="<?= (int) $photo[0] ?>" height="<?= (int) $photo[1] ?>">
<?php else: ?>
                <span class="quick__avatar" aria-hidden="true"><?= e($initials) ?></span>
<?php endif; ?>
                <div>
                    <h2 class="quick__title" id="titre-30s">En 30 secondes</h2>
                    <p class="quick__sub">L'essentiel pour un recruteur ou un maître de stage</p>
                </div>
            </div>
            <dl class="quick__list">
<?php foreach ($quick as [$label, $value]): ?>
                <div class="quick__row"><dt><?= e($label) ?></dt><dd><?= e($value) ?></dd></div>
<?php endforeach; ?>
            </dl>
            <div class="quick__actions">
<?php if ($cvAvailable): ?>
                <a class="btn btn--light" href="/cv"><?= icon('download') ?>Télécharger mon CV</a>
<?php endif; ?>
                <a class="btn <?= $cvAvailable ? 'btn--outline-light' : 'btn--light' ?>" href="<?= $internship !== '' ? '/contact?sujet=stage' : '/contact' ?>"><?= icon('mail') ?>Me contacter</a>
            </div>
        </div>
    </div>
    <div class="wrap">
        <ul class="stats" aria-label="Chiffres clés">
<?php foreach ($stats as $stat): ?>
            <li class="stats__item"><span class="stats__value"><?= e($stat['value']) ?></span><span class="stats__label"><?= e($stat['label']) ?></span></li>
<?php endforeach; ?>
        </ul>
    </div>
</section>

<?php if ($vlans !== []): ?>
<section class="band band--alt" aria-labelledby="titre-carte">
    <div class="wrap">
<?= partial('site/section-head', [
    'eyebrow' => 'Vue d\'ensemble',
    'title'   => 'Mon réseau de projets',
    'id'      => 'titre-carte',
    'lead'    => 'Chaque machine est un projet, un lab ou une étape de mon parcours, rangée dans son VLAN. Survolez-en une pour lire sa fiche dans la console, sélectionnez-la pour l\'ouvrir.',
]) ?>
        <div class="netmap" data-netmap data-default="<?= e($json($gateway)) ?>">
            <div class="netmap__core" data-host="<?= e($json($gateway)) ?>">
                <span class="netmap__core-icon"><?= icon('network', 22) ?></span>
                <span class="netmap__core-text"><span class="netmap__core-name"><?= e($siteName) ?></span><span class="netmap__ip" aria-hidden="true">10.0.0.1 · passerelle</span></span>
            </div>
            <ul class="netmap__vlans">
<?php foreach ($vlans as $vlan): ?>
                <li class="netmap__vlan">
                    <h3 class="netmap__switch"><?= icon($vlan['icon'], 18) ?><span class="netmap__vlan-id">VLAN <?= (int) $vlan['id'] ?></span><?= e($vlan['name']) ?><span class="netmap__count"><?= count($vlan['hosts']) ?></span></h3>
                    <ul class="netmap__hosts">
<?php foreach ($vlan['hosts'] as $i => $host):
    $ip = '10.0.' . (int) $vlan['id'] . '.' . (11 + $i);
?>
                        <li class="netmap__host" data-host="<?= e($json(['cmd' => 'show host ' . $ip, 'title' => $host['label'], 'rows' => $host['rows']])) ?>">
                            <span class="netmap__led <?= e($host['led']) ?>" aria-hidden="true"></span>
                            <div class="netmap__host-body">
                                <p class="netmap__host-title"><a class="netmap__host-link" href="<?= e($host['href']) ?>"><?= e($host['label']) ?></a><?php if ($host['tag'] !== ''): ?> <span class="netmap__tag"><?= e($host['tag']) ?></span><?php endif; ?></p>
<?php if ($host['desc'] !== ''): ?>
                                <p class="netmap__desc"><?= e($host['desc']) ?></p>
<?php endif; ?>
                                <p class="netmap__host-meta"><span class="netmap__ip" aria-hidden="true"><?= e($ip) ?></span><span class="netmap__state"><?= e($host['state']) ?></span></p>
                            </div>
                        </li>
<?php endforeach; ?>
                    </ul>
                </li>
<?php endforeach; ?>
            </ul>
            <div class="netmap__console" data-netmap-console aria-hidden="true" hidden>
                <p class="netmap__console-bar"><span class="netmap__console-dots"><span></span><span></span><span></span></span>console · <?= e(mb_strtolower((string) strtok($siteName, ' '))) ?>@passerelle</p>
                <div class="netmap__console-body" data-netmap-output></div>
            </div>
            <ul class="netmap__legend" aria-label="Légende">
                <li><span class="netmap__led led--done" aria-hidden="true"></span>Terminé</li>
                <li><span class="netmap__led led--progress" aria-hidden="true"></span>En cours</li>
                <li><span class="netmap__led led--planned" aria-hidden="true"></span>Projet futur</li>
            </ul>
        </div>
    </div>
</section>
<?php endif; ?>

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
