<?php

namespace Mmh\Tests\Unit;

use Mmh\Site\Figures;
use PHPUnit\Framework\TestCase;

/**
 * Blocks "Kennzahlen" and "Auslastung": numbers, deltas, ratios, tones.
 */
class FiguresTest extends TestCase
{
    public function testGermanNumbersAreRead(): void
    {
        $this->assertSame(1240.0, Figures::number('1.240'));
        $this->assertSame(87.5, Figures::number('87,5'));
        $this->assertSame(1234567.8, Figures::number('1.234.567,8'));
        $this->assertSame(3.5, Figures::number('3.5'));
        $this->assertSame(87.0, Figures::number('87 %'));
        $this->assertNull(Figures::number('viele'));
        $this->assertSame(1, Figures::decimals('87,5'));
        $this->assertSame(0, Figures::decimals('1.240'));
    }

    public function testKpiDeltaAndTone(): void
    {
        [$visitors, $waiting, $plain] = Figures::kpis([
            ['label' => 'Besucher', 'value' => '1.240', 'compare_value' => '980', 'compare_label' => 'Vorjahr'],
            ['label' => 'Wartezeit', 'value' => '12', 'unit' => 'Min.', 'compare_value' => '15', 'higher_is_better' => 'false'],
            ['label' => 'Projekte', 'value' => '23'],
        ]);

        $this->assertSame('+27 %', $visitors['delta']);
        $this->assertSame('up', $visitors['trend']);
        $this->assertSame('good', $visitors['tone']);
        $this->assertSame(1240.0, $visitors['number']);

        // less waiting is better: down, but good
        $this->assertSame('−20 %', $waiting['delta']);
        $this->assertSame('good', $waiting['tone']);

        $this->assertNull($plain['delta']);
        $this->assertSame('neutral', $plain['tone']);
    }

    public function testSmallChangesKeepADecimal(): void
    {
        [$kpi] = Figures::kpis([['label' => 'Quote', 'value' => '105', 'compare_value' => '100']]);
        $this->assertSame('+5 %', $kpi['delta']);

        [$kpi] = Figures::kpis([['label' => 'Quote', 'value' => '103,5', 'compare_value' => '100']]);
        $this->assertSame('+3,5 %', $kpi['delta']);
    }

    public function testMetersBetweenMinAndMax(): void
    {
        [$workshop, $cafe, $over] = Figures::meters([
            ['label' => 'Werkstatt', 'value' => '12', 'min' => '0', 'max' => '40', 'unit' => 'Plätze'],
            ['label' => 'Café', 'value' => '38', 'max' => '40', 'display' => 'percent'],
            ['label' => 'Saal', 'value' => '130', 'min' => '20', 'max' => '120'],
        ]);

        $this->assertSame(0.3, $workshop['ratio']);
        $this->assertSame('12 / 40 Plätze', $workshop['text']);
        $this->assertSame('0 Plätze', $workshop['min_text']);
        $this->assertSame('good', $workshop['tone']);

        $this->assertSame('95 %', $cafe['text']);
        $this->assertSame('100 %', $cafe['max_text']);
        $this->assertSame('alert', $cafe['tone']);

        // above max is shown as full
        $this->assertSame(1.0, $over['ratio']);
    }

    public function testToneScales(): void
    {
        $this->assertSame('good', Figures::tone(0.69, 'load'));
        $this->assertSame('warn', Figures::tone(0.7, 'load'));
        $this->assertSame('alert', Figures::tone(0.9, 'load'));
        $this->assertSame('accent', Figures::tone(0.9, 'progress'));
        $this->assertSame('good', Figures::tone(1.0, 'progress'));
        $this->assertSame('accent', Figures::tone(1.0, 'neutral'));
    }

    public function testEmptyRowsAreSkippedAndCountsLimited(): void
    {
        $rows = array_fill(0, 10, ['label' => 'A', 'value' => '1', 'max' => '2']);
        $rows[] = ['label' => '', 'value' => ''];

        $this->assertCount(6, Figures::kpis($rows));
        $this->assertCount(8, Figures::meters($rows));
    }
}
