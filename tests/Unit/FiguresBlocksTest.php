<?php

namespace Mmh\Tests\Unit;

use Kirby\Cms\Block;
use PHPUnit\Framework\TestCase;

/**
 * Editor blocks "Kennzahlen" (kpis) and "Auslastung" (meters).
 */
class FiguresBlocksTest extends TestCase
{
    private function render(string $type, array $content): string
    {
        $app = kirby()->clone([
            'roots' => [
                'snippets' => dirname(__DIR__, 2) . '/site/snippets',
                'blueprints' => dirname(__DIR__, 2) . '/site/blueprints',
            ],
        ]);

        $block = new Block(['type' => $type, 'content' => $content, 'kirby' => $app]);

        return $app->snippet('blocks/' . $type, ['block' => $block], true);
    }

    public function testKpisShowValueUnitAndChange(): void
    {
        $html = $this->render('kpis', ['items' => [
            ['label' => 'Besucher', 'value' => '1.240', 'unit' => 'Personen', 'compare_value' => '980', 'compare_label' => 'Vorjahr'],
            ['label' => 'Wartezeit', 'value' => '12', 'unit' => 'Min.', 'compare_value' => '15', 'higher_is_better' => 'false'],
        ]]);

        $this->assertStringContainsString('data-count="2"', $html);
        $this->assertStringContainsString('data-count-to="1240"', $html);
        $this->assertStringContainsString('>1.240<', $html);
        $this->assertStringContainsString('+27 %', $html);
        $this->assertStringContainsString('ggü. Vorjahr 980', $html);
        $this->assertSame(2, substr_count($html, 'data-tone="good"'));
        $this->assertStringContainsString('assets/js/figures.js', $html);
    }

    public function testMetersAsBarsAreAccessibleMeters(): void
    {
        $html = $this->render('meters', ['style' => 'bars', 'scale' => 'load', 'items' => [
            ['label' => 'Saal', 'value' => 118, 'min' => 0, 'max' => 120, 'unit' => 'Plätze'],
        ]]);

        $this->assertStringContainsString('role="meter"', $html);
        $this->assertStringContainsString('aria-valuenow="118"', $html);
        $this->assertStringContainsString('118 / 120 Plätze', $html);
        $this->assertStringContainsString('data-tone="alert"', $html);
    }

    public function testMetersAsGauges(): void
    {
        $html = $this->render('meters', ['style' => 'gauges', 'scale' => 'progress', 'items' => [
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
        $this->assertSame('', trim($this->render('kpis', ['items' => []])));
        $this->assertSame('', trim($this->render('meters', ['items' => []])));
    }
}
