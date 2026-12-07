<?php

declare(strict_types=1);

namespace Mmh\Site;

use Kirby\Filesystem\F;

/**
 * The design system page (/designsystem): colours, type, spacing, icons,
 * atoms and every block (Catalog) on one virtual page. Only on debug
 * systems (local, ddev, staging); production answers 404.
 *
 * Tokens, type styles and icons are read from their sources (the CSS token
 * files and the icon snippet), so the page never falls behind the code.
 */
final class DesignSystem
{
    public static function isEnabled(): bool
    {
        return \kirby()->option('debug') === true;
    }

    /**
     * Colour tokens from tokens/colors.css.
     *
     * @return array{palette: array<string, array<string, string>>, semantic: array<string, string>}
     *         palette: family => step => value, semantic: token => value
     */
    public static function colors(): array
    {
        $palette = [];
        $semantic = [];

        foreach (self::customProperties('tokens/colors.css') as $name => $value) {
            if (preg_match('/^--color-([a-z-]+?)-(\d+)$/', $name, $m)) {
                $palette[$m[1]][$m[2]] = $value;
            } elseif (str_starts_with($name, '--color-') || str_starts_with($name, '--shadow-')) {
                $semantic[$name] = $value;
            }
        }

        foreach ($palette as &$steps) {
            ksort($steps, SORT_NUMERIC);
        }

        return ['palette' => $palette, 'semantic' => $semantic];
    }

    /**
     * Tokens named like the Goslar App (tokens/app.css) and the website's own
     * additions (tokens/web.css), each with how to preview it.
     *
     * @return array<string, array<string, array{value: string, kind: string}>>
     *         file => token => value and kind (color, shadow, radius or value)
     */
    public static function namedTokens(): array
    {
        $tokens = [];

        foreach (['tokens/app.css', 'tokens/web.css'] as $file) {
            foreach (self::customProperties($file) as $name => $value) {
                $tokens[$file][$name] = ['value' => $value, 'kind' => self::tokenKind($name, $value)];
            }
        }

        return $tokens;
    }

    private static function tokenKind(string $name, string $value): string
    {
        if (preg_match('/^--(web-)?shadow-/', $name) === 1) {
            return 'shadow';
        }

        if (str_starts_with($name, '--radius-')) {
            return 'radius';
        }

        if (preg_match('/^(#|rgb|var\(--(color-|[a-zA-Z]+\)$))/', $value) === 1) {
            return 'color';
        }

        return 'value';
    }

    /**
     * Type scale tokens (--typo-size-*) from tokens/fonts.css.
     *
     * @return array<string, string>
     */
    public static function typeSizes(): array
    {
        return array_filter(
            self::customProperties('tokens/fonts.css'),
            fn (string $name) => str_starts_with($name, '--typo-size-'),
            ARRAY_FILTER_USE_KEY,
        );
    }

    /**
     * Text style classes (.font-*) of tokens/fonts.css, in file order.
     *
     * @return string[]
     */
    public static function typeStyles(): array
    {
        preg_match_all('/^\.(font-[A-Za-z]+)\s*\{/m', self::css('tokens/fonts.css'), $m);

        return array_values(array_unique($m[1]));
    }

    /**
     * Spacing utilities (.mb-0 …) of layout/spacing.css with their value.
     *
     * @return array<string, string> class => margin
     */
    public static function spacing(): array
    {
        preg_match_all('/^\.(mb-\d+)\s*\{\s*margin-bottom:\s*([^;]+);/m', self::css('layout/spacing.css'), $m, PREG_SET_ORDER);

        $spacing = [];
        foreach ($m as $match) {
            $spacing[$match[1]] = trim($match[2]);
        }

        return $spacing;
    }

    /**
     * Keys of the icon set (snippets/utilities/icon.php).
     *
     * @return string[]
     */
    public static function icons(): array
    {
        $source = (string) F::read(\kirby()->root('snippets') . '/utilities/icon.php');
        preg_match_all("/^\s*'([a-z0-9-]+)' => '</m", $source, $m);

        return array_values(array_unique($m[1]));
    }

    /**
     * Themes an atom offers (data-theme values in its component CSS).
     *
     * @return string[]
     */
    public static function themes(string $component): array
    {
        preg_match_all("/data-theme='([a-z0-9-]+)'/", self::css('components/' . $component . '.css'), $m);

        return array_values(array_unique($m[1]));
    }

    /**
     * Custom properties of a design-system CSS file, in file order (later
     * definitions of the same name win).
     *
     * @return array<string, string>
     */
    public static function customProperties(string $file): array
    {
        preg_match_all('/(--[a-z0-9-]+)\s*:\s*([^;]+);/i', self::css($file), $m, PREG_SET_ORDER);

        $properties = [];
        foreach ($m as $match) {
            $properties[$match[1]] = trim($match[2]);
        }

        return $properties;
    }

    private static function css(string $file): string
    {
        return (string) F::read(\kirby()->root('index') . '/assets/css/design-system/' . $file);
    }
}
