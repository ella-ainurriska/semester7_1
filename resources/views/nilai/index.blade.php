<x-layout title="Input Nilai Indikator">
  @section('content')
  <div class="max-w-6xl mx-auto">
    <div class="flex items-center justify-between mb-6">
      <h2 class="text-lg font-bold text-slate-800"><i class="fa-solid fa-pen-to-square text-indigo-600 mr-2"></i>Input Nilai Indikator</h2>
      <p class="text-xs text-slate-500">Masukkan nilai masing-masing kecamatan terhadap setiap kriteria. Nilai akan digunakan dalam perhitungan TOPSIS.</p>
    </div>

    <div class="bg-white rounded-xl border overflow-hidden shadow-sm">
      <form action="{{ route('nilai.store') }}" method="POST" class="p-5">
        @csrf
        <div class="flex flex-wrap items-center gap-4 mb-5">
          <div class="flex-1 min-w-[200px]">
            <label class="block text-xs text-slate-500 mb-1">Pilih Kecamatan</label>
            <select name="kecamatan_id" id="kecamatanSelect" required class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
              <option value="">-- Pilih Kecamatan --</option>
              @foreach ($kecamatans as $kec)
                <option value="{{ $kec->id }}">{{ $kec->nama }}</option>
              @endforeach
            </select>
          </div>
          <button type="submit" class="bg-indigo-600 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700"><i class="fa-solid fa-save mr-2"></i>Simpan Nilai</button>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500">
              <tr>
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Nama Kriteria</th>
                <th class="px-4 py-3 text-center">Tipe</th>
                <th class="px-4 py-3 text-center">Nilai</th>
              </tr>
            </thead>
            <tbody id="nilaiBody" class="divide-y">
              @foreach ($kriterias as $i => $k)
              <tr class="hover:bg-slate-50">
                <td class="px-4 py-3 text-slate-500 text-[11px]">{{ $i + 1 }}</td>
                <td class="px-4 py-3 font-mono text-slate-800">{{ $k->kode }}</td>
                <td class="px-4 py-3 font-medium text-slate-800">{{ $k->nama }}</td>
                <td class="px-4 py-3 text-xs text-center">
                  <span class="inline-block px-2 py-1 rounded text-[10px] {{ $k->tipe === 'benefit' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">{{ $k->tipe }}</span>
                </td>
                <td class="px-4 py-3 text-center">
                  <input type="hidden" name="kriteria_id[]" value="{{ $k->id }}">
                  <input name="nilai[]" type="number" step="any" class="w-full border rounded-lg px-3 py-2 text-sm text-center focus:ring-2 focus:ring-indigo-500" @if (old('kecamatan_id')) value="{{ old('nilai')[$k->id] ?? old('nilai')[$i] ?? '' }}" @endif>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <input type="hidden" name="kecamatan_id" id="kecamatanIdInput">
      </form>
    </div>

    <!-- Tabel nilai tersimpan -->
    @if ($nilais->count())
    <div class="mt-8 bg-white rounded-xl border overflow-hidden shadow-sm">
      <table class="w-full text-left">
        <thead class="bg-slate-50 text-[11px] uppercase tracking-wide text-slate-500">
          <tr>
            <th class="px-4 py-3">Kecamatan</th>
            <th class="px-4 py-3">Kriteria</th>
            <th class="px-4 py-3 text-center">Nilai</th>
            <th class="px-4 py-3 text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          @foreach ($nilais as $nilai)
          <tr class="hover:bg-slate-50">
            <td class="px-4 py-3 font-medium text-slate-800">{{ $nilai->kecamatan->nama }}</td>
            <td class="px-4 py-3 font-mono text-slate-800">{{ $nilai->kriteria->kode }}</td>
            <td class="px-4 py-3 text-center text-sm">{{ $nilai->nilai }}</td>
            <td class="px-4 py-3 text-right">
              <form action="{{ route('nilai.destroy', $nilai) }}" method="POST" class="inline" onsubmit="return confirm('Hapus nilai ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-red-600 hover:text-red-800 text-xs"><i class="fa-solid fa-trash"></i></button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @endif
  </div>

  <script>
    const select = document.getElementById('kecamatanSelect');
    const input = document.getElementById('kecamatanIdInput');
    const form = document.querySelector('form');
    select.addEventListener('change', () => {
      input.value = select.value;
    });
  </script>
  @endsection
</x-layout>
