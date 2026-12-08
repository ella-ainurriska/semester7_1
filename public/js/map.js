// Peta Leaflet dengan penanda kecamatan berwarna sesuai kategori prioritas
let map;
const markers = [];

const kategoriWarna = {
  Tinggi: '#ef4444',
  Sedang: '#f59e0b',
  Rendah: '#22c55e',
};

document.addEventListener('DOMContentLoaded', () => {
  window.AppData.onDataReady(data => {
    if (!data.length) return;

    const center = [-7.13, 113.50];

    if (!map) {
      map = L.map('map', { center, zoom: 11, scrollWheelZoom: false });

      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 18,
      }).addTo(map);
    } else {
      markers.forEach(m => map.removeLayer(m));
      markers.length = 0;
    }

    data.forEach(d => {
      if (d.latitude == null || d.longitude == null) return;

      const warna = kategoriWarna[d.kategori] || '#94a3b8';
      const marker = L.circleMarker([d.latitude, d.longitude], {
        radius: 9,
        fillColor: warna,
        color: '#fff',
        weight: 2,
        opacity: 1,
        fillOpacity: 0.85,
      }).addTo(map);

      marker.bindPopup(`
        <strong>${d.nama}</strong><br>
        Peringkat: ${d.peringkat}<br>
        Kategori: <strong>${d.kategori}</strong><br>
        Nilai Preferensi: ${d.preferensi.toFixed(3)}
      `);

      markers.push(marker);
    });

    if (markers.length) {
      const group = L.featureGroup(markers);
      map.fitBounds(group.pad(0.1).getBounds());
    }
  });
});
