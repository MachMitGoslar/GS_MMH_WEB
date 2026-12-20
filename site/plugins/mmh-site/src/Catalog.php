<?php

declare(strict_types=1);

namespace Mmh\Site;

use Kirby\Cms\Blocks;
use Kirby\Cms\File;
use Kirby\Cms\Page;
use Kirby\Data\Yaml;

/**
 * Sample content for the block catalog (section "Blöcke" of /designsystem,
 * debug systems only): every block type in every variant, as virtual blocks. The catalog shows how the blocks
 * look and is the basis for visual tests and the "where does what belong"
 * documentation. Add an entry whenever a block type or variant is added.
 */
final class Catalog
{
    /**
     * Block types without sample content on purpose. The test fails for any
     * other type without entry. Blocks that need real images, files or pages
     * take them from the content (samples()); where there are none, the entry
     * carries a `missing` note instead of content.
     */
    public const NOT_SHOWN = [];

    /**
     * Real content for the blocks that need it: up to three images of the
     * Mediathek (else of any page), a PDF and up to three listed projects.
     *
     * @return array{images: list<File>, document: File|null, pages: list<Page>}
     */
    public static function samples(): array
    {
        $images = Mediathek::images()->limit(3)->values();

        if ($images === []) {
            $images = \site()->index()->images()->limit(3)->values();
        }

        return [
            'images' => $images,
            'document' => \site()->index()->files()->filterBy('extension', 'pdf')->first(),
            'pages' => \page('projects')?->children()->listed()->limit(3)->values() ?? [],
        ];
    }

