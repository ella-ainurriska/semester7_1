<x-layout title="Data Wilayah & Geospasial">
  @section('content')
  <div class="max-w-4xl mx-auto">
    <div class="flex items-center justify-between mb-6">
      <h2 class="text-lg font-bold text-slate-800"><i class="fa-solid fa-city text-indigo-600 mr-2"></i>Data Wilayah & Geospasial</h2>
      <button onclick="document.getElementById('addKecamatan').classList.remove('hidden')" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 flex items-center gap-2"><i class="fa-solid fa-plus"></i> Tambah Kecamatan</button>
    </div>

    <!-- Form Tambah -->
    <div id="addKecamatan" class="hidden mt-6 bg-white p-5 rounded-xl border shadow-sm">
      <h3 class="text-sm font-semibold text-slate-800 mb-3">Tambah Kecamatan Baru</h3>
      <form action="{{ route('kecamatan.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
        @csrf
        <div>
          <label class="block text-xs text-slate-500 mb-1">Nama Kecamatan</label>
          <input name="nama" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500" placeholder="Contoh: Proppo">
        </div>
        <div>
          <label class="block text-xs text-slate-500 mb-1">Latitude</label>
          <input name="latitude" type="number" step="any" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500" placeholder="-7.1350">
        </div>
        <div>
          <label class="block text-xs text-slate-500 mb-1">Longitude</label>
          <input name="longitude" type="number" step="any" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500" placeholder="113.4300">
        </div>
        <div class="md:col-span-3">
          <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700"><i class="fa-solid fa-save mr-2"></i>Simpan</button>
          <button type="button" onclick="document.getElementById('addKecamatan').classList.add('hidden')" class="ml-2 border rounded-lg px-4 py-2 text-sm text-slate-600 hover:bg-slate-100">Batal</button>
        </div>
      </form>
    </div>

    <!-- Tabel Data -->
    <div class="mt-8 bg-white rounded-xl border overflow-hidden shadow-sm">
      <table class="w-full text-left">
        <thead class="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500">
          <tr>
            <th class="px-4 py-3">#</th>
            <th class="px-4 py-3">Nama Kecamatan</th>
            <th class="px-4 py-3">Latitude</th>
            <th class="px-4 py-3">Longitude</th>
            <th class="px-4 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          @foreach ($kecamatans as $i => $kec)
          <tr class="hover:bg-slate-50">
            <td class="px-4 py-3 text-slate-500 text-[11px]">{{ $i + 1 }}</td>
            <td class="px-4 py-3 font-medium text-slate-800">{{ $kec->nama }}</td>
            <td class="px-4 py-3 text-xs text-slate-600">{{ $kec->latitude }}</td>
            <td class="px-4 py-3 text-xs text-slate-600">{{ $kec->longitude }}</td>
            <td class="px-4 py-3 text-right">
              <button onclick="editKecamatan({{ $kec->id }}, '{{ addslashes($kec->nama) }}', {{ $kec->latitude }}, {{ $kec->longitude }})" class="text-indigo-600 hover:text-indigo-800 text-xs"><i class="fa-solid fa-pen"></i></button>
              <form action="{{ route('kecamatan.destroy', $kec) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800 text-xs ml-2"><i class="fa-solid fa-trash"></i></button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    @if ($kecamatans->isEmpty())
      <div class="mt-6 text-center text-slate-500 text-sm py-8">Belum ada data kecamatan.</div>
    @endif
  </div>

  <!-- Form Edit (Modal sederhana) -->
  <div id="editKecamatan" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl p-6 shadow-xl max-w-md w-full">
      <h3 class="text-sm font-semibold text-slate-800 mb-4">Edit Kecamatan</h3>
      <form id="editForm" action="" method="POST" class="space-y-3">
        @csrf @method('PUT')
        <input type="hidden" name="id">
        <div>
          <label class="block text-xs text-slate-500 mb-1">Nama Kecamatan</label>
          <input name="nama" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
        </div>
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs text-slate-500 mb-1">Latitude</label>
            <input name="latitude" type="number" step="any" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
          </div>
          <div>
            <label class="block text-xs text-slate-500 mb-1">Longitude</label>
            <input name="longitude" type="number" step="any" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
          </div>
        </div>
        <div class="flex justify-end gap-2 pt-4">
          <button type="button" onclick="document.getElementById('editKecamatan').classList.add('hidden')" class="border rounded-lg px-4 py-2 text-sm text-slate-600 hover:bg-slate-100">Batal</button>
          <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const editForm = document.getElementById('editForm');
    function editKecamatan(id, nama, lat, lng) {
      editForm.action = '{{ route('kecamatan.update', 0) }}'.replace('0', id);
      editForm.querySelector('input[name="id"]').value = id;
      editForm.querySelector('input[name="nama"]').value = nama;
      editForm.querySelector('input[name="latitude"]').value = lat;
      editForm.querySelector('input[name="longitude"]').value = lng;
      document.getElementById('editKecamatan').classList.remove('hidden');
    }
  </script>
  @endsection
</x-layout>
