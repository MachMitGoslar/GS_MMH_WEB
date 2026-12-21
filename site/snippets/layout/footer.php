<?php
/**
 * Fußzeile (Organismus): bis zu vier Spalten aus dem Panel (Seite → Fußzeile),
 * darunter eine schmale Zeile mit Copyright, rechtlichen Seiten und Kirby-Hinweis.
 * Es erscheinen nur Seiten, die im Panel ausgewählt sind. Ohne Einstellung:
 * Hauptnavigation, Kontakt, Newsletter. Mobil stehen die Spalten untereinander.
 *
 * @var \Kirby\Cms\Site $site
 * @var \Kirby\Cms\Page $page
 */

$contact = $site->find('contact');
$newsletter = $site->find('newsletter');
$legalPages = $site->general()->toPages()->filterBy('isPublished', true);

$columns = [];
foreach ($site->footer_columns()->toStructure() as $column) {
    $columns[] = [
        'title' => $column->title()->value(),
        'type' => $column->type()->or('links')->value(),
        'pages' => $column->pages()->toPages()->filterBy('isPublished', true),
        'limit' => $column->limit()->or(3)->toInt(),
    ];
}

if ($columns === []) {
    $columns = [
        ['title' => 'MachMit!Haus', 'type' => 'links', 'pages' => $site->navigation()->toPages()->filterBy('isPublished', true), 'limit' => 0],
        ['title' => 'Kontakt', 'type' => 'contact', 'pages' => null, 'limit' => 0],
        ['title' => 'Newsletter', 'type' => 'newsletter', 'pages' => null, 'limit' => 3],
    ];
}
?>
<footer class="footer">
    <div class="l-container">
        <div class="footer__columns l-grid">
            <?php foreach ($columns as $i => $column) : ?>
                <?php if ($column['type'] === 'links' && $column['pages']->count()) : ?>
                    <nav class="footer__column" aria-labelledby="footer-col-<?= $i ?>">
                        <h2 id="footer-col-<?= $i ?>" class="footer__title type-title-small"><?= esc($column['title']) ?></h2>
                        <ul class="footer__list">
                            <?php foreach ($column['pages'] as $item) : ?>
                                <li><a href="<?= $item->url() ?>"><?= $item->title()->html() ?></a></li>
                            <?php endforeach ?>
                        </ul>
                    </nav>

                <?php elseif ($column['type'] === 'contact') : ?>
                    <section class="footer__column">
                        <h2 class="footer__title type-title-small"><?= esc($column['title']) ?></h2>
                        <?php if ($contact) : ?>
                            <address class="footer__address">
                                <?php if ($contact->address()->isNotEmpty()) : ?>
                                    <span><?= $contact->address()->html() ?></span>
                                <?php endif ?>
                                <?php if ($contact->email()->isNotEmpty()) : ?>
                                    <a href="mailto:<?= esc($contact->email(), 'attr') ?>"><?= $contact->email()->html() ?></a>
                                <?php endif ?>
                                <?php if ($contact->phone()->isNotEmpty()) : ?>
                                    <a href="tel:<?= esc(preg_replace('/[^0-9+]/', '', (string) $contact->phone()), 'attr') ?>"><?= $contact->phone()->html() ?></a>
                                <?php endif ?>
                            </address>
                        <?php endif ?>
                        <?php if ($site->social()->isNotEmpty()) : ?>
                            <ul class="footer__list footer__list--inline">
                                <?php foreach ($site->social()->toStructure() as $social) : ?>
                                    <li><a href="<?= esc($social->link(), 'attr') ?>" target="_blank" rel="noopener"><?= $social->title()->or($social->link())->html() ?></a></li>
                                <?php endforeach ?>
                            </ul>
                        <?php endif ?>
                    </section>

                <?php elseif ($column['type'] === 'newsletter' && $newsletter) : ?>
                    <?php
                        $latestIssues = $newsletter->children()->listed()
                            ->sortBy(fn ($issue) => mmhTimestampValue($issue->content()->get('published')) ?: $issue->modified(), 'desc')
                            ->limit(max(1, $column['limit']));
                    ?>
                    <section class="footer__column">
                        <h2 class="footer__title type-title-small"><?= esc($column['title']) ?></h2>
                        <?php if ($latestIssues->count()) : ?>
                            <ul class="footer__list">
                                <?php foreach ($latestIssues as $issue) : ?>
                                    <li><a href="<?= $issue->url() ?>"><?= $issue->title()->html() ?></a></li>
                                <?php endforeach ?>
                            </ul>
                        <?php endif ?>
                        <a class="c-text-link footer__more" href="<?= $newsletter->url() ?>">Alle Ausgaben <?php snippet('utilities/icon', ['name' => 'arrow-right', 'size' => 16]) ?></a>
                    </section>
                <?php endif ?>
            <?php endforeach ?>
        </div>

        <div class="footer__bottom l-cluster">
            <span>© <?= date('Y') ?> <?= $site->footer_copyright()->or('MachMit!Haus Goslar')->html() ?></span>
            <?php if ($legalPages->count()) : ?>
                <ul class="footer__list footer__list--inline">
                    <?php foreach ($legalPages as $legal) : ?>
                        <li><a href="<?= $legal->url() ?>"><?= $legal->title()->html() ?></a></li>
                    <?php endforeach ?>
                </ul>
            <?php endif ?>
            <a class="footer__credit" href="https://getkirby.com" target="_blank" rel="noopener">
                <img src="<?= url('assets/svg/kirby-logo.svg') ?>" alt="" width="14" height="16" loading="lazy">
                Mit Kirby gebaut
            </a>
        </div>
    </div>
    <?= js('assets/js/lightbox/fslightbox.js') ?>
</footer>
