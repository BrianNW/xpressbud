(() => {
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const fine = matchMedia('(pointer: fine)').matches;
  const root = document.documentElement;

  // Wrap every word of an element (keeping inline tags) for masked word reveals.
  const splitWords = (el, counter) => {
    const walk = node => {
      [...node.childNodes].forEach(n => {
        if (n.nodeType === 3) {
          const parts = n.textContent.split(/(\s+)/);
          const frag = document.createDocumentFragment();
          parts.forEach(p => {
            if (!p) return;
            if (/^\s+$/.test(p)) { frag.appendChild(document.createTextNode(' ')); return; }
            const o = document.createElement('span'); o.className = 'w'; o.style.setProperty('--wi', counter.i++);
            const i = document.createElement('span'); i.textContent = p; o.appendChild(i); frag.appendChild(o);
          });
          n.replaceWith(frag);
        } else if (n.nodeType === 1 && !n.classList.contains('w')) walk(n);
      });
    };
    walk(el);
  };
  requestAnimationFrame(() => requestAnimationFrame(() => document.body.classList.add('ready')));
  const heroCounter = { i: 0 };
  $$('.hero-title .split').forEach(el => splitWords(el, heroCounter));
  if (!reduce) $$('main h2, #main h2').forEach(h => { if (h.closest('.hero')) return; splitWords(h, { i: 0 }); h.classList.add('wh', 'reveal'); });

  // Assign scroll animation styles.
  const anim = (sel, type, stagger) => $$(sel).forEach((el, i) => {
    el.classList.add('reveal'); el.dataset.a = typeof type === 'function' ? type(i) : type;
    if (stagger) el.style.setProperty('--d', ((i % stagger) * 0.09).toFixed(2) + 's');
  });
  anim('.cat', i => (i % 2 ? 'tilt' : 'zoom'), 3);
  anim('.prod', i => (i % 2 ? 'right' : 'left'), 4);
  anim('.feature', i => (i % 2 ? 'right' : 'left'), 4);
  anim('.rev', 'tilt', 3);
  anim('.pcard', i => (i % 2 ? 'right' : 'left'), 4);
  anim('.tl-step', 'tilt', 3);
  anim('.accordion details', 'right', 5);
  anim('.choose', 'zoom');
  anim('.quality-text, .section-head p, .split-head p', 'clip');

  // Hero: drifting smoke puffs + falling leaves.
  if (!reduce) $$('.hero .hero-bg').forEach(bg => {
    const smoke = document.createElement('div'); smoke.className = 'smoke';
    for (let i = 0; i < 16; i++) {
      const e = document.createElement('i'), s = 40 + Math.random() * 140;
      e.style.cssText = `--x:${(Math.random() * 100).toFixed(1)}%;--s:${s.toFixed(0)}px;--t:${(11 + Math.random() * 12).toFixed(1)}s;--dl:${(-Math.random() * 20).toFixed(1)}s;--dx:${(Math.random() * 90 - 45).toFixed(0)}px`;
      smoke.appendChild(e);
    }
    const leafSVG = '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>';
    for (let i = 0; i < 8; i++) {
      const e = document.createElement('span'); e.className = 'leaf-f'; e.innerHTML = leafSVG;
      e.style.cssText = `--x:${(Math.random() * 100).toFixed(1)}%;--s:${(12 + Math.random() * 22).toFixed(0)}px;--t:${(9 + Math.random() * 9).toFixed(1)}s;--dl:${(-Math.random() * 16).toFixed(1)}s;--dx:${(Math.random() * 120 - 60).toFixed(0)}px`;
      smoke.appendChild(e);
    }
    bg.appendChild(smoke);
  });

  // Age gate
  const gate = $('#ageGate');
  if (gate) {
    const ok = 'xb_age_ok';
    const open = () => { gate.hidden = false; document.body.classList.add('gate-locked'); };
    const close = () => { gate.style.opacity = '0'; gate.style.transition = 'opacity .45s'; setTimeout(() => { gate.hidden = true; gate.style.cssText = ''; }, 480); document.body.classList.remove('gate-locked'); };
    try { if (!localStorage.getItem(ok)) open(); } catch (e) { open(); }
    $('[data-gate-yes]', gate).addEventListener('click', () => { try { localStorage.setItem(ok, '1'); } catch (e) {} close(); });
  }

  // Mobile menu
  const burger = $('#burger'), links = $('#navLinks');
  const toggle = open => {
    burger.classList.toggle('open', open);
    links.classList.toggle('open', open);
    burger.setAttribute('aria-expanded', open);
    burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    document.body.classList.toggle('locked', open);
  };
  if (burger && links) {
    burger.addEventListener('click', () => toggle(!links.classList.contains('open')));
    $$('a', links).forEach(a => a.addEventListener('click', () => toggle(false)));
    addEventListener('keydown', e => { if (e.key === 'Escape') toggle(false); });
  }

  // Back-to-top button with progress ring
  const top = document.createElement('button');
  top.className = 'to-top'; top.type = 'button'; top.setAttribute('aria-label', 'Back to top');
  top.innerHTML = '<svg class="ring" viewBox="0 0 52 52" aria-hidden="true"><circle cx="26" cy="26" r="24"/></svg><span aria-hidden="true">↑</span>';
  top.addEventListener('click', () => scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' }));
  document.body.appendChild(top);

  // Scroll-driven effects
  const nav = $('#nav'), prog = $('.progress'), bar = $('.mobile-bar');
  const tl = $('.timeline'), tlLine = $('.tl-line span'), steps = $$('.tl-step');
  const deal = $('.deal-tag');
  const para = $$('.hero-leaf, .shape, .why-glow, .cat-num').map(el => ({ el, k: el.classList.contains('cat-num') ? -0.06 : el.classList.contains('hero-leaf') ? 0.25 : 0.12 }));
  const fword = $('.footer-word');
  const tracks = $$('.band-track');
  let lastY = scrollY, vel = 0, dir = 1;

  const update = () => {
    const y = scrollY, h = root.scrollHeight - innerHeight, dy = y - lastY;
    if (dy) { dir = dy > 0 ? 1 : -1; root.classList.toggle('up', dir < 0); }
    vel += (dy - vel) * 0.2;
    nav.classList.toggle('scrolled', y > 30);
    nav.classList.toggle('hidden', y > 500 && dy > 0 && !(links && links.classList.contains('open')));
    lastY = y;
    const p = h > 0 ? y / h : 0;
    prog.style.transform = `scaleX(${p})`;
    top.style.setProperty('--p', p.toFixed(3));
    top.classList.toggle('show', y > innerHeight);
    if (bar) bar.classList.toggle('show', y > innerHeight * 0.5);
    if (tl) {
      const r = tl.getBoundingClientRect();
      const tp = Math.min(Math.max((innerHeight * 0.75 - r.top) / r.height, 0), 1);
      tlLine.style.setProperty('--p', tp.toFixed(3));
      steps.forEach((s, i) => s.classList.toggle('lit', tp >= (i / steps.length) + 0.05));
    }
    // Touch devices skip the parallax transform churn below (janky while scrolling).
    if (reduce || !fine) return;
    if (y < innerHeight * 1.3) {
      if (deal) deal.style.setProperty('--py', (y * -0.06).toFixed(1) + 'px');
    }
    para.forEach(({ el, k }) => {
      const r = el.getBoundingClientRect();
      if (r.bottom < -200 || r.top > innerHeight + 200) return;
      el.style.translate = `0 ${((r.top + r.height / 2 - innerHeight / 2) * k).toFixed(1)}px`;
    });
    if (fword) {
      const r = fword.getBoundingClientRect();
      const fp = Math.min(Math.max((innerHeight - r.top) / (innerHeight * 0.45), 0), 1);
      fword.style.transform = `translateX(${((1 - fp) * 18).toFixed(2)}%)`;
    }
  };

  // Marquee: speed and direction follow your scrolling, bands skew with velocity.
  const offs = tracks.map(() => 0);
  const loop = () => {
    if (!reduce) {
      tracks.forEach((t, i) => {
        const half = t.scrollWidth / 2, base = i ? -0.5 : 0.6;
        offs[i] -= (base + Math.abs(vel) * 0.12 * Math.sign(base)) * dir;
        if (offs[i] <= -half) offs[i] += half;
        if (offs[i] > 0) offs[i] -= half;
        t.style.transform = `translate3d(${offs[i].toFixed(1)}px,0,0)`;
      });
      const sk = Math.max(Math.min(vel * 0.06, 4), -4);
      $$('.ticker').forEach(tk => tk.style.setProperty('transform', `skewY(${sk.toFixed(2)}deg)`));
      vel *= 0.92;
    }
    requestAnimationFrame(loop);
  };
  if (tracks.length && !reduce) { $$('.ticker').forEach(t => t.classList.add('js')); requestAnimationFrame(loop); }

  let ticking = false;
  addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(() => { ticking = false; update(); }); } }, { passive: true });
  addEventListener('resize', update);
  update();

  // Reveal on scroll, both directions: elements animate in, then reset when they leave.
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(entries => {
      entries.forEach(e => {
        if (e.isIntersecting) e.target.classList.add('in');
        else if (!reduce && !e.target.closest('.hero')) e.target.classList.remove('in');
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    $$('.reveal, .eyebrow').forEach(el => io.observe(el));
  } else {
    $$('.reveal').forEach(el => el.classList.add('in'));
  }

  // One FAQ open at a time
  $$('.accordion details').forEach(d => d.addEventListener('toggle', () => {
    if (d.open) $$('.accordion details').forEach(o => o !== d && (o.open = false));
  }));

  if (!reduce) {
    // Page-leave curtain for internal links
    const curtain = $('.curtain');
    document.addEventListener('click', e => {
      const a = e.target.closest('a');
      if (!a || !curtain || e.defaultPrevented || e.metaKey || e.ctrlKey || e.shiftKey || a.target === '_blank') return;
      const u = new URL(a.href, location.href);
      if (u.origin !== location.origin || u.hash || a.hasAttribute('download') || u.pathname === location.pathname || /wp-admin|wp-login/.test(u.pathname) || a.closest('.gate')) return;
      e.preventDefault();
      curtain.classList.add('leave');
      setTimeout(() => { location.href = a.href; }, 520);
    });
    addEventListener('pageshow', e => { if (e.persisted && curtain) curtain.classList.remove('leave'); });
  }

  if (!fine) return;

  // Cursor glow
  const glow = document.createElement('div'); glow.className = 'cursor-glow'; glow.setAttribute('aria-hidden', 'true');
  document.body.appendChild(glow);
  let gx = innerWidth / 2, gy = innerHeight / 2, tx = gx, ty = gy;
  addEventListener('pointermove', e => { tx = e.clientX; ty = e.clientY; });
  const follow = () => { gx += (tx - gx) * 0.12; gy += (ty - gy) * 0.12; glow.style.transform = `translate3d(${gx}px,${gy}px,0)`; requestAnimationFrame(follow); };
  follow();

  // 3D tilt + spotlight on cards
  $$('.cat, .prod, .rev, .feature, .pcard').forEach(card => {
    card.classList.add('tilt3d');
    card.addEventListener('pointermove', e => {
      if (!card.classList.contains('in')) return;
      const r = card.getBoundingClientRect(), x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
      card.style.setProperty('--mx', (x * 100).toFixed(1) + '%');
      card.style.setProperty('--my', (y * 100).toFixed(1) + '%');
      card.style.transform = `perspective(900px) rotateX(${((0.5 - y) * 6).toFixed(2)}deg) rotateY(${((x - 0.5) * 8).toFixed(2)}deg) translateY(-6px)`;
    });
    card.addEventListener('pointerleave', () => { card.style.transform = ''; });
  });

  // Magnetic buttons
  $$('.btn-lg, .nav-cta, .order-box .btn').forEach(b => {
    b.addEventListener('pointermove', e => {
      const r = b.getBoundingClientRect();
      b.style.translate = `${((e.clientX - r.left - r.width / 2) * 0.25).toFixed(1)}px ${((e.clientY - r.top - r.height / 2) * 0.35).toFixed(1)}px`;
    });
    b.addEventListener('pointerleave', () => { b.style.translate = ''; });
  });

  // Deal tag + burst drift with the pointer; headline photo counter-moves.
  const hero = $('.hero'), floaters = $$('.deal-tag .tag-card, .deal-tag .burst');
  if (hero) hero.addEventListener('pointermove', e => {
    const x = e.clientX / innerWidth - 0.5, y = e.clientY / innerHeight - 0.5;
    floaters.forEach((c, i) => { const k = (i + 1) * 11; c.style.translate = `${(x * k).toFixed(1)}px ${(y * k).toFixed(1)}px`; });
    const photoWrap = $('.hero-photo'); if (photoWrap) photoWrap.style.translate = `${(x * 16).toFixed(1)}px ${(y * 10).toFixed(1)}px`;
  });
})();
