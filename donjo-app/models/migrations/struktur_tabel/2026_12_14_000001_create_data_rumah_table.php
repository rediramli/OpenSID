<?php

/*
 *
 * File ini bagian dari:
 *
 * OpenSID
 *
 * Sistem informasi desa sumber terbuka untuk memajukan desa
 *
 * Aplikasi dan source code ini dirilis berdasarkan lisensi GPL V3
 *
 * Hak Cipta 2009 - 2015 Combine Resource Institution (http://lumbungkomunitas.net/)
 * Hak Cipta 2016 - 2025 Perkumpulan Desa Digital Terbuka (https://opendesa.id)
 *
 * Dengan ini diberikan izin, secara gratis, kepada siapa pun yang mendapatkan salinan
 * dari perangkat lunak ini dan file dokumentasi terkait ("Aplikasi Ini"), untuk diperlakukan
 * tanpa batasan, termasuk hak untuk menggunakan, menyalin, mengubah dan/atau mendistribusikan,
 * asal tunduk pada syarat berikut:
 *
 * Pemberitahuan hak cipta di atas dan pemberitahuan izin ini harus disertakan dalam
 * setiap salinan atau bagian penting Aplikasi Ini. Barang siapa yang menghapus atau menghilangkan
 * pemberitahuan ini melanggar ketentuan lisensi Aplikasi Ini.
 *
 * PERANGKAT LUNAK INI DISEDIAKAN "SEBAGAIMANA ADANYA", TANPA JAMINAN APA PUN, BAIK TERSURAT MAUPUN
 * TERSIRAT. PENULIS ATAU PEMEGANG HAK CIPTA SAMA SEKALI TIDAK BERTANGGUNG JAWAB ATAS KLAIM, KERUSAKAN ATAU
 * KEWAJIBAN APAPUN ATAS PENGGUNAAN ATAU LAINNYA TERKAIT APLIKASI INI.
 *
 * @package   OpenSID
 * @author    Tim Pengembang OpenDesa
 * @copyright Hak Cipta 2009 - 2015 Combine Resource Institution (http://lumbungkomunitas.net/)
 * @copyright Hak Cipta 2016 - 2025 Perkumpulan Desa Digital Terbuka (https://opendesa.id)
 * @license   http://www.gnu.org/licenses/gpl.html GPL V3
 * @link      https://github.com/OpenSID/OpenSID
 *
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up()
    {
        if (! Schema::hasTable('data_rumah')) {
            Schema::create('data_rumah', static function (Blueprint $table): void {
                $table->id();
                $table->unsignedBigInteger('config_id');
                $table->string('nomor_rumah', 50)->nullable();
                $table->string('alamat', 255)->nullable();
                $table->unsignedBigInteger('id_wilayah')->nullable();
                $table->string('status_hunian', 50)->default('berpenghuni');
                $table->unsignedBigInteger('id_pemilik')->nullable();
                $table->string('nama_penanggung_jawab', 100)->nullable();
                $table->string('telepon_penanggung_jawab', 50)->nullable();
                $table->unsignedBigInteger('id_rtm')->nullable();
                $table->string('lat', 20)->nullable();
                $table->string('lng', 20)->nullable();
                $table->tinyInteger('zoom')->default(10);
                $table->string('foto')->nullable();
                $table->text('keterangan')->nullable();
                $table->timestamps();

                $table->index('config_id');
                $table->index('status_hunian');
                $table->index('id_wilayah');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('data_rumah');
    }
};
