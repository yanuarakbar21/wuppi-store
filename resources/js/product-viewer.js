import * as THREE from 'three';
import gsap from 'gsap';

const COLOR_PALETTE = {
  'Navy': { primary: '#0a1628', secondary: '#0f1f3d', accent: '#1a2a4a' },
  'Charcoal': { primary: '#2d2d2d', secondary: '#3a3a3a', accent: '#4a4a4a' },
  'Black': { primary: '#0a0a0a', secondary: '#141414', accent: '#1e1e1e' },
  'Light Grey': { primary: '#8a8a8a', secondary: '#9a9a9a', accent: '#aaaaaa' },
  'Tan': { primary: '#c4a882', secondary: '#d4b892', accent: '#e4c8a2' },
  'White': { primary: '#e8e0d4', secondary: '#f0e8dc', accent: '#f8f0e4' },
  'Light Blue': { primary: '#8ab4d4', secondary: '#9ac4e4', accent: '#aad4f4' },
  'Pink': { primary: '#d4a0b0', secondary: '#e4b0c0', accent: '#f4c0d0' },
  'Striped Blue': { primary: '#4a7a9a', secondary: '#5a8aaa', accent: '#3a6a8a' },
  'Ivory': { primary: '#f0e8dc', secondary: '#f5ede1', accent: '#faf2e6' },
  'Pale Blue': { primary: '#aac8e0', secondary: '#bad8f0', accent: '#cae8ff' },
  'Blue': { primary: '#2a4a7a', secondary: '#3a5a8a', accent: '#1a3a6a' },
  'Grey': { primary: '#6a6a6a', secondary: '#7a7a7a', accent: '#5a5a5a' },
  'Burgundy': { primary: '#4a1a2a', secondary: '#5a2a3a', accent: '#6a3a4a' },
  'Forest Green': { primary: '#1a3a2a', secondary: '#2a4a3a', accent: '#0a2a1a' },
  'Silver': { primary: '#b0b0b0', secondary: '#c0c0c0', accent: '#d0d0d0' },
  'Dark Brown': { primary: '#3a2a1a', secondary: '#4a3a2a', accent: '#2a1a0a' },
  'Khaki': { primary: '#b4a88a', secondary: '#c4b89a', accent: '#d4c8aa' },
  'Olive': { primary: '#5a6a3a', secondary: '#6a7a4a', accent: '#4a5a2a' },
  'Stone': { primary: '#8a8a7a', secondary: '#9a9a8a', accent: '#7a7a6a' },
  'Camel': { primary: '#c4a070', secondary: '#d4b080', accent: '#e4c090' },
  'Gold': { primary: '#c4a040', secondary: '#d4b050', accent: '#e4c060' },
  'Black Onyx': { primary: '#0a0a0a', secondary: '#141414', accent: '#1e1e1e' },
};

export class ProductViewer3D {
  constructor(container, initialColor = '#0a1628') {
    this.container = container;
    this.currentColor = initialColor;
    this.materialMap = new Map();
    this.scene = null;
    this.camera = null;
    this.renderer = null;
    this.model = null;
    this.isDragging = false;
    this.previousMouse = { x: 0, y: 0 };
    this.rotation = { x: 0.15, y: 0 };
    this.targetRotation = { x: 0.15, y: 0 };
    this.autoRotate = true;
    this.clock = new THREE.Clock();

    if (!container) return;
    this.init();
  }

  init() {
    const rect = this.container.getBoundingClientRect();
    const size = Math.min(rect.width, rect.height);

    this.scene = new THREE.Scene();

    this.camera = new THREE.PerspectiveCamera(40, 1, 0.1, 100);
    this.camera.position.set(0, 0.5, 4.5);
    this.camera.lookAt(0, 0.5, 0);

    this.renderer = new THREE.WebGLRenderer({
      alpha: true,
      antialias: true,
    });
    this.renderer.setSize(size, size);
    this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
    this.renderer.toneMappingExposure = 1.5;
    this.renderer.shadowMap.enabled = true;
    this.renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    this.container.appendChild(this.renderer.domElement);

    this.createGarment();
    this.createParticles();
    this.createFloor();
    this.addLights();
    this.bindEvents();
    this.animate();

    gsap.fromTo(this.camera.position, { z: 6 }, { z: 4.5, duration: 1.5, ease: 'power4.out', delay: 0.3 });
  }

