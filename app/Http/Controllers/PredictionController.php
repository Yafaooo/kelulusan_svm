<?php

namespace App\Http\Controllers;

use App\Models\Prediction;
use Illuminate\Http\Request;
use App\Services\ML\SVMService;

class PredictionController extends Controller
{
    public function index()
    {
        $data = Prediction::latest()->paginate(10);
        return view('predict.index', compact('data'));
    }

    public function create()
    {
        return view('predict.create');
    }

    public function store(Request $request, SVMService $svc)
    {
        $request->validate([
            'nama'=>'required|string|max:100',
            'nilai_raport'=>'required|numeric|min:0|max:100',
            'ekstrakurikuler'=>'required|in:Aktif,Tidak',
            'kehadiran'=>'required|numeric|min:0|max:100',
        ]);

        $hasil = $svc->predictOne(
            (float)$request->nilai_raport,
            $request->ekstrakurikuler,
            (float)$request->kehadiran
        );

        if ($hasil === null) {
            return back()->with('err','Model belum dilatih. Silakan latih model di menu Data Latih.')->withInput();
        }

        $pred = Prediction::create([
            'nama'=>$request->nama,
            'nilai_raport'=>$request->nilai_raport,
            'ekstrakurikuler'=>$request->ekstrakurikuler,
            'kehadiran'=>$request->kehadiran,
            'hasil'=>$hasil,
        ]);

        return redirect()->route('predict.index')->with('ok','Prediksi disimpan: '.$hasil);
    }
}
