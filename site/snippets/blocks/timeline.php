<?php

/**
 * Zeitleiste (Design System, Timeline): einspaltig, Jahr als Überschrift,
 * Text und optional ein Bild darunter. Das frühere Abwechseln links/rechts
 * und die Variante „kompakt“ sind entfallen; das Feld layout wird ignoriert.
 *
 * @var \Kirby\Cms\Block $block
 */

$entries = $block->content()->get('entries')->toStructure();
?>
<ol class="c-timeline">
  <?php foreach ($entries as $entry) : ?>
    <?php $image = $entry->image()->toFile(); ?>
  <li class="c-timeline__item">
    <span class="c-timeline__dot" aria-hidden="true"></span>
    <h3 class="c-timeline__year type-headline-biggest"><?= $entry->year()->html() ?></h3>
    <div class="c-timeline__text type-text"><?= $entry->summary()->kt() ?></div>
    <?php if ($image) : ?>
    <div class="c-timeline__image">
        <?php snippet('utilities/image', [
            'file' => $image,
            'role' => 'card',
            'sizes' => '360px',
            'alt' => $entry->year()->value(),
        ]) ?>
    </div>
    <?php endif ?>
  </li>
  <?php endforeach ?>
</ol>
