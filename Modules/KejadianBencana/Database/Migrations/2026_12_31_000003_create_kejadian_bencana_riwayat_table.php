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

use Modules\KejadianBencana\Models\KejadianBencanaRiwayatModel;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kejadian_bencana_riwayat', static function (Blueprint $table) {
            $table->increments('id');
            $table->configId();
            $table->unsignedInteger('kejadian_bencana_id');
            $table->foreign('kejadian_bencana_id', 'fk_riwayat_kejadian')
                ->references('id')->on('kejadian_bencana')
                ->onUpdate('cascade')->onDelete('cascade');
            $table->string('status', 30)->nullable();
            $table->text('keterangan')->nullable();
            $table->unsignedInteger('jumlah_terdampak')->default(0);
            $table->unsignedInteger('korban_meninggal')->default(0);
            $table->unsignedInteger('korban_luka')->default(0);
            $table->unsignedInteger('korban_mengungsi')->default(0);
            $table->unsignedInteger('rumah_rusak')->default(0);
            $table->unsignedInteger('fasilitas_rusak')->default(0);
            $table->boolean('jalan_terputus')->default(false);
            $table->string('foto', 100)->nullable();
            $table->unsignedInteger('user_id')->nullable();
            $table->timestamps();

            $table->index(['config_id', 'kejadian_bencana_id', 'created_at'], 'riwayat_kejadian_waktu');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExistsDBGabungan('kejadian_bencana_riwayat', KejadianBencanaRiwayatModel::class);
    }
};
