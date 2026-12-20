<?php
/**
 * Fußzeile (Organismus): drei Spalten – Navigation, Kontakt, Newsletter –
 * darunter eine schmale Zeile mit Copyright und Kirby-Hinweis.
 * Mobil stehen die Spalten untereinander (l-grid).
 *
 * @var \Kirby\Cms\Site $site
 * @var \Kirby\Cms\Page $page
 */

$contact = $site->find('contact');
$newsletter = $site->find('newsletter');
$latestIssues = $newsletter
    ? $newsletter->children()->listed()->sortBy('published', 'desc')->limit(3)
    : null;
$legalPages = $site->general()->toPages();
?>
<footer class="footer">
    <div class="l-container">
        <div class="footer__columns l-grid">
            <nav class="footer__column" aria-label="Fußzeile">
                <h2 class="footer__title type-title-small">MachMit!Haus</h2>
                <ul class="footer__list">
                    <?php foreach ($site->children()->listed() as $child) : ?>
                        <li><a href="<?= $child->url() ?>"><?= $child->title()->html() ?></a></li>
                    <?php endforeach ?>
                </ul>
            </nav>

            <section class="footer__column">
                <h2 class="footer__title type-title-small">Kontakt</h2>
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
                            <li><a href="<?= esc($social->link(), 'attr') ?>" target="_blank" rel="noopener"><?= $social->title()->html() ?></a></li>
                        <?php endforeach ?>
                    </ul>
                <?php endif ?>
            </section>

            <?php if ($newsletter) : ?>
                <section class="footer__column">
                    <h2 class="footer__title type-title-small">Newsletter</h2>
                    <?php if ($latestIssues && $latestIssues->count()) : ?>
                        <ul class="footer__list">
                            <?php foreach ($latestIssues as $issue) : ?>
                                <li><a href="<?= $issue->url() ?>"><?= $issue->title()->html() ?></a></li>
                            <?php endforeach ?>
                        </ul>
                    <?php endif ?>
                    <a class="c-text-link footer__more" href="<?= $newsletter->url() ?>">Alle Ausgaben <?php snippet('utilities/icon', ['name' => 'arrow-right', 'size' => 16]) ?></a>
                </section>
            <?php endif ?>
        </div>

        <div class="footer__bottom l-cluster">
            <span>© <?= date('Y') ?> MachMit!Haus Goslar</span>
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
