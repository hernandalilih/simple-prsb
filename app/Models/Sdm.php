<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sdm extends Model
{
    protected $table = "sdm";

    protected $fillable = [
        'nip',
        'nama_pegawai',
        'gelar_depan',
        'sivitas',
        'gelar_belakang',
        'jenis_kelamin',
        'tanggal_lahir',
        'usia',
        'pendidikan',
        'bidang_studi',
        'jabatan',
        'tmt_jabatan',
        'pangkat_golongan',
        'kelompok_kegiatan',
        'status_pegawai',
        'tahun_pensiun',
        'sisa_masa_kerja',
        'kkm_kategori',
        'bidang_kepakaran',
        'bidang_penelitian',
        'email',
        'scopus',
        'google_schoolar',
        'no_handphone',
        'link_foto',
        'homebase_penugasan',
        'crosscheck_data_bosdm',
        'kelris',
    ] ;

    public function user(): HasOne
    {
        return $this->hasOne(User::class,'id','user_id');
    }
}
