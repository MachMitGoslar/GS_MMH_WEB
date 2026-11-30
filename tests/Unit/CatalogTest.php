<?php

use Kirby\Cms\Page;
use Mmh\Site\Catalog;
use PHPUnit\Framework\TestCase;

final class CatalogTest extends TestCase
{
    private static function root(): string
    {
        return dirname(__DIR__, 2);
    }

    /** Block snippets of the site; the plugins are not part of this repository (CI has none). */
    private static function snippetDirs(): array
    {
        return [self::root() . '/site/snippets/blocks'];
    }

    public function testEveryBlockTypeIsShownOrExcusedOnPurpose(): void
    {
        $types = Catalog::typesWithSnippet(self::snippetDirs());
        $shown = array_keys(Catalog::entries(new Page(['slug' => 'beispiel'])));
        $excused = array_keys(Catalog::NOT_SHOWN);

        $this->assertNotEmpty($types);
        $this->assertSame([], array_values(array_intersect($shown, $excused)), 'shown and excused at once');
        $this->assertSame(
            [],
            array_values(array_diff($types, $shown, $excused)),
            'a block type has neither a catalog entry nor a reason in Catalog::NOT_SHOWN',
        );
        $this->assertSame(
            [],
            array_values(array_diff([...$shown, ...$excused], $types)),
            'the catalog names a block type that has no snippet',
        );
    }

    public function testEntriesHaveLabelsAndContent(): void
    {
        foreach (Catalog::entries(new Page(['slug' => 'beispiel'])) as $type => $entries) {
            $this->assertNotEmpty($entries, $type);

            foreach ($entries as $entry) {
                $this->assertNotSame('', $entry['label'], $type);
                // searchbar has no fields; entries without real content carry a note
                $this->assertTrue(
                    isset($entry['missing']) || isset($entry['content']),
                    $type . ': ' . $entry['label'],
                );
            }
        }
    }

    public function testPageCardsAreLeftOutWithoutASamplePage(): void
    {
        $withoutSample = array_column(Catalog::entries()['card'], 'label');
        $withSample = array_column(Catalog::entries(new Page(['slug' => 'beispiel']))['card'], 'label');

        $this->assertCount(3, $withoutSample);
        $this->assertCount(5, $withSample);
    }

    public function testEveryEntryRendersThroughTheBlockWrapper(): void
    {
        $extensions = require self::root() . '/site/plugins/mmh-site/extensions.php';
        $app = kirby()->clone([
            'roots' => [
                'snippets' => self::root() . '/site/snippets',
                'blueprints' => self::root() . '/site/blueprints',
            ],
            'blockMethods' => $extensions['blockMethods'],
            'blockModels' => $extensions['blockModels'],
            'options' => ['mmh.mapbox.token' => ''],
            'site' => ['children' => [[
                'slug' => 'beispiel',
                'num' => 1,
                'content' => ['title' => 'Beispielseite', 'headline' => 'Beispielseite'],
            ]]],
        ]);
        $sample = $app->page('beispiel');

        foreach (Catalog::entries($sample) as $type => $entries) {
            foreach ($entries as $entry) {
                if (isset($entry['missing'])) {
                    continue;
                }

                $html = $app->snippet('utilities/blocks', [
                    'blocks' => Catalog::blocks($type, $entry['content'], $sample),
                ], true);

                $this->assertStringContainsString('c-blog-' . $type, $html, $type . ': ' . $entry['label']);
                $this->assertGreaterThan(100, strlen($html), $type . ': ' . $entry['label']);
            }
        }
    }

    public function testEveryBlockTypeHasAnExample(): void
    {
        $this->assertSame([], Catalog::NOT_SHOWN);
    }

    public function testBlocksWithFilesOrPagesUseRealContentOrSayWhatIsMissing(): void
    {
        $without = Catalog::entries();

        foreach (['image', 'hero', 'gallery', 'download', 'card-list'] as $type) {
            $this->assertArrayHasKey('missing', $without[$type][0], $type);
        }

        $page = new Page([
            'slug' => 'beispiel',
            'content' => ['uuid' => 'seite'],
            'files' => [
                ['filename' => 'a.jpg', 'content' => ['uuid' => 'bild-a']],
                ['filename' => 'b.jpg', 'content' => ['uuid' => 'bild-b']],
                ['filename' => 'c.pdf', 'content' => ['uuid' => 'dokument']],
            ],
        ]);
        $with = Catalog::entries(null, [
            'images' => [$page->file('a.jpg'), $page->file('b.jpg')],
            'document' => $page->file('c.pdf'),
            'pages' => [$page],
        ]);

        $this->assertStringContainsString('file://bild-a', $with['image'][0]['content']['image']);
        $this->assertStringContainsString('file://bild-a', $with['hero'][0]['content']['image']);
        $this->assertStringContainsString('file://bild-b', $with['gallery'][0]['content']['images']);
        $this->assertStringContainsString('file://dokument', $with['download'][0]['content']['file']);
        $this->assertStringContainsString('page://seite', $with['card-list'][0]['content']['pages']);
        $this->assertStringContainsString('file://bild-b', $with['timeline'][0]['content']['entries'][1]['image']);
    }

    public function testTheCatalogPageIsTheDesignSystemAndNotIndexed(): void
    {
        $page = Catalog::page();

        $this->assertSame('designsystem', $page->intendedTemplate()->name());
        $this->assertSame('noindex', $page->content()->get('robots')->value());
        $this->assertSame('Design-System', $page->title()->value());
    }

    public function testTheTemplateRendersEverySampleInsideTheSiteLayout(): void
    {
        $extensions = require self::root() . '/site/plugins/mmh-site/extensions.php';
        $app = kirby()->clone([
            'roots' => [
                'snippets' => self::root() . '/site/snippets',
                'blueprints' => self::root() . '/site/blueprints',
            ],
            'templates' => $extensions['templates'],
            'pageMethods' => $extensions['pageMethods'],
            'siteMethods' => $extensions['siteMethods'],
            'blockMethods' => $extensions['blockMethods'],
            'blockModels' => $extensions['blockModels'],
            'options' => ['mmh.mapbox.token' => ''],
            'site' => ['children' => [
                ['slug' => 'home', 'num' => 1, 'content' => ['title' => 'Start']],
                ['slug' => 'projects', 'num' => 2, 'children' => [
                    ['slug' => 'eins', 'num' => 1, 'template' => 'project', 'content' => ['title' => 'Projekt Eins']],
                ]],
                // the footer links the newsletter page
                ['slug' => 'newsletter', 'num' => 3, 'content' => ['title' => 'Newsletter']],
            ]],
        ]);
        $original = Kirby\Cms\App::instance();
        Kirby\Cms\App::instance($app);

        try {
            $html = Catalog::page()->render(['groups' => Catalog::entries($app->page('projects/eins'))]);
        } finally {
            Kirby\Cms\App::instance($original);
        }

        $this->assertStringContainsString('Design-System', $html);
        foreach (['farben', 'farbwelten', 'typografie', 'abstaende', 'icons', 'bausteine', 'bloecke'] as $section) {
            $this->assertStringContainsString('id="' . $section . '"', $html, $section);
        }
        $this->assertSame(3, substr_count($html, 'Beispielkarte'), 'three cards with their own content');
        $this->assertGreaterThanOrEqual(2, substr_count($html, 'Projekt Eins'), 'two cards from the sample page');
        $this->assertStringContainsString('c-blog-divider', $html);
        $this->assertStringContainsString('c-blog-testimonial', $html);
        $this->assertStringContainsString('c-blog-facts', $html);
    }
}
