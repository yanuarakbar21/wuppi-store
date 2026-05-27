export class GlobeTracker {
  constructor(container, data) {
    if (!container || !data) return;

    this.container = container;
    this.data = data;
    this.map = null;
    this.movingMarker = null;
    this.routeLine = null;
    this.progressLine = null;
    this.animationFrame = null;
    this.progress = 0;
    this.latLngs = [];
    this.movingIcon = null;

    this.init();
  }

  init() {
    const from = L.latLng(this.data.origin.lat, this.data.origin.lng);
    const to = L.latLng(this.data.destination.lat, this.data.destination.lng);

    this.map = L.map(this.container, {
      zoomControl: true,
      attributionControl: true,
      scrollWheelZoom: true,
      dragging: true,
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      maxZoom: 19,
      attribution: '&copy; OpenStreetMap contributors',
    }).addTo(this.map);

    const bounds = L.latLngBounds(from, to).pad(0.3);
    this.map.fitBounds(bounds, { padding: [40, 40], maxZoom: 12, animate: true });

    const originIcon = L.divIcon({
      className: 'tracking-marker tracking-marker-origin',
      html: `<div class="marker-dot" style="background:#22c55e"></div><div class="marker-pulse" style="background:#22c55e"></div><div class="marker-label">${this.data.origin.label || 'Origin'}</div>`,
      iconSize: [24, 24],
      iconAnchor: [12, 12],
    });

    const destIcon = L.divIcon({
      className: 'tracking-marker tracking-marker-dest',
      html: `<div class="marker-dot" style="background:#3b82f6"></div><div class="marker-pulse" style="background:#3b82f6"></div><div class="marker-label">${this.data.destination.label || 'Destination'}</div>`,
      iconSize: [24, 24],
      iconAnchor: [12, 12],
    });

    L.marker(from, { icon: originIcon }).addTo(this.map);
    L.marker(to, { icon: destIcon }).addTo(this.map);

    const midLat = (from.lat + to.lat) / 2;
    const midLng = (from.lng + to.lng) / 2;
    const midOffset = this._getRandomOffset();

    const viaPoints = [
      from,
      L.latLng(midLat + midOffset.lat, midLng + midOffset.lng),
      to,
    ];

    if (this.data.transitPoints) {
      this.data.transitPoints.forEach((pt) => {
        viaPoints.splice(viaPoints.length - 1, 0, L.latLng(pt.lat, pt.lng));
      });
    }

    this.latLngs = viaPoints;

    this.routeLine = L.polyline(viaPoints, {
      color: '#94a3b8',
      weight: 2,
      opacity: 0.4,
      dashArray: '8, 12',
    }).addTo(this.map);

    this.progressLine = L.polyline([viaPoints[0], viaPoints[0]], {
      color: '#3b82f6',
      weight: 4,
      opacity: 0.9,
      lineCap: 'round',
      lineJoin: 'round',
    }).addTo(this.map);

    this.movingIcon = L.divIcon({
      className: 'tracking-moving-marker',
      html: `<div class="moving-dot-inner"></div>`,
      iconSize: [16, 16],
      iconAnchor: [8, 8],
    });

    this.movingMarker = L.marker(viaPoints[0], {
      icon: this.movingIcon,
      zIndexOffset: 1000,
    }).addTo(this.map);

    this._startAnimation();

    setTimeout(() => this.map.invalidateSize(), 300);
  }

  _getRandomOffset() {
    const lat = (Math.random() - 0.5) * 1.5;
    const lng = (Math.random() - 0.5) * 1.5;
    return { lat, lng };
  }

  _startAnimation() {
    const animate = () => {
      this.progress += 0.002;
      if (this.progress > 1) this.progress = 0;

      const pos = this._getPointOnPolyline(this.progress);
      if (pos) {
        this.movingMarker.setLatLng(pos);
        const segmentPoints = this._getSegmentPoints(this.progress);
        if (segmentPoints.length > 1) {
          this.progressLine.setLatLngs(segmentPoints);
        }
      }

      this.animationFrame = requestAnimationFrame(animate);
    };
    animate();
  }

  _getPointOnPolyline(t) {
    if (!this.latLngs.length) return null;

    let totalDist = 0;
    const segDists = [];
    for (let i = 0; i < this.latLngs.length - 1; i++) {
      const d = this.latLngs[i].distanceTo(this.latLngs[i + 1]);
      segDists.push(d);
      totalDist += d;
    }
    if (totalDist === 0) return this.latLngs[0];

    let targetDist = t * totalDist;
    let accumulated = 0;

    for (let i = 0; i < segDists.length; i++) {
      if (targetDist <= accumulated + segDists[i]) {
        const frac = (targetDist - accumulated) / segDists[i];
        const lat = this.latLngs[i].lat + (this.latLngs[i + 1].lat - this.latLngs[i].lat) * frac;
        const lng = this.latLngs[i].lng + (this.latLngs[i + 1].lng - this.latLngs[i].lng) * frac;
        return L.latLng(lat, lng);
      }
      accumulated += segDists[i];
    }

    return this.latLngs[this.latLngs.length - 1];
  }

  _getSegmentPoints(t) {
    if (!this.latLngs.length) return [];

    let totalDist = 0;
    const segDists = [];
    for (let i = 0; i < this.latLngs.length - 1; i++) {
      const d = this.latLngs[i].distanceTo(this.latLngs[i + 1]);
      segDists.push(d);
      totalDist += d;
    }
    if (totalDist === 0) return [this.latLngs[0]];

    let targetDist = t * totalDist;
    let accumulated = 0;
    const result = [this.latLngs[0]];

    for (let i = 0; i < segDists.length; i++) {
      if (targetDist <= accumulated + segDists[i]) {
        const frac = (targetDist - accumulated) / segDists[i];
        const lat = this.latLngs[i].lat + (this.latLngs[i + 1].lat - this.latLngs[i].lat) * frac;
        const lng = this.latLngs[i].lng + (this.latLngs[i + 1].lng - this.latLngs[i].lng) * frac;
        result.push(L.latLng(lat, lng));
        break;
      } else {
        result.push(this.latLngs[i + 1]);
        accumulated += segDists[i];
      }
    }
    return result;
  }

  destroy() {
    if (this.animationFrame) cancelAnimationFrame(this.animationFrame);
    if (this.map) {
      this.map.remove();
      this.map = null;
    }
  }
}

export function initGlobeTracker() {
  const container = document.getElementById('tracking-globe');
  const data = window.TRACKING_DATA;
  if (container && data) {
    const origin = data.origin || { lat: -6.2088, lng: 106.8456, label: 'Jakarta' };
    const dest = data.destination || { lat: -7.2575, lng: 112.7521, label: 'Surabaya' };
    return new GlobeTracker(container, {
      ...data,
      origin,
      destination: dest,
    });
  }
  return null;
}
