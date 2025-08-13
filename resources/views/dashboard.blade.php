@extends('layouts.app')

@section('content')
<div class="grid md:grid-cols-3 gap-6">
  <div class="bg-white rounded-2xl shadow p-6">
    <div class="text-sm text-slate-500">Data Latih</div>
    <div class="text-3xl font-semibold">{{ $trainCount }}</div>
  </div>
  <div class="bg-white rounded-2xl shadow p-6">
    <div class="text-sm text-slate-500">Riwayat Prediksi</div>
    <div class="text-3xl font-semibold">{{ $predCount }}</div>
  </div>
  <div class="bg-white rounded-2xl shadow p-6">
    <div class="text-sm text-slate-500">Model</div>
    <div class="text-base">Latih model di menu <b>Data Latih</b> sebelum memprediksi.</div>
  </div>
</div>

<div class="mt-8 grid md:grid-cols-2 gap-6">
  <div class="bg-white rounded-2xl shadow p-6">
    <div class="flex items-center justify-between mb-3">
      <h3 class="font-semibold">Distribusi Label (Data Latih)</h3>
    </div>
    <canvas id="pieLabel"></canvas>
  </div>

  <div class="bg-white rounded-2xl shadow p-6">
    <h3 class="font-semibold mb-3">Tips Penilaian</h3>
    <ul class="space-y-2 text-slate-600 text-sm">
      <li>• Nilai Raport dan Kehadiran diinput 0–100.</li>
      <li>• Ekstrakurikuler: <b>Aktif</b> memberi pengaruh positif dalam model.</li>
      <li>• Tambah data latih representatif sebelum training.</li>
    </ul>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('pieLabel');
    new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: @json($chart['labels']),
        datasets: [{
          data: @json($chart['data'])
        }]
      },
      options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });
  });
</script>
@endsection
