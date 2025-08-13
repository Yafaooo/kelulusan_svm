<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TrainingSample;

class TrainingSampleSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['nama'=>'Andi','nilai_raport'=>86,'ekstrakurikuler'=>'Aktif','kehadiran'=>95,'label'=>'Lulus'],
            ['nama'=>'Budi','nilai_raport'=>72,'ekstrakurikuler'=>'Tidak','kehadiran'=>88,'label'=>'Lulus'],
            ['nama'=>'Citra','nilai_raport'=>60,'ekstrakurikuler'=>'Tidak','kehadiran'=>70,'label'=>'Tidak'],
            ['nama'=>'Dina','nilai_raport'=>91,'ekstrakurikuler'=>'Aktif','kehadiran'=>98,'label'=>'Lulus'],
            ['nama'=>'Eka','nilai_raport'=>55,'ekstrakurikuler'=>'Tidak','kehadiran'=>60,'label'=>'Tidak'],
            ['nama'=>'Fajar','nilai_raport'=>78,'ekstrakurikuler'=>'Aktif','kehadiran'=>85,'label'=>'Lulus'],
            ['nama'=>'Gita','nilai_raport'=>69,'ekstrakurikuler'=>'Aktif','kehadiran'=>75,'label'=>'Tidak'],
            ['nama'=>'Hadi','nilai_raport'=>64,'ekstrakurikuler'=>'Tidak','kehadiran'=>82,'label'=>'Tidak'],
            ['nama'=>'Indah','nilai_raport'=>83,'ekstrakurikuler'=>'Aktif','kehadiran'=>90,'label'=>'Lulus'],
            ['nama'=>'Joko','nilai_raport'=>58,'ekstrakurikuler'=>'Tidak','kehadiran'=>65,'label'=>'Tidak'],
        ];
        foreach ($rows as $r) TrainingSample::create($r);
    }
}
