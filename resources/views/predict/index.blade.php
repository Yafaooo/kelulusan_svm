@extends('layouts.app')

@section('content')
<div class="flex items-center justify-between mb-4">
  <h2 class="text-xl font-semibold">Riwayat Prediksi</h2>
  <a href="{{ route('predict.create') }}" class="px-4 py-2 rounded-xl bg-blue-600 text-white hover:bg-blue-700">+ Prediksi Baru</a>
</div>

<div class="bg-white rounded-2xl shadow overflow-x-auto">
  <table class="min-w-full text-sm">
    <thead class="bg-slate-50">
      <tr>
        <th class="px-4 py-3 text-left">Nama</th>
        <th class="px-4 py-3 text-left">Nilai Raport</th>
        <th class="px-4 py-3 text-left">Ekstrakurikuler</th>
        <th class="px-4 py-3 text-left">Kehadiran (%)</th>
        <th class="px-4 py-3 text-left">Hasil</th>
        <th class="px-4 py-3 text-left">Waktu</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($data as $row)
      <tr class="border-t">
        <td class="px-4 py-3">{{ $row->nama }}</td>
        <td class="px-4 py-3">{{ $row->nilai_raport }}</td>
        <td class="px-4 py-3">{{ $row->ekstrakurikuler }}</td>
        <td class="px-4 py-3">{{ $row->kehadiran }}</td>
        <td class="px-4 py-3">
          <span class="px-2 py-1 rounded-xl text-xs {{ $row->hasil==='Lulus'?'bg-blue-50 text-blue-700':'bg-red-50 text-red-700' }}">{{ $row->hasil }}</span>
        </td>
        <td class="px-4 py-3 text-slate-500">{{ $row->created_at->format('d M Y H:i') }}</td>
      </tr>
      @empty
      <tr><td colspan="6" class="px-4 py-6 text-center text-slate-500">Belum ada prediksi.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="mt-4">
  {{ $data->links() }}
</div>
@endsection
