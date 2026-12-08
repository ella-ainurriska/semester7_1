// Tabel data TOPSIS: pencarian, paginasi, dan ekspor CSV
document.addEventListener('DOMContentLoaded', () => {
  const tbody = document.getElementById('tableBody');
  const searchInput = document.getElementById('searchInput');
  const btnExport = document.getElementById('btnExport');
  const pageInfo = document.getElementById('pageInfo');
  const pager = document.getElementById('pager');
  if (!tbody) return;

  const ROWS_PER_PAGE = 10;
  let data = [];
  let filtered = [];
  let currentPage = 1;

  const statusLabel = {
    Tinggi: 'Tinggi',
    Sedang: 'Sedang',
    Rendah: 'Rendah',
  };

  const statusClass = {
    Tinggi: 'bg-red-100 text-red-700',
    Sedang: 'bg-amber-100 text-amber-700',
    Rendah: 'bg-emerald-100 text-emerald-700',
  };

  function render() {
    const start = (currentPage - 1) * ROWS_PER_PAGE;
    const page = filtered.slice(start, start + ROWS_PER_PAGE);

    tbody.innerHTML = page.map((d, i) => {
      const no = start + i + 1;
      return `
        <tr class="hover:bg-slate-50/50 transition">
          <td class="px-4 py-3 text-slate-500 text-[11px] font-medium">${no}</td>
          <td class="px-4 py-3 text-sm font-semibold text-slate-800">${d.nama}</td>
          <td class="px-4 py-3 text-xs text-slate-600">${d.latitude.toFixed(4)}, ${d.longitude.toFixed(4)}</td>
          <td class="px-4 py-3 text-xs text-slate-600">${d.d_plus.toFixed(4)}</td>
          <td class="px-4 py-3 text-xs text-slate-600">${d.d_minus.toFixed(4)}</td>
          <td class="px-4 py-3 text-sm font-semibold text-indigo-600">${d.preferensi.toFixed(4)}</td>
          <td class="px-4 py-3">
            <span class="inline-block px-2 py-1 rounded text-xs font-semibold ${statusClass[d.kategori] || 'bg-slate-100 text-slate-700'}">${statusLabel[d.kategori] || d.kategori}</span>
          </td>
        </tr>
      `;
    }).join('');

    const totalPages = Math.ceil(filtered.length / ROWS_PER_PAGE) || 1;
    currentPage = Math.min(currentPage, totalPages);
    if (pageInfo) pageInfo.textContent = `Menampilkan ${start + 1} - ${Math.min(start + ROWS_PER_PAGE, filtered.length)} dari ${filtered.length} data`;

    renderPager(totalPages);
  }

  function renderPager(totalPages) {
    if (!pager) return;
    pager.innerHTML = '';
    for (let i = 1; i <= totalPages; i++) {
      const btn = document.createElement('button');
      btn.textContent = i;
      btn.className = `w-6 h-6 rounded text-xs ${i === currentPage ? 'bg-indigo-600 text-white' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'}`;
      btn.addEventListener('click', () => {
        currentPage = i;
        render();
      });
      pager.appendChild(btn);
    }
  }

  function applyFilter() {
    const q = (searchInput.value || '').toLowerCase();
    filtered = data.filter(d => d.nama.toLowerCase().includes(q));
    currentPage = 1;
    render();
  }

  window.AppData.onDataReady(loaded => {
    data = loaded;
    filtered = [...data];
    render();

    if (searchInput) {
      searchInput.addEventListener('input', applyFilter);
    }

    if (btnExport) {
      btnExport.addEventListener('click', () => {
        const headers = ['Rank','Kecamatan','Latitude','Longitude','D+','D-','Nilai Preferensi','Status'];
        const rows = filtered.map((d, i) => [
          i + 1,
          d.nama,
          d.latitude,
          d.longitude,
          d.d_plus,
          d.d_minus,
          d.preferensi,
          d.kategori,
        ]);
        exportCSV('hasil_topsis.csv', headers, rows);
      });
    }
  });

  function exportCSV(filename, headers, rows) {
    const bom = '\uFEFF';
    const line = r => r.map(v => {
      const s = String(v == null ? '' : v);
      return /[",\n]/.test(s) ? '"' + s.replace(/"/g, '""') + '"' : s;
    }).join(',');
    const csv = [headers.join(','), ...rows.map(line)].join('\r\n');
    const blob = new Blob([bom + csv], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.setAttribute('href', url);
    a.setAttribute('download', filename);
    a.style.visibility = 'hidden';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
  }
});
