import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

class ModernAnimator {
  constructor() {
    this.initTextReveals();
    this.initStaggerFades();
    this.initParallaxLayers();
    this.initScaleOnScroll();
    this.initCounter();
    this.initMarquee();
    this.initHorizontalScroll();
    this.initParallaxCards();
  }

  splitText(el) {
    const text = el.textContent;
    el.textContent = '';
    const words = text.split(' ');

    words.forEach((word) => {
      const letters = word.split('');
      const wordSpan = document.createElement('span');
      wordSpan.className = 'word';
      wordSpan.style.display = 'inline-block';
      wordSpan.style.whiteSpace = 'nowrap';

      letters.forEach((letter) => {
        const span = document.createElement('span');
        span.className = 'letter';
        span.textContent = letter;
        span.style.display = 'inline-block';
        wordSpan.appendChild(span);
      });

      el.appendChild(wordSpan);
      el.appendChild(document.createTextNode(' '));
    });
    if (el.lastChild?.nodeType === 3) el.removeChild(el.lastChild);
  }

  initTextReveals() {
    document.querySelectorAll('[data-split]').forEach((el) => {
      this.splitText(el);
      const letters = el.querySelectorAll('.letter');

      gsap.fromTo(letters,
        { y: 80, rotationX: -90, opacity: 0 },
        {
          y: 0, rotationX: 0, opacity: 1,
          duration: 0.8, ease: 'power3.out',
          stagger: 0.015,
          scrollTrigger: { trigger: el, start: 'top 85%', once: true },
        }
      );
    });

    document.querySelectorAll('[data-reveal-text]').forEach((el) => {
      this.splitText(el);
      const letters = el.querySelectorAll('.letter');

      gsap.fromTo(letters,
        { y: 120, opacity: 0 },
        {
          y: 0, opacity: 1,
          duration: 1, ease: 'power4.out',
          stagger: 0.02,
          scrollTrigger: { trigger: el, start: 'top 80%', once: true },
        }
      );
    });
  }

  initStaggerFades() {
    document.querySelectorAll('[data-stagger]').forEach((container) => {
      const items = container.children;
      gsap.fromTo(items,
        { y: 60, opacity: 0, scale: 0.95 },
        {
          y: 0, opacity: 1, scale: 1,
          duration: 0.8, ease: 'power3.out',
          stagger: 0.08,
          scrollTrigger: { trigger: container, start: 'top 85%', once: true },
        }
      );
    });
  }

  initParallaxLayers() {
    document.querySelectorAll('[data-speed]').forEach((el) => {
      const speed = parseFloat(el.dataset.speed) || 0.2;
      gsap.to(el, {
        y: () => window.innerHeight * speed * 0.5,
        ease: 'none',
        scrollTrigger: {
          trigger: el, start: 'top bottom', end: 'bottom top', scrub: true,
        },
      });
    });
  }

  initScaleOnScroll() {
    document.querySelectorAll('[data-scale-in]').forEach((el) => {
      gsap.fromTo(el,
        { scale: 0.6, opacity: 0 },
        {
          scale: 1, opacity: 1,
          duration: 1.2, ease: 'power4.out',
          scrollTrigger: { trigger: el, start: 'top 80%', once: true },
        }
      );
    });
  }

  initCounter() {
    document.querySelectorAll('[data-count]').forEach((el) => {
      const target = parseInt(el.dataset.count);
      const suffix = el.dataset.countSuffix || '';

      ScrollTrigger.create({
        trigger: el,
        start: 'top 85%',
        once: true,
        onEnter: () => {
          gsap.fromTo(el,
            { textContent: 0 },
            {
              textContent: target,
              duration: 2.5,
              ease: 'power4.out',
              snap: { textContent: 1 },
              onUpdate: function () {
                el.textContent = Math.round(parseFloat(this.targets()[0].textContent)).toLocaleString() + suffix;
              },
            }
          );
        },
      });
    });
  }

  initMarquee() {
    document.querySelectorAll('[data-marquee]').forEach((el) => {
      const content = el.innerHTML;
      el.innerHTML = content + content;
      const speed = parseFloat(el.dataset.marqueeSpeed) || 30;

      gsap.to(el, {
        x: () => -el.scrollWidth / 2,
        duration: speed,
        ease: 'none',
        repeat: -1,
      });
    });
  }

