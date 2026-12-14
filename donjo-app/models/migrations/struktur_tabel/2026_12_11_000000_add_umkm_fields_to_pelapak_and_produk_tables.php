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
 * Hak Cipta 2016 - 2026 Perkumpulan Desa Digital Terbuka (https://opendesa.id)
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
 * @copyright Hak Cipta 2016 - 2026 Perkumpulan Desa Digital Terbuka (https://opendesa.id)
 * @license   http://www.gnu.org/licenses/gpl.html GPL V3
 * @link      https://github.com/OpenSID/OpenSID
 *
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('pelapak')) {
            Schema::table('pelapak', static function (Blueprint $table) {
                if (! Schema::hasColumn('pelapak', 'nama_usaha')) {
                    $table->string('nama_usaha', 100)->nullable()->after('id_pend');
                }
                if (! Schema::hasColumn('pelapak', 'bidang_usaha')) {
                    $table->string('bidang_usaha', 50)->nullable()->after('nama_usaha');
                }
                if (! Schema::hasColumn('pelapak', 'alamat')) {
                    $table->string('alamat', 200)->nullable()->after('telepon');
                }
                if (! Schema::hasColumn('pelapak', 'jam_operasional')) {
                    $table->string('jam_operasional', 100)->nullable()->after('alamat');
                }
                if (! Schema::hasColumn('pelapak', 'deskripsi')) {
                    $table->text('deskripsi')->nullable()->after('jam_operasional');
                }
            });
        }

        if (Schema::hasTable('produk')) {
            Schema::table('produk', static function (Blueprint $table) {
                if (! Schema::hasColumn('produk', 'stok')) {
                    $table->integer('stok')->nullable()->after('satuan');
                }
                if (! Schema::hasColumn('produk', 'is_unggulan')) {
                    $table->boolean('is_unggulan')->default(false)->after('status');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('pelapak')) {
            Schema::table('pelapak', static function (Blueprint $table) {
                foreach (['nama_usaha', 'bidang_usaha', 'alamat', 'jam_operasional', 'deskripsi'] as $col) {
                    if (Schema::hasColumn('pelapak', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('produk')) {
            Schema::table('produk', static function (Blueprint $table) {
                foreach (['stok', 'is_unggulan'] as $col) {
                    if (Schema::hasColumn('produk', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
