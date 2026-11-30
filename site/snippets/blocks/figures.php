<?php

/**
 * Block "Zahlen": KPI cards (kind "kpis") or values between min and max as
 * bars or gauges (kind "meters"), rules in Mmh\Site\Figures. The values
 * arrange themselves by the width of the layout column the block sits in.
 * Numbers count up and bars/gauges fill once the block scrolls into view
 * (assets/js/figures.js); without JavaScript the final values stand there.
 *
 * @var \Kirby\Cms\Block $block
 */

use Mmh\Site\Figures;

if ($block->kind()->value() === 'meters') {
    $meters = Figures::meters($block->meters()->toStructure(), $block->scale()->or('load')->value());

    if ($meters === []) {
        return;
    }

    snippet('utilities/meters', [
        'meters' => $meters,
        'style' => $block->style()->value() === 'gauges' ? 'gauges' : 'bars',
    ]);
} else {
    $kpis = Figures::kpis($block->kpis()->toStructure());

    if ($kpis === []) {
        return;
    }

    snippet('utilities/kpis', ['kpis' => $kpis]);
}

snippet('utilities/figures-script');
