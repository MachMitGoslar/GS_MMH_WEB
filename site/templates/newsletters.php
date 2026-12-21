<?php
/**
* @var \Kirby\Cms\Site $site
* @var \Kirby\Cms\Page $page
*/
?>

<?php snippet('layout/head'); ?>
<?php snippet('layout/header'); ?>

<main class="l-page main" data-template="overview">

  <!-- Hero Section -->
  <?php snippet('layout/page-head', ['title' => $page->headline()->or($page->title())->html()]) ?>

  <?php
    // Neueste Ausgabe zuerst: publish_date, sonst das Feld published.
    // published() ist eine Page-Methode, deshalb über content() lesen.
    $newsletters = $page->children()->listed()->sortBy(function ($newsletter) {
        foreach (['publish_date', 'published'] as $field) {
            $value = $newsletter->content()->get($field);
            if ($value->isNotEmpty()) {
                return mmhTimestampValue($value);
            }
        }

        return mmhTimestampValue($newsletter->modified());
    }, 'desc');
  ?>
  <section class="l-container l-stack" aria-label="Newsletter-Ausgaben">
    <?php if ($page->description()->isNotEmpty()) : ?>
    <p class="type-text l-prose"><?= $page->description()->html() ?></p>
    <?php endif ?>

    <?php if ($newsletters->count() > 0) : ?>
      <?php snippet('utilities/card-list', ['pages' => $newsletters, 'columns' => 3]) ?>
    <?php else : ?>
    <p class="type-text c-nl-muted">Noch keine Newsletter veröffentlicht.</p>
    <?php endif ?>
  </section>

  <?php if ($page->cta_text()->isNotEmpty() || $page->cta_button_text()->isNotEmpty()) : ?>
  <section class="c-band" data-band="strong" data-theme="brand" aria-labelledby="nl-abo">
    <div class="l-container c-nl-cta">
      <div class="l-stack l-stack--tight">
        <h2 class="type-headline" id="nl-abo">Newsletter abonnieren</h2>
        <?php if ($page->cta_text()->isNotEmpty()) : ?>
        <p class="type-text"><?= $page->cta_text()->html() ?></p>
        <?php endif ?>
      </div>
      <?php snippet('utilities/button', [
          'label' => $page->cta_button_text()->or('Jetzt abonnieren'),
          'class' => 'newsletter-subscribe-open',
          'attrs' => ['aria-haspopup' => 'dialog', 'aria-controls' => 'newsletter-subscribe-modal', 'data-modal-open' => 'newsletter-subscribe-modal'],
      ]) ?>
    </div>
  </section>
  <?php endif ?>

  <?= snippet('content-types/newsletter/newsletterTeaser', ['showTeaser' => false]) ?>

</main>

<?php snippet('layout/footer'); ?>
<?php snippet('layout/foot'); ?>
