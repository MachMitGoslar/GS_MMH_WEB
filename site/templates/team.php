<?php snippet('layout/head'); ?>
<?php snippet('layout/header'); ?>

<main class="l-page" data-template="overview">
    <?php snippet('layout/page-head', [
        'title' => $page->headline()->or('Teams & Unterstützer:innen'),
        'subtitle' => $page->subheadline()->isNotEmpty() ? $page->subheadline() : null,
    ]) ?>
    <?php snippet('content-types/team/teamsSection', data: [
        'staff' => $staff,
        'volunteers' => $volunteers,
        'partners' => $partners,
        'issuers' => $issuers,
    ]); ?>
</main>

<?php snippet('layout/footer'); ?>
<?php snippet('layout/foot'); ?>