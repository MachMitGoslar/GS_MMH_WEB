<?php
/**
 * Seitenkopf (Organismus) in zwei Formen:
 * - mit Bild: Titelfoto der Seite (sections/hero), darunter der Titel
 * - ohne Bild: nur der Titel auf der Seitenfläche, kein Ersatzband
 * Nimmt dieselben Angaben wie utilities/page-title und reicht sie weiter.
 * Der Kopf setzt keinen Außenabstand; den Abstand zum Inhalt gibt l-page.
 *
 * @var \Kirby\Cms\Page $page
 * @var bool|null $media null: Foto nur, wenn die Seite eines hat; true: immer (mit Platzhalter); false: nie
 * @var array $hero Angaben für sections/hero (image, variant, focus, placeholder)
 */

$media ??= null;
$hero ??= [];

$cover = $hero['image'] ?? (method_exists($page, 'cover') ? $page->cover() : null);
$hasImage = $cover !== null && $cover->isNotEmpty();
$showMedia = $media === true || ($media === null && $hasImage);

$titleArgs = array_intersect_key(get_defined_vars(), array_flip([
    'title', 'subtitle', 'eyebrow', 'tone', 'align', 'subtitleTag', 'before', 'after',
]));
?>
<div class="c-page-head" data-media="<?= $showMedia ? 'photo' : 'none' ?>">
  <?php if ($showMedia) : ?>
    <?php snippet('sections/hero', $hero) ?>
  <?php endif ?>
  <div class="l-container c-page-head__title">
    <?php snippet('utilities/page-title', $titleArgs) ?>
  </div>
</div>
