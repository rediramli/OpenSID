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

// BACKEND - Kejadian Bencana
Route::group('kejadian_bencana', ['namespace' => 'KejadianBencana/BackEnd'], static function (): void {
    Route::get('/', 'KejadianController@index')->name('kejadian_bencana.index');
    Route::get('/datatables', 'KejadianController@datatables')->name('kejadian_bencana.datatables');
    Route::get('/form/{id?}', 'KejadianController@form')->name('kejadian_bencana.form');
    Route::post('/insert', 'KejadianController@insert')->name('kejadian_bencana.insert');
    Route::post('/update/{id?}', 'KejadianController@update')->name('kejadian_bencana.update');
    Route::get('/detail/{id}', 'KejadianController@detail')->name('kejadian_bencana.detail');
    Route::get('/delete/{id?}', 'KejadianController@delete')->name('kejadian_bencana.delete');
    Route::post('/delete', 'KejadianController@delete')->name('kejadian_bencana.delete-all');

    // Kebutuhan / penyaluran bantuan pada detail kejadian
    Route::post('/detail/{id}/bantuan', 'KejadianController@storeBantuan')->name('kejadian_bencana.bantuan.store');
    Route::post('/bantuan/update/{id}', 'KejadianController@updateBantuan')->name('kejadian_bencana.bantuan.update');
    Route::get('/bantuan/delete/{id}', 'KejadianController@deleteBantuan')->name('kejadian_bencana.bantuan.delete');
});
