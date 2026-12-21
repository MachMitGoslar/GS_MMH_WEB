<?php

/**
 * Design system: tokens, type, spacing, icons, atoms and every block in every
 * variant on one page (Mmh\Site\DesignSystem, Mmh\Site\Catalog). Only on debug
 * systems, not linked, not indexed. Tokens and icons come from their sources.
 *
 * @var \Kirby\Cms\Site $site
 * @var \Kirby\Cms\Page $page
 * @var array $groups Mmh\Site\Catalog::entries()
 */

use Mmh\Site\Catalog;
use Mmh\Site\DesignSystem;

$colors = DesignSystem::colors();
$sections = [
    'leitlinien' => 'Leitlinien',
    'farben' => 'Farben',
    'farbwelten' => 'Farbwelten',
    'typografie' => 'Typografie',
    'abstaende' => 'Abstände & Raster',
    'layout' => 'Layout',
    'icons' => 'Icons',
    'bausteine' => 'Bausteine',
    'formulare' => 'Formulare',
    'organismen' => 'Organismen',
    'vorlagen' => 'Seitenvorlagen',
    'abgleich' => 'Abgleich',
    'bloecke' => 'Blöcke',
];

// Abgleich mit dem Artifact „MachMit!Haus Web“ (Komponenten-Dokus), Stand 21.12.2026.
// ok = wie beschrieben, teil = umgesetzt mit Abweichung, fehlt = noch Bestand
$audit = [
    ['Accordion', 'teil', 'Radius 0,5rem und alte Graustufen statt Karte mit radius-24 und Haarlinien; Pfeil ist ein CSS-Winkel statt expand_more'],
    ['Avatar', 'ok', 'Stapel höchstens drei, Initiale; das Auffächern beim Hover ist entfernt'],
    ['BackLink', 'teil', 'Text text-small statt text-bold-small, nennt nicht überall das Ziel'],
    ['Button', 'ok', 'Gelb, invert, Text-Aktion, Größen'],
    ['CallToAction', 'fehlt', 'Block cta nutzt noch font-text und keine Fläche'],
    ['Card', 'ok', 'Rand statt Schatten (Leitlinie 2), Typ-Icon oben rechts'],
    ['CardList', 'teil', 'Raster ok; „erste hervorgehoben“ nur auf der Tagebuchseite'],
    ['CardVariants', 'teil', 'Themenfeld-Zähler und Avatar-Stapel bei Notizen fehlen teilweise'],
    ['Chip', 'ok', 'Filter und Schlagwort'],
    ['Dialog', 'ok', 'Kopfzeile mit „Schließen“, mobil als Blatt'],
    ['Divider', 'teil', 'gestrichelt und gepunktet werden noch angeboten'],
    ['Download', 'teil', 'Icon in primary; Format und Größe fehlen, Dateisymbol-Feld fehlt'],
    ['EmptyState', 'fehlt', 'kein Snippet; Leerzustände sind einzelne Sätze'],
    ['EventDetail', 'teil', 'Aufbau ok; Hinweise noch nicht als Notice, weitere Termine ohne Kacheln'],
    ['EventListItem', 'teil', 'Kachel mit Typ-Icon und grauem Datum; Kartenvariante noch mit Bild-Overlay, Liste ohne Monatsgruppen'],
    ['Fact', 'ok', 'Kreis-Icon, Beschriftung, Wert'],
    ['Footer', 'teil', 'drei Spalten, Kirby-Hinweis unten; Öffnungszeiten und BITV-Link fehlen'],
    ['Gallery', 'teil', 'Radius aus altem Token statt radius-8'],
    ['Glance', 'teil', 'Karte lädt ohne Zustimmung (Mapbox)'],
    ['Hero', 'ok', 'Panorama 28:9, ohne Bild secondary mit Zeichen'],
    ['Icon', 'ok', 'Material Icons gefüllt, Social-Logos eigen'],
    ['Image', 'teil', 'Bildunterschrift ok; Radius nicht überall radius-8'],
    ['Input', 'ok', 'Felder, Fehler mit Icon, Spaltenabstand'],
    ['Kpi', 'teil', 'Kreis-Icon oben rechts fehlt'],
    ['MetaLine', 'ok', 'Status links, Datum rechts in placeholder'],
    ['Meters', 'teil', 'Zustand nicht überall als Wort'],
    ['MobileMenu', 'teil', 'Blatt mit Schließen; chevron_right und Suche unten fehlen'],
    ['NewsletterSignup', 'ok', 'secondary, radius-24'],
    ['Notice', 'teil', 'Termin-Hinweise und DreamForm-Meldungen noch eigene Stile'],
    ['PageTitle', 'ok', 'Overtitle, Titel, Lead, Metas'],
    ['Pagination', 'teil', 'eigene Pfeil-Buttons, kein gelbes aktuelles Feld'],
    ['ProfileHeader', 'fehlt', 'verschwommener Hintergrund (profile-backdrop) ist noch da'],
    ['ProjectSteps', 'ok', 'graue Linie, 32px-Punkte mit Icon, aktueller Schritt gefüllt, zwei Pillen beim Wechsel'],
    ['ProjectTeamStrip', 'ok', 'Pille unter dem Titel mit Namen, schwebt nicht'],
    ['Prose', 'teil', 'Überschriften nach Skala; Listenpunkte in primary und Zitat ohne Rand offen'],
    ['Search', 'ok', 'Feld radius-8, Knopf primary'],
    ['SectionHeader', 'ok', 'Titel und Aktion „Alle …“'],
    ['Selection', 'teil', 'Checkbox und Radio ok; Schalter und Upload nicht geprüft'],
    ['SiteHeader', 'ok', 'Haarlinie, aktiver Balken, Menü als Blatt'],
    ['Surface', 'ok', 'Band über die volle Breite: hell mit Karten, kräftig mit Kacheln'],
    ['Table', 'teil', 'Öffnungszeiten ok; Tabelle ohne Rahmen radius-8'],
    ['TeamMemberCard', 'ok', 'Gruppen mit Kopf, Karten im Raster'],
    ['Testimonial', 'teil', 'Radius 0,5rem statt radius-24, Zitat kursiv'],
    ['TextLink', 'ok', 'fett in web-primaryText, Unterstreichung bei Hover'],
    ['Timeline', 'ok', 'einspaltig, Jahr als Überschrift, Punkte in primary'],
    ['Video', 'teil', 'Abspielknopf und Hinweis-Platte noch Bestand'],
];

