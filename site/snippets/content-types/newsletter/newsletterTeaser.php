<?php
use Kirby\Toolkit\Str;

/**
* @var Kirby\Cms\Site $site
* @var Kirby\Cms\Page $page
* @var tobimori\DreamForm\Models\FormPage $modalForm
*
* @var bool|null $showTeaser
*/
$showTeaser = $showTeaser ?? true;

// Die Einstellungen liegen auf der Newsletter-Übersicht (Reiter „Anmeldung“).
// Fallback auf die alten Felder der Website, bis der Inhalt umgezogen ist.
$newsletterPage = $site->find('newsletter');
$setting = function (string $key, ?string $legacy = null) use ($site, $newsletterPage) {
    $value = $newsletterPage?->content()->get($key);
    if ($value && $value->isNotEmpty()) {
        return $value;
    }
    $old = $site->content()->get($key);
    return $old->isNotEmpty() || $legacy === null ? $old : $site->content()->get($legacy);
};

$modalHeadline = $setting('modalHeadline', 'newsletterModalHeadline')->or('Newsletter abonnieren');
$modalText = $setting('modalText', 'newsletterModalText')->or('Erhalte Neuigkeiten aus dem MachMit!Haus direkt per E-Mail.');
$modalForm = $setting('registrationForm');
?>
<?php if ($showTeaser === true) : ?>
<div class="c-newsletter-teaser grid-item" data-span="1/2">
  <div class="mb-5">
    <h2 class="type-headline-big color-fg-light mb-3"><?= $setting('newsletterTeaserHeadline') ?></h2>
    <p class="type-title-small color-fg-light mb-3"><?= $setting('newsletterTeaserSubheadline') ?></p>
    <p class="type-text color-fg-light"><?= $setting('newsletterTeaserText') ?></p>
  </div>
  <div>
    <?php snippet('utilities/button', [
        'label' => $setting('newsletterTeaserButtonText'),
        'class' => 'newsletter-subscribe-open',
        'attrs' => ['aria-haspopup' => 'dialog', 'aria-controls' => 'newsletter-subscribe-modal', 'data-modal-open' => 'newsletter-subscribe-modal'],
    ]) ?>
  </div>
</div>
<?php endif ?>

<?php snippet('shared/modal', [
    'id' => 'newsletter-subscribe-modal',
    'modifier' => 'newsletter-subscribe-modal',
    'ariaLabel' => 'newsletter-subscribe-title',

    'slotTitle' => function () use ($modalHeadline, $modalText) {
        ?>
        <h2 class="type-headline-biggest mb-2" id="newsletter-subscribe-title"><?= esc($modalHeadline) ?></h2>
        <p class="type-text mb-3"><?= esc($modalText) ?></p>
        <?php
    },

    'slotContent' => function () use ($modalForm) {
        ?>
        <?=snippet('content-elements/form', ['form' => $modalForm->toPage(), 'className' => 'newsletter-subscribe-form']); ?>
        <?php
    },
]) ?>
<script>
  (() => {
    const dialog = document.getElementById('newsletter-subscribe-modal');
    if (!dialog) return;

    const form = dialog.querySelector('.newsletter-subscribe-form');

    const success = dialog.querySelector('div#<?= Str::replace($modalForm->id(), '- page://', '') ?>');
    const errors = form?.querySelectorAll('.dreamform-error');
    
    const submit = form?.querySelector('button[type="submit"]');

    if(form && submit) {
      submit.addEventListener('click', (event) => {
        event.preventDefault();
        form.requestSubmit();
      });
    }
    if (errors) {
      for(const error of errors.entries()) {
       if (error[1].innerHTML) {
         dialog.showModal();
         error[1].focus();
         break;
       }
      }
    }

    if (!form && success) {
      dialog.showModal();
      success.focus();
    }

  })();
</script>
