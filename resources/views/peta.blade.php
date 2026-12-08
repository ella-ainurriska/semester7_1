<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SIG Kemiskinan - Bappeda Kab. Pamekasan</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>
<body class="bg-slate-50 text-slate-800">
<div class="flex min-h-screen">

  <!-- ===== SIDEBAR ===== -->
  <aside class="w-64 shrink-0 bg-slate-900 text-slate-300 flex flex-col">
    <div class="flex items-center gap-3 px-5 py-5 border-b border-slate-800">
      <div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center text-white">
        <i class="fa-solid fa-chart-column"></i>
      </div>
      <div>
        <h1 class="text-white font-bold leading-tight">SIG KEMISKINAN</h1>
        <p class="text-[10px] tracking-widest text-sky-300">BAPPEDA KAB. PAMEKASAN</p>
      </div>
    </div>
    <nav class="flex-1 px-3 py-4 space-y-6 text-sm">
      <div>
        <p class="px-3 mb-2 text-[10px] font-semibold tracking-widest text-slate-500">NAVIGASI UTAMA</p>
        <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-indigo-600 text-white font-medium"><i class="fa-solid fa-map w-4"></i> Peta Spasial GIS</a>
        <a href="#ranking" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800"><i class="fa-solid fa-ranking-star w-4"></i> Peringkat Prioritas</a>
        <a href="#matriks" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800"><i class="fa-solid fa-table w-4"></i> Matriks TOPSIS</a>
      </div>
      <div>
        <p class="px-3 mb-2 text-[10px] font-semibold tracking-widest text-slate-500">MANAJEMEN DATA</p>
        <a href="{{ route('kriteria.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-slate-800">
          <span class="flex items-center gap-3"><i class="fa-solid fa-sliders w-4"></i> Bobot Kriteria</span>
          <span class="text-xs bg-slate-700 rounded-full px-2">4</span>
        </a>
        <a href="{{ route('nilai.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800"><i class="fa-solid fa-pen-to-square w-4"></i> Input Nilai Indikator</a>
        <a href="{{ route('kecamatan.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800"><i class="fa-solid fa-city w-4"></i> Data Wilayah &amp; Geospasial</a>
      </div>
      <div>
        <p class="px-3 mb-2 text-[10px] font-semibold tracking-widest text-slate-500">PENGATURAN &amp; LAPORAN</p>
        <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800"><i class="fa-solid fa-print w-4"></i> Ekspor &amp; Cetak Laporan</a>
        <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800"><i class="fa-solid fa-gear w-4"></i> Pengaturan Akun</a>
      </div>
    </nav>
    <div class="m-3 p-3 rounded-xl bg-slate-800 flex items-center gap-3">
      <div class="w-9 h-9 rounded-full bg-indigo-500 text-white flex items-center justify-center font-bold">A</div>
      <div class="flex-1">
        <p class="text-white text-sm font-semibold">Admin Bappeda</p>
        <p class="text-[11px] text-slate-400">Kab. Pamekasan, Madura</p>
      </div>
      <i class="fa-solid fa-right-from-bracket text-slate-400"></i>
    </div>
  </aside>

  <main class="flex-1 min-w-0">
    <!-- ===== HEADER ===== -->
    <header class="flex items-center justify-between px-8 py-4 bg-white border-b">
      <div>
        <p class="text-[11px] text-slate-500">DASHBOARD <span class="mx-1">/</span>
          <span class="text-sm font-semibold text-slate-800">Peta Spasial GIS &amp; Analisis Prioritas Intervensi</span></p>
        <p class="text-xs text-slate-500 mt-1"><span class="inline-block w-1.5 h-1.5 bg-indigo-600 rounded-full mr-1"></span>Data diperbarui: <span id="tglUpdate"></span></p>
      </div>
      <div class="flex items-center gap-3">
        <button onclick="location.reload()" class="px-4 py-2 text-sm border rounded-lg hover:bg-slate-50"><i class="fa-solid fa-rotate mr-2"></i>Hitung Ulang TOPSIS</button>
        <button onclick="window.print()" class="px-4 py-2 text-sm bg-indigo-600 text-white rounded-lg hover:bg-indigo-700"><i class="fa-solid fa-file-lines mr-2"></i>Cetak Laporan Lengkap</button>
      </div>
    </header>

    <div class="p-8 space-y-6">
      <!-- KARTU STATISTIK (js/stats.js) -->
      <section id="stats" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4"></section>

      <section class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- PETA (js/map.js) -->
        <div class="xl:col-span-2 bg-white rounded-2xl border p-6">
          <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
            <div>
              <h2 class="font-bold">Visualisasi Peta Tematik Kemiskinan</h2>
              <p class="text-xs text-slate-500">Sebaran spasial zona prioritas intervensi berdasarkan preferensi multikriteria TOPSIS</p>
            </div>
            <div id="mapToggle" class="flex gap-2 text-xs"></div>
          </div>
          <div id="map" class="h-[480px] rounded-xl z-0"></div>
        </div>

        <!-- PERINGKAT (js/ranking.js) -->
        <div id="ranking" class="bg-white rounded-2xl border p-6">
          <div class="flex items-start justify-between gap-2 mb-4">
            <div>
              <h2 class="font-bold">Peringkat Intervensi Daerah</h2>
              <p class="text-xs text-slate-500">Urutan prioritas berdasarkan nilai kedekatan relatif</p>
            </div>
            <select id="filterStatus" class="text-xs border rounded-lg px-2 py-1.5">
              <option value="">Semua Status</option><option>Tinggi</option><option>Sedang</option><option>Rendah</option>
            </select>
          </div>
          <div id="rankingList" class="space-y-3"></div>
          <div id="rekomendasi" class="mt-4"></div>
        </div>
      </section>

      <!-- TABEL (js/table.js) -->
      <section id="matriks" class="bg-white rounded-2xl border p-6">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
          <div>
            <h2 class="font-bold"><i class="fa-solid fa-table text-indigo-600 mr-2"></i>Tabel Hasil Perhitungan Matriks Preferensi (TOPSIS)</h2>
            <p class="text-xs text-slate-500">Transparansi nilai jarak solusi ideal positif (D⁺), jarak solusi ideal negatif (D⁻), serta nilai preferensi akhir (V)</p>
          </div>
          <div class="flex gap-2">
            <input id="searchInput" type="text" placeholder="Cari kecamatan..." class="border rounded-lg px-3 py-2 text-sm">
            <button id="btnExport" class="px-4 py-2 text-sm border rounded-lg hover:bg-slate-50"><i class="fa-solid fa-download mr-2"></i>Ekspor CSV</button>
          </div>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500">
              <tr>
                <th class="text-left px-4 py-3">Rank</th><th class="text-left px-4 py-3">Kecamatan</th>
                <th class="text-left px-4 py-3">Koordinat (Lat, Lng)</th><th class="text-left px-4 py-3">Jarak Ideal Positif (D⁺)</th>
                <th class="text-left px-4 py-3">Jarak Ideal Negatif (D⁻)</th><th class="text-left px-4 py-3">Nilai Preferensi (V)</th>
                <th class="text-left px-4 py-3">Status</th>
              </tr>
            </thead>
            <tbody id="tableBody" class="divide-y"></tbody>
          </table>
        </div>
        <div class="flex items-center justify-between mt-4 text-xs text-slate-500">
          <span id="pageInfo"></span><div id="pager" class="flex gap-1"></div>
        </div>
      </section>
    </div>
  </main>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="{{ asset('js/data.js') }}"></script>
<script src="{{ asset('js/stats.js') }}"></script>
<script src="{{ asset('js/map.js') }}"></script>
<script src="{{ asset('js/ranking.js') }}"></script>
<script src="{{ asset('js/table.js') }}"></script>
<script>
  document.getElementById('tglUpdate').textContent =
    new Date().toLocaleString('id-ID', { dateStyle: 'long', timeStyle: 'short' }) + ' WIB';
</script>
</body>
</html>