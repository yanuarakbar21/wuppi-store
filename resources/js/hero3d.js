import * as THREE from 'three';
import gsap from 'gsap';

export class Hero3D {
  constructor(container) {
    this.container = container;
    this.scene = null;
    this.camera = null;
    this.renderer = null;
    this.meshes = [];
    this.mouse = { x: 0, y: 0, targetX: 0, targetY: 0 };
    this.clock = new THREE.Clock();
    this.rings = [];

    if (!container) return;
    this.init();
  }

  init() {
    const rect = this.container.getBoundingClientRect();

    this.scene = new THREE.Scene();

    this.camera = new THREE.PerspectiveCamera(60, rect.width / rect.height, 0.1, 100);
    this.camera.position.set(0, 0, 6);

    this.renderer = new THREE.WebGLRenderer({
      alpha: true,
      antialias: true,
    });
    this.renderer.setSize(rect.width, rect.height);
    this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
    this.renderer.toneMappingExposure = 1.5;
    this.container.appendChild(this.renderer.domElement);

    this.createFloatingShapes();
    this.createFloatingRings();
    this.createParticleField();
    this.addLights();
    this.bindEvents();
    this.animate();

    gsap.fromTo(this.camera.position, { z: 8 }, { z: 6, duration: 2, ease: 'power4.out', delay: 0.5 });
  }

  createFloatingShapes() {
    const colors = ['#ffffff', '#e2e8f0', '#94a3b8', '#ffffff'];
    const geometries = [
      { geo: new THREE.TetrahedronGeometry(0.4, 0), pos: [-2.5, 1.2, -1], size: 1 },
      { geo: new THREE.IcosahedronGeometry(0.3, 0), pos: [2.8, -1.5, -0.5], size: 0.8 },
      { geo: new THREE.OctahedronGeometry(0.35, 0), pos: [-1.5, -1.8, -2], size: 0.9 },
      { geo: new THREE.TorusKnotGeometry(0.25, 0.08, 64, 16), pos: [2, 1.8, -1.5], size: 0.7 },
      { geo: new THREE.DodecahedronGeometry(0.2, 0), pos: [0.5, -0.8, -3], size: 0.6 },
      { geo: new THREE.IcosahedronGeometry(0.5, 0), pos: [-2.8, -0.5, -3.5], size: 1.2 },
    ];

    geometries.forEach(({ geo, pos, size }, i) => {
      const mat = new THREE.MeshPhysicalMaterial({
        color: colors[i % colors.length],
        metalness: 0.1,
        roughness: 0.3,
        transparent: true,
        opacity: 0.08,
        wireframe: false,
        clearcoat: 0.3,
        clearcoatRoughness: 0.4,
      });

      const mesh = new THREE.Mesh(geo, mat);
      mesh.position.set(pos[0], pos[1], pos[2]);
      mesh.scale.set(size, size, size);
      mesh.userData = {
        rotSpeed: { x: 0.3 + Math.random() * 0.4, y: 0.2 + Math.random() * 0.5 },
        floatAmp: 0.3 + Math.random() * 0.5,
        floatSpeed: 0.3 + Math.random() * 0.5,
        floatOffset: Math.random() * Math.PI * 2,
        baseY: pos[1],
        mouseInfluence: 0.3 + Math.random() * 0.4,
      };

      this.scene.add(mesh);
      this.meshes.push(mesh);

      const wireMat = new THREE.MeshPhysicalMaterial({
        color: colors[i % colors.length],
        wireframe: true,
        transparent: true,
        opacity: 0.12,
      });
      const wireMesh = new THREE.Mesh(geo.clone(), wireMat);
      wireMesh.position.copy(mesh.position);
      wireMesh.scale.set(size * 1.2, size * 1.2, size * 1.2);
      wireMesh.userData = { ...mesh.userData, rotSpeed: { x: -mesh.userData.rotSpeed.x * 0.6, y: -mesh.userData.rotSpeed.y * 0.6 } };
      this.scene.add(wireMesh);
      this.meshes.push(wireMesh);
    });
  }

  createFloatingRings() {
    for (let i = 0; i < 5; i++) {
      const ringGeo = new THREE.RingGeometry(0.8 + i * 0.3, 0.85 + i * 0.3, 64);
      const ringMat = new THREE.MeshPhysicalMaterial({
        color: '#ffffff',
        transparent: true,
        opacity: 0.03 - i * 0.005,
        side: THREE.DoubleSide,
        metalness: 0.5,
        roughness: 0.3,
      });
      const ring = new THREE.Mesh(ringGeo, ringMat);
      ring.position.set(0, 0, -2 - i * 1.5);
      ring.rotation.x = Math.PI / 2.5 + (Math.random() - 0.5) * 0.5;
      ring.rotation.y = Math.random() * Math.PI * 2;
      ring.userData = {
        rotSpeed: 0.1 + Math.random() * 0.15,
        rotateX: 0.1 + Math.random() * 0.2,
        index: i,
      };
      this.scene.add(ring);
      this.rings.push(ring);
    }
  }