// Leitlinien: dieselben Regeln wie im UI/UX-Vorschlag; Prüfung in Klammern
$rules = [
    ['Keine Karte in einer Karte', 'Eine Fläche mit Rand, Hintergrund oder Schatten enthält keine weitere solche Fläche. Inhalte in einer Karte gliedern Abstand und Trennlinien.', 'Playwright'],
    ['Ein Schatten, eine Ebene', 'Schatten bekommt nur, was über der Seite schwebt: Dialog, Menü, Popup (--web-elevation-overlay). Karten sind flach, mit Rand.', 'Stylelint, Playwright'],
    ['Eine Breite für Text', 'Fließtext höchstens etwa 70 Zeichen breit (l-prose, --web-measure). Bilder, Raster und Karten nutzen die volle Breite.', ''],
    ['Abstände aus einer Skala', '4, 8, 12, 16, 24, 32, 48, 64, 96 px als Tokens. Abschnitte stehen mit festem Abstand (l-page, --web-section).', ''],
    ['Drei Umbrüche', '600, 960 und 1280 px, mobil zuerst. Dazwischen regeln fließende Größen (clamp()) und l-grid.', 'Stylelint'],
    ['Schrift nur über Schriftstile', 'Templates nutzen die App-Schriftstile (type-*), keine Einzelgrößen.', ''],
    ['Ein Akzent je Ansicht', 'Gelb (primary) markiert die eine Hauptaktion. Weitere Aktionen sind sekundär oder Textlinks.', ''],
    ['Status ist Status, Marke ist Marke', 'Orange, Rot und Grün tragen nur Zustände. „aktiv“ steht auf secondary, „warnung“ ist orange.', 'Kontrast-Test'],
    ['Tippflächen', 'Buttons, Chips und Navigation mobil mindestens 44 px hoch; nichts Antippbares unter 24 px.', 'Playwright'],
    ['Echte Inhalte statt Dekoration', 'Keine Verläufe, Glaseffekte, Deko-Flächen oder Zufallsfotos. Ohne Titelfoto steht nur der Titel.', 'Stylelint (Farben)'],
    ['Linksbündig lesen', 'Text steht linksbündig; zentriert nur kurze Einzelzeilen wie leere Zustände.', ''],
    ['Feste Elemente verdecken nichts', 'Kopfzeile und Hinweis reservieren ihren Platz; Sprungziele berücksichtigen ihn (scroll-padding-top).', ''],
    ['Kein Überlauf', 'Keine Seite ist auf 375 px breiter als der Bildschirm.', 'Playwright'],
];

$code = fn (string $source) => '<pre class="ds-code"><code>' . esc($source) . '</code></pre>';
?>
<?php snippet('layout/head'); ?>
<?php snippet('layout/header'); ?>

