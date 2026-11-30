// Tabel interaktif: pencarian, ekspor CSV, pagination
const PAGE_SIZE = 5;
let halaman = 1;

function dataTersaring() {
  const q = document.getElementById('searchInput').value.toLowerCase();
  return DATA.filter(d => d.nama.toLowerCase().includes(q) || d.wilayah.toLowerCase().includes(q));
}

function renderTabel() {
  const hasil = dataTersaring();
  const total = Math.max(1, Math.ceil(hasil.length / PAGE_SIZE));
  if (halaman > total) halaman = total;
  const mulai = (halaman - 1) * PAGE_SIZE;
  const tampil = hasil.slice(mulai, mulai + PAGE_SIZE);

  document.getElementById('tableBody').innerHTML = tampil.map(d => {
    const s = STATUS_STYLE[d.status];
    return `<tr class="hover:bg-slate-50">
      <td class="px-4 py-3"><span class="text-xs font-bold px-2 py-1 rounded ${s.badge}">#${d.rank}</span></td>
      <td class="px-4 py-3 font-semibold">Kec. ${d.nama}<p class="text-[11px] font-normal text-slate-500">${d.wilayah}</p></td>
      <td class="px-4 py-3 font-mono text-xs text-slate-500">${d.lat}, ${d.lng}</td>
      <td class="px-4 py-3 font-mono text-xs">${fmt(d.dPlus)}</td>
      <td class="px-4 py-3 font-mono text-xs">${fmt(d.dMin)}</td>
      <td class="px-4 py-3"><div class="flex items-center gap-2"><b class="text-indigo-700 font-mono">${fmt(d.v)}</b>
        <div class="w-20 h-1.5 bg-slate-200 rounded-full"><div class="h-1.5 rounded-full bg-indigo-600" style="width:${d.v * 100}%"></div></div></div></td>
      <td class="px-4 py-3"><span class="text-xs px-2.5 py-1 rounded-full font-semibold ${s.badge}">${d.status}</span></td>
    </tr>`;
  }).join('') || '<tr><td colspan="7" class="px-4 py-6 text-center text-slate-500">Data tidak ditemukan</td></tr>';

  document.getElementById('pageInfo').textContent =
    hasil.length ? `Menampilkan ${mulai + 1} - ${mulai + tampil.length} dari ${hasil.length} kecamatan` : 'Tidak ada data';

  let btn = `<button ${halaman === 1 ? 'disabled' : ''} onclick="gantiHalaman(${halaman - 1})" class="px-3 py-1 rounded border disabled:opacity-40">Sebelumnya</button>`;
  for (let i = 1; i <= total; i++)
    btn += `<button onclick="gantiHalaman(${i})" class="px-3 py-1 rounded border ${i === halaman ? 'bg-indigo-600 text-white' : ''}">${i}</button>`;
  btn += `<button ${halaman === total ? 'disabled' : ''} onclick="gantiHalaman(${halaman + 1})" class="px-3 py-1 rounded border disabled:opacity-40">Berikutnya</button>`;
  document.getElementById('pager').innerHTML = btn;
}

function gantiHalaman(n) { halaman = n; renderTabel(); }

function eksporCSV() {
  const baris = [['Rank', 'Kecamatan', 'Lat', 'Lng', 'D+', 'D-', 'V', 'Status']]
    .concat(dataTersaring().map(d => [d.rank, d.nama, d.lat, d.lng, d.dPlus, d.dMin, d.v, d.status]));
  const csv = baris.map(r => r.join(',')).join('\n');
  const a = document.createElement('a');
  a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv' }));
  a.download = 'hasil-topsis.csv';
  a.click();
}

document.getElementById('searchInput').addEventListener('input', () => { halaman = 1; renderTabel(); });
document.getElementById('btnExport').addEventListener('click', eksporCSV);
renderTabel();