  createParticleField() {
    const count = 600;
    const positions = new Float32Array(count * 3);
    const sizes = new Float32Array(count);
    const colors = new Float32Array(count * 3);

    for (let i = 0; i < count; i++) {
      const radius = 3 + Math.random() * 4;
      const theta = Math.random() * Math.PI * 2;
      const phi = Math.acos(2 * Math.random() - 1);

      positions[i * 3] = radius * Math.sin(phi) * Math.cos(theta);
      positions[i * 3 + 1] = radius * Math.sin(phi) * Math.sin(theta);
      positions[i * 3 + 2] = radius * Math.cos(phi);

      sizes[i] = 0.01 + Math.random() * 0.03;
      colors[i * 3] = 1;
      colors[i * 3 + 1] = 1;
      colors[i * 3 + 2] = 1;
    }

    const geo = new THREE.BufferGeometry();
    geo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    geo.setAttribute('size', new THREE.BufferAttribute(sizes, 1));
    geo.setAttribute('color', new THREE.BufferAttribute(colors, 3));

    const mat = new THREE.PointsMaterial({
      size: 0.025,
      transparent: true,
      opacity: 0.6,
      blending: THREE.AdditiveBlending,
      sizeAttenuation: true,
      vertexColors: true,
    });

    this.particles = new THREE.Points(geo, mat);
    this.scene.add(this.particles);
  }

  addLights() {
    const ambient = new THREE.AmbientLight('#ffffff', 0.2);
    this.scene.add(ambient);

    const keyLight = new THREE.DirectionalLight('#ffffff', 1.5);
    keyLight.position.set(5, 5, 5);
    this.scene.add(keyLight);

    const fillLight = new THREE.DirectionalLight('#4488ff', 0.5);
    fillLight.position.set(-5, 0, 3);
    this.scene.add(fillLight);

    const rimLight = new THREE.DirectionalLight('#ffffff', 0.8);
    rimLight.position.set(0, -5, -5);
    this.scene.add(rimLight);
  }

  bindEvents() {
    document.addEventListener('mousemove', (e) => {
      this.mouse.targetX = (e.clientX / window.innerWidth) * 2 - 1;
      this.mouse.targetY = -(e.clientY / window.innerHeight) * 2 + 1;
    });

    window.addEventListener('resize', () => this.resize());
  }

  resize() {
    const rect = this.container.getBoundingClientRect();
    this.camera.aspect = rect.width / rect.height;
    this.camera.updateProjectionMatrix();
    this.renderer.setSize(rect.width, rect.height);
  }

  animate() {
    requestAnimationFrame(() => this.animate());

    const time = this.clock.getElapsedTime();

    this.mouse.x += (this.mouse.targetX - this.mouse.x) * 0.05;
    this.mouse.y += (this.mouse.targetY - this.mouse.y) * 0.05;

    this.meshes.forEach((mesh, i) => {
      const ud = mesh.userData;
      mesh.rotation.x += 0.005 * ud.rotSpeed.x;
      mesh.rotation.y += 0.008 * ud.rotSpeed.y;
      mesh.position.y = ud.baseY + Math.sin(time * ud.floatSpeed + ud.floatOffset) * ud.floatAmp;
      mesh.position.x += (this.mouse.x * ud.mouseInfluence * 0.3 - (mesh.position.x - (mesh.userData.originalX || mesh.position.x))) * 0.01;
      if (!mesh.userData.originalX) mesh.userData.originalX = mesh.position.x;
    });

    this.rings.forEach((ring) => {
      ring.rotation.z += 0.002 * ring.userData.rotSpeed;
      ring.rotation.x += 0.001 * ring.userData.rotateX * Math.sin(time * 0.1 + ring.userData.index);
    });

    if (this.particles) {
      this.particles.rotation.x = time * 0.01 + this.mouse.y * 0.05;
      this.particles.rotation.y = time * 0.015 + this.mouse.x * 0.05;
    }

    this.camera.position.x += (this.mouse.x * 0.2 - this.camera.position.x) * 0.02;
    this.camera.position.y += (this.mouse.y * 0.15 - this.camera.position.y) * 0.02;
    this.camera.lookAt(0, 0, -1);

    this.renderer.render(this.scene, this.camera);
  }

  destroy() {
    if (this.renderer) {
      this.renderer.dispose();
      this.container?.removeChild(this.renderer.domElement);
    }
  }
}

export function initHero3D() {
  const canvas = document.getElementById('hero-3d-canvas');
  if (canvas) {
    return new Hero3D(canvas);
  }
  return null;
}
