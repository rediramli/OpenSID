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
    public function up(): void
    {
        if (! Schema::hasTable('keuangan_perencanaan_pagu')) {
            Schema::create('keuangan_perencanaan_pagu', static function (Blueprint $table): void {
                $table->increments('id');
                $table->integer('config_id')->index();
                $table->year('tahun');
                $table->string('sumber_dana', 30);
                $table->bigInteger('pagu')->default(0);
                $table->text('keterangan')->nullable();
                $table->timestamps();
                $table->unique(['config_id', 'tahun', 'sumber_dana']);
            });
        }

        if (! Schema::hasTable('keuangan_perencanaan_usulan')) {
            Schema::create('keuangan_perencanaan_usulan', static function (Blueprint $table): void {
                $table->increments('id');
                $table->integer('config_id')->index();
                $table->year('tahun');
                $table->string('asal_usulan', 100)->nullable();
                $table->tinyInteger('bidang')->index();
                $table->string('nama_kegiatan', 200);
                $table->string('lokasi', 200)->nullable();
                $table->decimal('volume', 12, 2)->nullable();
                $table->string('satuan', 30)->nullable();
                $table->bigInteger('perkiraan_biaya')->default(0);
                $table->string('sumber_dana', 30);
                $table->smallInteger('prioritas')->default(0);
                $table->tinyInteger('status')->default(0)->index();
                $table->text('keterangan')->nullable();
                $table->timestamps();
                $table->index(['config_id', 'tahun']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('keuangan_perencanaan_usulan');
        Schema::dropIfExists('keuangan_perencanaan_pagu');
    }
};
