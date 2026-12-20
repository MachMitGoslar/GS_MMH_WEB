<?php

/**
 * Status-Pille (Design System „MachMit!Haus Web“, App-Vorbild SueStatus):
 * zarte Fläche mit dunklem Text derselben Farbe. Die Farbe kommt aus dem
 * Zustand, nie vom Aufrufer.
 *
 * Zustände: planung, aktiv, review, fertig, ruht, warnung, fehler, neu,
 * kostenlos, dazu tag (Schlagwort, z. B. Team-Art; kein Status).
 * Die bisherigen Themennamen werden hier abgebildet, Aufrufer und Inhalte
 * bleiben unverändert (Tabelle $map). Warnung, Fehler und Erfolg tragen immer ein Icon,
 * damit der Zustand nicht nur an der Farbe hängt.
 *
 * @var string $label Text (HTML allowed)
 * @var string|null $theme Zustand oder bisheriger Themenname (default: ruht)
 * @var string|null $icon Icon key, see utilities/icon.php
 * @var string|null $to Zweiter Zustand: zeigt „label → to“ als zwei Pillen
 * @var string|null $themeTo Zustand der zweiten Pille
 * @var string|null $size regular (default) or large
 * @var string|null $class Extra classes
 * @var string|null $tag Element (default: span)
 */

$map = [
    'default' => 'ruht',
    'primary' => 'kostenlos',
    'secondary' => 'ruht',
    'success' => 'fertig',
    'warning' => 'warnung',
    'error' => 'fehler',
    'highlight' => 'kostenlos',
    'project-planning' => 'planung',
    'project-preparing' => 'planung',
    'project-active' => 'aktiv',
    'project-review' => 'review',
    'project-done' => 'fertig',
    'project-false' => 'ruht',
    'recap' => 'kostenlos',
    'current' => 'review',
    'upcoming' => 'fertig',
    'news' => 'planung',
    'team-staff' => 'tag',
    'team-volunteer' => 'tag',
    'team-partner' => 'tag',
    'team-issuer' => 'tag',
];
$stateIcons = ['fertig' => 'check-circle', 'warnung' => 'alert', 'fehler' => 'alert-triangle'];

$label ??= '';
$theme ??= 'default';
$icon ??= null;
$to ??= null;
$themeTo ??= $theme;
$size ??= 'regular';
$class ??= null;
$tag ??= 'span';

$state = $map[$theme] ?? $theme;
$stateTo = $map[$themeTo] ?? $themeTo;
$isChange = $to !== null && $to !== '';

$pill = function (string $text, string $state, ?string $icon, string $extraClass = '') use ($size, $stateIcons) {
    $icon ??= $stateIcons[$state] ?? null;
    ?><span class="<?= esc(trim('c-badge ' . $extraClass)) ?>" data-theme="<?= esc($state) ?>" data-size="<?= esc($size) ?>"><?php
    if ($icon) {
        snippet('utilities/icon', ['name' => $icon, 'size' => 14]);
    }
    ?><span><?= $text ?></span></span><?php
};
?>
<?php if ($isChange) : ?>
<<?= $tag ?> class="<?= esc(trim('c-badge-change ' . ($class ?? ''))) ?>">
  <?php $pill($label, $state, $icon) ?>
  <?php snippet('utilities/icon', ['name' => 'arrow-right', 'size' => 14]) ?>
  <?php $pill($to, $stateTo, null) ?>
</<?= $tag ?>>
<?php elseif ($tag === 'span') : ?>
<?php $pill($label, $state, $icon, $class ?? '') ?>
<?php else : ?>
<<?= $tag ?> class="<?= esc(trim('c-badge ' . ($class ?? ''))) ?>" data-theme="<?= esc($state) ?>" data-size="<?= esc($size) ?>">
  <?php if ($icon ??= $stateIcons[$state] ?? null) :
      snippet('utilities/icon', ['name' => $icon, 'size' => 14]);
  endif ?>
  <span><?= $label ?></span>
</<?= $tag ?>>
<?php endif ?>
