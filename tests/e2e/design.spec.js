const { test, expect } = require('@playwright/test');
const pages = require('./pages');
const { skipIfMissing } = require('./helpers');

/**
 * Leitlinien des Design Systems, maschinell geprüft auf jeder Seite aus
 * pages.js (Desktop und Handy, siehe playwright.config.js):
 *
 * - kein waagrechter Überlauf
 * - Schatten nur für schwebende Ebenen (fixed, Dialog, Menü)
 * - keine Karte in einer Karte (Fläche mit Rand und Radius in einer solchen)
 * - Tippflächen: Buttons, Chips und Navigation mindestens 24 px hoch
 *
 * Fremde Bausteine (Karte von Mapbox) und Demo-Flächen der Design-System-
 * Seite sind ausgenommen. Ein Verstoß nennt Element und Wert.
 */

const IGNORE = [
  '.mapboxgl-map',
  '.mapboxgl-map *',
  '.ds-swatch__color',
  '.ds-demo',
  '.ds-demo *',
  '#bloecke ~ *',
  '#bloecke ~ * *',
];

function audit(ignore) {
  const visible = el => {
    const rect = el.getBoundingClientRect();
    const style = getComputedStyle(el);
    return (
      rect.width > 0 &&
      rect.height > 0 &&
      style.visibility !== 'hidden' &&
      style.display !== 'none'
    );
  };
  const ignored = el => ignore.some(selector => el.matches(selector));
  const label = el =>
    el.tagName.toLowerCase() +
    (el.classList.length ? '.' + [...el.classList].slice(0, 2).join('.') : '');
  const floating = el => {
    for (
      let node = el;
      node && node !== document.body;
      node = node.parentElement
    ) {
      const style = getComputedStyle(node);
      if (
        style.position === 'fixed' ||
        node.matches('dialog, [role="dialog"], .gs-c-modal, .is-floating')
      ) {
        return true;
      }
    }
    return false;
  };
  // Eine Fläche zählt auch ohne Rand als Karte, wenn ihr Grund sich vom
  // Grund darüber unterscheidet (z. B. eine dunkle, abgerundete Zeile).
  const opaque = color => {
    const m = color.match(/rgba?\(([^)]+)\)/);
    if (!m) return false;
    const parts = m[1].split(/[\s,/]+/).filter(Boolean);
    return parts.length < 4 || parseFloat(parts[3]) > 0;
  };
  const backdrop = el => {
    for (let p = el.parentElement; p; p = p.parentElement) {
      const bg = getComputedStyle(p).backgroundColor;
      if (opaque(bg)) return bg;
    }
    return 'rgb(255, 255, 255)';
  };
  const filled = (el, style) =>
    opaque(style.backgroundColor) && style.backgroundColor !== backdrop(el);
  const isCard = el => {
    const style = getComputedStyle(el);
    const bordered =
      style.borderTopStyle !== 'none' &&
      parseFloat(style.borderTopWidth) > 0 &&
      style.borderLeftStyle !== 'none' &&
      parseFloat(style.borderLeftWidth) > 0;
    return (
      (bordered || filled(el, style)) &&
      parseFloat(style.borderTopLeftRadius) >= 12 &&
      parseFloat(style.borderTopLeftRadius) < 100 &&
      el.getBoundingClientRect().height > 80 &&
      !el.matches('input, select, textarea, iframe, img, video, button')
    );
  };

  const all = [...document.body.querySelectorAll('*')]
    .filter(visible)
    .filter(el => !ignored(el));

  const overflow =
    document.documentElement.scrollWidth > window.innerWidth + 1
      ? [`${document.documentElement.scrollWidth}px > ${window.innerWidth}px`]
      : [];

  const shadows = all
    .filter(el => getComputedStyle(el).boxShadow !== 'none')
    .filter(el => !floating(el))
    .map(el => `${label(el)}: ${getComputedStyle(el).boxShadow}`);

  const cards = all.filter(isCard);
  const nested = cards
    .filter(card => cards.some(outer => outer !== card && outer.contains(card)))
    .map(card => {
      const outer = cards.find(o => o !== card && o.contains(card));
      return `${label(outer)} > ${label(card)}`;
    });

  const targets = all
    .filter(el =>
      el.matches(
        'button, [role="button"], .gs-c-btn, .c-chip[href], a.c-chip, nav a, input[type="checkbox"], input[type="radio"]'
      )
    )
    .map(el => {
      // Checkbox und Radio: die Beschriftung gehört zur Tippfläche
      const heights = [el, ...(el.labels || [])].map(
        node => node.getBoundingClientRect().height
      );
      return [el, Math.max(...heights)];
    })
    .filter(([, height]) => height < 24)
    .map(([el, height]) => `${label(el)}: ${Math.round(height)}px`);

  const unique = list => [...new Set(list)];
  return {
    overflow,
    shadows: unique(shadows),
    nested: unique(nested),
    targets: unique(targets),
  };
}

for (const entry of pages) {
  if (entry.design === false) {
    continue;
  }

  test(`${entry.path} follows the design rules`, async ({ page, request }) => {
    await skipIfMissing(request, entry);
    await page.goto(entry.path, { waitUntil: 'load' });

    const result = await page.evaluate(audit, IGNORE);

    expect(result.overflow, 'kein waagrechter Überlauf').toEqual([]);
    expect(result.shadows, 'Schatten nur für schwebende Ebenen').toEqual([]);
    expect(result.nested, 'keine Karte in einer Karte').toEqual([]);
    expect(result.targets, 'Tippflächen mindestens 24 px').toEqual([]);
  });
}
