<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="generator" content="MachMit!Haus Website <?= esc(mmhVersion()) ?>">

    <?php if (!$kirby->option('debug')) : ?>
        <?php snippet('seo/meta') ?>
    <?php else : ?>
        <?php if (!$kirby->user() && $kirby->option('mmh.debugLock', true) && $page->slug() !== 'not-allowed') {
            go('/not-allowed', 403);
        } ?>

        <meta name="robots" content="noindex, nofollow" />
        <meta name="description" content=" ************ THIS IS A DEBUG SITE ********* All displayed content is for testing only! ********" />
        <script>
            console.warn("************ THIS IS A DEBUG SITE ********* All displayed content is for testing only! ********");
        </script>
    <?php endif ?>
    
    <?= $slots->head() ?>
    <?php foreach (['regular', 'bold'] as $weight) : ?>
        <link rel="preload" href="<?= url('assets/fonts/inter-' . $weight . '.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <?php endforeach ?>
    <?= css(\Mmh\Site\Stylesheet::bundle()) ?>

</head>
<body>
