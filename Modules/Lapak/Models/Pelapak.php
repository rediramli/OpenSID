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

namespace Modules\Lapak\Models;

use App\Enums\BidangUsahaEnum;
use App\Enums\StatusEnum;
use App\Models\BaseModel;
use App\Models\Penduduk;
use App\Models\PendudukHidup;
use App\Traits\ConfigId;
use App\Traits\ShortcutCache;
use Illuminate\Support\Facades\DB;

class Pelapak extends BaseModel
{
    use ConfigId;
    use ShortcutCache;

    public $timestamps = false;
    protected $table   = 'pelapak';
    protected $guarded = [];
    protected $appends = [
        'nama_tampil',
        'bidang_usaha_label',
        'pesan_wa',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(static function ($model): void {
            Penduduk::find($model->id_pend)->update(['telepon' => $model->telepon]);
        });
        static::updating(static function ($model): void {
            Penduduk::find($model->id_pend)->update(['telepon' => $model->telepon]);
        });
    }

    public function penduduk()
    {
        return $this->belongsTo(PendudukHidup::class, 'id_pend', 'id')
            ->select('id', 'nik', 'nama', 'telepon');
    }

    public function produk()
    {
        return $this->hasMany(Produk::class, 'id_pelapak', 'id');
    }

    public function scopelistPelapak($query)
    {
        return $this->withoutGlobalScopes()
            ->withConfigId('pelapak')
            ->select(
                'pelapak.*',
                'p.nama as pelapak',
                'p.nik',
                DB::raw('(SELECT COUNT(pr.id) FROM produk pr WHERE pr.id_pelapak = pelapak.id) as jumlah')
            )
            ->leftJoin('penduduk_hidup as p', 'pelapak.id_pend', '=', 'p.id');
    }

    public function listPenduduk($id = null)
    {
        return DB::table('penduduk_hidup as p')
            ->select('p.id', 'p.nik', 'p.nama', 'p.telepon')
            ->where('p.nik', '<>', '')
            ->where('p.nik', '<>', 0)
            ->where('p.config_id', identitas('id'))
            ->whereNotIn('p.id', static function ($query) use ($id): void {
                $query->select('id_pend')
                    ->from('pelapak')
                    ->where('id_pend', '!=', $id)
                    ->whereColumn('config_id', 'p.config_id');
            })
            ->get();
    }

    public function pelapakInsert(): void
    {
        $data = $this->pelapakValidasi();

        $this->create($data);

        // Tambahkan no telepon ke tweb_penduduk jika kosong
        DB::table('tweb_penduduk')
            ->where('config_id', identitas('id'))
            ->where('id', $data['id_pend'])
            ->update(['telepon' => $data['telepon']]);
    }

    public function pelapakUpdate($id = 0): void
    {
        $data = $this->pelapakValidasi();

        $this->where('id', $id)->update($data);
    }

    public function pelapakUpdateMaps($id = 0): void
    {
        $data = [
            'lat'  => request('lat'),
            'lng'  => request('lng'),
            'zoom' => request('zoom'),
        ];
        $this->where('id', $id)->update($data);
    }

    public function pelapakDelete($id = 0): void
    {
        $this->where('id', $id)->delete();
    }

    public function pelapakDeleteAll(): void
    {
        $id_cb = request('id_cb', []);

        foreach ($id_cb as $id) {
            $this->pelapakDelete($id);
        }
    }

    protected function scopeActive($query)
    {
        return $query->whereStatus(StatusEnum::YA);
    }

    protected function getNamaTampilAttribute(): string
    {
        if (! empty($this->nama_usaha)) {
            return (string) $this->nama_usaha;
        }

        return (string) ($this->attributes['pelapak'] ?? $this->penduduk?->nama ?? '-');
    }

    protected function getBidangUsahaLabelAttribute(): string
    {
        return (string) (BidangUsahaEnum::valueOf($this->bidang_usaha) ?? '-');
    }

    protected function getPesanWaAttribute(): ?string
    {
        if (empty($this->telepon)) {
            return null;
        }

        $telepon = function_exists('format_telpon')
            ? format_telpon($this->telepon)
            : preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', (string) $this->telepon));

        $namaUsaha = $this->nama_tampil;
        $pesan     = rawurlencode("Halo {$namaUsaha}, saya ingin menanyakan produk/layanan UMKM Anda.");

        return "https://api.whatsapp.com/send?phone={$telepon}&text={$pesan}";
    }

    private function pelapakValidasi(): array
    {
        $bidang = trim((string) request('bidang_usaha'));

        return [
            'id_pend'         => bilangan(request('id_pend')),
            'nama_usaha'      => strip_tags(trim((string) request('nama_usaha'))) ?: null,
            'bidang_usaha'    => BidangUsahaEnum::hasKey($bidang) ? $bidang : null,
            'telepon'         => bilangan(request('telepon')),
            'alamat'          => strip_tags(trim((string) request('alamat'))) ?: null,
            'jam_operasional' => strip_tags(trim((string) request('jam_operasional'))) ?: null,
            'deskripsi'       => strip_tags(trim((string) request('deskripsi'))) ?: null,
        ];
    }
}
