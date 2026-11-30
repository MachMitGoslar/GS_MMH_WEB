<?php

namespace Mmh\Tests\Unit;

use Kirby\Cms\Block;
use PHPUnit\Framework\TestCase;

/**
 * Editor block "Zahlen" (figures): kinds Kennzahlen (kpis) and Auslastung
 * (meters, as bars or gauges).
 */
class FiguresBlocksTest extends TestCase
{
    private function render(array $content): string
    {
        $app = kirby()->clone([
            'roots' => [
                'snippets' => dirname(__DIR__, 2) . '/site/snippets',
                'blueprints' => dirname(__DIR__, 2) . '/site/blueprints',
            ],
        ]);

        $block = new Block(['type' => 'figures', 'content' => $content, 'kirby' => $app]);

        return $app->snippet('blocks/figures', ['block' => $block], true);
    }

    public function testKpisShowValueUnitAndChange(): void
    {
        $html = $this->render(['kind' => 'kpis', 'kpis' => [
            ['label' => 'Besucher', 'value' => '1.240', 'unit' => 'Personen', 'compare_value' => '980', 'compare_label' => 'Vorjahr'],
            ['label' => 'Wartezeit', 'value' => '12', 'unit' => 'Min.', 'compare_value' => '15', 'higher_is_better' => 'false'],
        ]]);

        $this->assertSame(2, substr_count($html, 'class="c-kpi"'));
        $this->assertStringContainsString('data-count-to="1240"', $html);
        $this->assertStringContainsString('>1.240<', $html);
        $this->assertStringContainsString('+27 %', $html);
        $this->assertStringContainsString('ggü. Vorjahr 980', $html);
        $this->assertSame(2, substr_count($html, 'data-tone="good"'));
        $this->assertStringContainsString('assets/js/figures.js', $html);
    }

    public function testMetersAsBarsAreAccessibleMeters(): void
    {
        $html = $this->render(['kind' => 'meters', 'style' => 'bars', 'scale' => 'load', 'meters' => [
            ['label' => 'Saal', 'value' => 118, 'min' => 0, 'max' => 120, 'unit' => 'Plätze'],
        ]]);

        $this->assertStringContainsString('role="meter"', $html);
        $this->assertStringContainsString('aria-valuenow="118"', $html);
        $this->assertStringContainsString('118 / 120 Plätze', $html);
        $this->assertStringContainsString('data-tone="alert"', $html);
    }

    public function testMetersAsGauges(): void
    {
        $html = $this->render(['kind' => 'meters', 'style' => 'gauges', 'scale' => 'progress', 'meters' => [
            ['label' => 'Spendenziel', 'value' => 750, 'min' => 0, 'max' => 1000, 'unit' => '€'],
        ]]);

        $this->assertStringContainsString('data-style="gauges"', $html);
        $this->assertStringContainsString('stroke-dashoffset="25.00"', $html);
        $this->assertStringContainsString('role="img"', $html);
        $this->assertStringContainsString('max. 1.000 €', $html);
        $this->assertStringContainsString('data-tone="accent"', $html);
    }

    public function testEmptyBlocksRenderNothing(): void
    {
        $this->assertSame('', trim($this->render(['kind' => 'kpis', 'kpis' => []])));
        $this->assertSame('', trim($this->render(['kind' => 'meters', 'meters' => []])));
    }

    public function testKindDecidesWhichValuesAreShown(): void
    {
        $content = [
            'kpis' => [['label' => 'Besucher', 'value' => '10']],
            'meters' => [['label' => 'Saal', 'value' => 5, 'max' => 10]],
        ];

        $this->assertStringContainsString('c-kpis', $this->render($content + ['kind' => 'kpis']));
        $this->assertStringNotContainsString('c-meters', $this->render($content + ['kind' => 'kpis']));
        $this->assertStringContainsString('c-meters', $this->render($content + ['kind' => 'meters']));
    }
}
