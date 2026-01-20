<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Prodi;
use App\Models\Mahasiswa;

class Fakultas extends Model
{
    protected $fillable = ['nama', 'kode'];
    public function fakultas_prodi(){
        return $this->hasMany(Prodi::class); //1 to n
    }
}
