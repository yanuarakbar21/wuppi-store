import Lenis from 'lenis';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

class SmoothScrollManager {
  constructor() {
    this.lenis = null;
    this.init();
  }

  init() {
    this.lenis = new Lenis({
      duration: 1.2,
      easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
      smoothWheel: true,
      orientation: 'vertical',
      gestureOrientation: 'vertical',
      smoothTouch: false,
    });

    this.lenis.on('scroll', ScrollTrigger.update);

    gsap.ticker.add((time) => {
      this.lenis.raf(time * 1000);
    });

    gsap.ticker.lagSmoothing(0);

    this.initStickyNav();
    this.initSmoothAnchors();
  }

  initStickyNav() {
    const nav = document.querySelector('nav');
    if (!nav) return;

    const navHeight = nav.offsetHeight;
    let lastScroll = 0;

    this.lenis.on('scroll', (e) => {
      const current = e.animatedScroll;
      const heroHeight = window.innerHeight * 0.5;

      if (current > heroHeight) {
        nav.classList.add('nav-solid');
      } else {
        nav.classList.remove('nav-solid');
      }

      if (current > navHeight * 2) {
        gsap.to(nav, {
          y: current > lastScroll ? -navHeight : 0,
          duration: 0.4,
          ease: 'power3.out',
        });
      } else {
        gsap.to(nav, { y: 0, duration: 0.4, ease: 'power3.out' });
      }

      lastScroll = current;
    });
  }

  initSmoothAnchors() {
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
      anchor.addEventListener('click', (e) => {
        const targetId = anchor.getAttribute('href');
        if (targetId === '#') return;
        const target = document.querySelector(targetId);
        if (target) {
          e.preventDefault();
          this.lenis.scrollTo(target, { offset: -80 });
        }
      });
    });
  }

  scrollTo(target, options = {}) {
    this.lenis.scrollTo(target, options);
  }
}

class BackToTop {
  constructor() {
    this.btn = document.getElementById('back-to-top');
    if (!this.btn) {
      this.create();
    }
    this.init();
  }

  create() {
    this.btn = document.createElement('button');
    this.btn.id = 'back-to-top';
    this.btn.innerHTML = `
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M18 15l-6-6-6 6"/>
      </svg>`;
    document.body.appendChild(this.btn);
  }

  init() {
    window.addEventListener('scroll', () => {
      if (window.scrollY > 500) {
        gsap.to(this.btn, { opacity: 1, y: 0, duration: 0.4, ease: 'power3.out', pointerEvents: 'auto' });
      } else {
        gsap.to(this.btn, { opacity: 0, y: 20, duration: 0.4, ease: 'power3.out', pointerEvents: 'none' });
      }
    });

    this.btn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }
}

class RevealOnScroll {
  constructor() {
    document.querySelectorAll('[data-reveal]').forEach((el) => {
      const direction = el.dataset.reveal || 'up';

      let transform = {};
      switch (direction) {
        case 'up': transform = { y: 80 }; break;
        case 'down': transform = { y: -80 }; break;
        case 'left': transform = { x: 80 }; break;
        case 'right': transform = { x: -80 }; break;
        case 'scale': transform = { scale: 0.7 }; break;
      }

      gsap.fromTo(el,
        { ...transform, opacity: 0 },
        {
          ...Object.keys(transform).reduce((acc, k) => ({ ...acc, [k]: 0 }), {}),
          opacity: 1,
          duration: 1.2,
          ease: 'power4.out',
          scrollTrigger: {
            trigger: el,
            start: 'top 85%',
            once: true,
          },
        }
      );
    });
  }
}

class ImageRevealGSAP {
  constructor() {
    document.querySelectorAll('[data-img-reveal]').forEach((img) => {
      const parent = img.parentElement;
      parent.style.position = 'relative';
      parent.style.overflow = 'hidden';

      const overlay = document.createElement('div');
      overlay.style.cssText = 'position:absolute;inset:0;background:#030712;z-index:2;pointer-events:none;';
      parent.appendChild(overlay);

      gsap.fromTo(img, { scale: 1.3 }, { scale: 1, duration: 1.2, ease: 'power4.out' });
      gsap.to(overlay, {
        scaleY: 0,
        transformOrigin: 'top center',
        duration: 1.2,
        ease: 'power4.inOut',
        scrollTrigger: {
          trigger: parent,
          start: 'top 85%',
          once: true,
        },
      });
    });
  }
}

document.addEventListener('DOMContentLoaded', () => {
  window.smoothScroll = new SmoothScrollManager();
  new BackToTop();
  new RevealOnScroll();
  new ImageRevealGSAP();
});
