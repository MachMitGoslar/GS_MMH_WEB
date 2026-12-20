/**
 * Mobiles Menü: Vollbild-Blatt mit Kopfzeile und Schließen-Knopf.
 * Esc und ein Wechsel auf die Desktop-Breite schließen es; der Fokus
 * kehrt zum Knopf zurück, die Seite dahinter scrollt nicht mit.
 */
(() => {
  document.documentElement.classList.add('js');

  const header = document.querySelector('#mainNavHeader');
  const toggle = document.querySelector('#menu-toggle');
  const nav = document.querySelector('#mainNav');
  if (!header || !toggle || !nav) {
    return;
  }

  const desktop = window.matchMedia('(width >= 960px)');

  const setOpen = open => {
    header.classList.toggle('is-active', open);
    nav.classList.toggle('is-active', open);
    document.documentElement.classList.toggle('menu-open', open);
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    toggle.setAttribute(
      'aria-label',
      open ? toggle.dataset.labelClose : toggle.dataset.labelOpen
    );
  };

  toggle.addEventListener('click', () => {
    setOpen(!header.classList.contains('is-active'));
  });

  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && header.classList.contains('is-active')) {
      setOpen(false);
      toggle.focus();
    }
  });

  desktop.addEventListener('change', event => {
    if (event.matches) {
      setOpen(false);
    }
  });
})();
