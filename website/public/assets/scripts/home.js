/**
 * home.js
 *
 * Interactions de la page d'accueil « Le Testament d'Odile Vigenère » :
 *  - plan de la maison : choix d'une pièce et mise à jour de la note ;
 *  - fragments de la Phrase d'Odile trouvés ;
 *  - registre des héritiers : onglets connexion / inscription ;
 *  - jauge de robustesse du mot de passe.
 *
 * JavaScript natif, chargé avec l'attribut defer.
 */

document.addEventListener('DOMContentLoaded', () => {

  // ---------- Plan de la maison ----------

  const dataElement = document.getElementById('rooms-data');
  const rooms = dataElement ? JSON.parse(dataElement.textContent) : {};
  const roomButtons = document.querySelectorAll('.house__room');
  const plates = document.querySelectorAll('.phrase__plate');
  const platesList = document.getElementById('phrase-plates');
  const note = document.getElementById('room-note');
  const visited = new Set([1]);

  function updatePlates() {
    plates.forEach((plate) => {
      const id = Number(plate.dataset.fragment);
      const found = visited.has(id);
      plate.classList.toggle('phrase__plate--found', found);
      plate.firstElementChild.textContent = found ? String(id) : '·····';
      plate.lastElementChild.textContent = 'Fragment ' + id + (found ? ' trouvé' : ' à trouver');
    });
    if (platesList) {
      const n = visited.size;
      platesList.setAttribute('aria-label',
        n + ' fragment' + (n > 1 ? 's' : '') + ' trouvé' + (n > 1 ? 's' : '') + ' sur ' + plates.length);
    }
  }

  function selectRoom(button) {
    const id = Number(button.dataset.room);
    const room = rooms[id];
    if (!room) return;

    roomButtons.forEach((b) => {
      const active = b === button;
      b.classList.toggle('house__room--active', active);
      b.setAttribute('aria-pressed', active ? 'true' : 'false');
    });

    // La pièce 1 n'a pas encore de note dans la maquette
    const hasNote = id !== 1;
    document.getElementById('note-number').textContent = '0' + id;
    document.getElementById('note-title').textContent = hasNote ? room.challenge : '';
    document.getElementById('note-notion').hidden = !(hasNote && room.notion);
    document.getElementById('note-notion-value').textContent = room.notion;
    document.getElementById('note-quote').textContent = hasNote && room.note ? '« ' + room.note + ' »' : '';
    document.getElementById('note-reflex').textContent = hasNote ? room.reflex : '';

    // Relance l'animation d'apparition de la note
    if (note) {
      note.style.animation = 'none';
      void note.offsetWidth;
      note.style.animation = '';
    }

    visited.add(id);
    updatePlates();
  }

  roomButtons.forEach((button) => {
    button.addEventListener('click', () => selectRoom(button));
  });

  // ---------- Registre : onglets connexion / inscription ----------

  const tabs = Array.from(document.querySelectorAll('.auth-card__tab'));

  function selectTab(tab, focus) {
    tabs.forEach((t) => {
      const selected = t === tab;
      t.classList.toggle('auth-card__tab--selected', selected);
      t.setAttribute('aria-selected', selected ? 'true' : 'false');
      t.tabIndex = selected ? 0 : -1;
      const panel = document.getElementById(t.getAttribute('aria-controls'));
      if (panel) panel.hidden = !selected;
    });
    if (focus) tab.focus();
  }

  tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => selectTab(tab, false));
    tab.addEventListener('keydown', (event) => {
      if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') return;
      event.preventDefault();
      const next = (index + (event.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length;
      selectTab(tabs[next], true);
    });
  });

  // ---------- Robustesse du mot de passe (même calcul que la maquette) ----------

  const password = document.getElementById('register-password');
  const status = document.getElementById('strength-status');
  const bars = document.querySelectorAll('.strength__bar');

  if (password && status) {
    password.addEventListener('input', () => {
      const value = password.value;
      let strength = 0;
      if (value.length >= 8) strength++;
      if (value.length >= 12) strength++;
      if (/[A-Z]/.test(value) && /[0-9]/.test(value)) strength++;
      if (/[^A-Za-z0-9]/.test(value)) strength++;

      status.textContent = strength === 0 ? 'Non évaluée' : (strength < 3 ? 'Fragile' : 'Solide');
      bars.forEach((bar, i) => bar.classList.toggle('strength__bar--on', strength >= i + 1));
    });
  }
});
