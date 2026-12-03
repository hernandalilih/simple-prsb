<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sdm', function (Blueprint $table) {
            $table->id();

            //identitas pegawai
            $table->string('nip')->unique();
            $table->string('nama_pegawai');
            $table->string('gelar_depan')->nullable();
            $table->string('sivitas')->nullable();
            $table->string('gelar_belakang')->nullable();
            $table->string('jenis_kelamin', 20)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->unsignedTinyInteger('usia')->nullable();

            //pendidikan
            $table->string('pendidikan')->nullable();
            $table->string('bidang_studi')->nullable();

            //kepegawaian
            $table->string('jabatan')->nullable();
            $table->string('tmt_jabatan')->nullable();
            $table->string('pangkat_golongan')->nullable();
            $table->string('kelompok_kegiatan')->nullable();
            $table->string('status_pegawai')->nullable();

            //masa kerja
            $table->unsignedSmallInteger('tahun_pensiun')->nullable();
            $table->string('sisa_masa_kerja')->nullable();

            //kepakaran dan penelitian
            $table->string('kkm_kategori')->nullable();
            $table->string('bidang_kepakaran')->nullable();
            $table->string('bidang_penelitian')->nullable();

            //Kontak dan publikasi
            $table->string('email')->nullable();
            $table->string('scopus')->nullable();
            $table->text('google_scholar')->nullable();
            $table->string('no_handphone')->nullable();
            $table->text('link_foto')->nullable();

            //penugasan dan administrasi
            $table->string('homebase_penugasan')->nullable();
            $table->string('crosscheck_data_bosdm')->nullable();
            $table->string('kelris')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sdm');
    }
};
