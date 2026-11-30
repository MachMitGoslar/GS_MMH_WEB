<?php

/** @var \Kirby\Cms\Block $block */
use Kirby\Toolkit\Html;

$caption = $block->caption();
$crop = $block->crop()->isTrue();
$ratio = $block->ratio()->or('auto')->value();
// "1/1" → "1:1" for utilities/image; only cropped images get cut on the server
$cut = $crop && preg_match('!^(\d+)/(\d+)$!', $ratio, $m) ? $m[1] . ':' . $m[2] : null;
?>
<figure<?= Html::attr([
    'data-ratio' => $ratio,
    'data-crop' => $crop,
    'style' => $ratio !== 'auto' ? '--ratio: ' . $ratio : null,
], null, ' ') ?>>
  <ul class="grid">
    <?php foreach ($block->images()->toFiles() as $image) : ?>
    <li class="grid-item grid-item-span4">
    <a href="<?= $image->width() > 1920 ? $image->resize(1920)->url() : $image->url() ?>" data-fslightbox="gallery">
        <?php snippet('utilities/image', [
          'file' => $image,
          'role' => 'card',
          'sizes' => '(min-width: 1024px) 33vw, 100vw',
          'class' => 'c-gallery-image',
          'ratio' => $cut,
      ]) ?>
    </a>
    </li>
    <?php endforeach ?>
  </ul>
  <?php if ($caption->isNotEmpty()) : ?>
  <figcaption>
        <?= $caption ?>
  </figcaption>
  <?php endif ?>
</figure>