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
 * @package   OpenSID
 * @author    Tim Pengembang OpenDesa
 * @copyright Hak Cipta 2009 - 2015 Combine Resource Institution (http://lumbungkomunitas.net/)
 * @copyright Hak Cipta 2016 - 2025 Perkumpulan Desa Digital Terbuka (https://opendesa.id)
 * @license   http://www.gnu.org/licenses/gpl.html GPL V3
 * @link      https://github.com/OpenSID/OpenSID
 *
 */

namespace Tests\Unit\Issue9459;

use App\Models\Keluarga;
use App\Models\Penduduk;
use App\Services\DtksService;
use PHPUnit\Framework\TestCase;

defined('BASEPATH') || define('BASEPATH', __DIR__);

/**
 * Issue: #9459 — Pendataan DTKS/DTSEN baru berbasis Keluarga.
 */
class DtksDariKeluargaTest extends TestCase
{
    private function keluargaDenganKepala(?string $idRtmKepala): Keluarga
    {
        $keluarga = new Keluarga();

        if ($idRtmKepala !== null) {
            $kepala = new Penduduk();
            $kepala->setRawAttributes(['id' => 11, 'id_rtm' => $idRtmKepala, 'id_kk' => 5]);
            $keluarga->setRelation('kepalaKeluarga', $kepala);
        } else {
            $keluarga->setRelation('kepalaKeluarga', null);
        }

        return $keluarga;
    }

    public function test_resolusi_mengembalikan_id_rtm_dari_no_kk_kepala(): void
    {
        $hasil = DtksService::resolusiIdRtmDariKeluarga(
            $this->keluargaDenganKepala('3171012001001'),
            static fn (string $noKk) => $noKk === '3171012001001' ? (object) ['id' => 42] : null
        );

        $this->assertSame(42, $hasil);
    }

    public function test_resolusi_kosong_bila_kepala_belum_masuk_rtm(): void
    {
        $this->assertNull(DtksService::resolusiIdRtmDariKeluarga(
            $this->keluargaDenganKepala('0'),
            static fn () => (object) ['id' => 42]
        ));

        $this->assertNull(DtksService::resolusiIdRtmDariKeluarga(
            $this->keluargaDenganKepala(null),
            static fn () => (object) ['id' => 42]
        ));
    }

    public function test_resolusi_kosong_bila_rtm_tidak_ditemukan(): void
    {
        $this->assertNull(DtksService::resolusiIdRtmDariKeluarga(
            $this->keluargaDenganKepala('3171012001999'),
            static fn () => null
        ));
    }
}
