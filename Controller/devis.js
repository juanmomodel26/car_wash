(() => {
  'use strict';

  /* ------------------------------------------------------------------
   * Règles métier
   * INCLUSIONS : une prestation qui en contient d'autres.
   * Ici « Lavage extérieur et intérieur » (3) contient le lavage extérieur (1)
   * et le lavage intérieur (2) : on évite de les facturer deux fois et la
   * prestation 3 satisfait le prérequis « lavage extérieur » (id 1).
   * ------------------------------------------------------------------ */
  const INCLUSIONS = { 3: [1, 2] };

  /* ------------------------------ Outils ---------------------------- */
  const formatEuro = (cents) =>
    new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' }).format(cents / 100);

  const toCents = (value) => Math.round(parseFloat(value) * 100);

  const $ = (selector) => document.querySelector(selector);

  /** Petit constructeur DOM (utilise textContent : pas d'injection HTML). */
  function h(tag, props = {}, ...children) {
    const node = document.createElement(tag);
    for (const [key, value] of Object.entries(props)) {
      if (value === null || value === undefined) continue;
      if (key === 'class') node.className = value;
      else if (key === 'text') node.textContent = value;
      else if (key.startsWith('on')) node.addEventListener(key.slice(2), value);
      else node.setAttribute(key, value);
    }
    node.append(...children.filter(Boolean));
    return node;
  }

  /* ------------------------------ Éléments -------------------------- */
  const boxes = [...document.querySelectorAll('#prestations input[type="checkbox"]')];
  const select = $('#produit-select');
  const qtyInput = $('#produit-qty');
  const addBtn = $('#produit-ajouter');
  const apercu = $('#produit-apercu');

  const bodyPrestations = $('#lignes-prestations');
  const bodyProduits = $('#lignes-produits');

  const out = {
    prestations: $('#total-prestations'),
    produits: $('#total-produits'),
    duree: $('#total-duree'),
    general: $('#total-general'),
  };

  /* ------------------------------ État ------------------------------ */
  let nextUid = 0;
  /** Lignes produit : une entrée par ajout. */
  let lignes = [];

  const clampQty = (v) => Math.min(99, Math.max(1, parseInt(v, 10) || 1));

  /* =================================================================
   *  PRESTATIONS (cases à cocher)
   * ================================================================= */
  const idOf = (box) => parseInt(box.value, 10);

  function setNote(box, text) {
    const note = box.closest('.prestation').querySelector('.prestation__note');
    note.textContent = text || '';
    note.hidden = !text;
  }

  function applyPrestationRules() {
    // 1) Prestations déjà incluses dans une prestation cochée
    const checkedIds = new Set(boxes.filter((b) => b.checked).map(idOf));
    const covered = new Map(); // idCouvert -> nom de la prestation qui l'inclut
    boxes.forEach((b) => {
      if (!b.checked) return;
      (INCLUSIONS[idOf(b)] || []).forEach((id) => covered.set(id, b.dataset.nom));
    });

    boxes.forEach((b) => {
      if (covered.has(idOf(b))) {
        b.checked = false;
        b.disabled = true;
        setNote(b, `Déjà inclus dans « ${covered.get(idOf(b))} ».`);
      }
    });

    // 2) Prérequis (céramique, lustrage : lavage extérieur au préalable)
    const nowChecked = new Set(boxes.filter((b) => b.checked).map(idOf));
    boxes.forEach((b) => {
      if (covered.has(idOf(b))) return;
      const pre = parseInt(b.dataset.prerequis, 10);
      if (!pre) {
        b.disabled = false;
        setNote(b, '');
        return;
      }
      const satisfait =
        nowChecked.has(pre) ||
        [...nowChecked].some((id) => (INCLUSIONS[id] || []).includes(pre));

      if (satisfait) {
        b.disabled = false;
        setNote(b, '');
      } else {
        b.checked = false;
        b.disabled = true;
        setNote(b, `Nécessite d'abord : ${b.dataset.prerequisNom}.`);
      }
    });
  }

  function selectedPrestations() {
    return boxes
      .filter((b) => b.checked)
      .map((b) => ({
        id: idOf(b),
        nom: b.dataset.nom,
        desc: b.dataset.desc,
        prixC: toCents(b.dataset.prix),
        duree: parseInt(b.dataset.duree, 10) || 0,
      }));
  }

  function groupRow(label) {
    return h('tr', { class: 'groupe' }, h('th', { colspan: '5', scope: 'colgroup', text: label }));
  }

  function emptyRow(message) {
    return h('tr', { class: 'vide' }, h('td', { colspan: '5', text: message }));
  }

  function designation(nom, ...details) {
    return h(
      'td',
      { class: 'designation' },
      h('span', { class: 'designation__nom', text: nom }),
      ...details.filter(Boolean).map((t) => h('span', { class: 'designation__detail', text: t }))
    );
  }

  function renderPrestations() {
    const list = selectedPrestations();
    bodyPrestations.replaceChildren(groupRow('Prestations'));

    if (!list.length) {
      bodyPrestations.append(emptyRow('Aucune prestation sélectionnée.'));
      return;
    }
    list.forEach((p) => {
      bodyPrestations.append(
        h(
          'tr',
          {},
          designation(p.nom, p.desc),
          h('td', { class: 'num', text: '1' }),
          h('td', { class: 'num', text: formatEuro(p.prixC) }),
          h('td', { class: 'num', text: formatEuro(p.prixC) }),
          h('td', { class: 'no-print' })
        )
      );
    });
  }

  boxes.forEach((b) =>
    b.addEventListener('change', () => {
      applyPrestationRules();
      renderPrestations();
      updateTotals();
    })
  );

  /* =================================================================
   *  PRODUITS (combobox + une nouvelle ligne par ajout)
   * ================================================================= */
  function showApercu() {
    const opt = select.selectedOptions[0];
    addBtn.disabled = !opt || !opt.value;

    if (!opt || !opt.value) {
      apercu.hidden = true;
      apercu.replaceChildren();
      return;
    }
    apercu.replaceChildren(
      h('p', { text: opt.dataset.caract }),
      opt.dataset.contenu ? h('p', { class: 'apercu__contenu', text: `Contient : ${opt.dataset.contenu}.` }) : null,
      h('p', { class: 'apercu__prix', text: formatEuro(toCents(opt.dataset.prix)) })
    );
    apercu.hidden = false;
  }

  function buildLigne(l) {
    const qty = h('input', {
      type: 'number',
      min: '1',
      max: '99',
      value: String(l.qty),
      class: 'qte',
      'aria-label': `Quantité de ${l.nom}`,
      oninput: (ev) => {
        const v = clampQty(ev.target.value);
        l.qty = v;
        l.totalCell.textContent = formatEuro(l.prixC * v);
        updateTotals();
      },
      onchange: (ev) => {
        ev.target.value = String(l.qty);
      },
    });

    l.totalCell = h('td', { class: 'num', text: formatEuro(l.prixC * l.qty) });

    return h(
      'tr',
      {},
      designation(l.nom, l.contenu ? `Contient : ${l.contenu}.` : '', l.desc),
      h('td', { class: 'num' }, qty),
      h('td', { class: 'num', text: formatEuro(l.prixC) }),
      l.totalCell,
      h(
        'td',
        { class: 'no-print' },
        h('button', {
          type: 'button',
          class: 'btn-retirer',
          'aria-label': `Retirer ${l.nom}`,
          title: 'Retirer',
          text: '×',
          onclick: () => {
            lignes = lignes.filter((x) => x.uid !== l.uid);
            renderProduits();
            updateTotals();
          },
        })
      )
    );
  }

  function renderProduits() {
    bodyProduits.replaceChildren(groupRow('Produits'));
    if (!lignes.length) {
      bodyProduits.append(emptyRow('Aucun produit ajouté.'));
      return;
    }
    lignes.forEach((l) => bodyProduits.append(buildLigne(l)));
  }

  function ajouterProduit() {
    const opt = select.selectedOptions[0];
    if (!opt || !opt.value) return;

    lignes.push({
      uid: ++nextUid,
      id: parseInt(opt.value, 10),
      nom: opt.dataset.nom,
      desc: opt.dataset.desc,
      contenu: opt.dataset.contenu,
      prixC: toCents(opt.dataset.prix),
      qty: clampQty(qtyInput.value),
      totalCell: null,
    });

    renderProduits();
    updateTotals();

    // prêt pour l'ajout suivant
    select.value = '';
    qtyInput.value = '1';
    showApercu();
    select.focus();
  }

  select.addEventListener('change', showApercu);
  addBtn.addEventListener('click', ajouterProduit);
  qtyInput.addEventListener('change', () => (qtyInput.value = String(clampQty(qtyInput.value))));

  /* =================================================================
   *  TOTAUX
   * ================================================================= */
  function updateTotals() {
    const prestations = selectedPrestations();
    const totalPrestations = prestations.reduce((s, p) => s + p.prixC, 0);
    const totalProduits = lignes.reduce((s, l) => s + l.prixC * l.qty, 0);
    const duree = prestations.reduce((s, p) => s + p.duree, 0);

    out.prestations.textContent = formatEuro(totalPrestations);
    out.produits.textContent = formatEuro(totalProduits);
    out.duree.textContent = `${duree} h`;
    out.general.textContent = formatEuro(totalPrestations + totalProduits);

    // petit signal visuel quand le total change
    out.general.classList.remove('bump');
    void out.general.offsetWidth; // relance l'animation
    out.general.classList.add('bump');
  }

  /* =================================================================
   *  CLIENT / VÉHICULE, IMPRESSION, REMISE À ZÉRO
   * ================================================================= */
  const bindText = (inputSel, targetSel) => {
    const input = $(inputSel);
    const target = $(targetSel);
    const sync = () => (target.textContent = input.value.trim() || '—');
    input.addEventListener('input', sync);
    sync();
  };
  bindText('#client', '#devis-client');
  bindText('#vehicule', '#devis-vehicule');

  $('#btn-imprimer').addEventListener('click', () => window.print());

  $('#btn-reset').addEventListener('click', () => {
    boxes.forEach((b) => (b.checked = false));
    lignes = [];
    select.value = '';
    qtyInput.value = '1';
    showApercu();
    applyPrestationRules();
    renderPrestations();
    renderProduits();
    updateTotals();
  });

  /* ------------------------------ Init ------------------------------ */
  applyPrestationRules();
  renderPrestations();
  renderProduits();
  showApercu();
  updateTotals();
})();