    /**
     * @param Page|null $sample a real page to show page cards with; without it those entries are left out
     * @param array{images?: list<File>, document?: File|null, pages?: list<Page>} $samples real content (samples())
     * @return array<string, list<array{label: string, content?: array<string, mixed>, missing?: string}>> by block type
     */
    public static function entries(?Page $sample = null, array $samples = []): array
    {
        $text = static fn (string $html): string => json_encode(
            [['type' => 'text', 'content' => ['text' => $html]]],
            JSON_UNESCAPED_UNICODE,
        );

        $manual = [
            'cardType' => 'manual',
            'headline' => 'Beispielkarte',
            'subheadline' => 'Ein kurzer Untertitel',
            'description_content' => $text('<p>Der Text einer Karte, die direkt im Block eingegeben wurde.</p>'),
        ];

        $cards = [
            ['label' => 'Direkt eingegeben, horizontal, ohne Link', 'content' => $manual],
            ['label' => 'Direkt eingegeben, vertikal, Link am Titel', 'content' => $manual + [
                'variant' => 'vertical',
                'linkMode' => 'header',
                'link' => 'https://example.org/',
            ]],
            ['label' => 'Direkt eingegeben, horizontal, Button im Fuß', 'content' => $manual + [
                'linkMode' => 'button',
                'link' => 'https://example.org/',
                'linktext' => 'Mehr erfahren',
            ]],
        ];

        if ($sample !== null) {
            foreach (['horizontal' => 'horizontal', 'vertical' => 'vertical'] as $variant => $label) {
                $cards[] = [
                    'label' => 'Aus Seite „' . $sample->title()->value() . '“, ' . $label . ', Link am Titel',
                    'content' => [
                        'cardType' => 'page',
                        'page' => '- ' . $sample->id(),
                        'variant' => $variant,
                        'linkMode' => 'header',
                    ],
                ];
            }
        }

        $divider = static fn (string $line, string $thickness, string $color, string $spacing): array => [
            'label' => $line . ', ' . $thickness . ', ' . $color . ', Abstand ' . $spacing,
            'content' => ['lineStyle' => $line, 'thickness' => $thickness, 'color' => $color, 'spacing' => $spacing],
        ];

        $images = $samples['images'] ?? [];
        $document = $samples['document'] ?? null;
        $pages = $samples['pages'] ?? [];
        $ref = static fn ($model): string => $model->uuid()?->toString() ?? $model->id();
        $refs = static fn (array $models): string => Yaml::encode(array_map($ref, $models));
        $noImage = 'Kein Bild in der Mediathek gefunden – das Beispiel braucht ein echtes Bild.';
        $button = static fn (string $label, string $color, string $size = 'regular', string $style = 'pill'): array => [
            'link' => \url(),
            'linktext' => $label,
            'target' => 'false',
            'buttontype' => ['color' => $color, 'size' => $size, 'style' => $style],
        ];
        $question = static fn (string $q, string $a): array => [
            'question' => '<p>' . $q . '</p>',
            'answer' => '<p>' . $a . '</p>',
        ];
        $faq = [
            $question('Wie kann ich mitmachen?', 'Komm einfach vorbei: Das MachMit!Haus ist von Dienstag bis Samstag geöffnet.'),
            $question('Kostet das etwas?', 'Nein, alle offenen Angebote sind kostenlos.'),
            $question('Kann ich eigene Ideen einbringen?', 'Ja – erzähl uns davon, wir suchen gemeinsam Mitstreiterinnen und Mitstreiter.'),
        ];

        return [
            'accordion' => [
                ['label' => 'Eine Frage mit Antwort', 'content' => $faq[0]],
            ],
            'faq' => [
                ['label' => 'Überschrift und drei Fragen', 'content' => [
                    'heading' => 'Häufige Fragen',
                    'faq' => json_encode(array_map(
                        static fn (array $item, int $i): array => ['id' => 'catalog-faq-' . $i, 'type' => 'accordion', 'content' => $item],
                        $faq,
                        array_keys($faq),
                    ), JSON_UNESCAPED_UNICODE),
                ]],
            ],
            'button' => [
                ['label' => 'Gelb, normal, Pille', 'content' => $button('Jetzt mitmachen', 'primary')],
                ['label' => 'Dunkel, groß, abgerundet', 'content' => $button('Mehr erfahren', 'secondary', 'large', 'rounded-corners')],
                ['label' => 'Lila, klein, rechteckig', 'content' => $button('Zum Kalender', 'tertiary', 'small', 'square')],
            ],
            'cta' => [
                ['label' => 'Zentriert mit Button', 'content' => [
                    'alignment' => 'center',
                    'title' => '<h2 class="type-headline-biggest">Mach mit in Goslar!</h2>',
                    'description' => 'Bring deine Idee ins MachMit!Haus – wir helfen beim Umsetzen.',
                    'buttons' => json_encode([[
                        'id' => 'catalog-cta-button',
                        'type' => 'button',
                        'content' => $button('Idee einreichen', 'primary'),
                    ]], JSON_UNESCAPED_UNICODE),
                ]],
            ],
            'table' => [
                ['label' => 'Tabelle', 'content' => [
                    'variant' => 'table',
                    'title' => 'Ausstattung',
                    'rows' => [
                        ['col1' => 'Beamer', 'col2' => 'ja, mit HDMI'],
                        ['col1' => 'Plätze', 'col2' => '40'],
                        ['col1' => 'Barrierefrei', 'col2' => 'ja'],
                    ],
                ]],
                ['label' => 'Öffnungszeiten', 'content' => [
                    'variant' => 'hours',
                    'title' => 'Öffnungszeiten',
                    'rows' => [
                        ['col1' => 'Dienstag – Freitag', 'col2' => '10 – 18 Uhr'],
                        ['col1' => 'Samstag', 'col2' => '10 – 14 Uhr'],
                        ['col1' => 'Sonntag, Montag', 'col2' => 'geschlossen'],
                    ],
                ]],
            ],
            'timeline' => [
                ['label' => 'Standard, links und rechts abwechselnd', 'content' => [
                    'title' => 'So ist das MachMit!Haus entstanden',
                    'layout' => 'standard',
                    'entries' => [
                        ['year' => '2023', 'summary' => 'Die Idee: ein offenes Haus mitten in der Altstadt.', 'image' => isset($images[0]) ? Yaml::encode([$ref($images[0])]) : ''],
                        ['year' => '2024', 'summary' => 'Umbau mit vielen Ehrenamtlichen.', 'image' => isset($images[1]) ? Yaml::encode([$ref($images[1])]) : ''],
                        ['year' => '2025', 'summary' => 'Eröffnung am Markt 7.', 'image' => ''],
                    ],
                ]],
                ['label' => 'Kompakt, für schmale Spalten', 'content' => [
                    'title' => 'Meilensteine',
                    'layout' => 'constrained',
                    'entries' => [
                        ['year' => 'März', 'summary' => 'Start der Planung', 'image' => ''],
                        ['year' => 'Juni', 'summary' => 'Erstes Treffen', 'image' => ''],
                    ],
                ]],
            ],
            'searchbar' => [
                ['label' => 'Projektsuche', 'content' => []],
            ],
            'image' => $images === [] ? [['label' => 'Bild', 'missing' => $noImage]] : [
                ['label' => 'Bild aus der Mediathek, 16:9 zugeschnitten, mit Bildunterschrift', 'content' => [
                    'location' => 'kirby',
                    'image' => Yaml::encode([$ref($images[0])]),
                    'alt' => 'Beispielbild',
                    'caption' => 'Eine Bildunterschrift',
                    'ratio' => '16/9',
                    'crop' => 'true',
                ]],
                ['label' => 'Bild aus der Mediathek, Originalformat', 'content' => [
                    'location' => 'kirby',
                    'image' => Yaml::encode([$ref($images[0])]),
                    'alt' => 'Beispielbild',
                ]],
            ],
            'hero' => $images === [] ? [['label' => 'Hero', 'missing' => $noImage]] : [
                ['label' => 'Breit (Panorama)', 'content' => ['image' => Yaml::encode([$ref($images[0])]), 'variant' => 'wide']],
                ['label' => 'Standard (16:9)', 'content' => ['image' => Yaml::encode([$ref($images[0])]), 'variant' => 'standard']],
            ],
            'gallery' => $images === [] ? [['label' => 'Galerie', 'missing' => 'Keine Bilder in der Mediathek gefunden – das Beispiel braucht echte Bilder.']] : [
                ['label' => count($images) . ' Bilder, Originalformat, mit Bildunterschrift', 'content' => [
                    'images' => $refs($images),
                    'caption' => 'Bildunterschrift der Galerie',
                ]],
                ['label' => count($images) . ' Bilder, 1:1 zugeschnitten', 'content' => [
                    'images' => $refs($images),
                    'ratio' => '1/1',
                    'crop' => 'true',
                ]],
                ['label' => count($images) . ' Bilder, 1:1 eingepasst (nicht zugeschnitten)', 'content' => [
                    'images' => $refs($images),
                    'ratio' => '1/1',
                    'crop' => 'false',
                ]],
            ],
            'download' => $document === null ? [['label' => 'Download', 'missing' => 'Keine PDF-Datei im Content gefunden – das Beispiel braucht eine echte Datei.']] : [
                ['label' => 'PDF mit Titel und Beschreibung', 'content' => [
                    'title' => 'Hausordnung',
                    'text' => 'Alles Wichtige für deinen Besuch auf einer Seite.',
                    'file' => Yaml::encode([$ref($document)]),
                ]],
            ],
            'card-list' => $pages === [] ? [['label' => 'Kartenliste', 'missing' => 'Keine Projekte gefunden – die Kartenliste zeigt echte Seiten.']] : [
                ['label' => count($pages) . ' ausgewählte Projekte, 3 Spalten, erste hervorgehoben', 'content' => [
                    'title' => 'Aktuelle Projekte',
                    'source' => 'pages',
                    'pages' => $refs($pages),
                    'sortBy' => 'manual',
                    'featured' => 'first',
                    'columns' => '3',
                ]],
            ],
            'card' => $cards,
            'divider' => [
                $divider('solid', 'thin', 'light', 'regular'),
                $divider('dashed', 'regular', 'dark', 'small'),
                $divider('dotted', 'thick', 'brand', 'large'),
            ],
            'testimonial' => [
                ['label' => 'Freie Angaben', 'content' => [
                    'source' => 'free',
                    'quote' => '<p>Hier kann ich mit anderen etwas bewegen.</p>',
                    'name' => 'Beispiel Person',
                    'jobPosition' => 'Ehrenamtlich',
                    'company' => 'MachMit!Haus',
                ]],
            ],
            'facts' => [
                ['label' => 'Eine Spalte, schlicht', 'content' => [
                    'columns' => '1',
                    'surface' => 'plain',
                    'items' => [
                        ['icon' => 'mail', 'label' => 'E-Mail', 'value' => 'info@example.org', 'link' => 'mailto:info@example.org'],
                        ['icon' => 'map-pin', 'label' => 'Ort', 'value' => 'Markt 7', 'link' => ''],
                    ],
                ]],
                ['label' => 'Zwei Spalten, Karte', 'content' => [
                    'columns' => '2',
                    'surface' => 'card',
                    'items' => [
                        ['icon' => 'calendar', 'label' => 'Wann', 'value' => 'Jeden Montag', 'link' => ''],
                        ['icon' => 'map-pin', 'label' => 'Wo', 'value' => 'MachMit!Haus', 'link' => ''],
                    ],
                ]],
            ],
            'figures' => [
                ['label' => 'Kennzahlen: drei Zahlen mit Vergleich', 'content' => [
                    'kind' => 'kpis',
                    'kpis' => [
                        ['label' => 'Besucher', 'value' => '1.240', 'unit' => 'Personen', 'compare_value' => '980', 'compare_label' => 'Vorjahr', 'higher_is_better' => 'true'],
                        ['label' => 'Veranstaltungen', 'value' => '38', 'unit' => '', 'compare_value' => '42', 'compare_label' => 'Oktober', 'higher_is_better' => 'true'],
                        ['label' => 'Reparierte Geräte', 'value' => '87,5', 'unit' => '%', 'compare_value' => '80', 'compare_label' => 'Ziel', 'higher_is_better' => 'true'],
                    ],
                ]],
                ['label' => 'Kennzahlen: eine Zahl, Farbwelt dunkel', 'content' => [
                    'kind' => 'kpis',
                    'theme' => 'dark',
                    'kpis' => [
                        ['label' => 'Besucher', 'value' => '1.240', 'unit' => 'Personen', 'compare_value' => '980', 'compare_label' => 'Vorjahr', 'higher_is_better' => 'true'],
                    ],
                ]],
                ['label' => 'Auslastung als Balken', 'content' => [
                    'kind' => 'meters',
                    'style' => 'bars',
                    'scale' => 'load',
                    'meters' => [
                        ['label' => 'Werkstatt', 'value' => 12, 'min' => 0, 'max' => 40, 'unit' => 'Plätze', 'display' => 'absolute'],
                        ['label' => 'Café', 'value' => 31, 'min' => 0, 'max' => 40, 'unit' => 'Plätze', 'display' => 'absolute'],
                        ['label' => 'Saal', 'value' => 118, 'min' => 0, 'max' => 120, 'unit' => 'Plätze', 'display' => 'absolute'],
                        ['label' => 'Coworking', 'value' => 6, 'min' => 0, 'max' => 10, 'unit' => '', 'display' => 'percent'],
                    ],
                ]],
                ['label' => 'Auslastung als Tachos, Farbwelt hell', 'content' => [
                    'kind' => 'meters',
                    'style' => 'gauges',
                    'scale' => 'load',
                    'theme' => 'soft',
                    'meters' => [
                        ['label' => 'Werkstatt', 'value' => 12, 'min' => 0, 'max' => 40, 'unit' => 'Plätze', 'display' => 'absolute'],
                        ['label' => 'Café', 'value' => 31, 'min' => 0, 'max' => 40, 'unit' => 'Plätze', 'display' => 'absolute'],
                        ['label' => 'Saal', 'value' => 118, 'min' => 0, 'max' => 120, 'unit' => 'Plätze', 'display' => 'absolute'],
                    ],
                ]],
            ],
        ];
    }

    /**
     * The block types that have a snippet in the given directories.
     *
     * @param list<string> $snippetDirs directories holding blocks/<type>.php
     * @return list<string>
     */
    public static function typesWithSnippet(array $snippetDirs): array
    {
        $types = [];

        foreach ($snippetDirs as $dir) {
            foreach (glob($dir . '/*.php') ?: [] as $file) {
                $types[basename($file, '.php')] = true;
            }
        }

        $types = array_keys($types);
        sort($types);

        return $types;
    }

    /**
     * One block per call, so every sample gets the wrapper of utilities/blocks.
     *
     * @param array<string, mixed> $content
     */
    public static function blocks(string $type, array $content, Page $parent): Blocks
    {
        return Blocks::factory([['type' => $type, 'content' => $content]], ['parent' => $parent]);
    }

    /**
     * The virtual page of the design system (template designsystem, section
     * "Blöcke" shows the catalog); also the parent of panel block previews.
     * Not indexed.
     */
    public static function page(): Page
    {
        return Page::factory([
            'slug' => 'designsystem',
            'template' => 'designsystem',
            'content' => ['title' => 'Design-System', 'robots' => 'noindex'],
        ]);
    }
}
