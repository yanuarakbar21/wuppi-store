import './animations.js';
import './header-scroll.js';
import './card-tilt.js';

document.addEventListener('DOMContentLoaded', async () => {
  if (document.getElementById('hero-3d-canvas')) {
    try {
      const { initHero3D } = await import('./hero3d.js');
      initHero3D();
    } catch (e) { console.warn('Hero3D not available', e); }
  }

  if (document.getElementById('product-3d-viewer')) {
    try {
      const { initProductViewer } = await import('./product-viewer.js');
      initProductViewer();
    } catch (e) { console.warn('ProductViewer not available', e); }
  }

  if (document.getElementById('tracking-globe')) {
    try {
      const { initGlobeTracker } = await import('./globe-tracker.js');
      initGlobeTracker();
    } catch (e) { console.warn('GlobeTracker not available', e); }
  }
});
