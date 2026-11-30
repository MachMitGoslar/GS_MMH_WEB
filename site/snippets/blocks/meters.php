<?php

/**
 * Block "Auslastung": values between min and max as bars or half-circle
 * gauges, coloured by load (green, from 70 % amber, from 90 % red), progress
 * or neutral (Mmh\Site\Figures). Bars and gauges fill once the block scrolls
 * into view (assets/js/figures.js); without JavaScript they show their value.
 *
 * @var \Kirby\Cms\Block $block
 */

use Mmh\Site\Figures;

$meters = Figures::meters($block->items()->toStructure(), $block->scale()->or('load')->value());

if ($meters === []) {
    return;
}

$style = $block->style()->value() === 'gauges' ? 'gauges' : 'bars';
?>
<ul class="c-meters" data-style="<?= $style ?>" data-count="<?= count($meters) ?>" data-figures>
    <?php foreach ($meters as $meter) : ?>
        <?php $summary = $meter['label'] . ': ' . $meter['text'] . ' (' . $meter['percent'] . ' %)'; ?>
        <?php if ($style === 'gauges') : ?>
            <?php $offset = number_format(100 - $meter['ratio'] * 100, 2, '.', ''); ?>
            <li class="c-meter c-meter--gauge" data-tone="<?= $meter['tone'] ?>">
                <svg class="c-meter__gauge" viewBox="0 0 200 122" role="img" aria-label="<?= esc($summary, 'attr') ?>">
                    <path class="c-meter__gauge-track" d="M 20 100 A 80 80 0 0 1 180 100" pathLength="100" />
                    <path class="c-meter__gauge-fill" d="M 20 100 A 80 80 0 0 1 180 100" pathLength="100"
                        stroke-dasharray="100 100" stroke-dashoffset="<?= $offset ?>" data-offset="<?= $offset ?>" />
                    <text class="c-meter__gauge-limit" x="20" y="120" text-anchor="middle"><?= esc($meter['min_text']) ?></text>
                    <text class="c-meter__gauge-limit" x="180" y="120" text-anchor="middle"><?= esc($meter['max_text']) ?></text>
                </svg>
                <p class="c-meter__gauge-value" aria-hidden="true">
                    <?= esc($meter['value_text']) ?>
                    <?php if ($meter['display'] !== 'percent') : ?>
                        <small>max. <?= esc($meter['max_text']) ?></small>
                    <?php endif ?>
                </p>
                <p class="c-meter__label" aria-hidden="true"><?= esc($meter['label']) ?></p>
            </li>
        <?php else : ?>
            <li class="c-meter c-meter--bar" data-tone="<?= $meter['tone'] ?>">
                <div class="c-meter__head">
                    <span class="c-meter__label"><?= esc($meter['label']) ?></span>
                    <span class="c-meter__value"><?= esc($meter['text']) ?></span>
                </div>
                <div class="c-meter__track" role="meter" aria-label="<?= esc($meter['label'], 'attr') ?>"
                    aria-valuemin="<?= $meter['min'] ?>" aria-valuemax="<?= $meter['max'] ?>" aria-valuenow="<?= $meter['value'] ?>"
                    aria-valuetext="<?= esc($meter['text'], 'attr') ?>">
                    <div class="c-meter__fill" style="--ratio: <?= $meter['ratio'] ?>" data-ratio="<?= $meter['ratio'] ?>"></div>
                </div>
                <div class="c-meter__scale" aria-hidden="true">
                    <span><?= esc($meter['min_text']) ?></span>
                    <span><?= esc($meter['max_text']) ?></span>
                </div>
            </li>
        <?php endif ?>
    <?php endforeach ?>
</ul>
<?php snippet('utilities/figures-script') ?>
