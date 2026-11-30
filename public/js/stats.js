// Kartu statistik ringkasan
(function () {
  const n = DATA.length;
  const hitung = s => DATA.filter(d => d.status === s).length;
  const persen = s => Math.round((hitung(s) / n) * 100);

  const items = [
    { label: 'TOTAL KECAMATAN TERDATA', angka: n, note: `dari ${TOTAL_KECAMATAN_PAMEKASAN} kecamatan di Pamekasan`, icon: 'fa-map', box: 'bg-indigo-50 text-indigo-600', teks: 'text-slate-800', border: 'border-slate-200' },
    { label: 'PRIORITAS TINGGI (DARURAT)', angka: hitung('Tinggi'), note: `${persen('Tinggi')}% wilayah • Intervensi Kritis`, icon: 'fa-triangle-exclamation', box: 'bg-red-50 text-red-600', teks: 'text-red-600', border: 'border-red-200' },
    { label: 'PRIORITAS SEDANG', angka: hitung('Sedang'), note: `${persen('Sedang')}% wilayah • Waspada Pemantauan`, icon: 'fa-circle-exclamation', box: 'bg-amber-50 text-amber-600', teks: 'text-amber-600', border: 'border-amber-200' },
    { label: 'PRIORITAS RENDAH (TERKENDALI)', angka: hitung('Rendah'), note: `${persen('Rendah')}% wilayah • Kondisi Stabil`, icon: 'fa-shield-halved', box: 'bg-green-50 text-green-600', teks: 'text-green-600', border: 'border-green-200' }
  ];

  document.getElementById('stats').innerHTML = items.map(i => `
    <div class="bg-white rounded-2xl border ${i.border} p-5 flex items-start justify-between">
      <div>
        <p class="text-[11px] font-semibold tracking-wide text-slate-500">${i.label}</p>
        <p class="text-4xl font-bold mt-2 ${i.teks}">${i.angka}</p>
        <p class="text-xs text-slate-500 mt-2">${i.note}</p>
      </div>
      <div class="w-11 h-11 rounded-xl ${i.box} flex items-center justify-center"><i class="fa-solid ${i.icon}"></i></div>
    </div>`).join('');
})();