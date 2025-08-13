@php
  $r = $row ?? null;
@endphp

<div>
  <label class="text-sm text-slate-600">Nama</label>
  <input name="nama" value="{{ old('nama',$r->nama??'') }}" class="mt-1 w-full rounded-xl border-slate-300" required>
  @error('nama')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
  <div>
    <label class="text-sm text-slate-600">Nilai Raport</label>
    <input type="number" step="0.01" min="0" max="100" name="nilai_raport" value="{{ old('nilai_raport',$r->nilai_raport??'') }}" class="mt-1 w-full rounded-xl border-slate-300" required>
    @error('nilai_raport')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
  </div>
  <div>
    <label class="text-sm text-slate-600">Ekstrakurikuler</label>
    <select name="ekstrakurikuler" class="mt-1 w-full rounded-xl border-slate-300" required>
      @php $ek = old('ekstrakurikuler',$r->ekstrakurikuler??''); @endphp
      <option value="" disabled {{ $ek==''?'selected':'' }}>-- Pilih --</option>
      <option value="Aktif" {{ $ek==='Aktif'?'selected':'' }}>Aktif</option>
      <option value="Tidak" {{ $ek==='Tidak'?'selected':'' }}>Tidak</option>
    </select>
    @error('ekstrakurikuler')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
  </div>
  <div>
    <label class="text-sm text-slate-600">Kehadiran (%)</label>
    <input type="number" step="0.01" min="0" max="100" name="kehadiran" value="{{ old('kehadiran',$r->kehadiran??'') }}" class="mt-1 w-full rounded-xl border-slate-300" required>
    @error('kehadiran')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
  </div>
</div>
<div>
  <label class="text-sm text-slate-600">Label (Target)</label>
  @php $lb = old('label',$r->label??''); @endphp
  <div class="mt-1 flex items-center gap-4">
    <label class="inline-flex items-center gap-2">
      <input type="radio" name="label" value="Lulus" {{ $lb==='Lulus'?'checked':'' }} required>
      <span>Lulus</span>
    </label>
    <label class="inline-flex items-center gap-2">
      <input type="radio" name="label" value="Tidak" {{ $lb==='Tidak'?'checked':'' }} required>
      <span>Tidak</span>
    </label>
  </div>
  @error('label')<div class="text-red-600 text-xs mt-1">{{ $message }}</div>@enderror
</div>
