<x-layout title="Bobot Kriteria">
  @section('content')
  <div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-6">
      <h2 class="text-lg font-bold text-slate-800"><i class="fa-solid fa-sliders text-indigo-600 mr-2"></i>Bobot Kriteria</h2>
      <button onclick="document.getElementById('addKriteria').classList.remove('hidden')" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 flex items-center gap-2"><i class="fa-solid fa-plus"></i> Tambah Kriteria</button>
    </div>

    <div id="addKriteria" class="hidden mt-6 bg-white p-5 rounded-xl border shadow-sm">
      <h3 class="text-sm font-semibold text-slate-800 mb-3">Tambah Kriteria Baru</h3>
      <form action="{{ route('kriteria.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        @csrf
        <div>
          <label class="block text-xs text-slate-500 mb-1">Kode</label>
          <input name="kode" required maxlength="10" class="w-full border rounded-lg px-3 py-2 text-sm uppercase focus:ring-2 focus:ring-indigo-500" placeholder="C1">
        </div>
        <div class="md:col-span-2">
          <label class="block text-xs text-slate-500 mb-1">Nama Kriteria</label>
          <input name="nama" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500" placeholder="Contoh: Jumlah KK Prasejahtera">
        </div>
        <div>
          <label class="block text-xs text-slate-500 mb-1">Bobot</label>
          <input name="bobot" type="number" step="0.1" min="0" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500" placeholder="4">
        </div>
        <div>
          <label class="block text-xs text-slate-500 mb-1">Tipe</label>
          <select name="tipe" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
            <option value="benefit">Benefit (semakin tinggi semakin baik)</option>
            <option value="cost">Cost (semakin rendah semakin baik)</option>
          </select>
        </div>
        <div class="md:col-span-4">
          <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700"><i class="fa-solid fa-save mr-2"></i>Simpan</button>
          <button type="button" onclick="document.getElementById('addKriteria').classList.add('hidden')" class="ml-2 border rounded-lg px-4 py-2 text-sm text-slate-600 hover:bg-slate-100">Batal</button>
        </div>
      </form>
    </div>

    <div class="mt-8 bg-white rounded-xl border overflow-hidden shadow-sm">
      <table class="w-full text-left">
        <thead class="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500">
          <tr>
            <th class="px-4 py-3">#</th>
            <th class="px-4 py-3">Kode</th>
            <th class="px-4 py-3">Nama Kriteria</th>
            <th class="px-4 py-3 text-center">Bobot</th>
            <th class="px-4 py-3 text-center">Tipe</th>
            <th class="px-4 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          @foreach ($kriterias as $i => $k)
          <tr class="hover:bg-slate-50">
            <td class="px-4 py-3 text-slate-500 text-[11px]">{{ $i + 1 }}</td>
            <td class="px-4 py-3 font-mono text-slate-800">{{ $k->kode }}</td>
            <td class="px-4 py-3 font-medium text-slate-800">{{ $k->nama }}</td>
            <td class="px-4 py-3 text-xs text-center font-semibold text-indigo-600">{{ $k->bobot }}</td>
            <td class="px-4 py-3 text-xs text-center">
              <span class="inline-block px-2 py-1 rounded text-[10px] {{ $k->tipe === 'benefit' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">{{ $k->tipe }}</span>
            </td>
            <td class="px-4 py-3 text-right">
              <button onclick="editKriteria({{ $k->id }}, '{{ addslashes($k->kode) }}', '{{ addslashes($k->nama) }}', {{ $k->bobot }}, '{{ $k->tipe }}')" class="text-indigo-600 hover:text-indigo-800 text-xs"><i class="fa-solid fa-pen"></i></button>
              <form action="{{ route('kriteria.destroy', $k) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kriteria ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800 text-xs ml-2"><i class="fa-solid fa-trash"></i></button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    @if ($kriterias->isEmpty())
      <div class="mt-6 text-center text-slate-500 text-sm py-8">Belum ada data kriteria.</div>
    @endif
  </div>

  <div id="editKriteria" class="fixed inset-0 bg-black/50 hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl p-6 shadow-xl max-w-md w-full">
      <h3 class="text-sm font-semibold text-slate-800 mb-4">Edit Kriteria</h3>
      <form id="editForm" action="" method="POST" class="space-y-3">
        @csrf @method('PUT')
        <input type="hidden" name="id">
        <div class="grid grid-cols-2 gap-3">
          <div>
            <label class="block text-xs text-slate-500 mb-1">Kode</label>
            <input name="kode" required maxlength="10" class="w-full border rounded-lg px-3 py-2 text-sm uppercase focus:ring-2 focus:ring-indigo-500">
          </div>
          <div>
            <label class="block text-xs text-slate-500 mb-1">Tipe</label>
            <select name="tipe" class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
              <option value="benefit">Benefit</option>
              <option value="cost">Cost</option>
            </select>
          </div>
        </div>
        <div>
          <label class="block text-xs text-slate-500 mb-1">Nama Kriteria</label>
          <input name="nama" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
          <label class="block text-xs text-slate-500 mb-1">Bobot</label>
          <input name="bobot" type="number" step="0.1" min="0" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
        </div>
        <div class="flex justify-end gap-2 pt-4">
          <button type="button" onclick="document.getElementById('editKriteria').classList.add('hidden')" class="border rounded-lg px-4 py-2 text-sm text-slate-600 hover:bg-slate-100">Batal</button>
          <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const editForm = document.getElementById('editForm');
    function editKriteria(id, kode, nama, bobot, tipe) {
      editForm.action = '{{ route('kriteria.update', 0) }}'.replace('0', id);
      editForm.querySelector('input[name="id"]').value = id;
      editForm.querySelector('input[name="kode"]').value = kode;
      editForm.querySelector('input[name="nama"]').value = nama;
      editForm.querySelector('input[name="bobot"]').value = bobot;
      editForm.querySelector('select[name="tipe"]').value = tipe;
      document.getElementById('editKriteria').classList.remove('hidden');
    }
  </script>
  @endsection
</x-layout>