  createGarment() {
    const group = new THREE.Group();
    const colors = this.getColors(this.currentColor);

    const fabricMat = (hex, opts = {}) => {
      const mat = new THREE.MeshPhysicalMaterial({
        color: new THREE.Color(hex),
        metalness: 0.0,
        roughness: 0.5,
        clearcoat: 0.15,
        clearcoatRoughness: 0.3,
        side: THREE.DoubleSide,
        envMapIntensity: 0.8,
        ...opts,
      });
      return mat;
    };

    const body = new THREE.Mesh(
      new THREE.CylinderGeometry(0.65, 0.45, 1.7, 32),
      fabricMat(colors.primary)
    );
    body.position.y = 0.85;
    body.scale.set(1, 1, 0.55);
    body.castShadow = true;
    group.add(body);
    this.materialMap.set('body', body.material);

    const chest = new THREE.Mesh(
      new THREE.SphereGeometry(0.55, 32, 32),
      fabricMat(colors.secondary)
    );
    chest.position.set(0, 1.25, 0.17);
    chest.scale.set(1, 0.45, 0.25);
    group.add(chest);
    this.materialMap.set('chest', chest.material);

    const shoulderGeo = new THREE.SphereGeometry(0.3, 24, 24);
    [-1, 1].forEach((side) => {
      const shoulder = new THREE.Mesh(shoulderGeo, fabricMat(colors.primary));
      shoulder.position.set(side * 0.5, 1.55, 0);
      shoulder.scale.set(1, 0.55, 0.45);
      shoulder.castShadow = true;
      group.add(shoulder);
      this.materialMap.set(`shoulder_${side}`, shoulder.material);

      const arm = new THREE.Mesh(
        new THREE.CylinderGeometry(0.1, 0.08, 0.65, 16),
        fabricMat(colors.secondary)
      );
      arm.position.set(side * 0.55, 1.15, 0);
      arm.rotation.z = side * 0.12;
      arm.castShadow = true;
      group.add(arm);
      this.materialMap.set(`arm_${side}`, arm.material);
    });

    const collarMat = fabricMat(colors.accent);
    const collarOuter = new THREE.Mesh(new THREE.BoxGeometry(0.16, 0.04, 0.22), collarMat);
    collarOuter.position.set(0, 1.72, -0.06);
    group.add(collarOuter);
    this.materialMap.set('collar', collarOuter.material);

    const collarInner = new THREE.Mesh(
      new THREE.BoxGeometry(0.1, 0.03, 0.18),
      fabricMat('#e8e0d4', { roughness: 0.8 })
    );
    collarInner.position.set(0, 1.72, 0.02);
    group.add(collarInner);

    for (let i = 0; i < 3; i++) {
      const btn = new THREE.Mesh(
        new THREE.SphereGeometry(0.022, 12, 12),
        new THREE.MeshPhysicalMaterial({
          color: '#1a1a1a',
          metalness: 0.9,
          roughness: 0.15,
        })
      );
      btn.position.set(0, 1.35 - i * 0.23, 0.17);
      group.add(btn);
    }

    const lapelShape = new THREE.Shape();
    lapelShape.moveTo(0, 0);
    lapelShape.lineTo(0.08, 0.02);
    lapelShape.lineTo(0.12, 0.06);
    lapelShape.lineTo(0.1, 0.25);
    lapelShape.lineTo(0, 0.3);
    lapelShape.lineTo(0, 0);

    const lapelMat = fabricMat(colors.secondary);
    [-1, 1].forEach((side) => {
      const lapel = new THREE.Mesh(new THREE.ShapeGeometry(lapelShape), lapelMat);
      lapel.position.set(side * 0.05, 1.25, 0.15);
      lapel.rotation.y = side * 0.15;
      group.add(lapel);
      this.materialMap.set(`lapel_${side}`, lapel.material);
    });

    this.model = group;
    this.scene.add(group);

    gsap.fromTo(group.position, { y: -1 }, { y: 0, duration: 1.2, ease: 'power3.out', delay: 0.5 });
  }

