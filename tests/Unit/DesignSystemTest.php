<?php

use Kirby\Cms\Response;
use Kirby\Http\Exceptions\NextRouteException;
use Mmh\Site\DesignSystem;
use PHPUnit\Framework\TestCase;

/**
 * The design system page: only on debug systems, tokens read from the code.
 */
final class DesignSystemTest extends TestCase
{
    private static function root(): string
    {
        return dirname(__DIR__, 2);
    }

    private static function route(string $pattern): array
    {
        $routes = require self::root() . '/site/plugins/mmh-site/routes.php';

        return array_values(array_filter($routes, fn (array $r) => $r['pattern'] === $pattern))[0];
    }

    private function withDebug(bool $debug, callable $test): mixed
    {
        $app = kirby()->clone([
            'roots' => [
                'index' => self::root() . '/public',
                'snippets' => self::root() . '/site/snippets',
            ],
            'options' => ['debug' => $debug],
        ]);
        $original = Kirby\Cms\App::instance();
        Kirby\Cms\App::instance($app);

        try {
            return $test();
        } finally {
            Kirby\Cms\App::instance($original);
        }
    }

    public function testOffOnSystemsWithoutDebug(): void
    {
        $this->withDebug(false, function () {
            $this->assertFalse(DesignSystem::isEnabled());

            foreach (['designsystem', 'catalog'] as $pattern) {
                try {
                    self::route($pattern)['action']();
                    $this->fail($pattern . ' must not answer without debug');
                } catch (NextRouteException) {
                    $this->addToAssertionCount(1);
                }
            }
        });
    }

    public function testTheOldCatalogLeadsToTheBlocks(): void
    {
        $response = $this->withDebug(true, fn () => self::route('catalog')['action']());

        $this->assertInstanceOf(Response::class, $response);
        $this->assertStringEndsWith('/designsystem#bloecke', $response->header('Location'));
    }

    public function testTokensAreReadFromTheCss(): void
    {
        $this->withDebug(true, function () {
            $colors = DesignSystem::colors();

            $this->assertArrayHasKey('ripe-mango', $colors['palette']);
            $this->assertArrayHasKey('700', $colors['palette']['ripe-mango']);
            $this->assertArrayHasKey('--color-white', $colors['semantic']);
            $this->assertArrayNotHasKey('--color-fg-brand-primary', $colors['semantic']);
            $this->assertArrayHasKey('--typo-size-100', DesignSystem::typeSizes());
            $this->assertContains('type-headline', DesignSystem::typeStyles());
            $this->assertNotContains('font-titleXXL', DesignSystem::typeStyles());
            $this->assertArrayHasKey('mb-3', DesignSystem::spacing());
            $this->assertContains('fertig', DesignSystem::themes('badge'));
        });
    }

    public function testAppAndWebTokensAreListed(): void
    {
        $this->withDebug(true, function () {
            $tokens = DesignSystem::namedTokens();

            $this->assertSame('color', $tokens['tokens/app.css']['--darkText']['kind']);
            $this->assertSame('color', $tokens['tokens/app.css']['--yellow']['kind']);
            $this->assertSame('shadow', $tokens['tokens/app.css']['--shadow-card']['kind']);
            $this->assertSame('radius', $tokens['tokens/app.css']['--radius-24']['kind']);
            $this->assertSame('value', $tokens['tokens/app.css']['--space-8']['kind']);
            $this->assertSame('var(--color-ripe-mango-1200)', $tokens['tokens/web.css']['--web-primaryText']['value']);
        });
    }

    public function testIconsAreReadFromTheIconSnippet(): void
    {
        $icons = $this->withDebug(true, fn () => DesignSystem::icons());

        $this->assertContains('mail', $icons);
        $this->assertContains('map-pin', $icons);
        $this->assertSame($icons, array_values(array_unique($icons)));
    }
}
