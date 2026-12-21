<?php
/**
 * Newsletter Item Component
 *
 * Displays a newsletter item with card design including image, date, and description
 *
 * @var \Kirby\Cms\Page $newsletter - The newsletter page object
 * @var string $class - Additional CSS classes (optional)
 * @var bool $featured - Highlighted look (optional)
 */

$class = trim(($class ?? '') . (($featured ?? false) ? ' newsletter-item--featured' : ''));
// Datum der Ausgabe: publish_date, sonst das Feld published, sonst die
// Änderung. published() ist eine Page-Methode, deshalb über content() lesen.
$publishDate = $newsletter->publish_date()->isNotEmpty()
    ? $newsletter->publish_date()
    : ($newsletter->content()->get('published')->isNotEmpty() ? $newsletter->content()->get('published') : $newsletter->modified());
$publishTimestamp = mmhTimestampValue($publishDate);

// Get the first image from the newsletter, or use a fallback
$heroImage = $newsletter->cover();
if ($heroImage && !$heroImage->exists()) {
    // Try to get first image from newsletter content
    $heroImage = $newsletter->images()->last();
}
// Bilder ohne lesbare Maße (z. B. HEIC mit .jpg-Endung) zeigt kein Browser an
if ($heroImage && method_exists($heroImage, 'width') && (int) $heroImage->width() === 0) {
    $heroImage = null;
}
?>
<?php snippet('utilities/card', [
    'variant' => 'newsletter',
    'class' => trim('c-newsletterTeaserCard grid-item ' . $class),
    'image' => $heroImage && $heroImage->isNotEmpty() ? $heroImage : null,
    'imageOptions' => [
        'ratio' => '2:1',
        'sizes' => '(min-width: 1024px) 25vw, (min-width: 640px) 50vw, 100vw',
        'alt' => $newsletter->title()->value(),
        'focus' => method_exists($newsletter, 'coverFocus') ? $newsletter->coverFocus() : null,
    ],
    'meta' => function () use ($publishTimestamp) {
        ?>
        <?php snippet('utilities/meta-line', slots: true) ?>
          <?php slot('start') ?>
            <time class="type-text-small" datetime="<?= date('Y-m-d', $publishTimestamp) ?>"><?= date('d.m.Y', $publishTimestamp) ?></time>
          <?php endslot() ?>
        <?php endsnippet() ?>
        <?php
    },
    'title' => $newsletter->title()->html(),
    'subtitle' => $newsletter->greeting_text()->isNotEmpty() ? $newsletter->greeting_text()->excerpt(120) : null,
    'action' => ['label' => 'Newsletter lesen', 'href' => $newsletter->url()],
]) ?>
