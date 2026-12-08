// Daftar peringkat dan rekomendasi intervensi
document.addEventListener('DOMContentLoaded', () => {
  const container = document.getElementById('rankingList');
  const rekomendasi = document.getElementById('rekomendasi');
  const filterSelect = document.getElementById('filterStatus');
  if (!container || !rekomendasi) return;

  const kategoriLabel = {
    Tinggi: 'Prioritas Tinggi - Intervensi segera',
    Sedang: 'Prioritas Sedang - Pantau dan perbaiki',
    Rendah: 'Prioritas Rendah - Pemantauan rutin',
  };

  const kategoriBadge = {
    Tinggi: 'bg-red-100 text-red-700',
    Sedang: 'bg-amber-100 text-amber-700',
    Rendah: 'bg-emerald-100 text-emerald-700',
  };

  function render(data) {
    container.innerHTML = data.map((d, i) => `
      <div class="flex items-center justify-between gap-3 p-3 rounded-lg border bg-slate-50/50">
        <div class="flex items-center gap-3">
          <span class="w-6 h-6 rounded-full bg-indigo-600 text-white text-xs flex items-center justify-center font-bold">${d.peringkat}</span>
          <div>
            <div class="text-sm font-semibold text-slate-800">${d.nama}</div>
            <div class="text-[11px] text-slate-500">Peringkat ${d.peringkat} &#8226; Lat ${d.latitude.toFixed(4)}, Lng ${d.longitude.toFixed(4)}</div>
          </div>
        </div>
        <div class="text-right">
          <span class="inline-block px-2 py-1 rounded text-xs font-semibold ${kategoriBadge[d.kategori] || 'bg-slate-100 text-slate-700'}">${d.kategori}</span>
          <div class="text-xs font-bold text-slate-800 mt-1">V = ${d.preferensi.toFixed(3)}</div>
        </div>
      </div>
    `).join('');

    const top = data[0];
    rekomendasi.innerHTML = `
      <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4">
        <h3 class="text-sm font-bold text-indigo-800 mb-1">Rekomendasi Intervensi Utama</h3>
        <p class="text-xs text-indigo-700 mb-2">Kecamatan <strong>${top.nama}</strong> menempati peringkat 1 dengan nilai preferensi ${top.preferensi.toFixed(3)} (kategori ${top.kategori}). Direkomendasikan untuk menerima intervensi kemiskinan prioritas pertama.</p>
        <ul class="text-xs text-indigo-700 space-y-1 list-disc list-inside">
          <li>Fokus program bantuan sosial ke ${top.nama}.</li>
          <li>Percepat pembangunan infrastruktur dasar dan akses air bersih.</li>
          <li>Program kelayakan hunian (RTLH) dan pendidikan layak.</li>
        </ul>
      </div>
    `;
  }

  window.AppData.onDataReady(data => {
    render(data);

    if (filterSelect) {
      filterSelect.addEventListener('change', () => {
        const val = filterSelect.value;
        const filtered = val ? data.filter(d => d.kategori === val) : data;
        render(filtered);
      });
    }
  });
});
