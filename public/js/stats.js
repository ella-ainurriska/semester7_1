// Kartu statistik dasbor
document.addEventListener('DOMContentLoaded', () => {
  const container = document.getElementById('stats');
  if (!container) return;

  window.AppData.onDataReady(data => {
    const total = data.length;
    const tinggi = data.filter(d => d.kategori === 'Tinggi').length;
    const sedang = data.filter(d => d.kategori === 'Sedang').length;
    const rendah = data.filter(d => d.kategori === 'Rendah').length;
    const maxPref = data.length ? Math.max(...data.map(d => d.preferensi)) : 0;
    const top = data.length ? data[0] : null;

    const cards = [
      { label: 'Total Kecamatan', value: total, icon: 'fa-city', color: 'bg-indigo-600' },
      { label: 'Prioritas Tinggi', value: tinggi, icon: 'fa-triangle-exclamation', color: 'bg-red-600' },
      { label: 'Prioritas Sedang', value: sedang, icon: 'fa-circle-exclamation', color: 'bg-amber-600' },
      { label: 'Prioritas Rendah', value: rendah, icon: 'fa-circle-check', color: 'bg-emerald-600' },
      { label: 'Nilai Preferensi Tertinggi', value: maxPref.toFixed(3), icon: 'fa-chart-line', color: 'bg-indigo-600' },
    ];

    container.innerHTML = cards.map(card => `
      <div class="bg-white rounded-xl border p-5 shadow-sm">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-xs text-slate-500 uppercase tracking-wide">${card.label}</p>
            <h3 class="text-2xl font-bold text-slate-800 mt-1">${card.value}</h3>
          </div>
          <div class="w-10 h-10 rounded-lg ${card.color} flex items-center justify-center text-white text-xs">
            <i class="fa-solid ${card.icon}"></i>
          </div>
        </div>
      </div>
    `).join('');
  });
});
