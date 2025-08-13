@extends('layouts.app')

@section('content')
<div class="max-w-2xl bg-white rounded-2xl shadow p-6 mx-auto">
  <h3 class="text-lg font-semibold mb-4">Edit Data Latih</h3>
  <form action="{{ route('training.update',$training) }}" method="POST" class="space-y-4">
    @csrf @method('PUT')
    @include('training.form', ['row'=>$training])
    <div class="pt-2">
      <button class="px-4 py-2 rounded-xl bg-blue-600 text-white hover:bg-blue-700">Update</button>
      <a href="{{ route('training.index') }}" class="px-4 py-2 rounded-xl bg-slate-200">Batal</a>
    </div>
  </form>
</div>
@endsection
