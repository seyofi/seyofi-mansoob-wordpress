// Motion for the whole theme. Everything follows the visitor's scroll and pointer, eased every frame.
// With "reduce motion" the page stays still and complete.
(() => {
  const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const clamp = (x) => Math.min(1, Math.max(0, x));
  const all = (selector, root = document) => [...root.querySelectorAll(selector)];

  const header = document.querySelector('.mz-header');
  const onScroll = () => header?.classList.toggle('is-scrolled', window.scrollY > 12);
  addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  /** How far a tall section with a pinned stage has been scrolled, 0..1. */
  const through = (section) => {
    const box = section.getBoundingClientRect();
    return clamp(-box.top / Math.max(1, box.height - innerHeight));
  };
  const visible = (element) => {
    const box = element.getBoundingClientRect();
    return box.bottom > 0 && box.top < innerHeight;
  };
  const tasks = [];

  // 1. The villa rises from its drawing.
  const hero = document.querySelector('[data-hero]');
  if (hero) {
    const canvas = hero.querySelector('canvas');
    let villa = null;
    try {
      villa = window.mansoobVilla?.(canvas);
    } catch (error) {
      console.warn(error);
    }
    if (!villa) {
      hero.classList.add('no-webgl');
    } else {
      const copy = hero.querySelector('[data-hero-copy]');
      const done = hero.querySelector('[data-hero-done]');
      const phase = hero.querySelector('[data-hero-phase]');
      const hint = hero.querySelector('[data-hint]');
      const level = hero.querySelector('[data-level]');
      const steps = all('[data-step]', hero);
      const stage = hero.querySelector('.mz-hero__stage');
      let progress = still ? 1 : 0;
      let start = null;
      let px = 0, py = 0, tx = 0, ty = 0;
      if (still) hero.classList.add('is-still');

      stage.addEventListener('pointermove', (event) => {
        if (still || event.pointerType === 'touch') return;
        tx = (event.clientX / innerWidth) * 2 - 1;
        ty = (event.clientY / innerHeight) * 2 - 1;
      });
      for (const radio of all('input[name="facade"]', hero)) {
        radio.addEventListener('change', () => {
          villa.facade(Number(radio.value));
          villa.render(performance.now());
        });
      }

      tasks.push((time, k) => {
        if (!visible(hero)) return;
        start ??= time;
        const scrolled = still ? 0 : through(hero);
        // On arrival the drawing appears and the ground floor starts; scrolling builds the rest.
        const intro = 0.34 * clamp((time - start) / 3200);
        const target = still ? 1 : Math.max(intro, scrolled > 0.004 ? 0.34 + 0.66 * clamp(scrolled / 0.84) : 0);
        progress += (target - progress) * (still ? 1 : k);
        px += (tx - px) * k * 0.6;
        py += (ty - py) * k * 0.6;
        villa.progress = progress;
        villa.pointer(px, py);
        villa.render(still ? 0 : time);

        const metres = villa.level();
        level.textContent = metres < 0.05 ? '±0.00' : `+${metres.toFixed(2)}`;
        const current = progress < 0.22 ? 0 : progress < 0.66 ? 1 : progress < 0.9 ? 2 : 3;
        steps.forEach((step, i) => step.classList.toggle('is-on', i <= current));
        if (still) return;
        const away = clamp((scrolled - 0.08) / 0.2);
        copy.style.opacity = 1 - away;
        copy.style.transform = `translateY(${away * -40}px)`;
        copy.inert = away > 0.9;
        const arrived = clamp((progress - 0.9) / 0.08);
        done.style.opacity = arrived;
        done.style.transform = `translateY(${(1 - arrived) * 30}px)`;
        done.inert = arrived < 0.5;
        hint.style.opacity = 1 - clamp(scrolled / 0.05);
        phase.style.opacity = away * (1 - clamp((progress - 0.86) / 0.04));
        [...phase.children].forEach((line, i) => line.classList.toggle('is-on', i === (progress < 0.66 ? 0 : 1)));
      });
    }
  }

  // 2. Climbing the building: one picture per level.
  const ascent = document.querySelector('[data-ascent]');
  if (ascent && !still) {
    ascent.classList.add('is-live');
    const slides = all('.mz-slide', ascent);
    const images = slides.map((slide) => slide.querySelector('img'));
    const wipe = ascent.querySelector('.mz-wipe');
    const dot = ascent.querySelector('[data-ruler-dot]');
    const readout = ascent.querySelector('[data-ruler-level]');
    let at = 0;
    tasks.push((time, k) => {
      if (!visible(ascent)) return;
      const last = slides.length - 1;
      at += (clamp(through(ascent) * 1.06 - 0.02) * last - at) * k;
      let line = -1;
      slides.forEach((slide, i) => {
        const shown = i === 0 ? 1 : clamp((at - (i - 1) - 0.3) / 0.55);
        slide.style.clipPath = `inset(${(1 - shown) * 100}% 0 0 0)`;
        slide.style.visibility = shown > 0 ? 'visible' : 'hidden';
        if (shown > 0.001 && shown < 0.999) line = 1 - shown;
        if (images[i]) images[i].style.transform = `scale(${1.04 + Math.min(1.8, Math.max(0, at - i + 1)) * 0.07})`;
      });
      wipe.style.opacity = line < 0 ? 0 : 1;
      wipe.style.top = `${Math.max(0, line) * 100}%`;
      const current = Math.min(last, Math.max(0, Math.floor(at + 0.42)));
      dot.style.bottom = `${(at / last) * 100}%`;
      readout.textContent = slides[current].dataset.level;
    });
  }

  // 3. Project cards turn to face the visitor, and show their drawing on request.
  for (const button of all('[data-plan-toggle]')) {
    button.addEventListener('click', () => {
      const open = button.closest('[data-card]').classList.toggle('show-plan');
      button.setAttribute('aria-pressed', open);
      button.textContent = open ? 'الصورة' : 'المخطط';
    });
  }
  const cards = all('[data-card]');
  if (cards.length && !still) {
    const list = cards[0].closest('ul');
    const state = cards.map(() => ({ enter: 0, rx: 0, ry: 0, x: 0, y: 0 }));
    cards.forEach((card, i) => {
      card.addEventListener('pointermove', (event) => {
        if (event.pointerType === 'touch') return;
        const box = card.getBoundingClientRect();
        state[i].x = (event.clientX - box.left) / box.width - 0.5;
        state[i].y = (event.clientY - box.top) / box.height - 0.5;
      });
      card.addEventListener('pointerleave', () => {
        state[i].x = 0;
        state[i].y = 0;
      });
    });
    tasks.push((time, k) => {
      if (!visible(list)) return;
      cards.forEach((card, i) => {
        const s = state[i];
        const top = card.parentElement.getBoundingClientRect().top;
        s.enter += (clamp((innerHeight - top) / (innerHeight * 0.6)) - s.enter) * k;
        s.rx += (s.y * -7 - s.rx) * k;
        s.ry += (s.x * 9 - s.ry) * k;
        const rest = 1 - s.enter;
        const fan = innerWidth > 800 ? ((i % 3) - 1) * 24 : 0;
        card.style.transform = `translateY(${rest * 90}px) rotateX(${s.rx + rest * 14}deg) rotateY(${s.ry + rest * fan}deg)`;
      });
    });
  }

  // 4. The five stages step up once, when first seen.
  const stairs = document.querySelector('[data-steps]');
  if (stairs) {
    if (still) stairs.classList.add('is-up');
    else {
      stairs.classList.add('is-ready');
      new IntersectionObserver(([entry], observer) => {
        if (!entry.isIntersecting) return;
        stairs.classList.add('is-up');
        observer.disconnect();
      }, { threshold: 0.2 }).observe(stairs);
    }
  }

  // 5. Inner pages: the picture at the top drifts behind the title.
  for (const picture of all('[data-drift]')) {
    if (still) break;
    const section = picture.closest('[data-phero]');
    let at = 0;
    tasks.push((time, k) => {
      if (!visible(section)) return;
      at += (clamp(scrollY / section.offsetHeight) - at) * k;
      picture.style.transform = `translateY(${at * 90}px) scale(${1.06 + at * 0.08})`;
    });
  }

  // 6. Pictures and drawings lean back as they arrive, then follow the pointer.
  for (const frame of all('[data-tilt]')) {
    if (still) break;
    const s = { enter: 0, x: 0, y: 0, rx: 0, ry: 0 };
    frame.addEventListener('pointermove', (event) => {
      if (event.pointerType === 'touch') return;
      const box = frame.getBoundingClientRect();
      s.x = (event.clientX - box.left) / box.width - 0.5;
      s.y = (event.clientY - box.top) / box.height - 0.5;
    });
    frame.addEventListener('pointerleave', () => { s.x = 0; s.y = 0; });
    tasks.push((time, k) => {
      if (!visible(frame.parentElement)) return;
      s.enter += (clamp((innerHeight - frame.parentElement.getBoundingClientRect().top) / (innerHeight * 0.7)) - s.enter) * k;
      s.rx += (s.y * -5 - s.rx) * k;
      s.ry += (s.x * 6 - s.ry) * k;
      frame.style.transform = `perspective(1300px) rotateX(${(1 - s.enter) * 16 + s.rx}deg) rotateY(${s.ry}deg)`;
    });
  }

  // 7. Blocks rise into place the first time they are seen.
  if (!still && 'IntersectionObserver' in window) {
    const rise = new IntersectionObserver((entries) => {
      for (const entry of entries) {
        if (!entry.isIntersecting) continue;
        entry.target.classList.add('is-in');
        rise.unobserve(entry.target);
      }
    }, { rootMargin: '0px 0px -8% 0px' });
    for (const block of all('[data-reveal]')) {
      block.classList.add('is-waiting');
      rise.observe(block);
    }
  }

  // 8. Services: the list of levels shows which one is being read.
  const levels = all('.mz-levels a');
  if (levels.length) {
    const mark = () => {
      let current = 0;
      all('[data-service]').forEach((service, i) => {
        if (service.getBoundingClientRect().top < innerHeight * 0.45) current = i;
      });
      levels.forEach((link, i) => link.classList.toggle('is-on', i === current));
    };
    addEventListener('scroll', mark, { passive: true });
    mark();
  }

  // 9. Stages: the line fills as they are read.
  const line = document.querySelector('[data-line]');
  if (line) {
    let at = 0;
    if (still) line.style.setProperty('--fill', 1);
    else {
      tasks.push((time, k) => {
        if (!visible(line)) return;
        const box = line.getBoundingClientRect();
        at += (clamp((innerHeight * 0.6 - box.top) / box.height) - at) * k;
        line.style.setProperty('--fill', at.toFixed(4));
      });
    }
  }

  // 10. A project's drawing draws itself.
  for (const sheet of all('[data-draw]')) {
    if (still) break;
    const paths = all('path', sheet);
    paths.forEach((path) => path.setAttribute('pathLength', '1'));
    sheet.classList.add('is-blank');
    new IntersectionObserver(([entry], observer) => {
      if (!entry.isIntersecting) return;
      sheet.classList.add('is-drawn');
      observer.disconnect();
    }, { threshold: 0.35 }).observe(sheet);
  }

  // 11. Projects by type.
  const filter = document.querySelector('[data-filter]');
  if (filter) {
    filter.hidden = false;
    const buttons = all('button', filter);
    const items = all('.mz-projects > li');
    const count = document.querySelector('[data-filter-count]');
    filter.addEventListener('click', (event) => {
      const button = event.target.closest('button');
      if (!button) return;
      buttons.forEach((b) => b.setAttribute('aria-pressed', b === button));
      let shown = 0;
      for (const item of items) {
        item.hidden = button.value !== '' && item.dataset.type !== button.value;
        if (!item.hidden) shown += 1;
      }
      count.textContent = `عدد المشاريع المعروضة: ${shown}`;
    });
  }

  let before = performance.now();
  const frame = (time) => {
    const k = 1 - Math.exp(-Math.min(64, time - before) / 130);
    before = time;
    for (const task of tasks) task(time, k);
    if (!still) requestAnimationFrame(frame);
  };
  if (still) {
    const once = () => frame(performance.now());
    addEventListener('resize', once);
    addEventListener('scroll', once, { passive: true });
    document.fonts?.ready.then(once);
    once();
  } else {
    requestAnimationFrame(frame);
  }
})();
