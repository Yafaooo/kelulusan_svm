@extends('layouts.app')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow p-6 mx-auto">
  <h3 class="text-lg font-semibold mb-4">Form Prediksi Kelulusan</h3>
  <form action="{{ route('predict.store') }}" method="POST" class="space-y-4">
    @csrf
    <div>
      <label class="text-sm text-slate-600">Nama</label>
      <input name="nama" value="{{ old('nama') }}" class="mt-1 w-full rounded-xl border-slate-300" required>
      @error('nama')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div>
        <label class="text-sm text-slate-600">Nilai Raport</label>
        <input type="number" step="0.01" min="0" max="100" name="nilai_raport" value="{{ old('nilai_raport') }}" class="mt-1 w-full rounded-xl border-slate-300" required>
        @error('nilai_raport')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
      </div>
      <div>
        <label class="text-sm text-slate-600">Ekstrakurikuler</label>
        <select name="ekstrakurikuler" class="mt-1 w-full rounded-xl border-slate-300" required>
          <option value="" disabled selected>-- Pilih --</option>
          <option value="Aktif" {{ old('ekstrakurikuler')==='Aktif'?'selected':'' }}>Aktif</option>
          <option value="Tidak" {{ old('ekstrakurikuler')==='Tidak'?'selected':'' }}>Tidak</option>
        </select>
        @error('ekstrakurikuler')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
      </div>
      <div>
        <label class="text-sm text-slate-600">Kehadiran (%)</label>
        <input type="number" step="0.01" min="0" max="100" name="kehadiran" value="{{ old('kehadiran') }}" class="mt-1 w-full rounded-xl border-slate-300" required>
        @error('kehadiran')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
      </div>
    </div>
    <div class="pt-2">
      <button class="px-4 py-2 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700">Prediksi</button>
      <a href="{{ route('predict.index') }}" class="px-4 py-2 rounded-xl bg-slate-200">Batal</a>
    </div>
  </form>
</div>
@endsection
