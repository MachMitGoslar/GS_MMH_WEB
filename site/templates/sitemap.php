<?php

/**
 * Blueprint template for HTML Sitemap
 * @var \Kirby\Cms\Site $site
 * @var \Kirby\Cms\Page $page
 * Delivered by the Controller
 * @var \Kirby\Cms\Pages $pages
 */

?>

<?php snippet('layout/head'); ?>
<?php snippet('layout/header'); ?>

    <main class="l-page" data-template="overview">
        <?php snippet('layout/page-head', [
            'title' => $page->title(),
            'subtitle' => $page->subtitle()->isNotEmpty() ? $page->subtitle() : null,
        ]) ?>

        <?php if ($page->intro_text()->isNotEmpty()) : ?>
        <div class="l-container">
            <div class="type-text l-prose"><?= $page->intro_text() ?></div>
        </div>
        <?php endif ?>

        <?php snippet('sections/page-section', ['pages' => $page->pages()->toPages()]) ?>
    </main>

<?php snippet('layout/footer'); ?>
<?php snippet('layout/foot'); ?>
