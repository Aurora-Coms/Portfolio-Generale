<?php
/**
 * Contact : formulaire et informations pratiques.
 *
 * Variables (ContactController::form) :
 *   $old        array<string,string>  valeurs saisies (name, email, subject, message, consent)
 *   $errors     array<string,string>  erreurs par champ ; '_form' = erreur générale (jeton, limite)
 *   $formTs     string  jeton horodaté signé (champ caché form_ts)
 *   $honeypot   string  nom du champ piège
 *   $limits     array   name, subject, messageMin, messageMax
 *   $linkedin   string  URL LinkedIn validée ou ''
 *   $github     string  URL GitHub validée ou ''
 *   $location   string  ville (réglage location)
 *   $internship string  « du 17 mai au 25 juin 2027 » si un stage est recherché, sinon ''
 *
 * L'adresse e-mail affichée est le réglage contact_email (celle qui reçoit
 * aussi les messages du formulaire).
 */

declare(strict_types=1);

$old        = isset($old) && is_array($old) ? $old : [];
$errors     = isset($errors) && is_array($errors) ? $errors : [];
$formTs     = (string) ($formTs ?? '');
$honeypot   = (string) ($honeypot ?? 'website');
$limits     = isset($limits) && is_array($limits) ? $limits : [];
$linkedin   = (string) ($linkedin ?? '');
$github     = (string) ($github ?? '');
$location   = (string) ($location ?? '');
$internship = (string) ($internship ?? '');

$maxName    = (int) ($limits['name'] ?? 100);
$maxSubject = (int) ($limits['subject'] ?? 150);
$minMessage = (int) ($limits['messageMin'] ?? 10);
$maxMessage = (int) ($limits['messageMax'] ?? 5000);

$email     = filter_var(setting('contact_email'), FILTER_VALIDATE_EMAIL) ? setting('contact_email') : '';
$mailto    = $email !== '' ? 'mailto:' . $email . ($internship !== '' ? '?subject=' . rawurlencode('Proposition de stage') : '') : '';

$formError   = (string) ($errors['_form'] ?? '');
$fieldErrors = array_diff_key($errors, ['_form' => true]);
?>
<?= partial('site/page-header', [
    'title'      => 'Contact',
    'lead'       => 'Une proposition de stage, une question sur un projet ou sur mon parcours : écrivez-moi.',
    'breadcrumb' => [['label' => 'Accueil', 'href' => '/'], ['label' => 'Contact']],
]) ?>

<div class="band band--tight">
    <div class="wrap detail detail--contact">
        <div class="detail__main">
<?php if (static_site()): ?>
        <section class="card card--pad form-card" aria-labelledby="titre-formulaire">
            <h2 class="form-card__title" id="titre-formulaire">M'écrire</h2>
<?php if ($email !== ''): ?>
            <p>Par e-mail : <a class="contact-email" href="<?= e($mailto) ?>"><?= e($email) ?></a></p>
<?php endif; ?>
            <div class="contact-actions">
<?php if ($email !== ''): ?>
                <a class="btn btn--primary" href="<?= e($mailto) ?>"><?= icon('mail') ?>Envoyer un e-mail</a>
<?php endif; ?>
<?php if ($linkedin !== ''): ?>
                <a class="btn <?= $email !== '' ? 'btn--secondary' : 'btn--primary' ?>" href="<?= e($linkedin) ?>" rel="noopener noreferrer"><?= icon('linkedin') ?>M'écrire sur LinkedIn</a>
<?php endif; ?>
            </div>
        </section>
<?php else: ?>
        <form class="form card card--pad form-card" method="post" action="/contact" novalidate data-focus-error aria-labelledby="titre-formulaire">
            <h2 class="form-card__title" id="titre-formulaire">Envoyer un message</h2>
            <?= csrf_field() ?>
            <input type="hidden" name="form_ts" value="<?= e($formTs) ?>">
<?php if ($errors !== []): ?>
<?= partial('site/alert', [
    'type'    => 'error',
    'title'   => 'Le message n\'a pas pu être envoyé',
    'message' => $formError !== '' ? $formError : 'Corrigez les champs signalés ci-dessous.',
    'html'    => $formError !== '' && $fieldErrors !== [] ? '<p>Corrigez aussi les champs signalés ci-dessous.</p>' : '',
]) ?>
<?php endif; ?>
            <p class="form__note">Les champs marqués d'un astérisque (<span class="text-accent">*</span>) sont obligatoires.</p>
            <div class="form-row form-row--2">
