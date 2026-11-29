<?php
/**
 * En-tête du thème « pro » : monogramme, nom, navigation, bouton de contact,
 * menu mobile (site.js : [data-menu-toggle] ouvre [data-menu-panel]).
 *
 * Variables :
 *   $siteName string
 *   $links    array{linkedin:string, github:string}  URL déjà validées (ou '')
 */

declare(strict_types=1);

$siteName = isset($siteName) ? (string) $siteName : setting('site_name', 'Alexandre Derbez');
$links    = isset($links) && is_array($links) ? $links : ['linkedin' => '', 'github' => ''];
$role     = setting('site_class', 'BTS CIEL · IR');

// Monogramme : initiales des deux premiers mots du nom (« AD »).
$initials = '';
foreach (array_slice(preg_split('/\s+/u', trim($siteName)) ?: [], 0, 2) as $word) {
    $initials .= mb_strtoupper(mb_substr($word, 0, 1));
}

$items = [
    ['label' => 'Accueil',     'href' => '/',             'active' => is_current('/')],
    ['label' => 'Projets',     'href' => '/projets/jeux', 'active' => is_current('/projets') || is_current('/projet')],
    ['label' => 'Parcours',    'href' => '/parcours',     'active' => is_current('/parcours')],
    ['label' => 'Compétences', 'href' => '/competences',  'active' => is_current('/competences')],
    ['label' => 'À propos',    'href' => '/a-propos',     'active' => is_current('/a-propos')],
];
$contactActive = is_current('/contact');
?>
<header class="topbar">
    <div class="wrap topbar__inner">
        <a class="logo" href="/">
            <span class="logo__mark" aria-hidden="true"><?= e($initials !== '' ? $initials : 'P') ?></span>
            <span class="logo__text">
                <span class="logo__name"><?= e($siteName) ?></span>
<?php if ($role !== '' || setting('dev_notice') === '1'): ?>
                <span class="logo__role"><?= e($role) ?><?php if (setting('dev_notice') === '1'): ?><span class="dev-badge">En développement</span><?php endif; ?></span>
<?php endif; ?>
            </span>
        </a>

        <button class="menu-btn" type="button" aria-expanded="false" aria-controls="menu-mobile" aria-label="Menu" data-menu-toggle hidden>
            <?= icon('menu', 22, 'icon icon-open') ?>
            <?= icon('close', 22, 'icon icon-close') ?>
        </button>

        <nav class="nav" aria-label="Navigation principale">
            <ul class="nav__list">
<?php foreach ($items as $item): ?>
                <li><a class="nav__link" href="<?= e($item['href']) ?>"<?= $item['active'] ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a></li>
<?php endforeach; ?>
            </ul>
            <a class="btn btn--primary btn--sm nav__cta" href="/contact"<?= $contactActive ? ' aria-current="page"' : '' ?>><?= icon('mail', 16) ?>Contact</a>
        </nav>
    </div>

    <div class="mobile-menu" id="menu-mobile" data-menu-panel hidden>
        <nav class="wrap mobile-menu__inner" aria-label="Menu complet">
            <ul class="mobile-menu__list">
<?php foreach ($items as $item): ?>
                <li><a class="mobile-menu__link" href="<?= e($item['href']) ?>"<?= $item['active'] ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a></li>
<?php endforeach; ?>
                <li><a class="mobile-menu__link" href="/contact"<?= $contactActive ? ' aria-current="page"' : '' ?>>Contact</a></li>
            </ul>
            <ul class="mobile-menu__extra">
<?php if ($links['linkedin'] !== ''): ?>
                <li><a href="<?= e($links['linkedin']) ?>" rel="noopener noreferrer"><?= icon('linkedin', 18) ?>LinkedIn</a></li>
<?php endif; ?>
<?php if ($links['github'] !== ''): ?>
                <li><a href="<?= e($links['github']) ?>" rel="noopener noreferrer"><?= icon('github', 18) ?>GitHub</a></li>
<?php endif; ?>
<?php if (App\Core\PdfUpload::exists()): ?>
                <li><a href="/cv"><?= icon('download', 18) ?>CV (PDF)</a></li>
<?php endif; ?>
            </ul>
        </nav>
    </div>
</header>
