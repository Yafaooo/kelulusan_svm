@extends('layouts.app')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow p-6 mx-auto">
  <h3 class="text-lg font-semibold mb-4">Tambah Data Latih</h3>
  <form action="{{ route('training.store') }}" method="POST" class="space-y-4">
    @csrf
    @include('training.form')
    <div class="pt-2">
      <button class="px-4 py-2 rounded-xl bg-blue-600 text-white hover:bg-blue-700">Simpan</button>
      <a href="{{ route('training.index') }}" class="px-4 py-2 rounded-xl bg-slate-200">Batal</a>
    </div>
  </form>
</div>
@endsection
