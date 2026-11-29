<?php
/**
 * Page d'erreur, thème « pro ». Les erreurs de l'administration gardent la vue
 * d'origine (gabarit d'administration, non concerné par les thèmes).
 *
 * Variables : $status, $message, $detail, $meta (voir app/Views/site/errors/error.php).
 */

declare(strict_types=1);

use App\Core\Request;

if (str_starts_with(Request::path(), '/admin') || Request::path() === '/setup-admin.php') {
    require APP_PATH . '/Views/site/errors/error.php';
    return;
}

$status  = (int) ($status ?? 500);
$message = trim((string) ($message ?? ''));
$detail  = isset($detail) && is_string($detail) && $detail !== '' ? $detail : null;
$title   = (string) (($meta['title'] ?? '') ?: 'Erreur');

$defaultText = match ($status) {
    400     => 'La requête envoyée est invalide.',
    403     => 'Vous n\'avez pas l\'autorisation d\'accéder à cette page.',
    404     => 'Cette page n\'existe pas ou a été déplacée.',
    405     => 'Cette action n\'est pas possible à cette adresse.',
    413     => 'Les fichiers envoyés sont trop volumineux.',
    419     => 'Votre session a expiré. Rechargez la page puis recommencez.',
    429     => 'Trop de tentatives en peu de temps. Patientez quelques minutes puis réessayez.',
    503     => 'Le site est momentanément indisponible. Réessayez dans quelques instants.',
    default => 'Une erreur inattendue s\'est produite. Elle a été enregistrée et sera corrigée.',
};
$text = $message !== '' ? $message : $defaultText;
?>
<section class="band error-hero" aria-labelledby="erreur-titre">
    <div class="wrap error-hero__inner">
        <p class="error-hero__status" aria-hidden="true"><?= $status ?></p>
        <h1 class="error-hero__title" id="erreur-titre"><?= e($title) ?><span class="sr-only"> (erreur <?= $status ?>)</span></h1>
        <p class="error-hero__text"><?= e($text) ?></p>
        <div class="error-hero__actions">
            <a class="btn btn--primary" href="/"><?= icon('home', 18) ?>Retour à l'accueil</a>
            <a class="btn btn--secondary" href="/projets/jeux">Voir les projets</a>
            <a class="btn btn--secondary" href="/contact"><?= icon('mail', 18) ?>Me contacter</a>
        </div>
<?php if ($detail !== null): ?>
        <pre class="error-hero__detail" tabindex="0" aria-label="Détail technique (affiché en développement uniquement)"><?= e($detail) ?></pre>
<?php endif; ?>
    </div>
</section>
