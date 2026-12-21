<?php

/**
 * Abschnittskopf über Listen (Design System, App-Vorbild SectionHeader):
 * Titel links, rechts optional eine Textaktion „Alle …“ mit Pfeil.
 *
 * @var string $title Titel (HTML)
 * @var string|null $size regular (title 20/26, default), big (headline 24/30), biggest (headline-biggest 33/41, wie h2 im Fließtext) or display (web-display-40)
 * @var string|null $tag Element des Titels (default: h2)
 * @var string|null $id id des Titels (Sprungmarke)
 * @var array|null $action ['label' => string, 'href' => string]
 */

$title ??= '';
$size ??= 'regular';
$tag ??= 'h2';
$id ??= null;
$action ??= null;
$typeClass = ['regular' => 'type-title', 'big' => 'type-headline', 'biggest' => 'type-headline-biggest', 'display' => 'type-web-display-40'][$size] ?? 'type-title';
?>
<div class="c-section-header" data-size="<?= esc($size) ?>">
  <<?= $tag ?> class="c-section-header__title <?= $typeClass ?>"<?= $id ? ' id="' . esc($id) . '"' : '' ?>><?= $title ?></<?= $tag ?>>
  <?php if ($action) :
      snippet('utilities/button', ['label' => $action['label'], 'href' => $action['href'], 'variant' => 'tertiary', 'iconEnd' => 'arrow-right']);
  endif ?>
</div>
