<?php
/**
* @var \Kirby\Cms\Site $site
* @var \Kirby\Cms\Page $page
*/
?>
<?php snippet('layout/head'); ?>
<?php snippet('layout/header'); ?>

<main class="l-page main" data-template="text">

    <?php snippet('sections/hero') ?>

    <section class="grid content">
      <?= $page->content_data() ?>
    </section>
</main>
<?php snippet('layout/footer'); ?>
<?php snippet('layout/foot'); ?>
