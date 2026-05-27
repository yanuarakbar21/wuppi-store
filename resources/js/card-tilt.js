import gsap from 'gsap';

class AdvancedCardTilt {
  constructor() {
    this.cards = document.querySelectorAll('[data-tilt]');
    this.init();
  }

  init() {
    this.cards.forEach((card) => {
      const glare = card.querySelector('[data-tilt-glare') || this.createGlare(card);
      const content = card.querySelector('.tilt-content');

      card.addEventListener('mousemove', (e) => this.onMove(e, card, glare, content));
      card.addEventListener('mouseleave', (e) => this.onLeave(e, card, glare, content));
      card.addEventListener('mouseenter', () => this.onEnter(card));
    });
  }

  createGlare(card) {
    const glare = document.createElement('div');
    glare.setAttribute('data-tilt-glare', '');
    glare.style.cssText =
      'position:absolute;inset:0;pointer-events:none;opacity:0;transition:opacity 0.3s;z-index:5;border-radius:inherit;';
    card.style.position = 'relative';
    card.appendChild(glare);
    return glare;
  }

  onEnter(card) {
    gsap.to(card, {
      scale: 1.02,
      duration: 0.4,
      ease: 'power3.out',
    });
  }

  onMove(e, card, glare, content) {
    const rect = card.getBoundingClientRect();
    const x = e.clientX - rect.left;
    const y = e.clientY - rect.top;
    const centerX = rect.width / 2;
    const centerY = rect.height / 2;

    const rotateX = ((y - centerY) / centerY) * -12;
    const rotateY = ((x - centerX) / centerX) * 12;

    gsap.to(card, {
      rotateX,
      rotateY,
      duration: 0.4,
      ease: 'power2.out',
      transformPerspective: 1200,
    });

    if (glare) {
      const glareX = (x / rect.width) * 100;
      const glareY = (y / rect.height) * 100;
      gsap.to(glare, {
        opacity: 1,
        duration: 0.2,
        background: `radial-gradient(circle at ${glareX}% ${glareY}%, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0.05) 30%, transparent 60%)`,
      });
    }

    if (content) {
      const moveX = ((x - centerX) / centerX) * 5;
      const moveY = ((y - centerY) / centerY) * 5;
      gsap.to(content, {
        x: moveX,
        y: moveY,
        duration: 0.3,
        ease: 'power2.out',
      });
    }
  }

  onLeave(e, card, glare, content) {
    gsap.to(card, {
      rotateX: 0,
      rotateY: 0,
      scale: 1,
      duration: 0.6,
      ease: 'power4.out',
    });

    if (glare) {
      gsap.to(glare, { opacity: 0, duration: 0.3 });
    }

    if (content) {
      gsap.to(content, { x: 0, y: 0, duration: 0.4, ease: 'power3.out' });
    }
  }
}

class MagneticEffect {
  constructor() {
    document.querySelectorAll('[data-magnetic]').forEach((btn) => {
      btn.addEventListener('mousemove', (e) => this.move(e, btn));
      btn.addEventListener('mouseleave', (e) => this.leave(e, btn));
    });
  }

  move(e, btn) {
    const rect = btn.getBoundingClientRect();
    const x = e.clientX - rect.left - rect.width / 2;
    const y = e.clientY - rect.top - rect.height / 2;
    gsap.to(btn, {
      x: x * 0.4,
      y: y * 0.4,
      duration: 0.4,
      ease: 'power2.out',
    });
  }

  leave(e, btn) {
    gsap.to(btn, {
      x: 0,
      y: 0,
      duration: 0.6,
      ease: 'power4.out',
    });
  }
}

class Hover3DDepth {
  constructor() {
    document.querySelectorAll('[data-depth-hover]').forEach((el) => {
      const layers = el.querySelectorAll('[data-depth]');
      el.addEventListener('mousemove', (e) => {
        const rect = el.getBoundingClientRect();
        const x = (e.clientX - rect.left) / rect.width - 0.5;
        const y = (e.clientY - rect.top) / rect.height - 0.5;

        layers.forEach((layer) => {
          const depth = parseFloat(layer.dataset.depth) || 0.1;
          gsap.to(layer, {
            x: x * 40 * depth,
            y: y * 40 * depth,
            duration: 0.6,
            ease: 'power2.out',
          });
        });
      });

      el.addEventListener('mouseleave', () => {
        layers.forEach((layer) => {
          gsap.to(layer, { x: 0, y: 0, duration: 0.5, ease: 'power3.out' });
        });
      });
    });
  }
}

class ProductCardHover {
  constructor() {
    document.querySelectorAll('.product-card').forEach((card) => {
      const overlay = card.querySelector('.absolute.inset-0.flex.items-center.justify-center');
      const img = card.querySelector('div.aspect-\\[3\\/4\\] > div');

      card.addEventListener('mouseenter', () => {
        gsap.to(card, {
          boxShadow: '0 30px 80px rgba(0,0,0,0.15)',
          duration: 0.4,
          ease: 'power3.out',
        });
        if (img) {
          gsap.to(img, { scale: 1.08, duration: 0.7, ease: 'power3.out' });
        }
      });

      card.addEventListener('mouseleave', () => {
        gsap.to(card, {
          boxShadow: '0 0px 0px rgba(0,0,0,0)',
          duration: 0.5,
          ease: 'power3.out',
        });
        if (img) {
          gsap.to(img, { scale: 1, duration: 0.6, ease: 'power3.out' });
        }
      });
    });
  }
}

document.addEventListener('DOMContentLoaded', () => {
  new AdvancedCardTilt();
  new MagneticEffect();
  new Hover3DDepth();
  new ProductCardHover();
});