<?= partial('site/field', [
    'name'      => 'name',
    'label'     => 'Nom',
    'required'  => true,
    'maxlength' => $maxName,
    'value'     => old($old, 'name'),
    'error'     => $errors['name'] ?? '',
    'attrs'     => ['autocomplete' => 'name'],
]) ?>
<?= partial('site/field', [
    'name'     => 'email',
    'type'     => 'email',
    'label'    => 'Adresse e-mail',
    'required' => true,
    'maxlength' => 254,
    'value'    => old($old, 'email'),
    'error'    => $errors['email'] ?? '',
    'attrs'    => ['autocomplete' => 'email', 'inputmode' => 'email', 'autocapitalize' => 'none', 'spellcheck' => 'false'],
]) ?>
            </div>
<?= partial('site/field', [
    'name'      => 'subject',
    'label'     => 'Sujet',
    'optional'  => true,
    'maxlength' => $maxSubject,
    'value'     => old($old, 'subject'),
    'error'     => $errors['subject'] ?? '',
]) ?>
<?= partial('site/field', [
    'name'      => 'message',
    'type'      => 'textarea',
    'label'     => 'Message',
    'required'  => true,
    'maxlength' => $maxMessage,
    'counter'   => true,
    'hint'      => 'Entre ' . $minMessage . ' et ' . $maxMessage . ' caractères.',
    'value'     => old($old, 'message'),
    'error'     => $errors['message'] ?? '',
]) ?>
<?= partial('site/field', [
    'name'     => 'consent',
    'type'     => 'checkbox',
    'required' => true,
    'label'    => 'J\'accepte que les informations saisies soient utilisées pour répondre à ma demande.',
    'value'    => old($old, 'consent'),
    'error'    => $errors['consent'] ?? '',
    'after'    => '<p class="field__hint"><a href="/mentions-legales#donnees">Comment mes données sont-elles utilisées ?</a></p>',
]) ?>
<?= partial('site/honeypot', ['name' => $honeypot]) ?>
            <div class="form__actions">
                <button class="btn btn--primary" type="submit"><?= icon('mail') ?>Envoyer le message</button>
            </div>
            <p class="form__note">Vos données (nom, e-mail, sujet, message) servent uniquement à vous répondre. Elles ne sont ni cédées ni revendues et sont supprimées automatiquement au bout de 12 mois. <a href="/mentions-legales#donnees">En savoir plus</a></p>
        </form>
<?php endif; ?>
        </div>

        <aside class="detail__aside" aria-labelledby="titre-infos-contact">
            <div class="card card--pad contact-info">
                <h2 class="info-card__title" id="titre-infos-contact">Infos pratiques</h2>
                <ul class="contact-info__list">
<?php if ($internship !== ''): ?>
                    <li class="contact-info__item contact-info__item--highlight">
                        <span class="contact-info__icon"><?= icon('calendar', 18) ?></span>
                        <div><p class="contact-info__label">Disponibilité</p><p class="contact-info__value">Stage recherché <?= e($internship) ?>, en développement informatique ou en réseaux.</p></div>
                    </li>
<?php endif; ?>
<?php if ($email !== ''): ?>
                    <li class="contact-info__item">
                        <span class="contact-info__icon"><?= icon('mail', 18) ?></span>
                        <div><p class="contact-info__label">E-mail</p><p class="contact-info__value"><a href="<?= e($mailto) ?>"><?= e($email) ?></a></p></div>
                    </li>
<?php endif; ?>
<?php if ($linkedin !== ''): ?>
                    <li class="contact-info__item">
                        <span class="contact-info__icon"><?= icon('linkedin', 18) ?></span>
                        <div><p class="contact-info__label">LinkedIn</p><p class="contact-info__value"><a href="<?= e($linkedin) ?>" rel="noopener noreferrer">Voir mon profil LinkedIn</a></p></div>
                    </li>
<?php endif; ?>
<?php if ($github !== ''): ?>
                    <li class="contact-info__item">
                        <span class="contact-info__icon"><?= icon('github', 18) ?></span>
                        <div><p class="contact-info__label">GitHub</p><p class="contact-info__value"><a href="<?= e($github) ?>" rel="noopener noreferrer">Voir mon profil GitHub</a></p></div>
                    </li>
<?php endif; ?>
<?php if ($location !== ''): ?>
                    <li class="contact-info__item">
                        <span class="contact-info__icon"><?= icon('globe', 18) ?></span>
                        <div><p class="contact-info__label">Localisation</p><p class="contact-info__value"><?= e($location) ?></p></div>
                    </li>
<?php endif; ?>
                </ul>
            </div>
        </aside>
    </div>
</div>