<style>
  /* Only for this page (debug systems), not part of the site's stylesheet */
  .ds-shell { display: grid; grid-template-columns: minmax(0, 1fr); gap: var(--web-space-32); }
  .ds-nav { position: sticky; top: var(--web-header-height); z-index: 5; background: var(--surface); border-bottom: 1px solid var(--web-card-border); margin-inline: calc(-1 * var(--web-gutter)); padding-inline: var(--web-gutter); }
  .ds-nav ul { list-style: none; margin: 0; padding: 0; }
  .ds-nav a { display: flex; align-items: center; min-height: var(--touch-target); padding: 0 var(--space-12); border-radius: var(--radius-100); color: var(--darkText); text-decoration: none; white-space: nowrap; font-weight: var(--font-weight-bold); font-size: var(--typo-size-90); }
  .ds-nav a:hover { background: var(--gray20); }
  .ds-nav a[aria-current='true'] { color: var(--web-primaryText); background: var(--color-ripe-mango-100); }
  @media (width >= 960px) {
    .ds-shell { grid-template-columns: 12rem minmax(0, 1fr); align-items: start; }
    .ds-nav { top: calc(var(--web-header-height) + var(--space-24)); margin: 0; padding: 0; border: 0; background: none; }
    .ds-nav ul { flex-direction: column; overflow: visible; }
  }
  .ds-section { scroll-margin-top: 8rem; padding-top: 2rem; border-top: 1px solid var(--color-dead-pixel-200); }
  .ds-section > h2 { margin-top: 0; }
  .ds-section h3 { font-size: 1.25rem; line-height: 1.3; margin: var(--space-24) 0 var(--space-8); }
  .ds-section .l-stack > h3 { margin: var(--space-16) 0 0; }
  .ds-code { margin: var(--space-8) 0 var(--space-16); padding: var(--space-12) var(--space-16); border-radius: var(--web-radius-tile); background: var(--color-dead-pixel-100); overflow-x: auto; font-size: 0.75rem; line-height: 1.5; }
  .ds-code code { font-family: ui-monospace, monospace; white-space: pre; }
  .ds-rules { display: grid; gap: 0; margin: 0; padding: 0; list-style: none; counter-reset: rule; }
  .ds-rules li { display: grid; grid-template-columns: 2rem minmax(0, 1fr); gap: var(--space-4) var(--space-12); padding: var(--space-16) 0; border-bottom: 1px solid var(--web-card-border); counter-increment: rule; }
  .ds-rules li::before { content: counter(rule); grid-row: span 3; font-weight: var(--font-weight-bold); color: var(--web-primaryText); }
  .ds-rules strong, .ds-rules p { margin: 0; }
  .ds-table { width: 100%; border-collapse: collapse; font-size: var(--typo-size-90); }
  .ds-table th, .ds-table td { text-align: left; vertical-align: top; padding: var(--space-12) var(--space-12) var(--space-12) 0; border-bottom: 1px solid var(--web-card-border); }
  .ds-table th { font-weight: var(--font-weight-bold); }
  @media (width < 600px) { .ds-table, .ds-table tbody, .ds-table tr, .ds-table td, .ds-table th { display: block; } .ds-table thead { display: none; } .ds-table td { border: 0; padding: var(--space-4) 0; } .ds-table tr { padding: var(--space-12) 0; border-bottom: 1px solid var(--web-card-border); } }
  .ds-note { color: var(--placeholder); font-size: var(--typo-size-90); }
  .ds-row { display: grid; grid-template-columns: 9rem 1fr; gap: 1rem; align-items: center; margin-bottom: 0.75rem; }
  .ds-swatches { display: grid; grid-template-columns: repeat(auto-fill, minmax(4.5rem, 1fr)); gap: 0.375rem; }
  .ds-swatch { display: flex; flex-direction: column; gap: 0.25rem; font-size: 0.6875rem; line-height: 1.2; }
  .ds-swatch__color { height: 2.5rem; border-radius: 0.375rem; border: 1px solid rgb(0 0 0 / 8%); }
  .ds-tokens { display: grid; grid-template-columns: repeat(auto-fill, minmax(16rem, 1fr)); gap: 0.5rem 1rem; }
  .ds-token { display: grid; grid-template-columns: 2.5rem 1fr; gap: 0.75rem; align-items: center; font-size: var(--typo-size-80); }
  .ds-token code, .ds-swatch code, .ds-label { font-family: ui-monospace, monospace; font-size: 0.6875rem; color: var(--placeholder); word-break: break-all; }
  .ds-token .ds-swatch__color { height: 2.5rem; }
  .ds-themes { display: grid; grid-template-columns: repeat(auto-fit, minmax(13rem, 1fr)); gap: 1rem; }
  .ds-theme { display: flex; flex-direction: column; gap: 0.75rem; align-items: flex-start; padding: 1.25rem; border-radius: 0.75rem; border: 1px solid rgb(0 0 0 / 8%); background: var(--surface-bg, var(--color-white)); color: var(--surface-fg, inherit); }
  .ds-type { display: grid; grid-template-columns: 9rem 1fr; gap: 1rem; align-items: baseline; padding: 0.5rem 0; border-bottom: 1px dashed var(--color-dead-pixel-200); }
  .ds-space { display: grid; grid-template-columns: 9rem 6rem 1fr; gap: 1rem; align-items: center; margin-bottom: 0.375rem; }
  .ds-space__bar { height: 0.75rem; background: var(--color-ripe-mango-700); border-radius: 0.25rem; }
  .ds-span { padding: 0.75rem; border-radius: 0.5rem; background: var(--color-dead-pixel-100); font-size: var(--typo-size-80); text-align: center; }
  .ds-icons { display: grid; grid-template-columns: repeat(auto-fill, minmax(7rem, 1fr)); gap: 0.5rem; }
  .ds-icon { display: flex; flex-direction: column; align-items: center; gap: 0.375rem; padding: 0.75rem 0.25rem; border-radius: 0.5rem; background: var(--color-dead-pixel-100); }
  .ds-atoms { display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center; margin-bottom: 1rem; }
  .ds-avatar { display: inline-flex; width: 4rem; height: 4rem; overflow: hidden; border-radius: 50%; }
  .ds-type > :last-child { min-width: 0; overflow-wrap: anywhere; }
  .ds-demo { padding: 1rem; border: 1px dashed var(--color-dead-pixel-300); border-radius: var(--web-radius-tile); }
  .ds-space__bar { max-width: 100%; }
  @media (width < 600px) {
    /* Beschriftung über den Inhalt statt daneben, damit nichts überläuft */
    .ds-row, .ds-type { grid-template-columns: minmax(0, 1fr); gap: 0.25rem; }
    .ds-space { grid-template-columns: 7rem minmax(0, 1fr); }
    .ds-space > :last-child { grid-column: 1 / -1; }
  }
</style>

