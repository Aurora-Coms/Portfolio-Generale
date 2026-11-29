<?php
/**
 * Bandeau d'annonce du thème « pro » : stage recherché, au-dessus de l'en-tête.
 * Réglages : banner_enabled, banner_title, banner_text, internship_start/end.
 */

declare(strict_types=1);

if (setting('banner_enabled') !== '1') {
    return;
}

$title = setting('banner_title', 'Recherche de stage');
$text  = setting('banner_text');
$start = setting('internship_start');
$end   = setting('internship_end');

// « du 18 mai au 26 juin 2026 » : l'année n'est écrite qu'une fois si identique.
$period = '';
$from = date_fr($start);
$to   = date_fr($end);
if ($from !== '' && $to !== '') {
    if (substr($start, 0, 4) === substr($end, 0, 4)) {
        $from = preg_replace('/\s\d{4}$/', '', $from) ?? $from;
    }
    $period = 'du ' . $from . ' au ' . $to;
} elseif ($from !== '') {
    $period = 'à partir du ' . $from;
}
?>
<aside class="announce" aria-label="<?= e($title) ?>">
    <div class="wrap announce__inner">
        <p class="announce__text">
            <span class="announce__dot" aria-hidden="true"></span>
            <span><strong><?= e($title) ?></strong><?= $text !== '' ? ' ' . e($text) : '' ?><?= $period !== '' ? ', ' . e($period) : '' ?></span>
        </p>
        <a class="announce__link" href="/contact?sujet=stage">Proposer un stage<?= icon('arrow', 16) ?></a>
    </div>
</aside>