  initHorizontalScroll() {
    const section = document.querySelector('[data-horizontal-scroll]');
    if (!section) return;

    const wrapper = section.querySelector('[data-horizontal-wrapper]');
    if (!wrapper) return;

    const scrollWidth = wrapper.scrollWidth - window.innerWidth;

    gsap.to(wrapper, {
      x: () => -scrollWidth,
      ease: 'none',
      scrollTrigger: {
        trigger: section,
        start: 'top top',
        end: () => `+=${scrollWidth}`,
        pin: true,
        scrub: 1,
        invalidateOnRefresh: true,
      },
    });
  }

  initParallaxCards() {
    document.querySelectorAll('[data-parallax-card]').forEach((card, i) => {
      gsap.fromTo(card,
        { y: 100, opacity: 0, rotateX: 10 },
        {
          y: 0, opacity: 1, rotateX: 0,
          duration: 1,
          ease: 'power4.out',
          scrollTrigger: {
            trigger: card,
            start: 'top 85%',
            end: 'top 40%',
            scrub: 1,
          },
        }
      );
    });
  }
}

class MouseParallax {
  constructor() {
    document.addEventListener('mousemove', (e) => {
      const x = (e.clientX / window.innerWidth - 0.5) * 2;
      const y = (e.clientY / window.innerHeight - 0.5) * 2;

      document.querySelectorAll('[data-mouse-parallax]').forEach((el) => {
        const depth = parseFloat(el.dataset.mouseParallax) || 0.05;
        gsap.to(el, {
          x: x * 30 * depth,
          y: y * 20 * depth,
          duration: 1,
          ease: 'power2.out',
        });
      });
    });
  }
}

class PageTransition {
  constructor() {
    this.init();
  }

  init() {
    let overlay = document.querySelector('.page-transition-overlay');
    if (!overlay) {
      overlay = document.createElement('div');
      overlay.className = 'page-transition-overlay';
      overlay.innerHTML = '<div class="pt-logo">WUPPI</div><div class="pt-bar"></div>';
      document.body.appendChild(overlay);
    }

    gsap.set(overlay, { display: 'none', opacity: 0 });

    document.addEventListener('click', (e) => {
      const link = e.target.closest('a');
      if (!link) return;
      const href = link.getAttribute('href');
      if (!href || href.startsWith('#') || href.startsWith('http') || href.startsWith('//') || href.startsWith('javascript')) return;
      if (link.target === '_blank') return;

      e.preventDefault();
      this.transitionTo(href);
    });
  }

  transitionTo(url) {
    const overlay = document.querySelector('.page-transition-overlay');
    const tl = gsap.timeline({
      onComplete: () => { window.location.href = url; },
    });

    gsap.set(overlay, { display: 'flex', opacity: 0 });

    tl.to(overlay, { opacity: 1, duration: 0.3, ease: 'power2.in' })
      .fromTo('.pt-bar', { scaleX: 0 }, { scaleX: 1, duration: 0.6, ease: 'power3.inOut' }, '-=0.1')
      .to('.pt-logo', { opacity: 1, y: 0, duration: 0.4 }, '-=0.4');
  }
}

