<?php

/**
 * Layouts: renders the visible layouts as grid rows with their columns and blocks.
 *
 * @var \Kirby\Cms\Layouts $layouts
 * @var string $wrapperClass Classes of each row (default: "grid content")
 * @var bool $highlight Adds data-highlight from the layout's highlight field
 * @var bool $band Renders each row as a full-width band (c-band): the
 *      highlight becomes the band's background, the row's content sits in
 *      l-container. Needs a full-width parent.
 * @var array<string, string> $anchors Layout id → id of its band (Sprungziele)
 */

$wrapperClass = $wrapperClass ?? 'grid content';
$highlight = $highlight ?? false;
$band = $band ?? false;
$anchors = $anchors ?? [];

/* Highlight → band strength and theme. "hell" bands keep their cards,
   "kräftig" bands turn cards into tiles without a surface (no card in card). */
$bands = [
    'none' => ['none', null],
    'light' => ['light', 'soft'],
    'project-light' => ['light', 'project-light'],
    'gold' => ['strong', 'brand'],
    'primary' => ['strong', 'amber'],
    'dark' => ['strong', 'dark'],
    'project' => ['strong', 'project'],
];

foreach ($layouts as $layout) {
    if (!$layout->isVisible()) {
        continue;
    }
    $tone = $layout->highlight()->or('none')->value();
    $row = function () use ($layout, $wrapperClass, $highlight, $tone) {
        ?>
<div class="<?= esc($wrapperClass) ?>"<?= $highlight ? ' data-highlight="' . esc($tone) . '"' : '' ?>>
        <?php foreach ($layout->columns() as $column) : ?>
    <div class="grid-item" data-span="<?= $column->width() ?>">
            <?php snippet('utilities/blocks', ['blocks' => $column->blocks()]) ?>
    </div>
        <?php endforeach ?>
</div>
        <?php
    };

    if (!$band) {
        $row();
        continue;
    }

    [$strength, $theme] = $bands[$tone] ?? $bands['none'];
    ?>
<section<?= isset($anchors[$layout->id()]) ? ' id="' . esc($anchors[$layout->id()], 'attr') . '"' : '' ?> class="c-band" data-band="<?= $strength ?>" data-tone="<?= esc($tone) ?>"<?= $theme ? ' data-theme="' . $theme . '"' : '' ?>>
  <div class="l-container"><?php $row() ?></div>
</section>
    <?php
}
