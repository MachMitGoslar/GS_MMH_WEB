<?php

namespace Mmh\Tests\Unit;

use Kirby\Cms\Block;
use PHPUnit\Framework\TestCase;

/**
 * Image block: "Format" sets the frame (--ratio), "Zuschneiden" (data-crop)
 * makes the image fill it; gallery.css turns both into aspect-ratio and
 * object-fit.
 */
class ImageRatioTest extends TestCase
{
    private function render(array $content): string
    {
        $app = kirby()->clone([
            'roots' => [
                'snippets' => dirname(__DIR__, 2) . '/site/snippets',
                'blueprints' => dirname(__DIR__, 2) . '/site/blueprints',
            ],
        ]);

        $block = new Block(['type' => 'image', 'content' => $content, 'kirby' => $app]);

        return $app->snippet('blocks/image', ['block' => $block], true);
    }

    public function testFormatAndCropReachTheMarkup(): void
    {
        $html = $this->render(['location' => 'web', 'src' => 'https://example.org/a.jpg', 'ratio' => '16/9', 'crop' => 'true']);

        $this->assertStringContainsString('data-ratio="16/9"', $html);
        $this->assertStringContainsString('style="--ratio: 16/9"', $html);
        $this->assertMatchesRegularExpression('/<figure[^>]* data-crop[\s>=]/', $html);
    }

    public function testWithoutFormatThereIsNoFrame(): void
    {
        $html = $this->render(['location' => 'web', 'src' => 'https://example.org/a.jpg']);

        $this->assertStringContainsString('data-ratio="auto"', $html);
        $this->assertStringNotContainsString('--ratio', $html);
        $this->assertStringNotContainsString('data-crop', $html);
    }

    public function testTheStylesheetUsesTheFrame(): void
    {
        $css = (string) file_get_contents(dirname(__DIR__, 2) . '/public/assets/css/design-system/components/gallery.css');

        $this->assertStringContainsString('aspect-ratio: var(--ratio)', $css);
        $this->assertStringContainsString('object-fit: cover', $css);
    }
}
