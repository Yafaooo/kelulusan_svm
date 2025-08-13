<?php

namespace App\Services\ML;

use App\Models\TrainingSample;
use Phpml\Classification\SVC;
use Phpml\SupportVectorMachine\Kernel;
use Illuminate\Support\Facades\Storage;

/**
 * SVMService
 * - Melatih model SVM dari tabel training_samples
 * - Menyimpan model & parameter skala ke storage/app/ml/
 * - Memprediksi label untuk input baru
 *
 * Skema fitur:
 * [nilai_raport_scaled, ekstrakurikuler_bin, kehadiran_scaled]
 * - ekstrakurikuler: Aktif=1, Tidak=0
 * - Scaling: Min-Max (0..1) dari data latih, disimpan ke scaler.json
 */
class SVMService
{
    protected string $modelPath = 'ml/svm_model.serialize';
    protected string $scalerPath = 'ml/scaler.json';

    /** Latih dan simpan model */
    public function train(): array
    {
        $data = TrainingSample::all();
        if ($data->count() < 4) {
            return ['ok'=>false, 'message'=>'Minimal 4 data latih untuk mulai training.'];
        }

        // Kumpulkan fitur & label
        $X_raw = [];
        $y = [];
        foreach ($data as $row) {
            $X_raw[] = [
                (float)$row->nilai_raport,
                $row->ekstrakurikuler === 'Aktif' ? 1.0 : 0.0,
                (float)$row->kehadiran,
            ];
            $y[] = $row->label; // 'Lulus' / 'Tidak'
        }

        // Hitung Min-Max untuk scaling fitur numerik (kolom 0 dan 2)
        $nilaiArr = array_column($X_raw, 0);
        $kehadArr = array_column($X_raw, 2);

        $minNilai = min($nilaiArr); $maxNilai = max($nilaiArr);
        $minKeh   = min($kehadArr); $maxKeh   = max($kehadArr);

        // Hindari pembagian nol
        $rangeNilai = max(1e-9, $maxNilai - $minNilai);
        $rangeKeh   = max(1e-9, $maxKeh - $minKeh);

        // Transform
        $X = [];
        foreach ($X_raw as $r) {
            $X[] = [
                ($r[0] - $minNilai) / $rangeNilai, // nilai_raport_scaled
                $r[1],                              // ekstra_bin
                ($r[2] - $minKeh) / $rangeKeh,     // kehadiran_scaled
            ];
        }

        // Buat & latih SVM (RBF)
        $classifier = new SVC(Kernel::RBF, $cost = 1000.0, $gamma = 0.5);
        $classifier->train($X, $y);

        // Simpan model
        Storage::put($this->modelPath, serialize($classifier));

        // Simpan scaler
        $scaler = [
            'minNilai'=>$minNilai, 'maxNilai'=>$maxNilai,
            'minKeh'=>$minKeh, 'maxKeh'=>$maxKeh
        ];
        Storage::put($this->scalerPath, json_encode($scaler));

        return ['ok'=>true, 'message'=>'Training selesai. Model tersimpan.'];
    }

    /** Prediksi 1 data */
    public function predictOne(float $nilaiRaport, string $ekstrakurikuler, float $kehadiran): ?string
    {
        if (!Storage::exists($this->modelPath) || !Storage::exists($this->scalerPath)) {
            return null; // Belum training
        }

        $classifier = unserialize(Storage::get($this->modelPath));
        $scaler = json_decode(Storage::get($this->scalerPath), true);

        $ekstraBin = $ekstrakurikuler === 'Aktif' ? 1.0 : 0.0;

        $rangeNilai = max(1e-9, $scaler['maxNilai'] - $scaler['minNilai']);
        $rangeKeh   = max(1e-9, $scaler['maxKeh'] - $scaler['minKeh']);

        $x = [
            ($nilaiRaport - $scaler['minNilai']) / $rangeNilai,
            $ekstraBin,
            ($kehadiran - $scaler['minKeh']) / $rangeKeh,
        ];

        return $classifier->predict($x);
    }
}