  getColors(colorHex) {
    const normalized = colorHex.startsWith('#') ? colorHex : `#${colorHex}`;

    for (const [name, colors] of Object.entries(COLOR_PALETTE)) {
      if (new THREE.Color(colors.primary).getHexString() === normalized.replace('#', '') ||
          colors.primary === normalized) {
        return colors;
      }
    }

    const c = new THREE.Color(normalized);
    const hsl = { h: 0, s: 0, l: 0 };
    c.getHSL(hsl);

    const dark = new THREE.Color().setHSL(hsl.h, Math.min(hsl.s * 1.2, 1), Math.max(hsl.l * 0.6, 0.05));
    const mid = new THREE.Color().setHSL(hsl.h, hsl.s * 1.1, Math.max(hsl.l * 0.75, 0.1));
    const light = new THREE.Color().setHSL(hsl.h, hsl.s, Math.min(hsl.l * 1.3, 0.95));

    return {
      primary: `#${dark.getHexString()}`,
      secondary: `#${mid.getHexString()}`,
      accent: `#${light.getHexString()}`,
    };
  }

  setColor(colorHex) {
    this.currentColor = colorHex;
    const colors = this.getColors(colorHex);

    const colorMap = {
      'body': colors.primary,
      'chest': colors.secondary,
      'collar': colors.accent,
    };

    for (const [key, mat] of this.materialMap) {
      let hex;
      if (key.startsWith('shoulder_') || key.startsWith('arm_')) {
        hex = key.startsWith('shoulder_') ? colors.primary : colors.secondary;
      } else if (key.startsWith('lapel_')) {
        hex = colors.secondary;
      } else {
        hex = colorMap[key] || colors.primary;
      }

      gsap.to(mat.color, {
        r: new THREE.Color(hex).r,
        g: new THREE.Color(hex).g,
        b: new THREE.Color(hex).b,
        duration: 0.6,
        ease: 'power2.inOut',
      });
    }
  }

  createParticles() {
    const count = 100;
    const positions = new Float32Array(count * 3);
    for (let i = 0; i < count * 3; i++) {
      positions[i] = (Math.random() - 0.5) * 6;
    }
    const geo = new THREE.BufferGeometry();
    geo.setAttribute('position', new THREE.BufferAttribute(positions, 3));

    const mat = new THREE.PointsMaterial({
      color: '#ffffff',
      size: 0.015,
      transparent: true,
      opacity: 0.3,
      blending: THREE.AdditiveBlending,
      sizeAttenuation: true,
    });

    this.particles = new THREE.Points(geo, mat);
    this.particles.position.y = 0.5;
    this.scene.add(this.particles);
  }

  createFloor() {
    const floorGeo = new THREE.PlaneGeometry(4, 4);
    const floorMat = new THREE.ShadowMaterial({ opacity: 0.15 });
    const floor = new THREE.Mesh(floorGeo, floorMat);
    floor.rotation.x = -Math.PI / 2;
    floor.position.y = -0.15;
    floor.receiveShadow = true;
    this.scene.add(floor);
  }

