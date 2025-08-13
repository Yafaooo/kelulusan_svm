<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrainingSample extends Model
{
    protected $fillable = [
        'nama', 'nilai_raport', 'ekstrakurikuler', 'kehadiran', 'label'
    ];
}
