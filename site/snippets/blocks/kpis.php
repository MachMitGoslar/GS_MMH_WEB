<?php

/**
 * Block "Kennzahlen": big numbers with unit, label and the change against a
 * comparison value (Mmh\Site\Figures). The numbers count up once the block
 * scrolls into view (assets/js/figures.js); without JavaScript they simply
 * stand there.
 *
 * @var \Kirby\Cms\Block $block
 */

use Mmh\Site\Figures;

$kpis = Figures::kpis($block->items()->toStructure());

if ($kpis === []) {
    return;
}

$arrows = ['up' => '▲', 'down' => '▼', 'flat' => '▶'];
?>
<ul class="c-kpis" data-count="<?= count($kpis) ?>" data-figures>
    <?php foreach ($kpis as $kpi) : ?>
        <?php $compare = trim($kpi['compare_label'] . ' ' . $kpi['compare_value']); ?>
        <li class="c-kpi">
            <p class="c-kpi__label"><?= esc($kpi['label']) ?></p>
            <p class="c-kpi__value">
                <span<?= $kpi['number'] !== null ? ' data-count-to="' . $kpi['number'] . '" data-decimals="' . $kpi['decimals'] . '"' : '' ?>><?= esc($kpi['value']) ?></span>
                <?php if ($kpi['unit'] !== '') : ?>
                    <span class="c-kpi__unit"><?= esc($kpi['unit']) ?></span>
                <?php endif ?>
            </p>
            <?php if ($kpi['delta'] !== null) : ?>
                <p class="c-kpi__compare" data-tone="<?= $kpi['tone'] ?>">
                    <span class="c-kpi__delta"><span aria-hidden="true"><?= $arrows[$kpi['trend']] ?? '' ?></span> <?= esc($kpi['delta']) ?></span>
                    <?php if ($compare !== '') : ?>
                        <span>ggü. <?= esc($compare) ?></span>
                    <?php endif ?>
                </p>
            <?php elseif ($compare !== '') : ?>
                <p class="c-kpi__compare"><?= esc($compare) ?></p>
            <?php endif ?>
        </li>
    <?php endforeach ?>
</ul>
<?php snippet('utilities/figures-script') ?>
