<?php

/**
 * Download Block
 *
 * Available blocks
 * - $block->file()   -> the file
 * - $block->title()  -> main title
 * - $block->text()   -> description in black
 */

/** @var \Kirby\Cms\Block $block */
?>

<?php if ($file = $block->file()->toFile()) : ?>
    <!-- Ganze Box klickbar -->
    <a href="<?= $file->url() ?>" download class="c-downloadBlock flex items-start gap-4 p-4 border rounded-md bg-white shadow-sm no-underline">

        <!-- Icon links -->
        <div class="c-downloadBlock__icon flex-shrink-0 mt-1">
            <div class="c-downloadBlock__meta">
                <div class="c-downloadBlock__icon">
                    <?php snippet('utilities/icon', ['name' => 'cloud-download', 'size' => 32]) ?>
                </div>

                <span class="c-downloadBlock__size">
            <?= $file->niceSize() ?>
        </span>
            </div>
        </div>

        <!-- Textbereich -->
        <div class="c-downloadBlock__content">
            <?php if ($block->title()->isNotEmpty()) : ?>
                <p class="c-downloadBlock__title"><?= $block->title() ?></p>
            <?php endif; ?>
            <?php if ($block->text()->isNotEmpty()) : ?>
                <p class="c-downloadBlock__description"><?= $block->text() ?></p>
            <?php endif; ?>
        </div>

    </a>
<?php endif; ?>
