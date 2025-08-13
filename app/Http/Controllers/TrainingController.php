<?php

namespace App\Http\Controllers;

use App\Models\TrainingSample;
use Illuminate\Http\Request;
use App\Services\ML\SVMService;

class TrainingController extends Controller
{
    public function index()
    {
        $data = TrainingSample::latest()->paginate(10);
        return view('training.index', compact('data'));
    }

    public function create()
    {
        return view('training.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'=>'required|string|max:100',
            'nilai_raport'=>'required|numeric|min:0|max:100',
            'ekstrakurikuler'=>'required|in:Aktif,Tidak',
            'kehadiran'=>'required|numeric|min:0|max:100',
            'label'=>'required|in:Lulus,Tidak',
        ]);

        TrainingSample::create($request->all());
        return redirect()->route('training.index')->with('ok','Data latih ditambahkan.');
    }

    public function edit(TrainingSample $training)
    {
        return view('training.edit', compact('training'));
    }

    public function update(Request $request, TrainingSample $training)
    {
        $request->validate([
            'nama'=>'required|string|max:100',
            'nilai_raport'=>'required|numeric|min:0|max:100',
            'ekstrakurikuler'=>'required|in:Aktif,Tidak',
            'kehadiran'=>'required|numeric|min:0|max:100',
            'label'=>'required|in:Lulus,Tidak',
        ]);

        $training->update($request->all());
        return redirect()->route('training.index')->with('ok','Data latih diperbarui.');
    }

    public function destroy(TrainingSample $training)
    {
        $training->delete();
        return back()->with('ok','Data latih dihapus.');
    }

    public function train(SVMService $svc)
    {
        $res = $svc->train();
        return back()->with($res['ok'] ? 'ok' : 'err', $res['message']);
    }
}
