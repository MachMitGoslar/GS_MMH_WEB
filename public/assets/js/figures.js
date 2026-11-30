/**
 * Blocks "Kennzahlen" and "Auslastung" (snippets blocks/kpis, blocks/meters):
 * once a block scrolls into view, numbers count up and bars/gauges fill.
 * The markup already shows the final values, so without JavaScript, with
 * reduced motion or in the panel preview nothing is missing.
 */
(() => {
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const blocks = document.querySelectorAll('[data-figures]');

  if (reduced || !blocks.length || !('IntersectionObserver' in window)) {
    return;
  }

  const growMs = 1200;
  const stepMs = 150;
  const easing = 'cubic-bezier(0.3, 0.8, 0.3, 1)';
  const format = (number, decimals) =>
    number.toLocaleString('de-DE', {
      minimumFractionDigits: decimals,
      maximumFractionDigits: decimals,
    });

  const countUp = (el, delay) => {
    const target = Number(el.dataset.countTo);
    const decimals = Number(el.dataset.decimals || 0);
    const finalText = el.textContent;
    const start = window.performance.now() + delay;

    el.textContent = format(0, decimals);
    const tick = now => {
      const progress = Math.min(1, Math.max(0, (now - start) / growMs));
      const eased = 1 - Math.pow(1 - progress, 3);
      el.textContent =
        progress >= 1 ? finalText : format(target * eased, decimals);
      if (progress < 1) {
        requestAnimationFrame(tick);
      }
    };
    requestAnimationFrame(tick);
  };

  const play = block => {
    [...block.children].forEach((item, index) => {
      const delay = index * stepMs;

      item
        .querySelectorAll('[data-count-to]')
        .forEach(el => countUp(el, delay));

      const fill = item.querySelector('[data-ratio]');
      if (fill) {
        fill.animate(
          [
            { transform: 'scaleX(0)' },
            { transform: `scaleX(${fill.dataset.ratio})` },
          ],
          { duration: growMs, delay, easing, fill: 'backwards' }
        );
      }

      const arc = item.querySelector('[data-offset]');
      if (arc) {
        arc.animate(
          [
            { strokeDashoffset: 100 },
            { strokeDashoffset: Number(arc.dataset.offset) },
          ],
          { duration: growMs, delay, easing, fill: 'backwards' }
        );
      }
    });
  };

  const observer = new IntersectionObserver(
    entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          observer.unobserve(entry.target);
          play(entry.target);
        }
      });
    },
    { threshold: 0.35 }
  );

  blocks.forEach(block => observer.observe(block));
})();