  addLights() {
    const ambient = new THREE.AmbientLight('#ffffff', 0.3);
    this.scene.add(ambient);

    const key = new THREE.DirectionalLight('#ffffff', 3);
    key.position.set(4, 6, 4);
    key.castShadow = true;
    key.shadow.mapSize.width = 512;
    key.shadow.mapSize.height = 512;
    this.scene.add(key);

    const fill = new THREE.DirectionalLight('#4488ff', 0.6);
    fill.position.set(-4, 2, 3);
    this.scene.add(fill);

    const rim = new THREE.DirectionalLight('#ffffff', 1.2);
    rim.position.set(0, 3, -5);
    this.scene.add(rim);

    const top = new THREE.DirectionalLight('#ffffff', 0.8);
    top.position.set(0, 8, 0);
    this.scene.add(top);
  }

  bindEvents() {
    const canvas = this.renderer.domElement;

    canvas.addEventListener('mousedown', (e) => {
      this.isDragging = true;
      this.autoRotate = false;
      this.previousMouse.x = e.clientX;
      this.previousMouse.y = e.clientY;
    });

    window.addEventListener('mousemove', (e) => {
      if (this.isDragging && this.model) {
        const dx = e.clientX - this.previousMouse.x;
        const dy = e.clientY - this.previousMouse.y;
        this.targetRotation.y += dx * 0.008;
        this.targetRotation.x += dy * 0.004;
        this.targetRotation.x = Math.max(-0.4, Math.min(0.7, this.targetRotation.x));
        this.previousMouse.x = e.clientX;
        this.previousMouse.y = e.clientY;
      }
    });

    window.addEventListener('mouseup', () => {
      this.isDragging = false;
      setTimeout(() => { this.autoRotate = true; }, 3000);
    });

    canvas.addEventListener('touchstart', (e) => {
      this.isDragging = true;
      this.autoRotate = false;
      const touch = e.touches[0];
      this.previousMouse.x = touch.clientX;
      this.previousMouse.y = touch.clientY;
    }, { passive: true });

    canvas.addEventListener('touchmove', (e) => {
      if (this.isDragging && this.model) {
        const touch = e.touches[0];
        const dx = touch.clientX - this.previousMouse.x;
        const dy = touch.clientY - this.previousMouse.y;
        this.targetRotation.y += dx * 0.008;
        this.targetRotation.x += dy * 0.004;
        this.targetRotation.x = Math.max(-0.4, Math.min(0.7, this.targetRotation.x));
        this.previousMouse.x = touch.clientX;
        this.previousMouse.y = touch.clientY;
      }
    }, { passive: true });

    canvas.addEventListener('touchend', () => {
      this.isDragging = false;
      setTimeout(() => { this.autoRotate = true; }, 3000);
    });
  }

  animate() {
    requestAnimationFrame(() => this.animate());

    const time = this.clock.getElapsedTime();

    if (this.model) {
      if (this.autoRotate) {
        this.targetRotation.y += 0.003;
      }

      this.rotation.x += (this.targetRotation.x - this.rotation.x) * 0.06;
      this.rotation.y += (this.targetRotation.y - this.rotation.y) * 0.06;

      this.model.rotation.x = this.rotation.x;
      this.model.rotation.y = this.rotation.y;

      this.model.position.y = Math.sin(time * 0.4) * 0.015;
    }

    if (this.particles) {
      this.particles.rotation.y = time * 0.03;
    }

    this.renderer.render(this.scene, this.camera);
  }

  destroy() {
    if (this.renderer) {
      this.renderer.dispose();
      this.container?.removeChild(this.renderer.domElement);
    }
  }
}

export function initProductViewer() {
  const container = document.getElementById('product-3d-viewer');
  if (container) {
    const viewer = new ProductViewer3D(container);

    document.querySelectorAll('input[name="color"]').forEach((radio) => {
      radio.addEventListener('change', () => {
        if (radio.checked) {
          const colorName = radio.value;
          const palette = COLOR_PALETTE[colorName];
          if (palette) {
            viewer.setColor(palette.primary);
          }
        }
      });
    });

    return viewer;
  }
  return null;
}
