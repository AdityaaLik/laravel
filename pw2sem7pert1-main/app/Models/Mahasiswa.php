<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Prodi;
use App\Models\Fakultas;

class Mahasiswa extends Model
{
    protected $fillable = ['NPM', 'nama', 'prodi_id'];
    public function mahasiswa_prodi(){
        return $this->belongsTo(Prodi::class,'prodi_id','id');
    }
}
