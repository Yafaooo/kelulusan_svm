@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-4">
  <h2 class="text-xl font-semibold">Data Latih (Training Samples)</h2>
  <div class="flex gap-2">
    <a href="{{ route('training.create') }}" class="px-4 py-2 rounded-xl bg-blue-600 text-white hover:bg-blue-700">+ Tambah</a>
    <form action="{{ route('training.train') }}" method="POST">
      @csrf
      <button class="px-4 py-2 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700">
        🧠 Latih SVM
      </button>
    </form>
  </div>
</div>

<div class="bg-white rounded-2xl shadow overflow-x-auto">
  <table class="min-w-full text-sm">
    <thead class="bg-slate-50">
      <tr>
        <th class="px-4 py-3 text-left">Nama</th>
        <th class="px-4 py-3 text-left">Nilai Raport</th>
        <th class="px-4 py-3 text-left">Ekstrakurikuler</th>
        <th class="px-4 py-3 text-left">Kehadiran (%)</th>
        <th class="px-4 py-3 text-left">Label</th>
        <th class="px-4 py-3"></th>
      </tr>
    </thead>
    <tbody>
      @forelse ($data as $row)
      <tr class="border-t">
        <td class="px-4 py-3">{{ $row->nama }}</td>
        <td class="px-4 py-3">{{ $row->nilai_raport }}</td>
        <td class="px-4 py-3">
          <span class="px-2 py-1 rounded-xl text-xs {{ $row->ekstrakurikuler==='Aktif'?'bg-emerald-50 text-emerald-700':'bg-slate-100 text-slate-700' }}">
            {{ $row->ekstrakurikuler }}
          </span>
        </td>
        <td class="px-4 py-3">{{ $row->kehadiran }}</td>
        <td class="px-4 py-3">
          <span class="px-2 py-1 rounded-xl text-xs {{ $row->label==='Lulus'?'bg-blue-50 text-blue-700':'bg-red-50 text-red-700' }}">
            {{ $row->label }}
          </span>
        </td>
        <td class="px-4 py-3 text-right">
          <a href="{{ route('training.edit',$row) }}" class="px-3 py-1 rounded-lg bg-yellow-500 text-white">Edit</a>
          <form action="{{ route('training.destroy',$row) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data ini?')">
            @csrf @method('DELETE')
            <button class="px-3 py-1 rounded-lg bg-red-600 text-white">Hapus</button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada data.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="mt-4">
  {{ $data->links() }}
</div>
@endsection
