<?php
/**
 * Notes (Tagebuch) Listing Template
 * @var \Kirby\Cms\Site $site
 * @var \Kirby\Cms\Page $page
 */
?>
<?php snippet('layout/head'); ?>
<?php snippet('layout/header'); ?>

<main class="l-page main" data-template="overview">
  <?php snippet('layout/page-head', [
      'title' => $page->title()->html(),
      'subtitle' => $page->subheadline()->isNotEmpty() ? $page->subheadline()->html() : null,
  ]) ?>

  <?php $notes = $page->children()->listed()->sortBy(fn ($note) => $note->publishedTimestamp(), 'desc'); ?>
  <section class="l-container" aria-label="Tagebucheinträge">
    <?php if ($notes->count() > 0) : ?>
      <?php /* Ein Raster, nach Datum; hervorgehobene Einträge sind doppelt breit und farbig */ ?>
      <?php snippet('utilities/card-list', ['pages' => $notes, 'columns' => 3, 'featured' => 'field']) ?>
    <?php else : ?>
    <p class="type-text">Noch keine Tagebucheinträge vorhanden.</p>
    <?php endif ?>
  </section>
</main>

<?php snippet('layout/footer'); ?>
<?php snippet('layout/foot'); ?>
