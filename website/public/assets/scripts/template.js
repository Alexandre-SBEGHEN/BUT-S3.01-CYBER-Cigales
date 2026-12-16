/**
 * template.js
 *
 * Menu burger de l'en-tête (TemplateView::pageHeader),
 * affiché sur tablette et mobile (≤ 900px).
 *
 * - le bouton ouvre et ferme le menu (aria-expanded) ;
 * - Échap ferme le menu et rend le focus au bouton ;
 * - un clic en dehors du menu le ferme ;
 * - le menu se ferme si la fenêtre repasse en grand écran.
 *
 * JavaScript natif, chargé avec l'attribut defer par TemplateView::htmlEnd.
 */

document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.querySelector('.navbar__toggle');
  const menu = document.getElementById('navbar-menu');
  if (!toggle || !menu) return;

  const mobile = window.matchMedia('(max-width: 900px)');

  function isOpen() {
    return toggle.getAttribute('aria-expanded') === 'true';
  }

  function setOpen(open) {
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    menu.classList.toggle('navbar__list--open', open);
  }

  toggle.addEventListener('click', () => setOpen(!isOpen()));

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && isOpen()) {
      setOpen(false);
      toggle.focus();
    }
  });

  document.addEventListener('click', (event) => {
    if (!isOpen()) return;
    if (menu.contains(event.target) || toggle.contains(event.target)) return;
    setOpen(false);
  });

  mobile.addEventListener('change', (event) => {
    if (!event.matches) setOpen(false);
  });
});
