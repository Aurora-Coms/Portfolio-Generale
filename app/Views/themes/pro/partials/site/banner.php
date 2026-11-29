<?php
/**
 * Bandeau d'annonce du thème « pro » : stage recherché, au-dessus de l'en-tête.
 * Réglages : banner_enabled, banner_title, banner_text, internship_start/end.
 */

declare(strict_types=1);

if (!internship_active()) {
    return;
}

$title = setting('banner_title', 'Recherche de stage');
$text  = setting('banner_text');
$start = setting('internship_start');
$end   = setting('internship_end');

// « du 17 mai au 25 juin 2027 » : l'année n'est écrite qu'une fois si identique.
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
        <p class="announce__text<?= $period !== '' ? ' announce__text--short' : '' ?>">
            <span class="announce__dot" aria-hidden="true"></span>
            <span class="announce__long"><strong><?= e($title) ?></strong><?= $text !== '' ? ' ' . e($text) : '' ?><?= $period !== '' ? ', ' . e($period) : '' ?></span>
<?php if ($period !== ''): ?>
            <?php /* Téléphone : une seule ligne (« Stage du 17 mai au 25 juin », sans l'année). */ ?>
            <span class="announce__short"><strong>Stage</strong> <?= e(preg_replace('/\s\d{4}$/', '', $period) ?? $period) ?></span>
<?php endif; ?>
        </p>
        <a class="announce__link" href="/contact?sujet=stage"><span>Proposer<span class="announce__long"> un stage</span></span><?= icon('arrow', 16) ?></a>
    </div>
</aside>
