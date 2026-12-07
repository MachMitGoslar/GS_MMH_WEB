<?php

/**
 * Button: the one way to render a button or a button-styled link.
 * Link when href is set, otherwise a <button>. Look comes from buttons.css
 * (data-type, data-size, data-style, data-role); never write the markup of a
 * button by hand.
 *
 * @var string $label Text (HTML allowed)
 * @var string|null $href Renders a link
 * @var string|null $variant primary (default, gelb), secondary („invert“, Goldkontur) or tertiary (Textaktion)
 * @var string|null $size small (40px), regular (default, 48px) or large (56px)
 * @var string|null $shape veraltet: es gibt nur noch die Pille, der Wert wird ignoriert
 * @var string|null $role destructive (error); success wird ignoriert, Erfolg zeigt die Status-Pille
 * @var string|null $icon Icon key placed before the label, see utilities/icon.php
 * @var string|null $iconEnd Icon key placed after the label (z. B. arrow-right bei Textaktionen)
 * @var string|null $type Button type when there is no href (default: button)
 * @var string|null $class Extra classes
 * @var array $attrs Further attributes, e.g. ['target' => '_blank', 'rel' => 'noopener']; true = bare attribute, false/null = left out
 */

$label ??= '';
$href ??= null;
$variant ??= 'primary';
$size ??= 'regular';
$shape ??= 'pill';
$role ??= null;
$icon ??= null;
$iconEnd ??= null;
$type ??= 'button';
$class ??= null;
$attrs ??= [];

$attrHtml = '';
foreach ($attrs as $name => $value) {
    if ($value === false || $value === null) {
        continue;
    }
    $attrHtml .= $value === true
        ? ' ' . esc($name, 'attr')
        : ' ' . esc($name, 'attr') . '="' . esc($value) . '"';
}

$tag = $href !== null ? 'a' : 'button';
$common = ' class="' . esc(trim('gs-c-btn ' . ($class ?? ''))) . '" data-type="' . esc($variant) . '" data-size="' . esc($size) . '" data-style="' . esc($shape) . '"'
    . ($role ? ' data-role="' . esc($role) . '"' : '');
$target = $href !== null ? ' href="' . esc($href) . '"' : ' type="' . esc($type) . '"';
?>
<<?= $tag ?><?= $target ?><?= $common ?><?= $attrHtml ?>><?php if ($icon) :
    snippet('utilities/icon', ['name' => $icon, 'size' => 16]);
endif ?><?= $label ?><?php if ($iconEnd) :
    snippet('utilities/icon', ['name' => $iconEnd, 'size' => 16]);
endif ?></<?= $tag ?>>
