<?php

/**
 * Newsletter-Ausgabe (Web). Aufbau nach den Seitenvorlagen: Seitenkopf,
 * dann Abschnitte mit Abschnittskopf auf der Seitenfläche, ohne Karte in
 * einer Karte. Die E-Mail nutzt ein eigenes Markup (newsletter-email).
 *
 * @var \Kirby\Cms\Page $page
 * @var bool|null $email true, wenn EmailHtml die Seite für die Mail rendert
 */

if ($email ?? false) {
    snippet('content-types/newsletter/newsletter-email');
    return;
}

$months = [1 => 'Januar', 'Februar', 'März', 'April', 'Mai', 'Juni', 'Juli', 'August', 'September', 'Oktober', 'November', 'Dezember'];
$author = $page->author()->toPage();
$published = $page->content()->get('published');
$publishedTs = $published->isNotEmpty() ? $published->toDate() : null;

// Die Woche: Termine je Wochentag
$days = ['monday' => 'Montag', 'tuesday' => 'Dienstag', 'wednesday' => 'Mittwoch', 'thursday' => 'Donnerstag', 'friday' => 'Freitag'];
$week = array_fill_keys(array_keys($days), []);
foreach ($page->weekly_dates()->toStructure() as $event) {
    $key = $event->day()->value();
    if (isset($week[$key])) {
        $week[$key][] = $event;
    }
}
$hasWeek = array_filter($week) !== [];

// Kommende Termine nach Monat
$eventsByMonth = [];
foreach ($page->upcomming_dates()->toStructure() as $event) {
    if (!$event->show_event_date()->toBool() || $event->event_date()->isEmpty()) {
        continue;
    }
    $ts = $event->event_date()->toDate();
    $key = date('Y-m', $ts);
    $eventsByMonth[$key] ??= ['name' => $months[(int) date('n', $ts)] . ' ' . date('Y', $ts), 'events' => []];
    $eventsByMonth[$key]['events'][] = $event;
}
ksort($eventsByMonth);

// Jahresrückblick: Einträge mit gleicher Zeitangabe zusammenfassen
$recap = [];
foreach ($page->timeline()->toStructure() as $entry) {
    $label = trim($entry->year()->value());
    $recap[$label][] = $entry;
}

// Beitragsgruppen (Karten)
$entryGroups = [
    ['field' => 'review_entries', 'title' => 'Rückblicke', 'badge' => 'Rückblick', 'icon' => 'book-open', 'footer' => 'date'],
    ['field' => 'actual_entries', 'title' => 'Aktuelle Projekte', 'badge' => 'Aktuell', 'icon' => 'zap', 'footer' => 'location'],
    ['field' => 'upcoming_entries', 'title' => 'Vorschau', 'badge' => 'Vorschau', 'icon' => 'eye', 'footer' => 'date'],
    ['field' => 'news', 'title' => 'Nachrichten aus dem MachMit!Haus', 'badge' => 'Nachrichten', 'icon' => 'newspaper', 'footer' => null],
];
?>
<?php snippet('layout/head', slots: true); ?>
<?php slot('head') ?>
<?php snippet('layout/mapbox') ?>
<?php endslot() ?>
<?php endsnippet() ?>
<?php snippet('layout/header'); ?>

