<?php

/*
 * File ini bagian dari OpenSID — modul Sinkronisasi PRODESKEL.
 * Lisensi GPL V3. https://github.com/OpenSID/OpenSID
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

defined('BASEPATH') || exit('No direct script access allowed');

return new class () extends Migration {
    public function up()
    {
        if (! Schema::hasTable('prodeskel_setting')) {
            Schema::create('prodeskel_setting', static function (Blueprint $table) {
                $table->id();
                $table->configId();
                $table->string('kode_registrasi', 32)->nullable();
                $table->text('password')->nullable(); // terenkripsi (cast di model)
                $table->string('base_url', 150)->default('https://prodeskel.binapemdes.kemendagri.go.id');
                $table->boolean('aktif')->default(false);
                $table->timestamp('last_pull_at')->nullable();
                $table->timestamp('last_push_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('prodeskel_sync_log')) {
            Schema::create('prodeskel_sync_log', static function (Blueprint $table) {
                $table->id();
                $table->configId();
                $table->string('arah', 10);               // pull | push
                $table->string('status', 15)->default('proses'); // proses | sukses | sebagian | gagal
                $table->integer('total')->default(0);
                $table->integer('berhasil')->default(0);
                $table->integer('gagal')->default(0);
                $table->longText('pesan')->nullable();
                $table->timestamp('mulai_pada')->nullable();
                $table->timestamp('selesai_pada')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('prodeskel_sync_log');
        Schema::dropIfExists('prodeskel_setting');
    }
};
