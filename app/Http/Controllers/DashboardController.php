<?php

namespace App\Http\Controllers;

use App\Models\TrainingSample;
use App\Models\Prediction;

class DashboardController extends Controller
{
    public function index()
    {
        $trainCount = TrainingSample::count();
        $predCount  = Prediction::count();
        $lulusTrain = TrainingSample::where('label','Lulus')->count();
        $tidakTrain = $trainCount - $lulusTrain;

        // Data untuk chart (per label)
        $chart = [
            'labels' => ['Lulus', 'Tidak'],
            'data'   => [$lulusTrain, $tidakTrain],
        ];

        return view('dashboard', compact('trainCount','predCount','chart'));
    }
}
