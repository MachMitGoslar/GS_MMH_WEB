<?php

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Contrast of the colour roles from the design-system tokens (BITV 2.0 / WCAG
 * 2.1 AA): text at least 4.5:1, icons, outlines and large type at least 3:1.
 * The values are read from the token files, so a changed token fails here.
 */
final class TokenContrastTest extends TestCase
{
    /** @var array<string, string> */
    private static array $tokens = [];

    public static function setUpBeforeClass(): void
    {
        $dir = dirname(__DIR__, 2) . '/public/assets/css/design-system/tokens/';
        foreach (['colors.css', 'app.css', 'web.css'] as $file) {
            preg_match_all('/(--[a-zA-Z0-9-]+)\s*:\s*([^;]+);/', (string) file_get_contents($dir . $file), $m, PREG_SET_ORDER);
            foreach ($m as $match) {
                self::$tokens[$match[1]] = trim($match[2]);
            }
        }
    }

    /**
     * Text roles on the surfaces they are used on.
     *
     * @return array<string, array{string, string}>
     */
    public static function textPairs(): array
    {
        return [
            'Text auf Fläche' => ['--darkText', '--surface'],
            'Text auf Seitengrund' => ['--darkText', '--gray20'],
            'Nebentext auf Fläche' => ['--placeholder', '--surface'],
            'Nebentext auf Seitengrund' => ['--placeholder', '--gray20'],
            'Gold-Text auf Fläche' => ['--web-primaryText', '--surface'],
            'Gold-Text auf Seitengrund' => ['--web-primaryText', '--gray20'],
            'Hauptaktion' => ['--darkText', '--yellow'],
            'Text auf dunkler Fläche' => ['--lightestText', '--secondary'],
            'Text auf Bernstein-Band' => ['--darkText', '--web-amber'],
            'Fehlertext' => ['--error', '--surface'],
            'Status Prüfung' => ['--status-pruefung-text', '--status-pruefung-bg'],
            'Status Warnung' => ['--status-bearbeitung-text', '--status-bearbeitung-bg'],
            'Status aktiv' => ['--lightestText', '--secondary'],
            'Status abgeschlossen' => ['--status-abgeschlossen-text', '--status-abgeschlossen-bg'],
            'Status deaktiviert' => ['--status-disabled-text', '--status-disabled-bg'],
            'Status Planung' => ['--web-status-planung-text', '--web-status-planung-bg'],
            'Status Review' => ['--web-status-review-text', '--web-status-review-bg'],
        ];
    }

    /**
     * Icons, outlines and large type.
     *
     * @return array<string, array{string, string}>
     */
    public static function graphicPairs(): array
    {
        return [
            'Gold-Icon auf Fläche' => ['--primary', '--surface'],
            'Gold-Kontur auf Seitengrund' => ['--primary', '--gray20'],
            'Icon im Gold-Kreis' => ['--lightestText', '--primary'],
            'Fokusring' => ['--web-focus', '--surface'],
        ];
    }

    #[DataProvider('textPairs')]
    public function testTextReachesAa(string $fg, string $bg): void
    {
        $ratio = self::contrast(self::hex($fg), self::hex($bg));
        $this->assertGreaterThanOrEqual(4.5, $ratio, sprintf('%s auf %s: %.2f:1', $fg, $bg, $ratio));
    }

    #[DataProvider('graphicPairs')]
    public function testIconsAndOutlinesReachThree(string $fg, string $bg): void
    {
        $ratio = self::contrast(self::hex($fg), self::hex($bg));
        $this->assertGreaterThanOrEqual(3.0, $ratio, sprintf('%s auf %s: %.2f:1', $fg, $bg, $ratio));
    }

    /** Resolves var() chains down to a #rrggbb value. */
    private static function hex(string $token, int $depth = 0): string
    {
        $value = self::$tokens[$token] ?? null;
        self::assertNotNull($value, "Token $token fehlt");
        self::assertLessThan(10, $depth, "Token $token verweist im Kreis");

        // Formatierer dürfen var() umbrechen: Leerraum in der Klammer zulassen
        if (preg_match('/^var\(\s*(--[a-zA-Z0-9-]+)\s*\)$/', $value, $m)) {
            return self::hex($m[1], $depth + 1);
        }

        $hex = strtolower(ltrim($value, '#'));
        if (strlen($hex) === 3 || strlen($hex) === 4) {
            $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
        }
        self::assertMatchesRegularExpression('/^[0-9a-f]{6}/', $hex, "Token $token ist keine Farbe: $value");

        return '#' . substr($hex, 0, 6);
    }

    private static function contrast(string $a, string $b): float
    {
        $lum = function (string $hex): float {
            $c = array_map(function (string $part): float {
                $v = hexdec($part) / 255;

                return $v <= 0.03928 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4;
            }, str_split(substr($hex, 1), 2));

            return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
        };
        [$hi, $lo] = [max($lum($a), $lum($b)), min($lum($a), $lum($b))];

        return ($hi + 0.05) / ($lo + 0.05);
    }
}
