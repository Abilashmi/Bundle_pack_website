/* BRIX AI: Bundles & Upsells — site interactions.
   Every page reads fully without this file. */
(() => {
  'use strict';

  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const desktop = () => window.innerWidth > 960;
  const restartAnim = (el, cls) => { el.classList.remove(cls); void el.offsetWidth; el.classList.add(cls); };

  /** Arrow-key navigation for radio groups. */
  const arrowNav = (e, i, n, go) => {
    let j = null;
    if (e.key === 'ArrowRight' || e.key === 'ArrowDown') j = (i + 1) % n;
    else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') j = (i - 1 + n) % n;
    else if (e.key === 'Home') j = 0;
    else if (e.key === 'End') j = n - 1;
    if (j !== null) { e.preventDefault(); go(j); }
  };

  /* ---------- Header, mobile nav, Resources menu ---------- */
  function header() {
    const head = $('[data-header]');
    if (!head) return;
    const onScroll = () => head.classList.toggle('is-scrolled', window.scrollY > 8);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    const nav = $('[data-nav]');
    const toggle = $('[data-nav-toggle]');
    const setNav = (open) => {
      nav.classList.toggle('is-open', open);
      toggle.setAttribute('aria-expanded', String(open));
      toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
      document.body.classList.toggle('nav-open', open);
    };
    toggle.addEventListener('click', () => setNav(!nav.classList.contains('is-open')));
    $$('a', nav).forEach((a) => a.addEventListener('click', () => setNav(false)));
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) { setNav(false); toggle.focus(); }
    });
    window.addEventListener('resize', () => { if (desktop() && nav.classList.contains('is-open')) setNav(false); });

    $$('[data-menu]').forEach((item) => {
      const btn = $('[data-menu-toggle]', item);
      let closeTimer = 0;
      const set = (open) => { item.classList.toggle('is-open', open); btn.setAttribute('aria-expanded', String(open)); };
      btn.addEventListener('click', (e) => { e.stopPropagation(); set(!item.classList.contains('is-open')); });
      if (finePointer) {
        item.addEventListener('mouseenter', () => { clearTimeout(closeTimer); if (desktop()) set(true); });
        item.addEventListener('mouseleave', () => { closeTimer = setTimeout(() => { if (desktop()) set(false); }, 180); });
      }
      item.addEventListener('keydown', (e) => { if (e.key === 'Escape' && item.classList.contains('is-open')) { e.stopPropagation(); set(false); btn.focus(); } });
      item.addEventListener('focusout', (e) => { if (desktop() && !item.contains(e.relatedTarget)) set(false); });
      document.addEventListener('click', (e) => { if (desktop() && !item.contains(e.target)) set(false); });
    });
  }

  /* ---------- Gentle scroll reveals (GSAP) ---------- */
  function reveals() {
    if (reduce || !window.gsap || !window.ScrollTrigger) return;
    const { gsap, ScrollTrigger } = window;
    gsap.registerPlugin(ScrollTrigger);
    const els = $$('.reveal');
    const fold = window.innerHeight * 0.92;
    els.forEach((el) => { if (el.getBoundingClientRect().top > fold) gsap.set(el, { y: 20, opacity: 0 }); });
    ScrollTrigger.batch(els, {
      start: 'top 92%',
      once: true,
      onEnter: (batch) => gsap.to(batch, { y: 0, opacity: 1, duration: 0.6, ease: 'power2.out', stagger: 0.06, overwrite: true, clearProps: 'transform,opacity' }),
    });
  }

  /* ---------- Live widget demo: one shared cart with a rewards progress bar ---------- */
  function demo() {
    const dataEl = $('#demo-data');
    if (!dataEl) return;
    const D = JSON.parse(dataEl.textContent);
    const P = D.products;
    const R = D.rewards;
    const tiers = R.tiers;
    const maxAt = tiers[tiers.length - 1].at;
    const shipTier = tiers.find((t) => t.type === 'shipping');
    const giftTier = tiers.find((t) => t.type === 'gift');
    const discTier = tiers.find((t) => t.type === 'discount');
    const fmt = (n) => `${D.currency}${(Math.round(n * 100) / 100).toFixed(2)}`;
    const round2 = (n) => Math.round(n * 100) / 100;
    const lower = (s) => s.charAt(0).toLowerCase() + s.slice(1);
    const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const svg = (id) => `<svg class="ic" aria-hidden="true" focusable="false"><use href="#${id}"/></svg>`;
    const KEY = 'brix-demo-v2';

    const lineFor = (h) => ({ id: h, title: P[h].title, sub: P[h].type, imgs: [P[h].img], unit: P[h].price, compare: P[h].price, qty: 1 });
    const fresh = () => ({ lines: D.cart.start.map(lineFor), touched: false });
    let state = null;
    try { state = JSON.parse(sessionStorage.getItem(KEY)); } catch (err) { state = null; }
    if (!state || !Array.isArray(state.lines)) state = fresh();
    const save = () => { try { sessionStorage.setItem(KEY, JSON.stringify(state)); } catch (err) { /* private mode */ } };

    /* Totals, with rewards applied */
    const calc = () => {
      const m = state.lines.reduce((t, l) => ({ sub: t.sub + l.unit * l.qty, cmp: t.cmp + l.compare * l.qty, n: t.n + l.qty }), { sub: 0, cmp: 0, n: 0 });
      const on = tiers.map((t) => m.sub >= t.at - 0.001);
      const next = tiers.find((t, i) => !on[i]) || null;
      const ship = shipTier && m.sub >= shipTier.at ? 0 : R.shipping;
      const disc = discTier && m.sub >= discTier.at ? round2(m.sub * discTier.value / 100) : 0;
      const gift = giftTier && m.sub >= giftTier.at ? P[giftTier.product] : null;
      const total = round2(m.sub - disc + ship);
      const saved = round2((m.cmp - m.sub) + disc + (ship === 0 ? R.shipping : 0) + (gift ? gift.price : 0));
      return { sub: round2(m.sub), n: m.n + (gift ? 1 : 0), on, next, ship, disc, gift, total, saved };
    };

    /* Rendering helpers */
    const lineHTML = (l, isNew) => {
      const imgs = l.imgs.slice(0, 3).map((src) => `<img src="${esc(src)}" alt="" width="48" height="60" loading="lazy">`).join('');
      const was = l.compare > l.unit + 0.001 ? `<s>${fmt(l.compare * l.qty)}</s>` : '';
      return `<li class="dline${isNew ? ' is-new' : ''}">
        <span class="dline__img${l.imgs.length > 1 ? ' dline__img--stack' : ''}">${imgs}</span>
        <span class="dline__info"><b>${esc(l.title)}</b><small>${esc(l.sub)}</small>
          <span class="dqty"><button type="button" data-dc-dec="${esc(l.id)}" aria-label="Remove one ${esc(l.title)}">−</button><span>${l.qty}</span><button type="button" data-dc-inc="${esc(l.id)}" aria-label="Add one more ${esc(l.title)}">+</button></span>
        </span>
        <span class="dline__price">${was}<b>${fmt(l.unit * l.qty)}</b></span>
        <button class="dline__x" type="button" data-dc-remove="${esc(l.id)}" aria-label="Remove ${esc(l.title)}">${svg('i-x')}</button>
      </li>`;
    };
    const giftHTML = (g, isNew) => `<li class="dline dline--gift${isNew ? ' is-new' : ''}">
        <span class="dline__img"><img src="${esc(g.img)}" alt="" width="48" height="60" loading="lazy"></span>
        <span class="dline__info"><b>${esc(g.title)}</b><small>${esc(g.type)}</small><span class="dline__tag">${svg('i-gift')}Free gift</span></span>
        <span class="dline__price"><s>${fmt(g.price)}</s><b>Free</b></span><span></span>
      </li>`;
    const message = (c, newly) => {
      const goal = c.next ? `add <b>${fmt(c.next.at - c.sub)}</b> more to unlock <b>${esc(lower(c.next.label))}</b>` : '';
      const fresh = tiers.filter((t, i) => newly[i]);
      if (fresh.length) {
        const t = fresh[fresh.length - 1];
        const what = t.type === 'gift' ? `Free gift unlocked: ${esc(P[t.product].title)} is in your cart.` : `${esc(t.label)} unlocked.`;
        return { html: `<b>${what}</b>${goal ? ` Now ${goal}.` : ' Every reward is yours.'}`, win: true };
      }
      if (!c.next) return { html: '<b>Every reward unlocked.</b> Free shipping, a free gift and 10% off.', win: true };
      return { html: goal.charAt(0).toUpperCase() + goal.slice(1), win: false };
    };
    const COLORS = ['#7040D8', '#B8A1FF', '#15803D', '#F5B84B', '#E59AAE'];
    const burst = (node) => {
      if (reduce) return;
      const b = document.createElement('span');
      b.className = 'rw__burst';
      b.innerHTML = Array.from({ length: 10 }, (_, i) => `<i style="--a:${i * 36}deg;--c:${COLORS[i % COLORS.length]}"></i>`).join('');
      node.appendChild(b);
      setTimeout(() => b.remove(), 900);
    };
    const tween = (el, to) => {
      const from = el.dataset.v !== undefined ? Number(el.dataset.v) : to;
      el.dataset.v = String(to);
      if (reduce || Math.abs(from - to) < 0.005) { el.textContent = fmt(to); return; }
      restartAnim(el, 'is-bump');
      const t0 = performance.now();
      const step = (now) => {
        // rAF timestamps can be a little earlier than t0, so clamp at both ends.
        const p = Math.max(0, Math.min(1, (now - t0) / 450));
        el.textContent = fmt(p >= 1 ? to : from + (to - from) * (1 - Math.pow(1 - p, 3)));
        if (p < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
      // If frames are paused (background tab), still land on the right number.
      setTimeout(() => { if (el.dataset.v === String(to)) el.textContent = fmt(to); }, 520);
    };

    let prevOn = null;
    let newestId = null;
    const renderCarts = () => {
      const c = calc();
      const newly = prevOn ? c.on.map((v, i) => v && !prevOn[i]) : c.on.map(() => false);
      const giftIsNew = giftTier ? newly[tiers.indexOf(giftTier)] : false;
      const inCart = new Set(state.lines.map((l) => l.id));
      const ups = D.cart.upsell.filter((h) => !inCart.has(h)).slice(0, 2);
      const msg = message(c, newly);
      const anyNew = newly.some(Boolean);

      $$('[data-demo-cart]').forEach((cart) => {
        cart.classList.toggle('is-touched', state.touched);
        // The free gift sits at the top of the list so shoppers see it arrive.
        const lines = (c.gift ? giftHTML(c.gift, giftIsNew) : '') + state.lines.map((l) => lineHTML(l, l.id === newestId)).join('');
        const list = $('[data-dc-lines]', cart);
        list.innerHTML = lines || '<li class="dcart__empty">Your cart is empty. <button type="button" class="link-btn" data-dc-reset>Restore the demo cart</button></li>';
        // Scroll the list (not the page) to the line that just arrived.
        const fresh = giftIsNew ? list.firstElementChild : $('.dline.is-new', list);
        if (fresh) list.scrollTop = Math.max(0, fresh.offsetTop - list.offsetTop - 6);
        $('[data-dc-count]', cart).textContent = `${c.n} ${c.n === 1 ? 'item' : 'items'}`;

        $('[data-rw-fill]', cart).style.width = `${Math.min(c.sub / maxAt, 1) * 100}%`;
        $$('[data-rw-node]', cart).forEach((node, i) => {
          node.classList.toggle('is-on', c.on[i]);
          if (newly[i]) { if (!reduce) restartAnim(node, 'is-pop'); burst(node); }
        });
        $$('[data-rw-label]', cart).forEach((li, i) => li.classList.toggle('is-on', c.on[i]));
        const m = $('[data-rw-msg]', cart);
        m.innerHTML = msg.html;
        m.classList.toggle('is-win', msg.win);
        if (anyNew && !reduce) restartAnim(m, 'is-flash');

        $('[data-dc-upsell]', cart).hidden = ups.length === 0;
        $('[data-dc-rail]', cart).innerHTML = ups.map((h) => {
          const unlocks = c.next && c.sub + P[h].price >= c.next.at - 0.001;
          const hint = unlocks ? `<em class="dup__hint">${svg(c.next.icon)}Unlocks ${esc(lower(c.next.label))}</em>` : '';
          return `<div class="dup"><img src="${esc(P[h].img)}" alt="" width="40" height="50" loading="lazy"><span class="dup__t"><b>${esc(P[h].title)}</b><small>${fmt(P[h].price)}</small>${hint}</span><button class="dbtn dbtn--sm" type="button" data-dc-add="${esc(h)}">+ Add</button></div>`;
        }).join('');

        $('[data-dc-sub]', cart).textContent = fmt(c.sub);
        $('[data-dc-disc-row]', cart).hidden = c.disc === 0;
        if (discTier) $('[data-dc-disc-label]', cart).textContent = `${discTier.label} reward`;
        $('[data-dc-disc]', cart).textContent = `−${fmt(c.disc)}`;
        $('[data-dc-ship]', cart).innerHTML = c.ship === 0 ? `<s>${fmt(R.shipping)}</s><span class="is-free">Free</span>` : fmt(c.ship);
        const shipNote = $('[data-dc-shipnote]', cart);
        shipNote.textContent = c.ship === 0 ? 'Free shipping' : `incl. ${fmt(c.ship)} shipping`;
        shipNote.classList.toggle('is-free', c.ship === 0);
        tween($('[data-dc-total]', cart), c.total);
        $('[data-dc-checkout-total]', cart).textContent = fmt(c.total);
        const saved = $('[data-dc-saved]', cart);
        saved.hidden = c.saved < 0.005;
        $('b', saved).textContent = fmt(c.saved);
      });
      prevOn = c.on;
    };

    const commit = () => { save(); renderCarts(); newestId = null; };
    const add = (line) => {
      const ex = state.lines.find((l) => l.id === line.id);
      if (ex) ex.qty = Math.min(ex.qty + line.qty, 99);
      else state.lines.push(line);
      newestId = line.id;
      state.touched = true;
      commit();
    };
    const setQty = (id, q) => {
      const l = state.lines.find((x) => x.id === id);
      if (!l) return;
      if (q <= 0) state.lines = state.lines.filter((x) => x.id !== id);
      else l.qty = Math.min(q, 99);
      state.touched = true;
      commit();
    };
    const flash = (btn, label) => {
      if (btn.dataset.flashing) return;
      btn.dataset.flashing = '1';
      const html = btn.innerHTML;
      btn.classList.add('is-added');
      btn.innerHTML = `${svg('i-check')}${esc(label)}`;
      setTimeout(() => { btn.innerHTML = html; btn.classList.remove('is-added'); delete btn.dataset.flashing; }, 1500);
    };

    /* Cart controls (delegated, so re-rendered buttons keep working) */
    document.addEventListener('click', (e) => {
      const t = e.target.closest('[data-dc-add],[data-dc-inc],[data-dc-dec],[data-dc-remove],[data-dc-checkout],[data-dc-reset]');
      if (!t) return;
      const cart = t.closest('[data-demo-cart]');
      let refocus = null;
      if (t.dataset.dcAdd) {
        add(lineFor(t.dataset.dcAdd));
        refocus = '[data-dc-add], [data-dc-checkout]';
      } else if (t.dataset.dcInc) {
        const l = state.lines.find((x) => x.id === t.dataset.dcInc);
        if (l) setQty(l.id, l.qty + 1);
        refocus = `[data-dc-inc="${t.dataset.dcInc}"]`;
      } else if (t.dataset.dcDec) {
        const l = state.lines.find((x) => x.id === t.dataset.dcDec);
        if (l) setQty(l.id, l.qty - 1);
        refocus = `[data-dc-dec="${t.dataset.dcDec}"], [data-dc-checkout]`;
      } else if (t.dataset.dcRemove) {
        setQty(t.dataset.dcRemove, 0);
        refocus = '[data-dc-checkout]';
      } else if ('dcReset' in t.dataset) {
        state = fresh();
        commit();
        refocus = '[data-dc-checkout]';
      } else if (cart) {
        const note = $('[data-dc-note]', cart);
        note.hidden = false;
        clearTimeout(Number(note.dataset.t));
        note.dataset.t = String(setTimeout(() => { note.hidden = true; }, 4000));
      }
      if (refocus && cart) $(refocus, cart)?.focus();
    });

    /* Offer countdown, like the real cart drawer. Restarts at zero. */
    let remaining = R.timer;
    setInterval(() => {
      remaining = remaining <= 0 ? R.timer : remaining - 1;
      const txt = `${String(Math.floor(remaining / 60)).padStart(2, '0')}:${String(remaining % 60).padStart(2, '0')}`;
      $$('[data-rw-timer]').forEach((el) => { el.textContent = txt; });
    }, 1000);

    /* Bundle builder */
    const bw = $('[data-demo-bundle]');
    if (bw) {
      const steps = D.bundle.steps;
      const disc = D.bundle.discount;
      let picks = steps.map(() => null);
      const opts = $$('[data-db-pick]', bw);
      const slots = $$('[data-db-slot]', bw);
      const addBtn = $('[data-db-add]', bw);
      const count = $('[data-db-count]', bw);
      const total = $('[data-db-total]', bw);
      const cmp = $('[data-db-compare]', bw);
      const note = $('[data-db-note]', bw);
      const render = () => {
        opts.forEach((o) => o.setAttribute('aria-pressed', String(picks[Number(o.dataset.dbPick)] === o.dataset.handle)));
        slots.forEach((s, i) => {
          const h = picks[i];
          s.classList.toggle('is-full', Boolean(h));
          s.innerHTML = h ? `<img src="${esc(P[h].img)}" alt="${esc(P[h].title)}" width="40" height="50">` : `<span>${i + 1}</span>`;
        });
        const n = picks.filter(Boolean).length;
        const done = n === steps.length;
        const sum = picks.reduce((s, h) => s + (h ? P[h].price : 0), 0);
        count.textContent = `${n} of ${steps.length} picked`;
        count.classList.toggle('is-done', done);
        total.textContent = fmt(done ? round2(sum * (1 - disc / 100)) : sum);
        cmp.hidden = !done;
        cmp.textContent = fmt(sum);
        note.textContent = done ? `${disc}% bundle discount applied` : `Pick ${steps.length - n} more to save ${disc}%`;
        note.classList.toggle('is-on', done);
        addBtn.disabled = !done;
      };
      opts.forEach((o) => o.addEventListener('click', () => {
        const i = Number(o.dataset.dbPick);
        picks[i] = picks[i] === o.dataset.handle ? null : o.dataset.handle;
        render();
      }));
      addBtn.addEventListener('click', () => {
        const sum = picks.reduce((s, h) => s + P[h].price, 0);
        add({ id: `bundle:${picks.join('+')}`, title: D.bundle.name, sub: picks.map((h) => P[h].title).join(' + '), imgs: picks.map((h) => P[h].img), unit: round2(sum * (1 - disc / 100)), compare: sum, qty: 1 });
        flash(addBtn, 'Added to cart');
      });
      render();
    }

    /* Packs */
    const pw = $('[data-demo-packs]');
    if (pw) {
      const tierEls = $$('[data-tier]', pw);
      const p = P[D.packs.product];
      let sel = 0;
      const render = () => {
        tierEls.forEach((t, i) => { t.setAttribute('aria-checked', String(i === sel)); t.tabIndex = i === sel ? 0 : -1; });
        $('[data-dp-total]', pw).textContent = fmt(D.packs.tiers[sel].price);
      };
      tierEls.forEach((t, i) => {
        t.addEventListener('click', () => { sel = i; render(); });
        t.addEventListener('keydown', (e) => arrowNav(e, i, tierEls.length, (j) => { sel = j; render(); tierEls[j].focus(); }));
      });
      $('[data-dp-add]', pw).addEventListener('click', (e) => {
        const tier = D.packs.tiers[sel];
        add({ id: `pack:${D.packs.product}:${tier.qty}`, title: p.title, sub: tier.qty === 1 ? p.type : `${p.type}, pack of ${tier.qty}`, imgs: [p.img], unit: tier.price, compare: round2(p.price * tier.qty), qty: 1 });
        flash(e.currentTarget, 'Added to cart');
      });
      render();
    }

    /* Frequently bought together */
    const fw = $('[data-demo-fbt]');
    if (fw) {
      $$('[data-fbt-add]', fw).forEach((b) => b.addEventListener('click', () => {
        add(lineFor(b.dataset.fbtAdd));
        b.classList.add('is-added');
        setTimeout(() => b.classList.remove('is-added'), 1500);
      }));
    }

    /* AI offer assistant: a scripted chat that builds offers from the sample catalog */
    const chat = $('[data-demo-chat]');
    if (chat) {
      const A = D.ai;
      const G = A.groups;
      const log = $('[data-chat-log]', chat);
      const form = $('[data-chat-form]', chat);
      const input = $('[data-chat-input]', chat);
      const sendBtn = $('.chat__send', chat);
      const chipsBox = $('[data-chat-chips]', chat);
      const creditsEl = $('[data-chat-credits]', chat);
      const offers = [];
      let credits = A.credits;
      let offer = null;
      let busy = false;
      const wait = (ms) => new Promise((r) => setTimeout(r, reduce ? 0 : ms));
      const clamp = (n, lo, hi) => Math.max(lo, Math.min(hi, n));
      const scroll = () => { log.scrollTop = log.scrollHeight; };

      const bubble = (who, html) => {
        const el = document.createElement('div');
        el.className = `cm cm--${who}`;
        el.innerHTML = `${who === 'ai' ? `<span class="cm__av">${svg('i-spark')}</span>` : ''}<div class="cm__stack"><div class="cm__b">${html}</div></div>`;
        log.appendChild(el);
        scroll();
        return el;
      };
      const typing = () => {
        const el = document.createElement('div');
        el.className = 'cm cm--ai is-typing';
        el.innerHTML = `<span class="cm__av">${svg('i-spark')}</span><div class="cm__b"><i></i><i></i><i></i></div>`;
        log.appendChild(el);
        scroll();
        return el;
      };
      // Write the reply word by word, then swap in the formatted version.
      const stream = (el, html) => new Promise((done) => {
        const b = $('.cm__b', el);
        const tmp = document.createElement('div');
        tmp.innerHTML = html;
        const words = tmp.textContent.split(' ');
        if (reduce) { b.innerHTML = html; scroll(); done(); return; }
        let i = 0;
        const t = setInterval(() => {
          i += 1;
          b.textContent = words.slice(0, i).join(' ');
          scroll();
          if (i >= words.length) { clearInterval(t); b.innerHTML = html; scroll(); done(); }
        }, 32);
      });

      const priceOf = (o) => {
        const full = o.kind === 'pack' ? P[o.items[0]].price * o.qty : o.items.reduce((s, h) => s + P[h].price, 0);
        return { full: round2(full), now: round2(full * (1 - o.discount / 100)) };
      };
      const offerHTML = (o, idx) => {
        const p = priceOf(o);
        const pics = (o.kind === 'pack' ? Array(Math.min(o.qty, 3)).fill(o.items[0]) : o.items)
          .map((h) => `<img src="${esc(P[h].img)}" alt="" width="44" height="55">`).join('');
        const meta = o.kind === 'pack' ? `Pack of ${o.qty}` : `${o.items.length} products`;
        const list = o.kind === 'pack' ? `${P[o.items[0]].title}, ${P[o.items[0]].type}` : o.items.map((h) => P[h].title).join(' + ');
        return `<div class="offer"><span class="offer__imgs">${pics}</span><span class="offer__info"><b>${esc(o.name)}</b><small>${meta} · ${o.discount}% off</small><small class="offer__items">${esc(list)}</small><span class="offer__price"><b>${fmt(p.now)}</b> <s>${fmt(p.full)}</s><span class="offer__tag">Save ${fmt(p.full - p.now)}</span></span></span><button type="button" class="dbtn dbtn--sm" data-offer-add="${idx}">Add to cart</button></div>`;
      };
      const reply = async (html, o) => {
        const el = bubble('ai', '');
        await stream(el, html);
        if (o) {
          const idx = offers.push({ ...o, items: o.items.slice() }) - 1;
          $('.cm__stack', el).insertAdjacentHTML('beforeend', offerHTML(o, idx));
          scroll();
        }
      };
      const setChips = (list) => {
        chipsBox.innerHTML = list.map((t) => `<button type="button" class="chip-ai" data-chat-chip>${esc(t)}</button>`).join('');
      };
      const setBusy = (on) => {
        busy = on;
        sendBtn.disabled = on || credits <= 0;
        input.disabled = credits <= 0;
        $$('[data-chat-chip]', chipsBox).forEach((c) => { c.disabled = on || credits <= 0; });
      };

      const addOffer = (o, btn) => {
        const p = priceOf(o);
        const id = `ai:${o.kind}:${o.items.join('+')}:${o.qty || 1}:${o.discount}`;
        if (o.kind === 'pack') {
          add({ id, title: P[o.items[0]].title, sub: `${P[o.items[0]].type}, pack of ${o.qty}`, imgs: [P[o.items[0]].img], unit: p.now, compare: p.full, qty: 1 });
        } else {
          add({ id, title: o.name, sub: o.items.map((h) => P[h].title).join(' + '), imgs: o.items.map((h) => P[h].img), unit: p.now, compare: p.full, qty: 1 });
        }
        if (btn) flash(btn, 'Added');
        const c = calc();
        return reply(c.next
          ? `Added to your cart. You are <b>${fmt(c.next.at - c.sub)}</b> away from ${esc(lower(c.next.label))}.`
          : 'Added. Your cart now has every reward unlocked.');
      };
      log.addEventListener('click', (e) => {
        const b = e.target.closest('[data-offer-add]');
        if (b && !b.dataset.flashing) addOffer(offers[Number(b.dataset.offerAdd)], b);
      });

      // Read the request: which products, a discount like "15%", a pack size like "buy 3".
      const findGroup = (t) => Object.keys(G).find((k) => G[k].words.some((w) => t.includes(w))) || null;
      const understand = (raw) => {
        const t = ` ${raw.toLowerCase()} `;
        const pct = (t.match(/(\d{1,2})\s*%/) || [])[1];
        const num = (t.match(/\b(?:buy|pack of|packs of)\s*(\d{1,2})\b/) || t.match(/\b(\d{1,2})[- ]?packs?\b/) || [])[1];
        const group = findGroup(t);
        if (offer && !group) {
          if (/\b(add (it|this|that)|to (my )?cart|checkout)\b/.test(t)) return { act: 'cart' };
          if (/\b(swap|change|replace|different|another)\b/.test(t)) return { act: 'swap' };
          if (pct) return { act: 'discount', value: Number(pct) };
          if (/\b(bigger|more off|higher|deeper|increase)\b/.test(t)) return { act: 'discount', value: offer.discount + 5 };
          if (/\b(smaller|less off|lower|reduce)\b/.test(t)) return { act: 'discount', value: offer.discount - 5 };
        }
        const pack = /\b(packs?|bulk|quantity|stock up)\b/.test(t) || Boolean(num);
        return { act: 'new', group, pack, qty: num ? Number(num) : 3, discount: pct ? Number(pct) : (pack ? 15 : 10) };
      };
      const respond = (it) => {
        if (it.act === 'discount') {
          offer = { ...offer, discount: clamp(it.value, 5, 40) };
          return { html: `Updated. The ${offer.kind === 'pack' ? 'pack' : 'bundle'} now has <b>${offer.discount}% off</b>.`, offer };
        }
        if (it.act === 'swap') {
          const pool = [...(offer.group ? G[offer.group].items : []), ...A.fallback.items, ...Object.keys(P)];
          const out = offer.items[offer.items.length - 1];
          const inn = pool.find((h) => !offer.items.includes(h) && h !== out);
          offer = { ...offer, items: [...offer.items.slice(0, -1), inn], name: offer.kind === 'pack' ? `${P[inn].title} ${offer.qty}-pack` : offer.name };
          return { html: `Swapped <b>${esc(P[out].title)}</b> for <b>${esc(P[inn].title)}</b>.`, offer };
        }
        const g = it.group ? G[it.group] : null;
        if (it.pack) {
          const h = g ? g.items[0] : A.fallback.items[0];
          const qty = clamp(it.qty, 2, 12);
          offer = { kind: 'pack', group: it.group, items: [h], qty, discount: clamp(it.discount, 5, 40), name: `${P[h].title} ${qty}-pack` };
          return { html: `${g ? 'Done.' : 'I used a bestseller for this one.'} Shoppers who buy <b>${qty} ${esc(P[h].title)}</b> get <b>${offer.discount}% off</b>. The pack picker shows the saving before they add it.`, offer };
        }
        if (!g) {
          offer = { kind: 'bundle', group: null, items: A.fallback.items.slice(), discount: clamp(it.discount, 5, 40), name: A.fallback.name };
          return { html: `I could not match that to products in this demo store, so I started with a bestseller trio at <b>${offer.discount}% off</b>. Try asking for masks, serums, cleansers or tools.`, offer };
        }
        const items = g.items.slice(0, Math.min(3, g.items.length));
        offer = { kind: 'bundle', group: it.group, items, discount: clamp(it.discount, 5, 40), name: g.name };
        return { html: `Done. I grouped ${items.length} ${esc(g.label)} that shoppers use together and set <b>${offer.discount}% off</b>. Here is how it looks in your store.`, offer };
      };

      const send = async (raw) => {
        const text = raw.trim().slice(0, 120);
        if (!text || busy || credits <= 0) return;
        setBusy(true);
        bubble('me', esc(text));
        credits -= 1;
        creditsEl.textContent = String(credits);
        creditsEl.parentElement.classList.toggle('is-low', credits <= 3);
        if (!reduce) restartAnim(creditsEl.parentElement, 'is-bump');
        const it = understand(text);
        const dots = typing();
        await wait(650 + Math.random() * 450);
        dots.remove();
        if (it.act === 'cart') {
          if (offer) await addOffer(offer, null);
          else await reply('There is no offer yet. Ask me for one first, like “bundle my serums”.');
        } else {
          const r = respond(it);
          await reply(r.html, r.offer);
        }
        if (credits <= 0) {
          await reply('That was your last demo credit. In the app, the Free plan includes 10 AI credits, Lite 20 and Starter 30. <a href="/pricing">See the plans</a>');
          input.placeholder = 'Out of demo credits';
        }
        setChips(offer ? A.tweaks : A.suggestions);
        setBusy(false);
      };
      form.addEventListener('submit', (e) => { e.preventDefault(); const v = input.value; input.value = ''; send(v); });
      chipsBox.addEventListener('click', (e) => { const c = e.target.closest('[data-chat-chip]'); if (c && !c.disabled) send(c.textContent); });
    }

    renderCarts();
  }

  /* ---------- Plan finder ---------- */
  function finder() {
    $$('[data-finder]').forEach((root) => {
      const plans = JSON.parse(root.dataset.plans);
      const max = Number(root.dataset.max);
      const range = $('[data-finder-range]', root);
      const out = $('[data-finder-out]', root);
      const wants = $$('[data-want]', root);
      const segs = $$('[data-seg]', root);
      const perks = $$('[data-perk-tier]', root);
      const res = $('[data-finder-result]', root);
      const rName = $('[data-r-name]', root);
      const rPrice = $('[data-r-price]', root);
      const rAlt = $('[data-r-alt]', root);
      const rCredits = $('[data-r-credits]', root);
      const rWhy = $('[data-r-why]', root);
      const rCta = $('[data-r-cta]', root);
      const install = { href: rCta.getAttribute('href'), target: rCta.getAttribute('target'), rel: rCta.getAttribute('rel') };
      const cards = $$('[data-plan]', root.parentElement);
      const top = plans[plans.length - 1];
      let last = null;

      const volumeTier = (n) => { const i = plans.findIndex((p) => n <= p.max); return i === -1 ? plans.length : i; };
      const setLink = (href, ext) => {
        rCta.setAttribute('href', href);
        if (ext && install.target) { rCta.setAttribute('target', install.target); rCta.setAttribute('rel', install.rel || 'noopener'); }
        else { rCta.removeAttribute('target'); rCta.removeAttribute('rel'); }
      };

      const render = () => {
        const n = Number(range.value);
        const vt = volumeTier(n);
        const ft = wants.filter((w) => w.checked).reduce((m, w) => Math.max(m, Number(w.dataset.want)), 0);
        const t = Math.max(vt, ft);
        const shown = Math.min(t, plans.length - 1);
        const label = n >= max ? `${max}+` : String(n);

        range.style.setProperty('--p', `${(n / max) * 100}%`);
        out.textContent = label;
        range.setAttribute('aria-valuetext', `${label} orders per month`);
        segs.forEach((s, i) => { s.classList.toggle('is-on', i === t); s.classList.toggle('is-past', i < t); });

        if (t >= plans.length) {
          rName.textContent = `More than ${top.max} orders`;
          rPrice.textContent = 'Let’s talk';
          rAlt.textContent = `Starter covers up to ${top.max} orders per month`;
          rCredits.textContent = '';
          rWhy.textContent = `${label} orders a month is more than the listed plans cover. Tell us about your store and we will help you choose.`;
          rCta.textContent = 'Contact us';
          setLink(root.dataset.contact, false);
        } else {
          const p = plans[t];
          rName.textContent = p.name;
          rPrice.textContent = `$${p.month}/month`;
          rAlt.textContent = p.note;
          rCredits.textContent = `${p.credits} AI prompt credits`;
          const range2 = p.range.split(': ').pop();
          rWhy.textContent = ft > vt
            ? `${label} orders a month fits ${plans[vt].name}, but ${ft === 2 ? 'packs need' : 'bundles need'} ${p.name}.`
            : `${label} orders a month fits ${p.name} (${range2}).`;
          rCta.textContent = p.month === 0 ? 'Install Free' : 'Start Free Trial';
          setLink(install.href, true);
        }

        perks.forEach((li) => {
          const on = Number(li.dataset.perkTier) <= shown;
          li.classList.toggle('is-on', on);
          $('[data-perk-state]', li).textContent = on ? ' (included)' : ' (not included)';
        });
        cards.forEach((card) => card.classList.toggle('is-match', t < plans.length && card.dataset.plan === plans[t].key));

        if (last !== null && t > last && !reduce) restartAnim(res, 'is-up');
        last = t;
      };

      range.addEventListener('input', render);
      wants.forEach((w) => w.addEventListener('change', render));
      render();
    });
  }

  /* ---------- Billing toggle ---------- */
  function billing() {
    $$('[data-plans]').forEach((root) => {
      const btns = $$('[data-billing]', root);
      btns.forEach((b) => b.addEventListener('click', () => {
        const mode = b.dataset.billing;
        btns.forEach((x) => x.setAttribute('aria-pressed', String(x === b)));
        $$('[data-price]', root).forEach((el) => { el.hidden = el.dataset.price !== mode; });
        $$('[data-note]', root).forEach((el) => { el.hidden = el.dataset.note !== mode; });
      }));
    });
  }

  /* ---------- Copy link ---------- */
  function copyLinks() {
    $$('[data-copy]').forEach((btn) => btn.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(btn.dataset.copy);
        btn.classList.add('is-copied');
        btn.setAttribute('aria-label', 'Link copied');
        setTimeout(() => { btn.classList.remove('is-copied'); btn.setAttribute('aria-label', 'Copy link'); }, 1800);
      } catch (err) {
        btn.setAttribute('aria-label', 'Copy failed. The link is in the address bar.');
      }
    }));
  }

  /* ---------- Case study table of contents ---------- */
  function toc() {
    const links = $$('[data-toc-link]');
    if (!links.length || !('IntersectionObserver' in window)) return;
    const map = new Map(links.map((a) => [a.getAttribute('href').slice(1), a]));
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        if (en.isIntersecting) {
          links.forEach((a) => a.classList.remove('is-active'));
          map.get(en.target.id)?.classList.add('is-active');
        }
      });
    }, { rootMargin: '-30% 0px -60% 0px' });
    map.forEach((_, id) => { const s = document.getElementById(id); if (s) io.observe(s); });
  }

  /* ---------- Testimonials ---------- */
  function quotes() {
    const root = $('[data-quotes]');
    if (!root) return;
    const items = $$('[data-quote]', root);
    const dots = $$('[data-quote-go]', root);
    if (items.length < 2) return;
    let i = 0;
    let timer = 0;
    const show = (j) => {
      i = j;
      items.forEach((q, k) => { q.hidden = k !== j; });
      dots.forEach((d, k) => d.setAttribute('aria-pressed', String(k === j)));
    };
    dots.forEach((d, k) => d.addEventListener('click', () => { clearInterval(timer); show(k); }));
    if (!reduce) timer = setInterval(() => show((i + 1) % items.length), 7000);
  }

  /* ---------- Newsletter (endpoint arrives with the CMS in Phase 3) ---------- */
  function newsletter() {
    $$('[data-newsletter]').forEach((form) => {
      const msg = $('[data-newsletter-msg]', form.parentElement);
      const original = msg.textContent;
      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = $('button', form);
        btn.disabled = true;
        msg.classList.remove('is-ok', 'is-error');
        try {
          const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
          const data = await res.json().catch(() => ({}));
          if (res.ok && data.ok) {
            msg.textContent = data.message || 'You are in. Watch your inbox.';
            msg.classList.add('is-ok');
            form.reset();
          } else {
            msg.textContent = data.message || 'Sign-up is not available yet. Please try again later.';
            msg.classList.add('is-error');
          }
        } catch (err) {
          msg.textContent = 'Could not reach the server. Check your connection and try again.';
          msg.classList.add('is-error');
        } finally {
          btn.disabled = false;
          setTimeout(() => { if (!msg.classList.contains('is-ok')) { msg.textContent = original; msg.classList.remove('is-error'); } }, 6000);
        }
      });
    });
  }

  const init = () => {
    // Safety net: the headline never depends on its intro animation finishing.
    setTimeout(() => document.documentElement.classList.add('anim-done'), 2200);
    header();
    demo();
    finder();
    billing();
    copyLinks();
    toc();
    quotes();
    newsletter();
    reveals();
  };

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
  else init();
})();
