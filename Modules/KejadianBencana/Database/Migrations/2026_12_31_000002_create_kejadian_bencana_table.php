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

use Modules\KejadianBencana\Enums\StatusKejadianEnum;
use Modules\KejadianBencana\Models\KejadianBencanaModel;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kejadian_bencana', static function (Blueprint $table) {
            $table->increments('id');
            $table->configId();
            $table->string('judul', 150);
            $table->string('jenis_bencana', 30);
            $table->dateTime('waktu_kejadian');
            $table->dateTime('waktu_selesai')->nullable();
            $table->string('dusun', 100)->nullable();
            $table->string('rw', 10)->nullable();
            $table->string('rt', 10)->nullable();
            $table->text('alamat')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('status', 30)->default(StatusKejadianEnum::BERLANGSUNG);
            $table->text('keterangan')->nullable();
            $table->unsignedInteger('jumlah_terdampak')->default(0);
            $table->unsignedInteger('korban_meninggal')->default(0);
            $table->unsignedInteger('korban_luka')->default(0);
            $table->unsignedInteger('korban_mengungsi')->default(0);
            $table->unsignedInteger('rumah_rusak')->default(0);
            $table->unsignedInteger('fasilitas_rusak')->default(0);
            $table->boolean('jalan_terputus')->default(false);
            $table->string('foto', 100)->nullable();
            // Rujukan opsional ke data pemantauan eksternal, mis. pos pantau tinggi muka air (issue #12434)
            $table->string('sumber_data', 150)->nullable();
            $table->timestamps();

            $table->index(['config_id', 'status', 'waktu_kejadian'], 'kejadian_status_waktu');
            $table->index(['config_id', 'updated_at'], 'kejadian_updated');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExistsDBGabungan('kejadian_bencana', KejadianBencanaModel::class);
    }
};
