<?php
/**
 * @var \Kirby\Cms\Site $site
 * @var \Kirby\Cms\Page $page
 */
?>
<?php
if (!$page->isVisible()) {
    go(site()->errorPage()->url(), 404);
}
?>

<?php snippet('layout/head'); ?>
<?php snippet('layout/header'); ?>

    <main class="l-page" data-template="text">
        <?php snippet('layout/page-head', [
            'title' => $page->headline()->or($page->title()),
            'subtitle' => $page->subheadline()->isNotEmpty() ? $page->subheadline() : null,
        ]) ?>

        <section>

            <?php snippet('utilities/layouts', ['layouts' => $page->layout()->toLayouts()]) ?>

        </section>
    </main>

<?php snippet('layout/footer'); ?>
<?php snippet('layout/foot'); ?>
