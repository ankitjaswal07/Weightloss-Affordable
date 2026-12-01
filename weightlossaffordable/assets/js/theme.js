/* Weight Loss Affordable — interactive layer (vanilla JS, no build step) */
(function () {
  'use strict';

  var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
  var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };
  var cfg = window.WLA || {};
  var money = function (n) { return '$' + Math.round(n).toLocaleString('en-US'); };
  var isEmail = function (v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); };

  /* ---------- Treatment data (rendered by PHP into the footer) ---------- */
  var catalog = [];
  var dataEl = $('#wla-treatments');
  if (dataEl) { try { catalog = JSON.parse(dataEl.textContent || '[]'); } catch (e) { catalog = []; } }
  var bySlug = {};
  catalog.forEach(function (t) { bySlug[t.slug] = t; });

  /* ---------- Banner rotation ---------- */
  var banners = $$('.wla-banner-msg');
  if (banners.length > 1) {
    var bi = 0;
    setInterval(function () {
      banners[bi].hidden = true;
      bi = (bi + 1) % banners.length;
      banners[bi].hidden = false;
      banners[bi].classList.remove('fade'); void banners[bi].offsetWidth; banners[bi].classList.add('fade');
    }, 4500);
  }
  $$('.wla-banner-msg').forEach(function (el, i) { el.hidden = i !== 0; });

  /* ---------- Header scroll state ---------- */
  var header = $('.wla-header');
  var onScroll = function () { if (header) header.classList.toggle('is-scrolled', window.scrollY > 16); };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /* ---------- Mega menu (viewport-centred submenu, keyboard + touch aware) ---------- */
  function closeNav(item) {
    if (!item) return;
    item.classList.remove('is-open');
    var b = $('.wla-nav__btn', item);
    if (b) b.setAttribute('aria-expanded', 'false');
  }
  function openNav(item) {
    if (!item) return;
    $$('.wla-nav__item.is-open').forEach(function (i) { if (i !== item) closeNav(i); });
    item.classList.add('is-open');
    var b = $('.wla-nav__btn', item);
    if (b) b.setAttribute('aria-expanded', 'true');
    centerMega(item);
  }
  /* Centre the panel horizontally on the viewport and keep it on-screen. */
  function centerMega(item) {
    var panel = $('.wla-mega', item);
    if (!panel) return;
    var itemRect = item.getBoundingClientRect();
    var half = panel.offsetWidth / 2;
    var vw = window.innerWidth;
    var left = vw / 2 - itemRect.left;
    var minLeft = 8 + half - itemRect.left;
    var maxLeft = vw - 8 - half - itemRect.left;
    if (maxLeft >= minLeft) left = Math.max(minLeft, Math.min(maxLeft, left));
    panel.style.left = Math.round(left) + 'px';
    var avail = window.innerHeight - (itemRect.bottom + 26);
    panel.style.maxHeight = Math.max(240, Math.round(avail)) + 'px';
  }
  var openNavItems = function () { return $$('.wla-nav__item.is-open'); };
  $$('.wla-nav__item').forEach(function (item) {
    var btn = $('.wla-nav__btn', item);
    if (!btn) return;
    item.addEventListener('mouseenter', function () {
      if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) openNav(item);
    });
    item.addEventListener('mouseleave', function () {
      if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) closeNav(item);
    });
    btn.addEventListener('click', function (e) {
      e.preventDefault();
      if (item.classList.contains('is-open')) closeNav(item);
      else openNav(item);
    });
    /* Keyboard: Escape closes, tabbing out closes, arrows move between menus. */
    item.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') { closeNav(item); btn.focus(); }
      if (e.key === 'ArrowDown' && e.target === btn) { e.preventDefault(); openNav(item); var first = $('.wla-mega a', item); if (first) first.focus(); }
    });
    item.addEventListener('focusout', function (e) {
      setTimeout(function () {
        if (!item.contains(document.activeElement)) closeNav(item);
      }, 0);
    });
    var panel = $('.wla-mega', item);
    if (panel) {
      panel.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') { closeNav(item); btn.focus(); }
      });
    }
  });
  document.addEventListener('click', function (e) {
    if (!e.target.closest('.wla-nav__item')) openNavItems().forEach(closeNav);
  });
  var megaRaf = 0;
  var recenterOpenMega = function () {
    if (megaRaf) return;
    megaRaf = requestAnimationFrame(function () {
      megaRaf = 0;
      openNavItems().forEach(centerMega);
    });
  };
  window.addEventListener('scroll', recenterOpenMega, { passive: true });
  window.addEventListener('resize', recenterOpenMega);

  /* ---------- Mobile drawer ---------- */
  var drawer = $('#wla-drawer');
  function setDrawer(open) { if (drawer) { drawer.classList.toggle('is-open', open); document.body.style.overflow = open ? 'hidden' : ''; } }
  $$('[data-open-drawer]').forEach(function (b) { b.addEventListener('click', function () { setDrawer(true); }); });
  $$('[data-close-drawer]').forEach(function (b) { b.addEventListener('click', function () { setDrawer(false); }); });

  /* ---------- Generic modal helpers ---------- */
  function openModal(el) { if (!el) return; el.classList.add('is-open'); el.setAttribute('aria-hidden', 'false'); document.body.style.overflow = 'hidden'; }
  function closeModal(el) { if (!el) return; el.classList.remove('is-open'); el.setAttribute('aria-hidden', 'true'); if (!$('.wla-modal.is-open')) document.body.style.overflow = ''; }
  $$('[data-close-modal]').forEach(function (b) { b.addEventListener('click', function () { closeModal(b.closest('.wla-modal')); }); });
  $$('.wla-modal__scrim').forEach(function (s) { s.addEventListener('click', function () { closeModal(s.closest('.wla-modal')); }); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { $$('.wla-modal.is-open').forEach(closeModal); setDrawer(false); }
    if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); openSearch(); }
  });

  /* ---------- Search (⌘K) ---------- */
  var searchModal = $('#wla-search');
  var searchInput = $('#wla-search-input');
  var searchList = $('#wla-search-results');
  function renderSearch(q) {
    if (!searchList) return;
    var needle = (q || '').trim().toLowerCase();
    var list = catalog.filter(function (t) {
      return !needle || (t.name + ' ' + t.brands + ' ' + t.tagline + ' ' + t.summary).toLowerCase().indexOf(needle) !== -1;
    }).slice(0, 12);
    searchList.innerHTML = list.map(function (t) {
      return '<div class="wla-result"><img src="' + t.image + '" alt=""><a class="wla-result__meta" href="' + t.permalink + '"><strong>' + esc(t.name) + ' ᴿˣ</strong><span>' + esc(t.form) + ' · ' + esc(t.cadence) + '</span></a><strong>' + money(t.price) + '/mo</strong><button type="button" class="btn btn-primary btn-xs" data-wla-open data-slug="' + t.slug + '" data-mode="order">Start</button></div>';
    }).join('') || '<p class="fine" style="padding:16px">No treatments match “' + esc(q) + '”.</p>';
  }
  function openSearch() { if (!searchModal) return; openModal(searchModal); renderSearch(''); if (searchInput) { searchInput.value = ''; setTimeout(function () { searchInput.focus(); }, 30); } }
  $$('[data-open-search]').forEach(function (b) { b.addEventListener('click', openSearch); });
  if (searchInput) searchInput.addEventListener('input', function () { renderSearch(searchInput.value); });

  /* ---------- Saved shortlist (localStorage) ---------- */
  var SAVE_KEY = 'wla_saved_v1';
  var saved = [];
  try { saved = JSON.parse(localStorage.getItem(SAVE_KEY) || '[]'); } catch (e) { saved = []; }
  function persistSaved() { try { localStorage.setItem(SAVE_KEY, JSON.stringify(saved)); } catch (e) {} }
  function refreshSaveUI() {
    $$('.js-save').forEach(function (b) { var on = saved.indexOf(b.dataset.slug) !== -1; b.classList.toggle('is-on', on); b.setAttribute('aria-pressed', String(on)); });
    $$('[data-saved-count]').forEach(function (c) { c.textContent = saved.length; c.hidden = saved.length === 0; });
    var drawerList = $('#wla-saved-list');
    if (!drawerList) return;
    var items = saved.map(function (s) { return bySlug[s]; }).filter(Boolean);
    drawerList.innerHTML = items.length ? items.map(function (t) {
      return '<div class="wla-result"><img src="' + t.image + '" alt=""><div class="wla-result__meta"><a href="' + t.permalink + '"><strong>' + esc(t.name) + '</strong></a><span>From ' + money(t.price) + '/mo · ' + esc(t.cadence) + '</span></div><button type="button" class="btn btn-outline btn-xs" data-wla-open data-slug="' + t.slug + '" data-mode="order">Start</button><button type="button" class="btn btn-xs" data-unsave="' + t.slug + '" style="background:var(--danger-soft);color:var(--danger)">Remove</button></div>';
    }).join('') : '<div class="empty-state" style="margin:0;box-shadow:none"><p class="lead">No saved treatments yet. Tap the heart on any treatment to build your shortlist.</p></div>';
  }
  function toggleSave(slug) {
    var i = saved.indexOf(slug);
    if (i === -1) saved.push(slug); else saved.splice(i, 1);
    persistSaved(); refreshSaveUI();
  }
  document.addEventListener('click', function (e) {
    var s = e.target.closest('.js-save');
    if (s) { e.preventDefault(); toggleSave(s.dataset.slug); return; }
    var u = e.target.closest('[data-unsave]');
    if (u) { toggleSave(u.dataset.unsave); }
  });
  $$('[data-open-saved]').forEach(function (b) { b.addEventListener('click', function () { refreshSaveUI(); openModal($('#wla-saved')); }); });
  refreshSaveUI();

  /* ---------- Compare tray ---------- */
  var compareSet = [];
  var compareBar = $('#wla-compare-bar');
  function renderCompare() {
    if (!compareBar) return;
    compareBar.classList.toggle('is-on', compareSet.length > 0);
    $('#wla-compare-count').textContent = compareSet.length;
  }
  document.addEventListener('click', function (e) {
    var c = e.target.closest('.js-compare');
    if (!c) return;
    var slug = c.dataset.slug;
    var i = compareSet.indexOf(slug);
    if (i !== -1) { compareSet.splice(i, 1); }
    else if (compareSet.length < 3) { compareSet.push(slug); }
    c.classList.toggle('is-on', compareSet.indexOf(slug) !== -1);
    c.textContent = compareSet.indexOf(slug) !== -1 ? 'Comparing ✓' : 'Compare';
    renderCompare();
  });
  var compareBtn = $('#wla-compare-open');
  if (compareBtn) compareBtn.addEventListener('click', function () {
    var body = $('#wla-compare-table');
    var rows = compareSet.map(function (s) { return bySlug[s]; }).filter(Boolean);
    var fields = [['Monthly price', function (t) { return money(t.price) + '/mo'; }], ['3-month rate', function (t) { return money(t.quarterly) + '/mo'; }], ['Format', function (t) { return t.form; }], ['Frequency', function (t) { return t.cadence; }], ['Headline result', function (t) { return t.keyStat.value + ' — ' + t.keyStat.label; }], ['Evidence', function (t) { return t.keyStat.source; }], ['FDA status', function (t) { return t.fdaApproved ? 'FDA-approved (on-label)' : 'Compounded / off-label'; }]];
    body.innerHTML = '<table class="compare"><thead><tr><th></th>' + rows.map(function (t) { return '<th>' + esc(t.name) + '</th>'; }).join('') + '</tr></thead><tbody>' +
      fields.map(function (f) { return '<tr><td>' + f[0] + '</td>' + rows.map(function (t) { return '<td>' + esc(f[1](t)) + '</td>'; }).join('') + '</tr>'; }).join('') +
      '<tr><td></td>' + rows.map(function (t) { return '<td><button type="button" class="btn btn-primary btn-xs" data-wla-open data-slug="' + t.slug + '" data-mode="order">Start ' + esc(t.name) + '</button></td>'; }).join('') + '</tr></tbody></table>';
    openModal($('#wla-compare'));
  });

  /* ---------- Intake modal (4 steps) ---------- */
  var intake = $('#wla-intake');
  var step = 0;
  var state = { goal: 'lose-weight', slug: '', mode: 'consult', plan: 'quarterly', contact: 'video', ft: 5, inch: 7, weight: 205, target: 165 };
  var planChoices = {};

  function setStep(n) {
    step = n;
    $$('.wla-step', intake).forEach(function (s) { s.classList.toggle('is-active', Number(s.dataset.step) === n); });
    $$('.wla-steps__dot', intake).forEach(function (d, i) { d.classList.toggle('is-on', i <= n); d.textContent = i < n ? '✓' : String(i + 1); });
    $$('.wla-steps__line', intake).forEach(function (l, i) { l.classList.toggle('is-on', i < n); });
    var titles = { consult: 'Free provider visit', order: 'Order via Heally', eligible: '60-second eligibility check' };
    $('#wla-intake-kicker').textContent = titles[state.mode] || titles.consult;
    $('#wla-intake-title').textContent = state.slug && bySlug[state.slug] ? bySlug[state.slug].name + ' — personalized plan' : (cfg.consultTitle || 'See if you are eligible in 60 seconds');
    if (n === 3) renderSummary();
  }
  function openIntake(slug, mode) {
    state.slug = slug || ''; state.mode = mode || 'consult';
    if (slug && bySlug[slug]) {
      var c = bySlug[slug].category;
      state.goal = c === 'weight-loss' ? 'lose-weight' : c === 'longevity' ? 'energy-longevity' : c === 'peptides' ? 'peptides' : c === 'lab-testing' ? 'labs' : 'hormones';
    }
    renderTreatmentPick();
    renderPlanPick();
    $('#wla-intake-error').hidden = true;
    $('#wla-intake-result').hidden = true;
    $('#wla-intake-form').hidden = false;
    setStep(slug ? 2 : (state.mode === 'eligible' ? 1 : 0));
    openModal(intake);
  }
  /* Delegated so buttons inserted later (search, saved list, compare table) also work. */
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-wla-open]');
    if (!b) return;
    e.preventDefault();
    if (searchModal) closeModal(searchModal);
    closeModal($('#wla-saved'));
    closeModal($('#wla-compare'));
    openIntake(b.dataset.slug, b.dataset.mode || 'consult');
  });
  $$('[data-go-step]').forEach(function (b) { b.addEventListener('click', function () { setStep(Number(b.dataset.goStep)); }); });

  $$('[data-goal]', intake).forEach(function (b) {
    b.addEventListener('click', function () {
      state.goal = b.dataset.goal;
      $$('[data-goal]', intake).forEach(function (x) { x.classList.toggle('is-selected', x === b); });
      renderTreatmentPick();
      setStep(1);
    });
  });

  function bmi() { var inches = Math.max(48, state.ft * 12 + state.inch); return (703 * state.weight) / (inches * inches); }
  function bindNum(sel, key, min, max) {
    var el = $(sel, intake); if (!el) return;
    el.addEventListener('input', function () {
      var v = Math.min(max, Math.max(min, Number(el.value) || min));
      state[key] = v; updateBmi();
    });
  }
  bindNum('#wla-ft', 'ft', 4, 7); bindNum('#wla-in', 'inch', 0, 11); bindNum('#wla-wt', 'weight', 90, 500); bindNum('#wla-target', 'target', 85, 450);
  function updateBmi() {
    var b = bmi();
    var bandText = b >= 27 ? 'Likely eligible for GLP-1 Rx' : 'Eligible for wellness, longevity & lab programs';
    var el = $('#wla-bmi-value'); if (el) el.textContent = b.toFixed(1);
    var t = $('#wla-bmi-band'); if (t) t.textContent = bandText;
    var d = $('#wla-bmi-change'); if (d) d.textContent = 'Target change: ' + Math.max(0, state.weight - state.target) + ' lbs';
  }
  updateBmi();

  function renderTreatmentPick() {
    var map = { 'lose-weight': ['weight-loss', 'wellness'], 'energy-longevity': ['longevity', 'wellness'], peptides: ['peptides', 'longevity'], hormones: ['mens-health', 'womens-health'], labs: ['lab-testing'] };
    var allowed = map[state.goal] || [];
    var list = $('#wla-treatment-pick');
    if (!list) return;
    var items = catalog.filter(function (t) { return !allowed.length || allowed.indexOf(t.category) !== -1; });
    list.innerHTML = '<button type="button" class="pick-row ' + (!state.slug ? 'is-selected' : '') + '" data-pick="" style="all:unset;cursor:pointer;display:flex;justify-content:space-between;align-items:center;background:var(--mint);border-radius:18px;padding:16px 18px;font-weight:700"><span>Not sure yet — let the provider recommend</span><span>→</span></button>' +
      items.map(function (t) {
        return '<button type="button" data-pick="' + t.slug + '" class="' + (state.slug === t.slug ? 'is-selected' : '') + '" style="all:unset;cursor:pointer;display:flex;align-items:center;justify-content:space-between;gap:12px;background:' + (state.slug === t.slug ? 'var(--mint)' : '#fff') + ';border-radius:18px;padding:12px 16px;outline:' + (state.slug === t.slug ? '2px solid var(--brand)' : 'none') + '"><span style="display:flex;align-items:center;gap:12px"><img src="' + t.image + '" alt="" style="width:40px;height:40px;border-radius:12px;object-fit:cover"><span><strong style="display:block">' + esc(t.name) + '</strong><small style="color:var(--ink-50)">' + esc(t.cadence) + '</small></span></span><strong>' + money(t.price) + '/mo</strong></button>';
      }).join('');
    $$('[data-pick]', list).forEach(function (b) {
      b.addEventListener('click', function () {
        state.slug = b.dataset.pick;
        renderPlanPick(); setStep(3);
      });
    });
    $('#wla-intake-title').textContent = state.slug && bySlug[state.slug] ? bySlug[state.slug].name + ' — personalized plan' : (cfg.consultTitle || 'See if you are eligible in 60 seconds');
  }

  function renderPlanPick() {
    var wrap = $('#wla-plan-pick');
    if (!wrap) return;
    var t = bySlug[state.slug];
    if (!t) { wrap.hidden = true; return; }
    wrap.hidden = false;
    var one = /per test|per panel/i.test(t.priceNote);
    planChoices = one ? { single: { label: 'Complete Kit + Doctor Review', price: t.price, note: '$' + t.price + ' one-time' }, biannual: { label: 'Baseline + 90-Day Retest', price: t.quarterly, note: 'save ' + t.savePct + '%' } }
                      : { quarterly: { label: '3-Month Plan', price: t.quarterly, note: 'save ' + t.savePct + '%' }, monthly: { label: 'Monthly Plan', price: t.price, note: 'cancel anytime' } };
    if (!planChoices[state.plan]) state.plan = Object.keys(planChoices)[0];
    $('#wla-plan-opts').innerHTML = Object.keys(planChoices).map(function (k) {
      var p = planChoices[k];
      return '<button type="button" class="wla-plan ' + (state.plan === k ? 'is-selected' : '') + '" data-plan="' + k + '"><strong>' + p.label + '</strong><span class="price">' + money(p.price) + '/mo</span><span class="fine">' + p.note + '</span></button>';
    }).join('');
    $$('[data-plan]', wrap).forEach(function (b) { b.addEventListener('click', function () { state.plan = b.dataset.plan; renderPlanPick(); }); });
  }

  $$('[data-go-step="3"]', intake).forEach(function (b) { b.addEventListener('click', function () { setStep(3); }); });
  $$('[data-go-step="2"]', intake).forEach(function (b) { b.addEventListener('click', function () { renderTreatmentPick(); setStep(2); }); });

  function renderSummary() {
    var t = bySlug[state.slug];
    var s = $('#wla-summary');
    if (!s) return;
    s.innerHTML = '<div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;background:var(--mint);border-radius:16px;padding:12px 16px;font-weight:700;font-size:14px"><span>' + (t ? esc(t.name) : 'Provider-recommended plan') + '</span><span style="color:var(--ink-50)">·</span><span>BMI ' + bmi().toFixed(1) + '</span><span style="color:var(--ink-50)">·</span><span>' + (planChoices[state.plan] ? esc(planChoices[state.plan].label) : '') + '</span></div>';
  }

  var intakeForm = $('#wla-intake-form');
  if (intakeForm) intakeForm.addEventListener('submit', function (e) {
    e.preventDefault();
    var err = $('#wla-intake-error');
    var fd = new FormData(intakeForm);
    var name = (fd.get('full_name') || '').toString().trim();
    var email = (fd.get('email') || '').toString().trim();
    if (!name || !email) { showErr(err, cfg.strings && cfg.strings.required); return; }
    if (!isEmail(email)) { showErr(err, cfg.strings && cfg.strings.badEmail); return; }
    var consentBox = intakeForm.querySelector('.consent');
    var consent = intakeForm.querySelector('[name="consent"]');
    if (consent && !consent.checked) {
      if (consentBox) consentBox.classList.add('is-error');
      showErr(err, (cfg.strings && cfg.strings.consent) || 'Please tick the consent box so we know how to use your information.');
      return;
    }
    if (consentBox) consentBox.classList.remove('is-error');
    err.hidden = true;
    var submit = $('#wla-intake-submit');
    submit.disabled = true; submit.textContent = (cfg.strings && cfg.strings.saving) || 'Saving…';

    var body = new FormData();
    body.append('action', 'wla_intake');
    body.append('nonce', cfg.nonce);
    body.append('full_name', name);
    body.append('email', email);
    body.append('phone', (fd.get('phone') || '').toString());
    body.append('state', (fd.get('state') || '').toString());
    body.append('goal', state.goal);
    body.append('treatment_slug', state.slug);
    body.append('treatment_name', state.slug && bySlug[state.slug] ? bySlug[state.slug].name : 'Provider-Recommended Plan');
    body.append('bmi', bmi().toFixed(1));
    body.append('starting_weight', state.weight);
    body.append('target_weight', state.target);
    body.append('plan_cadence', state.plan);
    body.append('contact_preference', state.contact);
    body.append('notes', (fd.get('notes') || '').toString());
    body.append('consent', consent && consent.checked ? '1' : '0');

    fetch(cfg.ajaxUrl, { method: 'POST', body: body, credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        submit.disabled = false; submit.textContent = (cfg.strings && cfg.strings.continueLabel) || 'Save & continue';
        if (!res.success) { showErr(err, res.data && res.data.message ? res.data.message : cfg.strings.error); return; }
        $('#wla-ref').textContent = res.data.reference;
        $('#wla-result-name').textContent = (name.split(' ')[0] || '');
        $('#wla-heally-link').href = res.data.heallyUrl;
        $('#wla-intake-form').hidden = true;
        $('#wla-intake-result').hidden = false;
      })
      .catch(function () {
        submit.disabled = false; submit.textContent = (cfg.strings && cfg.strings.continueLabel) || 'Save & continue';
        showErr(err, cfg.strings.error);
      });
  });
  function showErr(el, msg) { if (!el) return; el.textContent = msg; el.hidden = false; }

  $$('[data-contact]', intake).forEach(function (b) { b.addEventListener('click', function () { state.contact = b.dataset.contact; $$('[data-contact]', intake).forEach(function (x) { x.classList.toggle('is-on', x === b); }); }); });

  /* ---------- Reveal on scroll ---------- */
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
    }, { threshold: 0.12 });
    $$('.reveal').forEach(function (el) { io.observe(el); });
  } else { $$('.reveal').forEach(function (el) { el.classList.add('is-in'); }); }

  /* ---------- Animated trial bars (single treatment) ---------- */
  var fills = $$('.chart-row__fill');
  if (fills.length && 'IntersectionObserver' in window) {
    var fio = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.style.width = en.target.dataset.width + '%'; fio.unobserve(en.target); }
      });
    }, { threshold: 0.3 });
    fills.forEach(function (f) { fio.observe(f); });
  } else { fills.forEach(function (f) { f.style.width = f.dataset.width + '%'; }); }

  /* ---------- Hero rotating word ---------- */
  var rotor = $('[data-rotor]');
  if (rotor) {
    var words = []; try { words = JSON.parse(rotor.dataset.rotor || '[]'); } catch (e) {}
    var wi = 0;
    if (words.length > 1) setInterval(function () { wi = (wi + 1) % words.length; rotor.textContent = words[wi]; rotor.classList.remove('is-anim'); void rotor.offsetWidth; rotor.classList.add('is-anim'); }, 2600);
  }

  /* ---------- Weight-loss feature: BMI tile ---------- */
  var bmiRoot = $('[data-bmi-tile]');
  if (bmiRoot) {
    var f = $('[data-bmi-ft]', bmiRoot), i = $('[data-bmi-in]', bmiRoot), w = $('[data-bmi-wt]', bmiRoot);
    var recalc = function () {
      var inches = Math.max(36, (Number(f.value) || 5) * 12 + (Number(i.value) || 0));
      var weight = Math.max(60, Number(w.value) || 180);
      var b = (703 * weight) / (inches * inches);
      var out = $('[data-bmi-out]', bmiRoot); out.textContent = b.toFixed(1);
      var band = b < 18.5 ? ['Underweight', 'chip--sky'] : b < 25 ? ['Healthy Weight', 'chip--lime'] : b < 30 ? ['Overweight', 'chip--peach'] : ['Obesity', 'chip--coral'];
      var chip = $('[data-bmi-band]', bmiRoot); chip.textContent = band[0]; chip.className = 'chip ' + band[1];
      var pct = Math.min(96, Math.max(4, ((b - 15) / 25) * 100));
      $('[data-bmi-dot]', bmiRoot).style.left = pct + '%';
      $('[data-bmi-note]', bmiRoot).textContent = b < 18.5 ? 'Below the healthy range. Labs and nutrition support are the best starting point.' : b < 25 ? 'Within the healthy range. Explore longevity and lab options to maintain results.' : b < 30 ? 'Adults at this BMI with a weight-related condition often qualify for GLP-1 care.' : 'You likely pre-qualify for FDA-approved GLP-1 treatment after a free physician visit.';
    };
    [f, i, w].forEach(function (el) { el.addEventListener('input', recalc); });
    recalc();
    $('[data-bmi-open]', bmiRoot).addEventListener('click', function () { openIntake('', 'eligible'); });
  }

  /* ---------- Video tile ---------- */
  $$('[data-video-toggle]').forEach(function (b) {
    b.addEventListener('click', function () {
      var v = $(b.dataset.videoToggle); if (!v) return;
      if (v.paused) { v.play(); b.textContent = 'Pause ❚❚'; } else { v.pause(); b.textContent = 'Play ▶'; }
    });
  });

  /* ---------- Weight-loss projection tile ---------- */
  var wl = $('[data-wl]');
  if (wl) {
    var wlWeight = Number(wl.dataset.start) || 210;
    var meds = $$('[data-med]', wl), activeMed = meds[0];
    var slider = $('[data-wl-slider]', wl);
    var paint = function () {
      var pct = Number(activeMed.dataset.pct), price = Number(activeMed.dataset.price), slug = activeMed.dataset.slug;
      var lose = Math.round(wlWeight * pct);
      $('[data-wl-lose]', wl).textContent = lose;
      $('[data-wl-start]', wl).textContent = 'Start: ' + wlWeight + ' lbs';
      $('[data-wl-goal]', wl).textContent = 'Goal: ~' + (wlWeight - lose) + ' lbs';
      $('[data-wl-value]', wl).textContent = wlWeight;
      var cta = $('[data-wl-cta]', wl);
      cta.dataset.slug = slug; cta.textContent = 'Start ' + activeMed.textContent.trim() + ' (' + money(price) + '/mo)';
      var fill = ((wlWeight - 125) / 275) * 100;
      slider.style.background = 'linear-gradient(90deg,#1fa465 ' + fill + '%,#e5e5ea ' + fill + '%)';
    };
    meds.forEach(function (m) { m.addEventListener('click', function () { activeMed = m; meds.forEach(function (x) { x.classList.toggle('is-on', x === m); }); paint(); }); });
    slider.addEventListener('input', function () { wlWeight = Number(slider.value); paint(); });
    slider.value = wlWeight; paint();
  }

  /* ---------- Treatment finder (archive) ---------- */
  var finder = $('[data-finder]');
  if (finder) {
    var cards = $$('.tcard', finder);
    var q = $('[data-f-q]', finder), sort = $('[data-f-sort]', finder), max = $('[data-f-max]', finder), form = $('[data-f-form]', finder), fda = $('[data-f-fda]', finder), count = $('[data-f-count]', finder), empty = $('[data-f-empty]', finder), grid = $('[data-f-grid]', finder), maxLabel = $('[data-f-max-label]', finder);
    var cat = 'all';
    var apply = function () {
      var needle = (q ? q.value : '').trim().toLowerCase();
      var mx = Number(max ? max.value : 600), fm = form ? form.value : 'all', onlyFda = fda && fda.classList.contains('is-on');
      var visible = cards.filter(function (c) {
        var ok = (cat === 'all' || c.dataset.cat === cat) && Number(c.dataset.price) <= mx && (fm === 'all' || c.dataset.form === fm) && (!onlyFda || c.dataset.fda === '1') && (!needle || c.dataset.search.indexOf(needle) !== -1);
        c.hidden = !ok; return ok;
      });
      var s = sort ? sort.value : 'popular';
      visible.sort(function (a, b) {
        if (s === 'price-asc') return Number(a.dataset.price) - Number(b.dataset.price);
        if (s === 'price-desc') return Number(b.dataset.price) - Number(a.dataset.price);
        if (s === 'az') return a.dataset.name.localeCompare(b.dataset.name);
        return Number(b.dataset.pop) - Number(a.dataset.pop);
      });
      visible.forEach(function (c) { grid.appendChild(c); });
      count.textContent = visible.length;
      if (empty) empty.hidden = visible.length !== 0;
      if (maxLabel) maxLabel.textContent = 'Up to $' + mx;
    };
    [q, sort, max, form].forEach(function (el) { if (el) el.addEventListener(el.tagName === 'INPUT' && el.type === 'text' ? 'input' : 'change', apply); });
    if (max) max.addEventListener('input', apply);
    if (fda) fda.addEventListener('click', function () { fda.classList.toggle('is-on'); apply(); });
    $$('[data-cat-pill]', finder).forEach(function (p) { p.addEventListener('click', function () { cat = p.dataset.catPill; $$('[data-cat-pill]', finder).forEach(function (x) { x.classList.toggle('is-on', x === p); }); apply(); }); });
    $$('[data-f-reset]', finder).forEach(function (reset) {
      reset.addEventListener('click', function () {
        if (q) q.value = '';
        if (form) form.value = 'all';
        if (max) { max.value = max.max; if (maxLabel) maxLabel.textContent = 'Up to $' + max.max; }
        if (sort) sort.value = 'popular';
        cat = 'all';
        if (fda) fda.classList.remove('is-on');
        $$('[data-cat-pill]', finder).forEach(function (x) { x.classList.toggle('is-on', x.dataset.catPill === 'all'); });
        apply();
      });
    });
    apply();
  }

  /* ---------- Flip pricing drawers ---------- */
  document.addEventListener('click', function (e) {
    var t = e.target.closest('[data-flip]');
    if (t) {
      e.preventDefault();
      var panel = document.getElementById(t.dataset.flip);
      if (panel) panel.classList.toggle('is-open');
      return;
    }
    var close = e.target.closest('[data-flip-close]');
    if (close) { var p = close.closest('.tcard-flip, .flip-panel'); if (p) p.classList.remove('is-open'); }
  });

  /* ---------- Carousels ---------- */
  $$('[data-carousel]').forEach(function (car) {
    var track = $('.carousel__track', car);
    var go = function (dir) { track.scrollBy({ left: dir * track.clientWidth * 0.8, behavior: 'smooth' }); };
    var prev = $('[data-carousel-prev]', car), next = $('[data-carousel-next]', car);
    if (prev) prev.addEventListener('click', function () { go(-1); });
    if (next) next.addEventListener('click', function () { go(1); });
  });

  /* ---------- FAQ accordion + search ---------- */
  $$('.faq-item__q').forEach(function (q) {
    q.addEventListener('click', function () { var item = q.closest('.faq-item'); var open = !item.classList.contains('is-open'); item.classList.toggle('is-open', open); q.setAttribute('aria-expanded', String(open)); });
  });
  var faqSearch = $('[data-faq-search]');
  if (faqSearch) faqSearch.addEventListener('input', function () {
    var needle = faqSearch.value.trim().toLowerCase();
    $$('.faq-item').forEach(function (item) { item.hidden = needle && item.textContent.toLowerCase().indexOf(needle) === -1; });
  });

  /* ---------- Single treatment: plan widget ---------- */
  var planWidget = $('[data-plan-widget]');
  if (planWidget) {
    var planBtns = $$('[data-plan-choice]', planWidget);
    var fsaSwitch = $('[data-fsa-toggle]', planWidget);
    var fsaDot = $('[data-fsa]', planWidget);
    var totalEl = $('[data-plan-total]', planWidget);
    var currentPlan = planBtns[0];
    var fsa = false;
    var renderTotal = function () {
      var v = Number(currentPlan.dataset.monthly);
      if (fsa) v = Math.round(v * 0.72);
      totalEl.textContent = money(v) + '/mo';
      $$('[data-plan-price]', planWidget).forEach(function (el) { var base = Number(el.dataset.monthly); el.textContent = money(fsa ? Math.round(base * 0.72) : base) + '/mo'; });
      $('[data-plan-fsa-note]', planWidget).textContent = fsa ? 'Estimated effective cost after ~28% HSA/FSA pre-tax savings' : 'Transparent self-pay rate';
    };
    planBtns.forEach(function (b) { b.addEventListener('click', function () { currentPlan = b; planBtns.forEach(function (x) { x.classList.toggle('is-selected', x === b); }); renderTotal(); }); });
    if (fsaSwitch) fsaSwitch.addEventListener('click', function () { fsa = !fsa; if (fsaDot) fsaDot.classList.toggle('is-on', fsa); renderTotal(); });
    planBtns[0].classList.add('is-selected');
    renderTotal();
  }

  /* ---------- Pricing matrix toggles ---------- */
  var priceRoot = $('[data-price-matrix]');
  if (priceRoot) {
    var mode = '3m', fsaG = false;
    var paintPrices = function () {
      $$('[data-price-val]', priceRoot).forEach(function (el) {
        var v = mode === '3m' ? Number(el.dataset.quarterly) : Number(el.dataset.monthly);
        if (fsaG) v = Math.round(v * 0.72);
        el.textContent = '$' + v;
      });
    };
    $$('[data-price-mode]', priceRoot).forEach(function (b) { b.addEventListener('click', function () { mode = b.dataset.priceMode; $$('[data-price-mode]', priceRoot).forEach(function (x) { x.classList.toggle('is-on', x === b); }); paintPrices(); }); });
    var fsaBtn = $('[data-price-fsa]', priceRoot);
    if (fsaBtn) fsaBtn.addEventListener('click', function () { fsaG = !fsaG; fsaBtn.classList.toggle('is-on', fsaG); fsaBtn.textContent = fsaG ? '✓ HSA/FSA ~28% savings on' : 'Simulate HSA/FSA savings'; paintPrices(); });
    paintPrices();
  }

  /* ---------- Health calculators ---------- */
  var calcRoot = $('[data-calc]');
  if (calcRoot) {
    var cs = { tab: 'bmi', sex: 'female', height: 66, weight: 204, age: 38, activity: 1.375, deficit: 500 };
    var tabs = $$('[data-calc-tab]', calcRoot);
    var render = function () {
      var kg = cs.weight * 0.453592, cm = cs.height * 2.54;
      var bmiV = (703 * cs.weight) / (cs.height * cs.height);
      var bmr = Math.round(10 * kg + 6.25 * cm - 5 * cs.age + (cs.sex === 'male' ? 5 : -161));
      var tdee = Math.round(bmr * cs.activity);
      var target = Math.max(1200, tdee - cs.deficit);
      var ideal = Math.min(cs.weight, Math.round((23 * cs.height * cs.height) / 703));
      var protein = Math.round(ideal * 0.95);
      var fat = Math.round((target * 0.28) / 9);
      var carbs = Math.max(60, Math.round((target - protein * 4 - fat * 9) / 4));
      var primary = { bmi: [bmiV.toFixed(1), 'BMI', bmiV >= 27 ? 'Pre-qualifies for physician GLP-1 evaluation' : 'Within wellness & longevity range'],
        bmr: [bmr.toLocaleString(), 'kcal / day', 'Calories your body burns at complete rest (Mifflin-St Jeor)'],
        tdee: [tdee.toLocaleString(), 'kcal / day', 'Estimated daily maintenance burn including activity'],
        calorie: [target.toLocaleString(), 'kcal / day', 'Includes a ' + cs.deficit + ' kcal/day deficit'],
        protein: [protein + 'g', 'protein / day', 'Protects lean muscle while on GLP-1 therapy'],
        carb: [carbs + 'g', 'carbs / day', 'Balanced carb budget paired with protein and healthy fats'] }[cs.tab];
      $('[data-calc-big]', calcRoot).innerHTML = primary[0] + '<small>' + primary[1] + '</small>';
      $('[data-calc-note]', calcRoot).textContent = primary[2];
      $('[data-m-bmr]', calcRoot).textContent = bmr + ' kcal';
      $('[data-m-tdee]', calcRoot).textContent = tdee + ' kcal';
      $('[data-m-target]', calcRoot).textContent = target + ' kcal';
      $('[data-m-protein]', calcRoot).textContent = protein + 'g';
      $('[data-m-carbs]', calcRoot).textContent = carbs + 'g';
      $('[data-m-fat]', calcRoot).textContent = fat + 'g';
      $('[data-calc-h-val]', calcRoot).textContent = Math.floor(cs.height / 12) + '′ ' + (cs.height % 12) + '″ (' + Math.round(cm) + ' cm)';
      $('[data-calc-w-val]', calcRoot).textContent = cs.weight + ' lbs (' + Math.round(kg) + ' kg)';
      $('[data-calc-a-val]', calcRoot).textContent = cs.age + ' years';
      var rec = bmiV >= 30 ? 'tirzepatide' : bmiV >= 27 ? 'semaglutide' : (cs.tab === 'protein' ? 'sermorelin' : 'nad-injection');
      cs.rec = rec;
      var recT = bySlug[rec];
      if (recT) { $('[data-calc-rec]', calcRoot).textContent = recT.name + ' · From ' + money(recT.price) + '/mo'; $('[data-calc-rec-btn]', calcRoot).dataset.slug = rec; }
      $('[data-calc-summary]', calcRoot).value = 'BMI ' + bmiV.toFixed(1) + ', TDEE ' + tdee + ' kcal, Target ' + target + ' kcal, Protein ' + protein + 'g, Carbs ' + carbs + 'g';
      $('[data-calc-payload]', calcRoot).value = JSON.stringify({ bmi: bmiV.toFixed(1), bmr: bmr, tdee: tdee, target: target, protein: protein, carbs: carbs, rec: rec, tab: cs.tab });
      var sliderFill = function (el, min, max) { var p = ((Number(el.value) - min) / (max - min)) * 100; el.style.background = 'linear-gradient(90deg,#111413 ' + p + '%,#e5e5ea ' + p + '%)'; };
      sliderFill($('[data-calc-h]', calcRoot), 54, 80); sliderFill($('[data-calc-w]', calcRoot), 105, 400); sliderFill($('[data-calc-a]', calcRoot), 18, 80);
    };
    tabs.forEach(function (t) { t.addEventListener('click', function () { cs.tab = t.dataset.calcTab; tabs.forEach(function (x) { x.classList.toggle('is-on', x === t); }); render(); }); });
    $$('[data-calc-sex]', calcRoot).forEach(function (b) { b.addEventListener('click', function () { cs.sex = b.dataset.calcSex; $$('[data-calc-sex]', calcRoot).forEach(function (x) { x.classList.toggle('is-on', x === b); }); render(); }); });
    var bind = function (sel, key, conv) { var el = $(sel, calcRoot); el.addEventListener('input', function () { cs[key] = conv ? conv(el.value) : Number(el.value); render(); }); };
    bind('[data-calc-h]', 'height'); bind('[data-calc-w]', 'weight'); bind('[data-calc-a]', 'age');
    $('[data-calc-act]', calcRoot).addEventListener('change', function (e) { cs.activity = Number(e.target.value); render(); });
    $('[data-calc-def]', calcRoot).addEventListener('change', function (e) { cs.deficit = Number(e.target.value); render(); });
    var saveForm = $('[data-calc-save]', calcRoot);
    saveForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var email = saveForm.querySelector('input[type=email]').value.trim();
      var msg = $('[data-calc-msg]', calcRoot);
      if (!isEmail(email)) { msg.textContent = cfg.strings.badEmail; msg.hidden = false; return; }
      var p = JSON.parse($('[data-calc-payload]', calcRoot).value);
      var body = new FormData();
      body.append('action', 'wla_save_plan'); body.append('nonce', cfg.nonce); body.append('email', email);
      body.append('calculator_type', p.tab); body.append('bmi', p.bmi); body.append('bmr', p.bmr); body.append('tdee', p.tdee);
      body.append('target_calories', p.target); body.append('protein_grams', p.protein); body.append('recommended_slug', p.rec);
      body.append('summary', $('[data-calc-summary]', calcRoot).value);
      fetch(cfg.ajaxUrl, { method: 'POST', body: body, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (res) {
        msg.hidden = false;
        if (res.success) { msg.textContent = cfg.strings.saved; msg.style.color = 'var(--lime)'; }
        else { msg.textContent = res.data && res.data.message ? res.data.message : cfg.strings.error; }
      });
    });
    render();
  }

  /* ---------- NAD slide flips ---------- */
  /* handled by generic [data-flip] delegation above */

  /* ---------- Subscribe form ---------- */
  $$('[data-subscribe]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var email = form.querySelector('input[type=email]').value.trim();
      var msg = form.parentNode.querySelector('[data-sub-msg]');
      if (!isEmail(email)) { msg.textContent = cfg.strings.badEmail; msg.hidden = false; return; }
      var body = new FormData(); body.append('action', 'wla_subscribe'); body.append('nonce', cfg.nonce); body.append('email', email); body.append('source', form.dataset.source || 'footer');
      fetch(cfg.ajaxUrl, { method: 'POST', body: body, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (res) {
        msg.hidden = false; msg.textContent = res.success ? res.data.message : (res.data && res.data.message) || cfg.strings.error;
        if (res.success) form.reset();
      });
    });
  });

  /* ---------- Member story form ---------- */
  var reviewForm = $('[data-review-form]');
  if (reviewForm) {
    var stars = 5;
    $$('[data-star]', reviewForm).forEach(function (s) { s.addEventListener('click', function () { stars = Number(s.dataset.star); $$('[data-star]', reviewForm).forEach(function (x) { x.style.color = Number(x.dataset.star) <= stars ? 'var(--brand)' : 'var(--ink-33)'; }); }); });
    reviewForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var msg = $('[data-review-msg]', reviewForm);
      var rc = reviewForm.querySelector('[name="consent"]');
      if (rc && !rc.checked) {
        msg.hidden = false; msg.className = 'alert alert--error';
        msg.textContent = (cfg.strings && cfg.strings.reviewConsent) || 'Please confirm you have permission to share this story.';
        return;
      }
      var body = new FormData(reviewForm);
      body.append('action', 'wla_submit_review'); body.append('nonce', cfg.nonce); body.append('rating', stars);
      body.append('treatment_slug', reviewForm.dataset.slug || body.get('treatment_slug') || '');
      fetch(cfg.ajaxUrl, { method: 'POST', body: body, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (res) {
        msg.hidden = false;
        if (res.success) { msg.className = 'alert alert--ok'; msg.textContent = (cfg.strings && cfg.strings.reviewSent) || 'Thank you — your story has been submitted for review.'; reviewForm.reset(); }
        else { msg.className = 'alert alert--error'; msg.textContent = res.data && res.data.message ? res.data.message : cfg.strings.error; }
      });
    });
  }
  $$('[data-open-review]').forEach(function (b) { b.addEventListener('click', function () { openModal($('#wla-review')); }); });

  /* ---------- Helpers ---------- */
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }

  /* Open saved/intake from the banner CTA without a treatment */
  $$('[data-banner-cta]').forEach(function (b) { b.addEventListener('click', function () { openIntake(b.dataset.slug || '', 'order'); }); });
})();
