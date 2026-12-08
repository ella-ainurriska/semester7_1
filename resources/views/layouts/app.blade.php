<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'SIG' }} - SIG Kemiskinan Bappeda Kab. Pamekasan</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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
        <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('home') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}"><i class="fa-solid fa-map w-4"></i> Peta Spasial GIS</a>
        <a href="#ranking" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 text-slate-300"><i class="fa-solid fa-ranking-star w-4"></i> Peringkat Prioritas</a>
        <a href="#matriks" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 text-slate-300"><i class="fa-solid fa-table w-4"></i> Matriks TOPSIS</a>
      </div>
      <div>
        <p class="px-3 mb-2 text-[10px] font-semibold tracking-widest text-slate-500">MANAJEMEN DATA</p>
        <a href="{{ route('kriteria.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('kriteria.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}"><i class="fa-solid fa-sliders w-4"></i> Bobot Kriteria</a>
        <a href="{{ route('nilai.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('nilai.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}"><i class="fa-solid fa-pen-to-square w-4"></i> Input Nilai Indikator</a>
        <a href="{{ route('kecamatan.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('kecamatan.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 text-slate-300' }}"><i class="fa-solid fa-city w-4"></i> Data Wilayah &amp; Geospasial</a>
      </div>
      <div>
        <p class="px-3 mb-2 text-[10px] font-semibold tracking-widest text-slate-500">PENGATURAN &amp; LAPORAN</p>
        <button onclick="window.print()" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 text-slate-300"><i class="fa-solid fa-print w-4"></i> Ekspor &amp; Cetak Laporan</a>
        <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-slate-800 text-slate-300"><i class="fa-solid fa-gear w-4"></i> Pengaturan Akun</a>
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
    <header class="flex items-center justify-between px-8 py-4 bg-white border-b">
      <div>
        <p class="text-[11px] text-slate-500">DASHBOARD <span class="mx-1">/</span>
          <span class="text-sm font-semibold text-slate-800">{{ $title ?? 'Halaman' }}</span></p>
        <p class="text-xs text-slate-500 mt-1"><span class="inline-block w-1.5 h-1.5 bg-indigo-600 rounded-full mr-1"></span>Data diperbarui: <span id="tglUpdate"></span></p>
      </div>
      <div class="flex items-center gap-3">
        <a href="{{ route('home') }}" class="px-4 py-2 text-sm border rounded-lg hover:bg-slate-50"><i class="fa-solid fa-map mr-2"></i>Kembali ke Peta</a>
      </div>
    </header>

    <div class="p-8">
      @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 mb-6 text-sm">{{ session('success') }}</div>
      @endif
      @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 mb-6 text-sm">
          <ul class="list-disc list-inside space-y-1">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif
      @yield('content')
    </div>
  </main>
</div>

<script>
  document.getElementById('tglUpdate').textContent =
    new Date().toLocaleString('id-ID', { dateStyle: 'long', timeStyle: 'short' }) + ' WIB';
</script>
</body>
</html>
