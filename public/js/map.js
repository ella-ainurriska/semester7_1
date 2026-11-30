// Peta Leaflet + toggle Batas Wilayah / Point Centroid / Heatmap
const map = L.map('map').setView([-7.12, 113.48], 10);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
  attribution: '© OpenStreetMap contributors'
}).addTo(map);

const popupHtml = d => `
  <div style="min-width:200px">
    <b>Kec. ${d.nama}</b> <span style="float:right;font-size:10px;color:${STATUS_STYLE[d.status].color}">PRIORITAS #${d.rank}</span>
    <hr style="margin:6px 0">
    Nilai Preferensi (V): <b>${fmt(d.v)}</b><br>
    Status: <b style="color:${STATUS_STYLE[d.status].color}">${d.status}</b><br>
    <small>${d.program}</small>
  </div>`;

const layers = {
  centroid: L.layerGroup(DATA.map(d =>
    L.circleMarker([d.lat, d.lng], { radius: 11, color: '#fff', weight: 2, fillColor: STATUS_STYLE[d.status].color, fillOpacity: 1 })
      .bindPopup(popupHtml(d)))),
  // Catatan: batas asli butuh GeoJSON kecamatan. Sementara pakai zona lingkaran.
  batas: L.layerGroup(DATA.map(d =>
    L.circle([d.lat, d.lng], { radius: 6000, color: STATUS_STYLE[d.status].color, weight: 2, dashArray: '5 5', fillColor: STATUS_STYLE[d.status].color, fillOpacity: 0.3 })
      .bindPopup(popupHtml(d)))),
  heatmap: L.layerGroup(DATA.map(d =>
    L.circle([d.lat, d.lng], { radius: 4000 + d.v * 8000, stroke: false, fillColor: STATUS_STYLE[d.status].color, fillOpacity: 0.28 })
      .bindPopup(popupHtml(d))))
};

const tombol = [
  { key: 'batas', label: 'Batas Wilayah', icon: 'fa-draw-polygon' },
  { key: 'centroid', label: 'Point Centroid', icon: 'fa-location-dot' },
  { key: 'heatmap', label: 'Heatmap', icon: 'fa-fire' }
];
let aktif = null;

function tampilLayer(key) {
  if (aktif) map.removeLayer(layers[aktif]);
  layers[key].addTo(map);
  aktif = key;
  document.getElementById('mapToggle').innerHTML = tombol.map(t => `
    <button onclick="tampilLayer('${t.key}')" class="px-3 py-1.5 rounded-lg font-medium ${t.key === key ? 'bg-indigo-600 text-white' : 'bg-indigo-50 text-indigo-700 hover:bg-indigo-100'}">
      <i class="fa-solid ${t.icon} mr-1"></i>${t.label}</button>`).join('');
}
tampilLayer('centroid');

// Legenda (teks biasa, tanpa LaTeX)
const legenda = L.control({ position: 'bottomleft' });
legenda.onAdd = () => {
  const el = L.DomUtil.create('div');
  el.style.cssText = 'background:#fff;padding:10px 12px;border-radius:10px;font-size:12px;box-shadow:0 2px 8px rgba(0,0,0,.15)';
  el.innerHTML = `<b>Klasifikasi Prioritas</b><br>
    <span style="color:#dc2626">●</span> Tinggi (V ≥ 0,66)<br>
    <span style="color:#f59e0b">●</span> Sedang (0,33 ≤ V &lt; 0,66)<br>
    <span style="color:#16a34a">●</span> Rendah (V &lt; 0,33)`;
  return el;
};
legenda.addTo(map);

// Dipanggil dari tombol "Detail" di peringkat/tabel
function fokusKecamatan(nama) {
  const d = DATA.find(x => x.nama === nama);
  if (!d) return;
  map.flyTo([d.lat, d.lng], 12);
  layers[aktif].eachLayer(l => {
    const p = l.getLatLng();
    if (p.lat === d.lat && p.lng === d.lng) l.openPopup();
  });
  document.getElementById('map').scrollIntoView({ behavior: 'smooth', block: 'center' });
}