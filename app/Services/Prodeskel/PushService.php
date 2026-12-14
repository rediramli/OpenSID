<?php

/*
 * File ini bagian dari OpenSID — modul Sinkronisasi PRODESKEL.
 * Lisensi GPL V3. https://github.com/OpenSID/OpenSID
 */

namespace App\Services\Prodeskel;

use App\Libraries\Prodeskel\Client;
use App\Libraries\Prodeskel\Mapper;
use DateTimeInterface;

defined('BASEPATH') || exit('No direct script access allowed');

/**
 * PUSH: OpenSID -> PRODESKEL.
 *
 * buildRecord() mengubah satu baris data penduduk OpenSID menjadi "record logis"
 * PRODESKEL (nilai sudah ditranslasi via Mapper, berkunci nama logis). Tahap ini
 * murni & teruji offline.
 *
 * Pengikatan record logis ke NAMA field form_ddk02 PRODESKEL yang sebenarnya, serta
 * submit HTTP-nya, memerlukan HTML form live PRODESKEL (nama input). Itu diselesaikan
 * saat PRODESKEL dapat diakses; lihat bindToForm()/push() di bawah (ditandai TODO).
 */
class PushService
{
    private ?Client $client;

    public function __construct(?Client $client = null)
    {
        $this->client = $client;
    }

    /**
     * Ubah data penduduk OpenSID -> record logis PRODESKEL.
     *
     * @param array $p kolom penduduk (key = nama kolom tweb_penduduk)
     *
     * @return array record logis siap dipetakan ke field form PRODESKEL
     */
    public static function buildRecord(array $p): array
    {
        $cacat = Mapper::cacatToPd(self::int($p['cacat_id'] ?? null));

        return [
            'nik'            => (string) ($p['nik'] ?? ''),
            'nama'           => (string) ($p['nama'] ?? ''),
            'tempat_lahir'   => (string) ($p['tempatlahir'] ?? ''),
            'tanggal_lahir'  => self::tglDMY($p['tanggallahir'] ?? null),
            'jenis_kelamin'  => Mapper::jenisKelaminToPd(self::int($p['sex'] ?? null)),
            'hubungan'       => Mapper::shdkToPd(self::int($p['kk_level'] ?? null), self::int($p['sex'] ?? null)),
            'status_kawin'   => Mapper::statusKawinToPd(self::int($p['status_kawin'] ?? null)),
            'agama'          => Mapper::agamaToPd(self::int($p['agama_id'] ?? null)),
            'warganegara'    => Mapper::wargaNegaraToPd(self::int($p['warganegara_id'] ?? null)),
            'golongan_darah' => Mapper::golonganDarahToPd(self::int($p['golongan_darah_id'] ?? null)),
            'pendidikan'     => Mapper::pendidikanToPd(self::int($p['pendidikan_kk_id'] ?? null), self::int($p['pendidikan_sedang_id'] ?? null)),
            'pekerjaan'      => Mapper::pekerjaanToPd(self::int($p['pekerjaan_id'] ?? null)),
            'kb'             => Mapper::kbToPd(self::int($p['cara_kb_id'] ?? null)),
            'cacat_fisik'    => $cacat['fisik'],
            'cacat_mental'   => $cacat['mental'],
            'nama_ayah'      => (string) ($p['nama_ayah'] ?? ''),
            'nama_ibu'       => (string) ($p['nama_ibu'] ?? ''),
        ];
    }

    private static function int($v): ?int
    {
        return ($v === null || $v === '') ? null : (int) $v;
    }

    /** Format tanggal OpenSID (Y-m-d / DateTime) -> d/m/Y untuk PRODESKEL. */
    private static function tglDMY($v): string
    {
        if ($v instanceof DateTimeInterface) {
            return $v->format('d/m/Y');
        }
        $v = (string) $v;
        if ($v === '' || str_starts_with($v, '0000')) {
            return '';
        }
        $ts = strtotime($v);

        return $ts ? date('d/m/Y', $ts) : '';
    }

    /**
     * TODO (butuh form live PRODESKEL): petakan record logis -> nama input form_ddk02,
     * lalu submit via $this->client->submitForm('/form_ddk02/', $fields).
     * Nama input diambil dari HTML form_ddk02 saat PRODESKEL dapat diakses.
     * Eksekusi tulis ke PRODESKEL hanya dijalankan atas izin eksplisit pengguna.
     */
    public function push(array $penduduk): array
    {
        return [
            'status'  => 'belum_diimplementasi',
            'pesan'   => 'Pengikatan field form_ddk02 menunggu HTML form PRODESKEL live.',
            'record'  => self::buildRecord($penduduk),
        ];
    }
}
