<?php

/**
 * KPI cards of the block "Zahlen" (blocks/figures): big numbers with unit,
 * label and the change against a comparison value. The cards fill the width
 * they get (layout column) and wrap.
 *
 * @var array<int, array<string, mixed>> $kpis from Mmh\Site\Figures::kpis()
 */

$arrows = ['up' => '▲', 'down' => '▼', 'flat' => '▶'];
?>
<ul class="c-kpis" data-figures>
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
