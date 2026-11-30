// Kartu peringkat + filter status + rekomendasi kebijakan
function renderRanking() {
  const filter = document.getElementById('filterStatus').value;
  const list = DATA.filter(d => !filter || d.status === filter);

  document.getElementById('rankingList').innerHTML = list.map(d => {
    const s = STATUS_STYLE[d.status];
    return `
    <div class="border rounded-xl p-4 ${s.card}">
      <div class="flex items-center justify-between">
        <p class="font-semibold text-sm"><span class="text-xs px-1.5 py-0.5 rounded ${s.badge} mr-1">#${d.rank}</span>Kec. ${d.nama}</p>
        <span class="text-[11px] px-2 py-0.5 rounded-full font-semibold ${s.badge}">${d.status}</span>
      </div>
      <div class="flex justify-between text-[11px] text-slate-500 mt-2 font-mono">
        <span>D⁺: ${fmt(d.dPlus)} | D⁻: ${fmt(d.dMin)}</span><span>V: ${fmt(d.v)}</span>
      </div>
      <div class="h-1.5 bg-slate-200 rounded-full mt-2"><div class="h-1.5 rounded-full ${s.bar}" style="width:${d.v * 100}%"></div></div>
      <div class="flex justify-between items-center mt-3 text-xs">
        <span class="text-slate-600">${d.program}</span>
        <button onclick="fokusKecamatan('${d.nama}')" class="text-indigo-600 font-semibold hover:underline">Detail →</button>
      </div>
    </div>`;
  }).join('') || '<p class="text-sm text-slate-500">Tidak ada data.</p>';
}

function renderRekomendasi() {
  const tinggi = DATA.filter(d => d.status === 'Tinggi').map(d => d.nama);
  document.getElementById('rekomendasi').innerHTML = `
    <div class="rounded-xl border border-indigo-200 bg-indigo-50 p-4 text-xs">
      <p class="font-bold text-sm mb-1"><i class="fa-regular fa-lightbulb text-indigo-600 mr-1"></i>Rekomendasi Kebijakan</p>
      <p class="text-slate-700">Fokuskan alokasi anggaran penanggulangan kemiskinan pada wilayah berprioritas tinggi
      (<b>${tinggi.join(' &amp; ') || '-'}</b>) untuk percepatan penurunan angka kemiskinan.</p>
    </div>`;
}

document.getElementById('filterStatus').addEventListener('change', renderRanking);
renderRanking();
renderRekomendasi();