<main class="l-page" data-template="text">
  <?php snippet('layout/page-head', [
      'eyebrow' => 'Nur auf Entwicklungs- und Testsystemen',
      'title' => 'Design-System',
      'subtitle' => 'Leitlinien, Tokens, Layout, Bausteine, Organismen und Seitenvorlagen – direkt aus dem Code gelesen.',
  ]) ?>

  <div class="l-container ds-shell">
  <nav class="ds-nav" aria-label="Abschnitte">
    <ul class="l-scroller">
      <?php foreach ($sections as $id => $label) : ?>
        <li><a href="#<?= $id ?>"><?= esc($label) ?></a></li>
      <?php endforeach ?>
    </ul>
  </nav>

  <section class="grid ds-body">

    <!-- Leitlinien -->
    <div class="grid-item ds-section" data-span="1/1" id="leitlinien">
      <h2>Leitlinien</h2>
      <p class="ds-note l-prose">Diese Regeln gelten für jede Seite. Wo eine Regel maschinell prüfbar ist, steht der Test dabei: Stylelint (<code>npm run lint:css</code>), Kontrast-Test (PHPUnit) oder Playwright (<code>tests/e2e/design.spec.js</code>).</p>
      <ol class="ds-rules l-prose">
        <?php foreach ($rules as [$title, $text, $check]) : ?>
          <li>
            <strong><?= esc($title) ?></strong>
            <p><?= esc($text) ?></p>
            <?php if ($check !== '') : ?>
            <p class="ds-note">Geprüft: <?= esc($check) ?></p>
            <?php endif ?>
          </li>
        <?php endforeach ?>
      </ol>
    </div>

    <!-- Farben -->
    <div class="grid-item ds-section" data-span="1/1" id="farben">
      <h2>Farben</h2>
      <p class="ds-note">Palette aus <code>tokens/colors.css</code>, Rollen aus den App- und Web-Tokens. Im Code immer die Rollen verwenden (<code>--darkText</code>, <code>--surface</code>, <code>--web-primaryText</code> …), Palettenstufen nur, wo es keine Rolle gibt.</p>
      <h3>Palette</h3>
      <?php foreach ($colors['palette'] as $family => $steps) : ?>
        <div class="ds-row">
          <span class="ds-label"><?= esc($family) ?></span>
          <div class="ds-swatches">
            <?php foreach ($steps as $step => $value) : ?>
              <div class="ds-swatch" title="--color-<?= esc($family, 'attr') ?>-<?= esc($step, 'attr') ?>: <?= esc($value, 'attr') ?>">
                <span class="ds-swatch__color" style="background: var(--color-<?= esc($family, 'css') ?>-<?= esc($step, 'css') ?>)"></span>
                <code><?= esc($step) ?></code>
              </div>
            <?php endforeach ?>
          </div>
        </div>
      <?php endforeach ?>
      <h3 class="mt-5">Grundfarben</h3>
      <div class="ds-tokens">
        <?php foreach ($colors['semantic'] as $token => $value) : ?>
          <?php $isShadow = str_starts_with($token, '--shadow-'); ?>
          <div class="ds-token">
            <span class="ds-swatch__color" style="<?= $isShadow ? 'background: var(--color-white); box-shadow: var(' . esc($token, 'css') . ')' : 'background: var(' . esc($token, 'css') . ')' ?>"></span>
            <span><code><?= esc($token) ?></code><br><code><?= esc($value) ?></code></span>
          </div>
        <?php endforeach ?>
      </div>
      <?php foreach (DesignSystem::namedTokens() as $file => $tokens) : ?>
        <h3 class="mt-5"><?= $file === 'tokens/app.css' ? 'App-Tokens' : 'Web-Tokens' ?> <code><?= esc($file) ?></code></h3>
        <div class="ds-tokens">
          <?php foreach ($tokens as $token => $info) : ?>
            <div class="ds-token">
              <?php if ($info['kind'] === 'color') : ?>
                <span class="ds-swatch__color" style="background: var(<?= esc($token, 'css') ?>)"></span>
              <?php elseif ($info['kind'] === 'shadow') : ?>
                <span class="ds-swatch__color" style="background: var(--surface); box-shadow: var(<?= esc($token, 'css') ?>)"></span>
              <?php elseif ($info['kind'] === 'radius') : ?>
                <span class="ds-swatch__color" style="background: var(--gray40); border-radius: var(<?= esc($token, 'css') ?>)"></span>
              <?php endif ?>
              <span><code><?= esc($token) ?></code><br><code><?= esc($info['value']) ?></code></span>
            </div>
          <?php endforeach ?>
        </div>
      <?php endforeach ?>
    </div>

    <!-- Farbwelten -->
    <div class="grid-item ds-section" data-span="1/1" id="farbwelten">
      <h2>Farbwelten</h2>
      <p class="ds-note">Feld „Farbwelt“ der Blöcke (<code>fields/blockTheme.yml</code>): setzt nur Flächen-Tokens, die Bausteine darin übernehmen sie.</p>
      <div class="ds-themes">
        <?php foreach (['default' => 'Normal (weiß)', 'soft' => 'Hell (grau)', 'brand' => 'Akzent (gold)', 'dark' => 'Dunkel', 'project' => 'Projektfarbe'] as $theme => $label) : ?>
          <div class="ds-theme"<?= $theme !== 'default' ? ' data-theme="' . $theme . '"' : '' ?>>
            <strong><?= esc($label) ?></strong>
            <span>Text auf der Fläche, <code>data-theme="<?= $theme ?>"</code></span>
            <?php snippet('utilities/button', ['label' => 'Mitmachen', 'variant' => 'tertiary', 'icon' => 'arrow-right']) ?>
          </div>
        <?php endforeach ?>
      </div>
    </div>

    <!-- Typografie -->
    <div class="grid-item ds-section" data-span="1/1" id="typografie">
      <h2>Typografie</h2>
      <p class="ds-note l-prose">Schriftstile der Goslar App (<code>.type-*</code>) und Web-Ergänzungen (<code>.type-web-*</code>) aus <code>tokens/type.css</code>. Templates nutzen nur diese Klassen; die alten <code>.font-*</code>-Klassen und <code>--typo-size-*</code> laufen aus.</p>
      <?php foreach (DesignSystem::typeStyles() as $style) : ?>
        <div class="ds-type">
          <code class="ds-label">.<?= esc($style) ?></code>
          <span class="<?= esc($style, 'attr') ?>">Gemeinsam Goslar gestalten</span>
        </div>
      <?php endforeach ?>
    </div>

    <!-- Abstände & Raster -->
    <div class="grid-item ds-section" data-span="1/1" id="abstaende">
      <h2>Abstände & Raster</h2>
      <p class="ds-note">Abstandsklassen aus <code>layout/spacing.css</code> (<code>mb-*</code>, ebenso <code>mt-*</code>) und Spaltenbreiten des Rasters (<code>.grid-item[data-span]</code>).</p>
      <?php foreach (DesignSystem::spacing() as $class => $value) : ?>
        <div class="ds-space">
          <code class="ds-label">.<?= esc($class) ?></code>
          <code class="ds-label"><?= esc($value) ?></code>
          <?php // drawn 8× larger so small steps stay visible; values are plain lengths from spacing.css?>
          <span class="ds-space__bar" style="width: <?= preg_match('/^[0-9.]+(rem|px)?$/', $value) && $value !== '0' ? 'calc(' . $value . ' * 8)' : '2px' ?>"></span>
        </div>
      <?php endforeach ?>
    </div>
    <?php foreach (['1/1', '1/2', '1/2', '1/3', '2/3', '1/4', '3/4', '1/3', '1/3', '1/3'] as $span) : ?>
      <div class="grid-item" data-span="<?= $span ?>"><div class="ds-span">data-span="<?= $span ?>"</div></div>
    <?php endforeach ?>

    <!-- Layout-Primitive -->
    <div class="grid-item ds-section" data-span="1/1" id="layout">
      <div class="l-stack">
        <h2>Layout</h2>
        <p class="ds-note l-prose">Layout-Primitive aus <code>layout/primitives.css</code>. Sie regeln nur Anordnung, ohne Farbe und ohne Außenabstand der Kinder. Umbrüche nur bei 600, 960 und 1280 px; Abstände über die Tokens <code>--web-stack</code>, <code>--web-gutter</code>, <code>--web-section</code>.</p>

        <h3><code>l-stack</code></h3>
        <p class="ds-note">Untereinander mit festem Abstand (<code>--stack</code>, Standard 16 px; <code>l-stack--tight</code> 8 px, <code>l-stack--loose</code> 32 px).</p>
        <div class="l-stack ds-demo"><span class="ds-span">eins</span><span class="ds-span">zwei</span><span class="ds-span">drei</span></div>

        <h3><code>l-cluster</code></h3>
        <p class="ds-note">Nebeneinander, bricht um. Für Chips, Buttons, Meta-Zeilen.</p>
        <div class="l-cluster ds-demo">
            <?php foreach (['Alle', 'Digitale Stadt', 'Klima & Nachhaltigkeit', 'Ehrenamt', 'Kultur'] as $label) : ?>
                <?php snippet('utilities/chip', ['label' => $label]) ?>
            <?php endforeach ?>
        </div>

        <h3><code>l-grid</code></h3>
        <p class="ds-note">Automatisches Raster; Spalten entstehen aus der Mindestbreite <code>--grid-min</code> (Standard 18rem), ohne Umbruchpunkte.</p>
        <div class="l-grid ds-demo" style="--grid-min: 12rem">
            <?php for ($i = 1; $i <= 6; $i++) : ?>
            <span class="ds-span">Kachel <?= $i ?></span>
            <?php endfor ?>
        </div>

        <h3><code>l-split</code></h3>
        <p class="ds-note">Inhalt und Seitenleiste; unter 960 px untereinander, Seitenleiste danach.</p>
        <div class="l-split ds-demo"><span class="ds-span">Inhalt</span><span class="ds-span">Seitenleiste</span></div>

        <h3><code>l-scroller</code></h3>
        <p class="ds-note">Waagrechte Leiste zum Wischen, rastet am Anfang jedes Elements ein. Für Filter und Tagesleisten auf dem Handy.</p>
        <div class="l-scroller ds-demo">
            <?php for ($i = 20; $i <= 31; $i++) : ?>
            <span class="ds-span" style="min-width: 4rem"><?= $i ?>. Dez</span>
            <?php endfor ?>
        </div>

        <h3><code>l-container</code>, <code>l-prose</code>, <code>l-section</code></h3>
        <p class="ds-note l-prose">Seitenbreite mit fließendem Rand (<code>--web-content-max</code> + <code>--web-gutter</code>), Lesebreite für Fließtext (<code>--web-measure</code>, etwa 70 Zeichen) und Abschnitt mit fließendem Abstand oben und unten (<code>--web-section</code>, 48–96 px).</p>
      </div>
    </div>

    <!-- Icons -->
    <div class="grid-item ds-section" data-span="1/1" id="icons">
      <h2>Icons</h2>
      <p class="ds-note">Material Icons (gefüllt, 24px wie in der Goslar App) aus <code>snippets/utilities/icon.php</code>; Social-Logos bleiben Linien. Aufruf: <code>snippet('utilities/icon', ['name' => '…'])</code>.</p>
      <div class="ds-icons">
        <?php foreach (DesignSystem::icons() as $icon) : ?>
          <div class="ds-icon">
            <?php snippet('utilities/icon', ['name' => $icon, 'size' => 24]) ?>
            <code class="ds-label"><?= esc($icon) ?></code>
          </div>
        <?php endforeach ?>
      </div>
    </div>

    <!-- Bausteine -->
    <div class="grid-item ds-section" data-span="1/1" id="bausteine">
      <h2>Bausteine</h2>
      <p class="ds-note">Die Atome aus <code>snippets/utilities</code>. Markup nie von Hand schreiben, immer den Baustein verwenden.</p>

      <h3>Buttons <code class="ds-label">utilities/button</code></h3>
      <?php foreach (['primary', 'secondary', 'tertiary'] as $variant) : ?>
        <div class="ds-atoms">
          <?php foreach (['small', 'regular', 'large'] as $size) : ?>
            <?php snippet('utilities/button', ['label' => ucfirst($variant) . ' ' . $size, 'variant' => $variant, 'size' => $size]) ?>
          <?php endforeach ?>
          <?php snippet('utilities/button', ['label' => 'Mit Icon', 'variant' => $variant, 'icon' => 'calendar']) ?>
        </div>
      <?php endforeach ?>
      <div class="ds-atoms">
        <?php snippet('utilities/button', ['label' => 'Löschen', 'role' => 'destructive', 'icon' => 'x-circle']) ?>
        <?php snippet('utilities/button', ['label' => 'Löschen', 'role' => 'destructive', 'variant' => 'secondary']) ?>
        <?php snippet('utilities/button', ['label' => 'Gesperrt', 'attrs' => ['disabled' => true]]) ?>
      </div>
      <div class="ds-atoms" data-theme="brand" style="padding: var(--space-16); border-radius: var(--radius-24); background: var(--surface-bg)">
        <?php snippet('utilities/button', ['label' => 'Auf Gelb']) ?>
        <?php snippet('utilities/button', ['label' => 'Zweite Aktion', 'variant' => 'secondary']) ?>
      </div>
      <?= $code("<?php snippet('utilities/button', [\n    'label' => 'Mitmachen',\n    'href' => \$page->url(),\n    'variant' => 'primary', // secondary, tertiary\n    'size' => 'regular',    // small, large\n    'icon' => 'arrow-right',\n]) ?>") ?>

      <h3 class="mt-5">Filter <code class="ds-label">.c-chip-filter</code></h3>
      <div class="ds-atoms">
        <a class="c-chip-filter gs-c-btn" data-active="true" aria-current="true" href="#bausteine">Alle Themen</a>
        <a class="c-chip-filter gs-c-btn" data-active="false" href="#bausteine">Digitale Stadt</a>
        <a class="c-chip-filter gs-c-btn" data-active="false" href="#bausteine">Klima &amp; Nachhaltigkeit</a>
      </div>

      <h3 class="mt-5">Suche <code class="ds-label">blocks/searchbar</code></h3>
      <div class="ds-atoms" style="max-width: 40rem">
        <?php snippet('blocks/searchbar') ?>
      </div>

      <h3 class="mt-5">Badges <code class="ds-label">utilities/badge</code></h3>
      <div class="ds-atoms">
        <?php foreach (DesignSystem::themes('badge') as $theme) : ?>
          <?php snippet('utilities/badge', ['label' => $theme, 'theme' => $theme]) ?>
        <?php endforeach ?>
        <?php snippet('utilities/badge', ['label' => 'In Planung', 'theme' => 'project-planning', 'to' => 'Aktiv', 'themeTo' => 'project-active']) ?>
        <?php snippet('utilities/badge', ['label' => 'Mit Icon', 'theme' => 'primary', 'icon' => 'lightbulb', 'size' => 'large']) ?>
      </div>
      <?= $code("<?php snippet('utilities/badge', ['label' => 'Aktiv', 'theme' => 'aktiv']) ?>\n<?php snippet('utilities/badge', ['label' => 'Achtung', 'theme' => 'warnung']) ?>") ?>

      <h3 class="mt-5">Chips <code class="ds-label">utilities/chip</code></h3>
      <div class="ds-atoms">
        <?php snippet('utilities/chip', ['label' => 'default']) ?>
        <?php foreach (DesignSystem::themes('chip') as $theme) : ?>
          <?php snippet('utilities/chip', ['label' => $theme, 'theme' => $theme]) ?>
        <?php endforeach ?>
        <?php snippet('utilities/chip', ['label' => 'klein', 'size' => 'small']) ?>
        <?php snippet('utilities/chip', ['label' => 'als Link', 'href' => '#bausteine']) ?>
      </div>
      <?= $code("<?php snippet('utilities/chip', ['label' => 'Ehrenamt', 'theme' => 'tag', 'href' => \$url]) ?>") ?>

      <h3 class="mt-5">Meta-Zeile <code class="ds-label">utilities/meta-line</code></h3>
      <?php snippet('utilities/meta-line', slots: true) ?>
        <?php slot('start') ?><?php snippet('utilities/badge', ['label' => 'Aktiv', 'theme' => 'project-active']) ?><?php endslot() ?>
        <?php slot('end') ?><span>12. Dezember 2026</span><?php endslot() ?>
      <?php endsnippet() ?>

      <h3 class="mt-5">Fakten <code class="ds-label">utilities/fact, utilities/facts</code></h3>
      <?php snippet('utilities/facts', ['columns' => 2, 'surface' => 'card'], slots: true) ?>
        <?php snippet('utilities/fact', ['icon' => 'calendar', 'label' => 'Wann', 'value' => 'Jeden Donnerstag, 18 Uhr']) ?>
        <?php snippet('utilities/fact', ['icon' => 'map-pin', 'label' => 'Wo', 'value' => 'MachMit!Haus, Markt 7']) ?>
      <?php endsnippet() ?>
      <?= $code("<?php snippet('utilities/fact', ['icon' => 'map-pin', 'label' => 'Wo', 'value' => 'Markt 7']) ?>") ?>

      <h3 class="mt-5">Abschnittskopf <code class="ds-label">utilities/section-header</code></h3>
      <div class="ds-demo">
        <?php snippet('utilities/section-header', ['title' => 'Laufende Projekte', 'size' => 'big', 'action' => ['label' => 'Alle Projekte', 'href' => '#bausteine']]) ?>
      </div>
      <?= $code("<?php snippet('utilities/section-header', [\n    'title' => 'Laufende Projekte',\n    'size' => 'big', // regular, display\n    'action' => ['label' => 'Alle Projekte', 'href' => \$url],\n]) ?>") ?>

      <h3 class="mt-5">Textlink <code class="ds-label">.c-text-link</code></h3>
      <p class="type-text">Im Fließtext sind Links fett und gold: <a class="c-text-link" href="#bausteine">Zum Projekt</a>. Unterstrichen erst beim Darüberfahren.</p>

      <h3 class="mt-5">Avatar und Bild-Platzhalter <code class="ds-label">utilities/avatar, utilities/imagePlaceholder</code></h3>
      <div class="ds-atoms">
        <span class="ds-avatar"><?php snippet('utilities/avatar', ['name' => 'Beispiel Person', 'size' => 64]) ?></span>
        <div style="width: 16rem"><?php snippet('utilities/imagePlaceholder') ?></div>
      </div>
    </div>

    <!-- Formulare -->
    <div class="grid-item ds-section" data-span="1/1" id="formulare">
      <h2>Formulare</h2>
      <p class="ds-note l-prose">DreamForm erzeugt das Markup; <code>components/forms.css</code> setzt Abstände, Felder und Zustände. Spalten bekommen 16 px Abstand und stehen unter 600 px untereinander. Formulare stehen ohne eigene Karte in Lesebreite.</p>
      <form class="dreamform l-prose" onsubmit="return false">
        <div style="display: grid; grid-template-columns: repeat(12, 1fr)">
          <div style="grid-column-start: span 6">
            <div class="dreamform-field">
              <label class="dreamform-label" for="ds-first">Vorname <em>*</em></label>
              <input class="dreamform-input" id="ds-first" type="text" placeholder="Alex">
            </div>
          </div>
          <div style="grid-column-start: span 6">
            <div class="dreamform-field" data-has-error>
              <label class="dreamform-label" for="ds-last">Nachname <em>*</em></label>
              <input class="dreamform-input" id="ds-last" type="text" aria-invalid="true">
              <span class="dreamform-error">Bitte gib deinen Nachnamen an.</span>
            </div>
          </div>
        </div>
        <div class="dreamform-field">
          <label class="dreamform-label" for="ds-topic">Thema</label>
          <select class="dreamform-select" id="ds-topic"><option>Digitale Stadt</option><option>Ehrenamt</option></select>
        </div>
        <div class="dreamform-field">
          <label class="dreamform-label" for="ds-text">Nachricht</label>
          <textarea class="dreamform-textarea" id="ds-text" placeholder="Worum geht es?"></textarea>
        </div>
        <div class="dreamform-field">
          <div class="dreamform-checkbox"><input type="checkbox" id="ds-ok"><label for="ds-ok">Ich bin einverstanden, dass meine Angaben für die Antwort gespeichert werden. Der Text darf ruhig über mehrere Zeilen laufen.</label></div>
        </div>
        <?php snippet('utilities/button', ['label' => 'Senden', 'type' => 'submit']) ?>
      </form>
    </div>

    <!-- Organismen -->
    <div class="grid-item ds-section" data-span="1/1" id="organismen">
      <div class="l-stack">
        <h2>Organismen</h2>
        <p class="ds-note l-prose">Größere Teile aus Bausteinen. Sie setzen keinen Außenabstand; den gibt die Seitenvorlage.</p>

        <h3>Kopfzeile <code class="ds-label">layout/header</code></h3>
        <p class="type-text l-prose">Fester Platz von <code>--web-header-height</code>, sticky, ohne Schatten. Unter 960 px: Zurück, Logo, Menü-Knopf. Das Menü öffnet als Vollbild-Blatt mit Schließen-Knopf, der aktive Punkt hat einen goldenen Balken; Esc schließt, die Seite dahinter scrollt nicht (<code>assets/js/menu.js</code>).</p>

        <h3>Seitenkopf <code class="ds-label">layout/page-head</code></h3>
        <p class="type-text l-prose">Mit Titelfoto, wenn die Seite eines hat, sonst nur der Titel auf der Fläche. Nimmt dieselben Angaben wie <code>utilities/page-title</code>.</p>
        <div class="ds-demo"><?php snippet('utilities/page-title', ['eyebrow' => 'Projekt', 'title' => 'GeoTour Goslar', 'subtitle' => 'Mit Kaiser, Erz und Adler durch die Stadt']) ?></div>
        <?= $code("<?php snippet('layout/page-head', [\n    'title' => \$page->headline()->or(\$page->title()),\n    'subtitle' => \$page->subheadline()->or(null),\n    // 'media' => false  // nie ein Foto\n]) ?>") ?>

        <h3>Fußzeile <code class="ds-label">layout/footer</code></h3>
        <p class="type-text l-prose">Drei Spalten im <code>l-grid</code>: Navigation, Kontakt (aus der Kontaktseite), Newsletter (die drei neuesten Ausgaben). Darunter ©, rechtliche Seiten (Site-Feld „Generelle Seiten“) und der Kirby-Hinweis.</p>

        <h3>Karten</h3>
        <p class="type-text l-prose">Flach mit Rand (<code>--web-card-border</code>), Radius 24 px, beim Darüberfahren dunklerer Rand statt Schatten. Medienkarte, Textkarte (Termin, Tagebuch) und Personenkarte; Beispiele unter <a class="c-text-link" href="#bloecke">Blöcke</a>.</p>
      </div>
    </div>

    <!-- Seitenvorlagen -->
    <div class="grid-item ds-section" data-span="1/1" id="vorlagen">
      <h2>Seitenvorlagen</h2>
      <p class="ds-note l-prose"><code>main.l-page</code> ordnet die Abschnitte mit festem Abstand; <code>data-template</code> nennt die Vorlage. Vorlagen schreiben kein eigenes CSS.</p>
      <table class="ds-table">
        <thead><tr><th>Vorlage</th><th>Aufbau</th><th>Templates</th></tr></thead>
        <tbody>
          <tr><td><code>overview</code></td><td>Seitenkopf, Filter, Kartenraster</td><td>home, projects, theme, themes, events, notes, newsletters, team, sitemap</td></tr>
          <tr><td><code>detail</code></td><td>Seitenkopf; Projekt: Bänder (<code>c-band</code>) über die volle Breite, darunter Projektentwicklung; Termin: <code>l-split</code> Inhalt | Seitenleiste</td><td>project, event</td></tr>
          <tr><td><code>article</code></td><td>Seitenkopf, Text, Autor, Teilen</td><td>note, newsletter</td></tr>
          <tr><td><code>profile</code></td><td>Profilkopf mit Avatar, Kontaktblock, Text, verknüpfte Inhalte</td><td>member, about</td></tr>
          <tr><td><code>text</code></td><td>Seitenkopf ohne Foto, Text</td><td>default, contact, error, special, newsletter-unsubscribe, designsystem</td></tr>
        </tbody>
      </table>
      <?= $code("<main class=\"l-page\" data-template=\"overview\">\n  <?php snippet('layout/page-head', ['title' => \$page->title()]) ?>\n  <section class=\"l-container\">…</section>\n</main>") ?>
    </div>

    <!-- Abgleich mit dem Artifact -->
    <div class="grid-item ds-section" data-span="1/1" id="abgleich">
      <h2>Abgleich</h2>
      <?php $counts = array_count_values(array_column($audit, 1)); ?>
      <p class="ds-note l-prose">Jede Komponente aus dem Design System (Artifact „MachMit!Haus Web“) mit ihrem Stand auf der Website: <?= $counts['ok'] ?? 0 ?> wie beschrieben, <?= $counts['teil'] ?? 0 ?> mit Abweichung, <?= $counts['fehlt'] ?? 0 ?> noch im alten Stand.</p>
      <table class="ds-table">
        <thead><tr><th>Komponente</th><th>Stand</th><th>Anmerkung</th></tr></thead>
        <tbody>
          <?php foreach ($audit as [$name, $state, $note]) : ?>
          <tr><td><strong><?= esc($name) ?></strong></td><td><?php snippet('utilities/badge', [
              'label' => ['ok' => 'umgesetzt', 'teil' => 'Abweichung', 'fehlt' => 'offen'][$state],
              'theme' => ['ok' => 'success', 'teil' => 'warning', 'fehlt' => 'error'][$state],
          ]) ?></td><td><?= esc($note) ?></td></tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>

    <!-- Blöcke -->
    <div class="grid-item ds-section" data-span="1/1" id="bloecke">
      <h2>Blöcke</h2>
      <p class="ds-note">Jeder Blocktyp in jeder Variante, mit Beispieldaten (<code>Mmh\Site\Catalog</code>). Bilder, Dateien und Seiten stammen aus dem vorhandenen Content.<?= Catalog::NOT_SHOWN !== [] ? ' Ohne Beispiel: ' . esc(implode(', ', array_keys(Catalog::NOT_SHOWN))) . '.' : '' ?></p>
    </div>
    <?php foreach ($groups as $type => $entries) : ?>
      <div class="grid-item" data-span="1/1" id="<?= esc($type, 'attr') ?>">
        <h3><?= esc($type) ?></h3>
      </div>
      <?php foreach ($entries as $entry) : ?>
        <div class="grid-item" data-span="1/1">
          <p class="ds-note"><?= esc($entry['label']) ?></p>
          <?php if (isset($entry['missing'])) : ?>
            <?php snippet('utilities/badge', ['label' => $entry['missing'], 'theme' => 'warning', 'icon' => 'info']) ?>
          <?php else : ?>
            <?php snippet('utilities/blocks', ['blocks' => Catalog::blocks($type, $entry['content'], $page)]) ?>
          <?php endif ?>
        </div>
      <?php endforeach ?>
    <?php endforeach ?>
  </section>
  </div>
</main>
<script>
  // Mitlaufende Navigation: markiert den Abschnitt, der gerade oben steht
  (() => {
    const links = [...document.querySelectorAll('.ds-nav a')];
    const byId = new Map(links.map((link) => [link.hash.slice(1), link]));
    const observer = new IntersectionObserver((entries) => {
      entries.filter((entry) => entry.isIntersecting).forEach((entry) => {
        links.forEach((link) => link.removeAttribute('aria-current'));
        const link = byId.get(entry.target.id);
        if (link) {
          link.setAttribute('aria-current', 'true');
          link.scrollIntoView({ block: 'nearest', inline: 'nearest' });
        }
      });
    }, { rootMargin: '-20% 0px -70% 0px' });
    byId.forEach((link, id) => {
      const section = document.getElementById(id);
      if (section) observer.observe(section);
    });
  })();
</script>
<?php snippet('layout/footer'); ?>
<?php snippet('layout/foot'); ?>
