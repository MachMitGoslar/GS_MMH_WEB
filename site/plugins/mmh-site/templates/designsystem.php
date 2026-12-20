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
    'farben' => 'Farben',
    'farbwelten' => 'Farbwelten',
    'typografie' => 'Typografie',
    'abstaende' => 'Abstände & Raster',
    'layout' => 'Layout',
    'icons' => 'Icons',
    'bausteine' => 'Bausteine',
    'bloecke' => 'Blöcke',
];
?>
<?php snippet('layout/head'); ?>
<?php snippet('layout/header'); ?>

<style>
  /* Only for this page (debug systems), not part of the site's stylesheet */
  .ds-nav { display: flex; flex-wrap: wrap; gap: 0.5rem; }
  .ds-section { scroll-margin-top: 7rem; padding-top: 2rem; border-top: 1px solid var(--color-dead-pixel-200); }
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

<main class="main">
  <section class="grid content mb-7">
    <div class="grid-item" data-span="1/1">
      <?php snippet('utilities/page-title', [
          'eyebrow' => 'Nur auf Entwicklungs- und Testsystemen',
          'title' => 'Design-System',
          'subtitle' => 'Farben, Schrift, Abstände, Icons, Bausteine und jeder Block mit Beispieldaten – direkt aus dem Code gelesen.',
      ]) ?>
      <nav class="ds-nav" aria-label="Abschnitte">
        <?php foreach ($sections as $id => $label) : ?>
          <?php snippet('utilities/chip', ['label' => $label, 'href' => '#' . $id]) ?>
        <?php endforeach ?>
      </nav>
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
      <p class="ds-note">Textstile (<code>.font-*</code>) und Schriftgrößen (<code>--typo-size-*</code>) aus <code>tokens/fonts.css</code>.</p>
      <?php foreach (DesignSystem::typeStyles() as $style) : ?>
        <div class="ds-type">
          <code class="ds-label">.<?= esc($style) ?></code>
          <span class="<?= esc($style, 'attr') ?>">Gemeinsam Goslar gestalten</span>
        </div>
      <?php endforeach ?>
      <h3 class="mt-5">Schriftgrößen</h3>
      <?php foreach (DesignSystem::typeSizes() as $token => $value) : ?>
        <div class="ds-type">
          <code class="ds-label"><?= esc($token) ?><br><?= esc($value) ?></code>
          <span style="font-size: var(<?= esc($token, 'css') ?>); line-height: 1.2">MachMit!Haus</span>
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
        <div class="l-cluster ds-demo"><?php foreach (['Alle', 'Digitale Stadt', 'Klima & Nachhaltigkeit', 'Ehrenamt', 'Kultur'] as $label) : ?><?php snippet('utilities/chip', ['label' => $label]) ?><?php endforeach ?></div>

        <h3><code>l-grid</code></h3>
        <p class="ds-note">Automatisches Raster; Spalten entstehen aus der Mindestbreite <code>--grid-min</code> (Standard 18rem), ohne Umbruchpunkte.</p>
        <div class="l-grid ds-demo" style="--grid-min: 12rem"><?php for ($i = 1; $i <= 6; $i++) : ?><span class="ds-span">Kachel <?= $i ?></span><?php endfor ?></div>

        <h3><code>l-split</code></h3>
        <p class="ds-note">Inhalt und Seitenleiste; unter 960 px untereinander, Seitenleiste danach.</p>
        <div class="l-split ds-demo"><span class="ds-span">Inhalt</span><span class="ds-span">Seitenleiste</span></div>

        <h3><code>l-scroller</code></h3>
        <p class="ds-note">Waagrechte Leiste zum Wischen, rastet am Anfang jedes Elements ein. Für Filter und Tagesleisten auf dem Handy.</p>
        <div class="l-scroller ds-demo"><?php for ($i = 20; $i <= 31; $i++) : ?><span class="ds-span" style="min-width: 4rem"><?= $i ?>. Dez</span><?php endfor ?></div>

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

      <h3 class="mt-5">Chips <code class="ds-label">utilities/chip</code></h3>
      <div class="ds-atoms">
        <?php snippet('utilities/chip', ['label' => 'default']) ?>
        <?php foreach (DesignSystem::themes('chip') as $theme) : ?>
          <?php snippet('utilities/chip', ['label' => $theme, 'theme' => $theme]) ?>
        <?php endforeach ?>
        <?php snippet('utilities/chip', ['label' => 'klein', 'size' => 'small']) ?>
        <?php snippet('utilities/chip', ['label' => 'als Link', 'href' => '#bausteine']) ?>
      </div>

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

      <h3 class="mt-5">Avatar und Bild-Platzhalter <code class="ds-label">utilities/avatar, utilities/imagePlaceholder</code></h3>
      <div class="ds-atoms">
        <span class="ds-avatar"><?php snippet('utilities/avatar', ['name' => 'Beispiel Person', 'size' => 64]) ?></span>
        <div style="width: 16rem"><?php snippet('utilities/imagePlaceholder') ?></div>
      </div>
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
</main>
<?php snippet('layout/footer'); ?>
<?php snippet('layout/foot'); ?>
