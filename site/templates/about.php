<?php
/**
* @var \Kirby\Cms\Site $site
* @var \Kirby\Cms\Page $page
*/
?>
<?php snippet('layout/head'); ?>
<?php snippet('layout/header'); ?>
  <main class="l-page" data-template="profile">
  <?php snippet('layout/page-head', [
      'title' => $page->headline()->or($page->title()),
      'subtitle' => $page->subheadline()->isNotEmpty() ? $page->subheadline() : null,
  ]) ?>
  <section class="">
    <?php snippet('utilities/layouts', ['layouts' => $page->layout()->toLayouts()]) ?>
  </section>

  <!-- Team Galleries Section -->
  <?php snippet('content-types/team/teamsSection', [
      'staff' => $staff,
      'volunteers' => $volunteers,
      'partners' => $partners,
      'issuers' => $issuers,
  ]) ?>

  </main>
<?php snippet('layout/footer'); ?>
<?php snippet('layout/foot'); ?>