<main class="l-page main main--newsletter" data-template="article">
  <section class="c-band c-nl-cover" data-band="strong" data-theme="dark">
    <div class="l-container c-nl-cover__inner">
      <img class="c-nl-cover__logo" src="/assets/svg/RZ-RGB_MM!2_iv.svg" alt="MachMit!Haus – Bürgerbeteiligung in Goslar" width="220" height="220">
      <div class="c-nl-cover__title">
        <p class="type-label c-nl-cover__eyebrow">Newsletter</p>
        <h1 class="type-headline-biggest"><?= $page->title()->html() ?></h1>
        <?php if ($publishedTs) : ?>
        <p class="type-text">Ausgabe vom <?= date('d.m.Y', $publishedTs) ?></p>
        <?php endif ?>
      </div>
    </div>
  </section>

  <?php if ($author || $page->greeting_text()->isNotEmpty()) : ?>
  <section class="c-band" data-band="light" data-theme="soft" aria-labelledby="nl-gruss">
    <div class="l-container l-stack">
    <?php snippet('utilities/section-header', ['title' => 'Grußwort', 'size' => 'biggest', 'id' => 'nl-gruss']) ?>
    <div class="c-nl-editorial">
      <?php if ($author) : ?>
      <div class="c-nl-editorial__author">
        <span class="c-nl-avatar"><?php snippet('utilities/avatar', ['person' => $author, 'size' => 144]) ?></span>
        <div>
          <p class="type-title-small"><?= $author->title()->html() ?></p>
          <p class="type-text-small c-nl-muted"><?= $author->role()->or('Autor')->html() ?></p>
        </div>
      </div>
      <?php endif ?>
      <div class="c-nl-editorial__text type-text l-prose">
        <?= $page->greeting_text()->kt() ?>
      </div>
    </div>
    </div>
  </section>
  <?php endif ?>

  <?php if ($hasWeek) : ?>
  <section class="l-container l-stack" aria-labelledby="nl-woche">
    <?php snippet('utilities/section-header', ['title' => 'Die Woche im MachMit!Haus', 'size' => 'biggest', 'id' => 'nl-woche']) ?>
    <ol class="c-week">
      <?php foreach ($days as $key => $dayName) : ?>
      <li class="c-week__day">
        <h3 class="c-week__label type-label"><?= $dayName ?></h3>
        <?php if ($week[$key]) : ?>
        <ul class="c-week__events">
          <?php foreach ($week[$key] as $event) : ?>
          <li class="c-week__event">
            <?php if ($event->start_time()->isNotEmpty()) : ?>
            <time class="type-text-bold-small"><?= $event->start_time()->toDate('H:i') ?></time>
            <?php endif ?>
            <span class="type-text"><?= $event->activity()->html() ?></span>
            <?php if ($event->location()->isNotEmpty()) : ?>
            <span class="type-text-small c-nl-muted"><?= $event->location()->html() ?></span>
            <?php endif ?>
          </li>
          <?php endforeach ?>
        </ul>
        <?php else : ?>
        <p class="type-text-small c-nl-muted">Keine festen Termine</p>
        <?php endif ?>
      </li>
      <?php endforeach ?>
    </ol>
  </section>
  <?php endif ?>

  <?php if ($eventsByMonth) : ?>
  <section class="l-container l-stack" aria-labelledby="nl-termine">
    <?php snippet('utilities/section-header', ['title' => 'Kommende Termine', 'size' => 'biggest', 'id' => 'nl-termine']) ?>
    <div class="l-grid c-nl-months">
      <?php foreach ($eventsByMonth as $month) : ?>
      <div class="c-nl-month">
        <h3 class="type-title"><?= $month['name'] ?></h3>
        <ul class="c-nl-list">
          <?php foreach ($month['events'] as $event) : ?>
          <li class="c-nl-list__item">
            <time class="type-text-small c-nl-muted"><?= $event->event_date()->toDate('d.m.Y') ?><?= $event->event_date_end()->isNotEmpty() ? ' – ' . $event->event_date_end()->toDate('d.m.Y') : '' ?></time>
            <span class="type-title-small"><?= $event->event_name()->html() ?></span>
            <?php if ($event->event_location()->isNotEmpty()) : ?>
            <span class="type-text-small c-nl-muted"><?= $event->event_location()->html() ?></span>
            <?php endif ?>
          </li>
          <?php endforeach ?>
        </ul>
      </div>
      <?php endforeach ?>
    </div>
  </section>
  <?php endif ?>

  <?php if ($recap) : ?>
  <section class="l-container l-stack" aria-labelledby="nl-rueckblick">
    <?php snippet('utilities/section-header', ['title' => 'Jahresrückblick', 'size' => 'biggest', 'id' => 'nl-rueckblick']) ?>
    <ol class="c-timeline c-timeline--grouped">
      <?php foreach ($recap as $label => $entries) : ?>
      <li class="c-timeline__item">
        <span class="c-timeline__dot" aria-hidden="true"></span>
        <h3 class="c-timeline__year type-headline"><?= esc($label) ?></h3>
        <ul class="c-recap">
          <?php foreach ($entries as $entry) : ?>
            <?php $image = $entry->image()->toFile(); ?>
          <li class="c-recap__item">
            <?php if ($image) : ?>
            <div class="c-recap__image">
              <?php snippet('utilities/image', ['file' => $image, 'role' => 'card', 'ratio' => '4:3', 'sizes' => '(min-width: 960px) 300px, (min-width: 600px) 45vw, 100vw', 'alt' => '']) ?>
            </div>
            <?php endif ?>
            <?php /* Nur Inline-Auszeichnung: Überschriften im Text würden die Liste sprengen */ ?>
            <p class="c-recap__text type-text"><?= strip_tags($entry->summary()->kt()->value(), '<a><strong><em><b><i><br>') ?></p>
          </li>
          <?php endforeach ?>
        </ul>
      </li>
      <?php endforeach ?>
    </ol>
  </section>
  <?php endif ?>

  <?php foreach ($entryGroups as $group) : ?>
    <?php $items = $page->content()->get($group['field'])->toStructure(); ?>
    <?php if ($items->count() > 0) : ?>
  <section class="l-container l-stack" aria-labelledby="nl-<?= $group['field'] ?>">
      <?php snippet('utilities/section-header', ['title' => $group['title'], 'size' => 'biggest', 'id' => 'nl-' . $group['field']]) ?>
    <div class="l-grid c-nl-entries">
      <?php foreach ($items as $entry) : ?>
        <?php
          $footerText = match ($group['footer']) {
              'date' => $entry->date()->isNotEmpty() ? $entry->date()->toDate('d.m.Y') : null,
              'location' => $entry->location()->isNotEmpty() ? $entry->location()->value() : null,
              default => null,
          };
          snippet('content-types/newsletter/newsletterEntryCard', [
              'entry' => $entry,
              'web' => true,
              'badge' => $group['badge'],
              'badgeIcon' => $group['icon'],
              'footerText' => $footerText,
              'footerIcon' => $group['footer'] === 'location' ? 'map-pin' : ($group['footer'] === 'date' ? 'calendar' : null),
          ]);
        ?>
      <?php endforeach ?>
    </div>
  </section>
    <?php endif ?>
  <?php endforeach ?>

  <section class="l-container l-stack" aria-labelledby="nl-kontakt">
    <?php snippet('utilities/section-header', ['title' => 'Mehr Informationen?', 'size' => 'biggest', 'id' => 'nl-kontakt']) ?>
    <div class="c-nl-closing">
      <?php if ($page->closingsinfos()->isNotEmpty()) : ?>
      <div class="c-nl-closing__text type-text l-prose">
        <?= $page->closingsinfos()->kt() ?>
      </div>
      <?php endif ?>
      <div class="c-nl-closing__contact l-stack">
        <?php snippet('utilities/facts', ['columns' => 1, 'surface' => 'plain'], slots: true) ?>
          <?php snippet('utilities/fact', ['icon' => 'mail', 'label' => 'E-Mail', 'value' => 'machmit@goslar.de', 'href' => 'mailto:machmit@goslar.de']) ?>
          <?php snippet('utilities/fact', ['icon' => 'phone', 'label' => 'Telefon', 'value' => '05321 704 525', 'href' => 'tel:05321704525']) ?>
          <?php snippet('utilities/fact', ['icon' => 'map-pin', 'label' => 'Adresse', 'value' => 'Markt 7, 38640 Goslar']) ?>
        <?php endsnippet() ?>
        <div id="map" class="c-nl-map" aria-label="Karte: MachMit!Haus, Markt 7, Goslar" role="img"></div>
      </div>
    </div>
  </section>

  <script>
    mapboxgl.accessToken = '<?= esc(mmhMapboxToken(), 'js') ?>';
    const map = new mapboxgl.Map({
      container: 'map',
      style: 'mapbox://styles/mapbox/standard',
      attributionControl: false,
      zoom: 15,
      center: [10.429327, 51.906169]
    });
    map.scrollZoom.disable();
    const marker = document.createElement('div');
    marker.className = 'custom-marker';
    marker.innerHTML = '<img src="/assets/svg/map_pin.svg" alt="" style="width:32px;height:32px;">';
    new mapboxgl.Marker({ element: marker })
      .setLngLat([10.429327, 51.906169])
      .setPopup(new mapboxgl.Popup({ anchor: 'right' }).setHTML('<h3>MachMit!Haus</h3><p>Markt 7 | 38640 Goslar</p>'))
      .addTo(map);
  </script>
</main>

<?php snippet('layout/footer'); ?>
<?php snippet('layout/foot'); ?>
