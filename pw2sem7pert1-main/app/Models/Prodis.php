<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Ilminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Fakultas;
use App\Models\Mahasiswa;

class Prodis extends Model
{
    protected $fillable = ['nama', 'kode', 'fakultas_id'];
    public function prodi_fakultas(){  
        return $this->belongsTo(Fakultas::class,'fakultas_id','id');//1 ke 1
    }
    public function prodi_mahasiswa(){
        return $this->hasMany(Mahasiswa::class);
    }
}
