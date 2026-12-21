<?php
/**
 * Seitenübersicht (Sitemap, Fehlerseite): je Seite ein Block mit Titel als
 * Link, kurzer Beschreibung und den Unterseiten als Linkliste. Keine Karten,
 * keine Bilder: eine Übersicht soll sich schnell überfliegen lassen.
 *
 * @var \Kirby\Cms\Pages $pages
 */
?>
<div class="l-container">
  <ul class="c-sitemap">
    <?php foreach ($pages as $item) : ?>
      <?php
        $children = $item->children()->listed();
        $description = $item->subheadline()->or($item->subtitle())->or($item->description());
      ?>
    <li class="c-sitemap__group">
      <h2 class="c-sitemap__title type-title"><a href="<?= esc($item->url(), 'attr') ?>"><?= $item->title()->html() ?></a></h2>
      <?php if ($description->isNotEmpty()) : ?>
      <p class="c-sitemap__text type-text-small"><?= $description->excerpt(120) ?></p>
      <?php endif ?>
      <?php if ($children->isNotEmpty()) : ?>
      <ul class="c-sitemap__links">
        <?php foreach ($children as $child) : ?>
        <li><a class="type-text" href="<?= esc($child->url(), 'attr') ?>"><?= $child->title()->html() ?></a></li>
        <?php endforeach ?>
      </ul>
      <?php endif ?>
    </li>
    <?php endforeach ?>
  </ul>
</div>