class Toast {
  static show(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
      <div class="toast-icon">
        ${type === 'success' ? '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 13l4 4L19 7"/></svg>' : '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/></svg>'}
      </div>
      <span>${message}</span>
    `;
    document.body.appendChild(toast);

    gsap.fromTo(toast,
      { y: 50, opacity: 0, scale: 0.9 },
      {
        y: 0, opacity: 1, scale: 1,
        duration: 0.5, ease: 'power4.out',
        onComplete: () => {
          gsap.to(toast, {
            y: -30, opacity: 0, scale: 0.9,
            duration: 0.4, ease: 'power3.in',
            delay: 3,
            onComplete: () => toast.remove(),
          });
        },
      }
    );
  }
}

class SearchOverlay {
  constructor() {
    const btn = document.getElementById('search-btn');
    const overlay = document.getElementById('search-overlay');
    if (!btn || !overlay) return;

    this.overlay = overlay;
    this.input = overlay.querySelector('#search-input');
    this.results = overlay.querySelector('#search-results');
    this.searchTimeout = null;

    btn.addEventListener('click', () => this.open());
    overlay.querySelector('.search-close')?.addEventListener('click', () => this.close());
    overlay.addEventListener('click', (e) => { if (e.target === overlay) this.close(); });

    this.input?.addEventListener('input', () => this.debounceSearch());
    this.input?.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') this.performSearch();
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') this.close();
      if ((e.ctrlKey || e.metaKey) && e.key === 'k') { e.preventDefault(); this.open(); }
    });
  }

  open() {
    gsap.to(this.overlay, { display: 'flex', opacity: 1, duration: 0.3, ease: 'power2.out' });
    this.input?.focus();
    if (this.input?.value) this.performSearch();
  }

  close() {
    gsap.to(this.overlay, {
      opacity: 0, duration: 0.3, ease: 'power2.in',
      onComplete: () => { this.overlay.style.display = 'none'; this.results.classList.add('hidden'); },
    });
  }

  debounceSearch() {
    clearTimeout(this.searchTimeout);
    this.searchTimeout = setTimeout(() => this.performSearch(), 250);
  }

  async performSearch() {
    const q = this.input?.value.trim();
    if (!q || q.length < 2) { this.results.classList.add('hidden'); return; }

    try {
      const res = await fetch(`/api/products/search?q=${encodeURIComponent(q)}`);
      const data = await res.json();
      this.renderResults(data.products || []);
    } catch { this.results.classList.add('hidden'); }
  }

  renderResults(products) {
    if (!products.length) {
      this.results.innerHTML = '<div class="search-no-results">No products found</div>';
      this.results.classList.remove('hidden');
      return;
    }

    this.results.innerHTML = products.map((p) => `
      <a href="${p.url}" class="search-result-item" onclick="document.getElementById('search-overlay').style.display='none'">
        <div class="search-result-img">
          ${p.image ? `<img src="${p.image}" alt="${p.name}">` : '<div class="search-result-placeholder"></div>'}
        </div>
        <div class="search-result-info">
          <p class="search-result-name">${p.name}</p>
          <p class="search-result-cat">${p.category}</p>
        </div>
        <p class="search-result-price">$${parseFloat(p.price).toFixed(2)}</p>
      </a>
    `).join('');
    this.results.classList.remove('hidden');
  }
}

class Preloader {
  constructor() {
    this.init();
  }

  init() {
    const loader = document.querySelector('.preloader');
    if (!loader) return;

    const tl = gsap.timeline({
      onComplete: () => {
        loader.style.display = 'none';
        document.body.classList.add('loaded');
      },
    });

    gsap.set(loader, { display: 'flex' });

    tl.to('.preloader-bar', {
      scaleX: 1,
      duration: 1.5,
      ease: 'power4.inOut',
    })
    .to('.preloader-text', { opacity: 0, duration: 0.3 }, '-=0.5')
    .to('.preloader', {
      y: '-100%',
      duration: 0.8,
      ease: 'power4.inOut',
    }, '-=0.2');
  }
}

class FloatingElements {
  constructor() {
    document.querySelectorAll('[data-float]').forEach((el) => {
      const duration = parseFloat(el.dataset.floatDuration) || 3;
      const y = parseFloat(el.dataset.floatY) || 10;
      gsap.to(el, {
        y: y,
        duration: duration,
        ease: 'power1.inOut',
        yoyo: true,
        repeat: -1,
      });
    });
  }
}

class SparkleEffect {
  constructor() {
    document.querySelectorAll('[data-sparkle]').forEach((btn) => {
      btn.addEventListener('click', (e) => this.createSparkles(e, btn));
    });
  }

  createSparkles(e, btn) {
    const rect = btn.getBoundingClientRect();
    const colors = ['#ffffff', '#e2e8f0', '#94a3b8'];

    for (let i = 0; i < 12; i++) {
      const sparkle = document.createElement('div');
      sparkle.style.cssText = `
        position: fixed;
        width: 4px;
        height: 4px;
        background: ${colors[Math.floor(Math.random() * colors.length)]};
        border-radius: 50%;
        pointer-events: none;
        z-index: 9999;
        left: ${e.clientX}px;
        top: ${e.clientY}px;
      `;
      document.body.appendChild(sparkle);

      const angle = (Math.PI * 2 * i) / 12;
      const distance = 30 + Math.random() * 40;

      gsap.to(sparkle, {
        x: Math.cos(angle) * distance,
        y: Math.sin(angle) * distance,
        opacity: 0,
        scale: 0,
        duration: 0.6 + Math.random() * 0.4,
        ease: 'power3.out',
        onComplete: () => sparkle.remove(),
      });
    }
  }
}

class ScrollProgress {
  constructor() {
    this.bar = document.getElementById('scroll-progress-inner');
    if (!this.bar) return;

    gsap.to(this.bar, {
      scaleX: 1,
      ease: 'none',
      scrollTrigger: {
        trigger: document.body,
        start: 'top top',
        end: 'bottom bottom',
        scrub: 0.3,
      },
    });
  }
}

class ImageReveal {
  constructor() {
    document.querySelectorAll('[data-reveal-img]').forEach((el) => {
      ScrollTrigger.create({
        trigger: el,
        start: 'top 85%',
        once: true,
        onEnter: () => el.classList.add('revealed'),
      });
    });

    document.querySelectorAll('[data-reveal]:not([data-reveal-img])').forEach((el) => {
      ScrollTrigger.create({
        trigger: el,
        start: 'top 90%',
        once: true,
        onEnter: () => el.classList.add('revealed'),
      });
    });
  }
}

class RippleEffect {
  constructor() {
    document.querySelectorAll('[data-ripple]').forEach((btn) => {
      btn.addEventListener('click', (e) => this.createRipple(e, btn));
    });
  }

  createRipple(e, btn) {
    const rect = btn.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height) * 1.5;
    const x = e.clientX - rect.left - size / 2;
    const y = e.clientY - rect.top - size / 2;

    const ripple = document.createElement('span');
    ripple.className = 'ripple';
    ripple.style.cssText = `width:${size}px;height:${size}px;left:${x}px;top:${y}px;`;
    btn.appendChild(ripple);
    setTimeout(() => ripple.remove(), 600);
  }
}

class SmoothCounter {
  constructor() {
    document.querySelectorAll('[data-count-to]').forEach((el) => {
      const target = parseFloat(el.dataset.countTo);
      const suffix = el.dataset.countSuffix || '';
      const prefix = el.dataset.countPrefix || '';
      const decimals = el.dataset.countDecimals ? parseInt(el.dataset.countDecimals) : 0;

      ScrollTrigger.create({
        trigger: el,
        start: 'top 85%',
        once: true,
        onEnter: () => {
          gsap.fromTo(el,
            { textContent: 0 },
            {
              textContent: target,
              duration: 2.5,
              ease: 'power4.out',
              snap: { textContent: 1 },
              onUpdate: function () {
                const val = parseFloat(this.targets()[0].textContent);
                el.textContent = prefix + val.toFixed(decimals).replace(/\B(?=(\d{3})+(?!\d))/g, ',') + suffix;
              },
            }
          );
        },
      });
    });
  }
}

class ParallaxTilt {
  constructor() {
    document.querySelectorAll('[data-parallax-tilt]').forEach((card) => {
      card.addEventListener('mousemove', (e) => {
        const rect = card.getBoundingClientRect();
        const x = (e.clientX - rect.left) / rect.width - 0.5;
        const y = (e.clientY - rect.top) / rect.height - 0.5;
        gsap.to(card, {
          rotationY: x * 15,
          rotationX: -y * 15,
          transformPerspective: 1000,
          duration: 0.5,
          ease: 'power2.out',
        });
      });
      card.addEventListener('mouseleave', () => {
        gsap.to(card, {
          rotationY: 0,
          rotationX: 0,
          duration: 0.5,
          ease: 'power2.out',
        });
      });
    });
  }
}

document.addEventListener('DOMContentLoaded', () => {
  window.animator = new ModernAnimator();
  new MouseParallax();
  new Preloader();
  new PageTransition();
  new SearchOverlay();
  new FloatingElements();
  new SparkleEffect();
  new ScrollProgress();
  new ImageReveal();
  new RippleEffect();
  new SmoothCounter();
  new ParallaxTilt();

  window.Toast = Toast;
});
