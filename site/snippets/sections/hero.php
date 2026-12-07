<?php
/**
 * @var \Kirby\Cms\Site $site
 * @var \Kirby\Cms\Page $page
 * @var bool $placeholder Heller Marken-Platzhalter statt des dunklen Bands, wenn es kein Bild gibt
 * @var \Kirby\Cms\File|null $image Image to show instead of the page's cover (hero block)
 * @var string|null $variant wide (default) or standard (16:9)
 * @var string|null $focus Focus point of the image for this usage ("x% y%")
 */

$placeholder ??= false;
$image ??= null;
$variant ??= 'wide';
// The page's cover brings the page's own focus, a given image the caller's
$focus ??= $image === null && method_exists($page, 'coverFocus') ? $page->coverFocus() : null;

$heroImages = $image ?? $page->cover(); // check if cover() exists and then run the toFiles() method
?>


<div class="c-hero" data-variant="<?= esc($variant) ?>">

    <?php // instead of getting pictures from here, use the images of the field "hero" of each page?>
    <?php if ($heroImages && $heroImages->isNotEmpty()) : ?>
            <?php snippet('utilities/image', [
                'file' => $heroImages,
                'role' => 'hero',
                'ratio' => '2:1',
                'lazy' => false,
                'focus' => $focus,
            ]) ?>

    <?php elseif ($placeholder) : ?>
        <?php snippet('utilities/imagePlaceholder') ?>

    <?php else : ?>
        <?php // Ohne Bild: secondary mit dem inversen Zeichen (kein Zufallsfoto von außen) ?>
        <?php snippet('utilities/imagePlaceholder', ['class' => 'c-image-placeholder--inverse', 'logo' => 'assets/svg/RZ-RGB_MM!2_iv.svg']) ?>
    <?php endif; ?>
</div>