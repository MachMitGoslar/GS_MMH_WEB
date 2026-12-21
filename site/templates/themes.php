<?php
/**
 * Overview of all Themenfelder.
 *
 * @var \Kirby\Cms\Site $site
 * @var \Kirby\Cms\Page $page
 */
?>

<?php snippet('layout/head'); ?>
<?php snippet('layout/header'); ?>

<main class="l-page" data-template="overview">

    <?php snippet('layout/page-head', [
        'title' => $page->headline()->or($page->title()),
        'subtitle' => $page->subheadline()->isNotEmpty() ? $page->subheadline() : null,
    ]) ?>

    <section class="grid content">
        <section class="grid-item" data-span="1/1">
            <div class="mb-4">
                <?php snippet('utilities/card-list', ['pages' => $page->children()->listed()]) ?>
            </div>
        </section>
    </section>

</main>

<?php snippet('layout/footer'); ?>
<?php snippet('layout/foot'); ?>
