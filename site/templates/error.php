<?php

use Kirby\Cms\Pages;

/**
 * Error page template
 * @var Pages $navigation
 */

?>

<?php snippet('layout/head'); ?>
<?php snippet('layout/header'); ?>

    <main class="l-page" data-template="text">
        <?php snippet('layout/page-head', [
            'title' => 'Da ist etwas schiefgelaufen.',
        ]) ?>

        <section>
            <div class="grid content">

                <p class="type-text grid-item" data-span="1/1">
                    Leider können wir die, von dir gesuchte Seite nicht finden.
                    Vielleicht findest du die gesuchte Seite hier:
                </p>
            </div>
            <?= snippet('sections/page-section', [
                'pages' => $navigation,
            ]) ?>

        </section>
    </main>

<?php snippet('layout/footer'); ?>
<?php snippet('layout/foot'); ?>
