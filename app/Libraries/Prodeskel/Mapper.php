<?php

/*
 * File ini bagian dari OpenSID — modul Sinkronisasi PRODESKEL.
 * Lisensi GPL V3. https://github.com/OpenSID/OpenSID
 */

namespace App\Libraries\Prodeskel;

use App\Enums\AgamaEnum;
use App\Enums\CacatEnum;
use App\Enums\CaraKBEnum;
use App\Enums\GolonganDarahEnum;
use App\Enums\JenisKelaminEnum;
use App\Enums\PekerjaanEnum;
use App\Enums\PendidikanKKEnum;
use App\Enums\PendidikanSedangEnum;
use App\Enums\SHDKEnum;
use App\Enums\StatusKawinEnum;
use App\Enums\WargaNegaraEnum;

defined('BASEPATH') || exit('No direct script access allowed');

/**
 * Translasi nilai enum OpenSID <-> kode PRODESKEL (DDK).
 * Dua arah: *_ToPd (OpenSID -> PRODESKEL, untuk PUSH) dan *_ToOs (PRODESKEL ->
 * OpenSID, untuk PULL). Field inti identitas dipetakan akurat; pekerjaan bersifat
 * best-effort (taksonomi berbeda) via pencocokan label + fallback.
 */
class Mapper
{
    // ================= Jenis Kelamin =================
    public static function jenisKelaminToPd(?int $os): ?int
    {
        return match ($os) {
            JenisKelaminEnum::LAKI_LAKI => 1,
            JenisKelaminEnum::PEREMPUAN => 0,
            default                     => null,
        };
    }

    public static function jenisKelaminToOs(?int $pd): ?int
    {
        return match ($pd) {
            1       => JenisKelaminEnum::LAKI_LAKI,
            0       => JenisKelaminEnum::PEREMPUAN,
            default => null,
        };
    }

    // ================= Hubungan Keluarga (SHDK) =================
    /** OpenSID SHDK (+ jenis kelamin untuk ORANGTUA) -> kode PRODESKEL. */
    public static function shdkToPd(?int $osShdk, ?int $osSex = null): int
    {
        switch ($osShdk) {
            case SHDKEnum::KEPALA_KELUARGA: return 1;
            case SHDKEnum::SUAMI:           return 2;
            case SHDKEnum::ISTRI:           return 3;
            case SHDKEnum::ANAK:            return 4;  // Anak Kandung
            case SHDKEnum::MENANTU:         return 21;
            case SHDKEnum::CUCU:            return 18;
            case SHDKEnum::ORANGTUA:        return $osSex === JenisKelaminEnum::PEREMPUAN ? 7 : 6; // Ibu / Ayah
            case SHDKEnum::MERTUA:          return 17;
            case SHDKEnum::FAMILI_LAIN:     return 19;
            case SHDKEnum::PEMBANTU:        return 22; // tak ada padanan -> Lainnya
            case SHDKEnum::LAINNYA:
            default:                        return 22;
        }
    }

    /** Kode PRODESKEL -> OpenSID SHDK. */
    public static function shdkToOs(?int $pd): int
    {
        switch ($pd) {
            case 1:  return SHDKEnum::KEPALA_KELUARGA;
            case 2:  return SHDKEnum::SUAMI;
            case 3:  return SHDKEnum::ISTRI;
            case 4:  // Anak Kandung
            case 5:  // Anak Angkat
            case 23: return SHDKEnum::ANAK; // Anak Tiri
            case 21: return SHDKEnum::MENANTU;
            case 18: return SHDKEnum::CUCU;
            case 6:  // Ayah
            case 7:  return SHDKEnum::ORANGTUA; // Ibu
            case 17: return SHDKEnum::MERTUA;
            case 19: return SHDKEnum::FAMILI_LAIN;
            case 22: return SHDKEnum::LAINNYA;
            default: return SHDKEnum::FAMILI_LAIN; // Paman/Tante/Kakak/Adik/Kakek/Nenek/Sepupu/Keponakan/Teman
        }
    }

    // ================= Status Perkawinan =================
    public static function statusKawinToPd(?int $os): int
    {
        return match ($os) {
            StatusKawinEnum::BELUMKAWIN => 0,
            StatusKawinEnum::KAWIN      => 1,
            StatusKawinEnum::CERAIHIDUP,
            StatusKawinEnum::CERAIMATI  => 2, // Janda/Duda (PRODESKEL tak bedakan)
            default                     => 0,
        };
    }

    public static function statusKawinToOs(?int $pd): int
    {
        return match ($pd) {
            0       => StatusKawinEnum::BELUMKAWIN,
            1       => StatusKawinEnum::KAWIN,
            2       => StatusKawinEnum::CERAIMATI, // default Janda/Duda; tak bisa bedakan hidup/mati
            default => StatusKawinEnum::BELUMKAWIN,
        };
    }

    // ================= Agama (1:1) =================
    public static function agamaToPd(?int $os): ?int
    {
        return ($os >= 1 && $os <= 7) ? $os : null; // OpenSID 7 (Kepercayaan/Lainnya) == PRODESKEL 7
    }

    public static function agamaToOs(?int $pd): ?int
    {
        return ($pd >= 1 && $pd <= 7) ? $pd : null;
    }

    // ================= Kewarganegaraan (1:1) =================
    public static function wargaNegaraToPd(?int $os): int
    {
        return in_array($os, [WargaNegaraEnum::WNI, WargaNegaraEnum::WNA, WargaNegaraEnum::DUAKEWARGANEGARAAN], true) ? $os : WargaNegaraEnum::WNI;
    }

    public static function wargaNegaraToOs(?int $pd): int
    {
        return in_array($pd, [1, 2, 3], true) ? $pd : WargaNegaraEnum::WNI;
    }

    // ================= Golongan Darah (TENTATIF, verifikasi label PD 0..3) =================
    public static function golonganDarahToPd(?int $os): int
    {
        return match ($os) {
            GolonganDarahEnum::A, GolonganDarahEnum::A_PLUS, GolonganDarahEnum::A_MINUS    => 0,
            GolonganDarahEnum::B, GolonganDarahEnum::B_PLUS, GolonganDarahEnum::B_MINUS    => 1,
            GolonganDarahEnum::AB, GolonganDarahEnum::AB_PLUS, GolonganDarahEnum::AB_MINUS => 2,
            GolonganDarahEnum::O, GolonganDarahEnum::O_PLUS, GolonganDarahEnum::O_MINUS    => 3,
            default                                                                       => 4, // Tidak Tahu
        };
    }

    public static function golonganDarahToOs(?int $pd): int
    {
        return match ($pd) {
            0       => GolonganDarahEnum::A,
            1       => GolonganDarahEnum::B,
            2       => GolonganDarahEnum::AB,
            3       => GolonganDarahEnum::O,
            default => GolonganDarahEnum::TIDAK_TAHU,
        };
    }

    // ================= Pendidikan (OpenSID 2 field <-> PRODESKEL 1 field) =================
    /** OpenSID pendidikan_sedang_id -> kode PRODESKEL (bila sedang sekolah). */
    private const SEDANG_OS_TO_PD = [
        PendidikanSedangEnum::BELUM_MASUK_TK_KELOMPOK_BERMAIN                  => 1,
        PendidikanSedangEnum::SEDANG_TK_KELOMPOK_BERMAIN                       => 2,
        PendidikanSedangEnum::TIDAK_PERNAH_SEKOLAH                             => 3,
        PendidikanSedangEnum::SEDANG_SD_SEDERAJAT                              => 4,
        PendidikanSedangEnum::TIDAK_TAMAT_SD_SEDERAJAT                         => 6,
        PendidikanSedangEnum::SEDANG_SLTP_SEDERAJAT                            => 7,
        PendidikanSedangEnum::TIDAK_TAMAT_SLTP_SEDERAJAT                       => 5,  // approx (PD tak punya)
        PendidikanSedangEnum::SEDANG_SLTA_SEDERAJAT                            => 9,
        PendidikanSedangEnum::TIDAK_TAMAT_SLTA_SEDERAJAT                       => 8,  // approx
        PendidikanSedangEnum::SEDANG_D_1_SEDERAJAT                             => 11,
        PendidikanSedangEnum::SEDANG_D_2_SEDERAJAT                             => 13,
        PendidikanSedangEnum::SEDANG_D_3_SEDERAJAT                             => 15,
        PendidikanSedangEnum::SEDANG_S_1_SEDERAJAT                             => 17,
        PendidikanSedangEnum::SEDANG_S_2_SEDERAJAT                             => 19,
        PendidikanSedangEnum::SEDANG_S_3_SEDERAJAT                             => 21,
        PendidikanSedangEnum::SEDANG_SLB_A_SEDERAJAT                           => 23,
        PendidikanSedangEnum::SEDANG_SLB_B_SEDERAJAT                           => 25,
        PendidikanSedangEnum::SEDANG_SLB_C_SEDERAJAT                           => 27,
        PendidikanSedangEnum::TIDAK_DAPAT_MEMBACA_DAN_MENULIS_HURUF_LATIN_ARAB => 29,
    ];

    /** OpenSID pendidikan_kk_id (pendidikan ditamatkan) -> kode PRODESKEL (Tamat ...). */
    private const KK_OS_TO_PD = [
        PendidikanKKEnum::BELUM_SEKOLAH  => 3,
        PendidikanKKEnum::BELUM_TAMAT_SD => 6,
        PendidikanKKEnum::TAMAT_SD       => 5,
        PendidikanKKEnum::SLTP           => 8,
        PendidikanKKEnum::SLTA           => 10,
        PendidikanKKEnum::DIPLOMA        => 12,
        PendidikanKKEnum::AKADEMI        => 30,
        PendidikanKKEnum::STRATA_I       => 18,
        PendidikanKKEnum::STRATA_II      => 20,
        PendidikanKKEnum::STRATA_III     => 22,
    ];

    /** PRODESKEL kode -> [pendidikan_kk_id, pendidikan_sedang_id]. */
    private const PD_TO_OS_PENDIDIKAN = [
        1  => [PendidikanKKEnum::BELUM_SEKOLAH, PendidikanSedangEnum::BELUM_MASUK_TK_KELOMPOK_BERMAIN],
        2  => [PendidikanKKEnum::BELUM_SEKOLAH, PendidikanSedangEnum::SEDANG_TK_KELOMPOK_BERMAIN],
        3  => [PendidikanKKEnum::BELUM_SEKOLAH, PendidikanSedangEnum::TIDAK_PERNAH_SEKOLAH],
        4  => [PendidikanKKEnum::BELUM_SEKOLAH, PendidikanSedangEnum::SEDANG_SD_SEDERAJAT],
        5  => [PendidikanKKEnum::TAMAT_SD, PendidikanSedangEnum::TIDAK_SEDANG_SEKOLAH],
        6  => [PendidikanKKEnum::BELUM_TAMAT_SD, PendidikanSedangEnum::TIDAK_TAMAT_SD_SEDERAJAT],
        7  => [PendidikanKKEnum::TAMAT_SD, PendidikanSedangEnum::SEDANG_SLTP_SEDERAJAT],
        8  => [PendidikanKKEnum::SLTP, PendidikanSedangEnum::TIDAK_SEDANG_SEKOLAH],
        9  => [PendidikanKKEnum::SLTP, PendidikanSedangEnum::SEDANG_SLTA_SEDERAJAT],
        10 => [PendidikanKKEnum::SLTA, PendidikanSedangEnum::TIDAK_SEDANG_SEKOLAH],
        11 => [PendidikanKKEnum::SLTA, PendidikanSedangEnum::SEDANG_D_1_SEDERAJAT],
        12 => [PendidikanKKEnum::DIPLOMA, PendidikanSedangEnum::TIDAK_SEDANG_SEKOLAH],
        13 => [PendidikanKKEnum::SLTA, PendidikanSedangEnum::SEDANG_D_2_SEDERAJAT],
        14 => [PendidikanKKEnum::DIPLOMA, PendidikanSedangEnum::TIDAK_SEDANG_SEKOLAH],
        15 => [PendidikanKKEnum::SLTA, PendidikanSedangEnum::SEDANG_D_3_SEDERAJAT],
        16 => [PendidikanKKEnum::STRATA_I, PendidikanSedangEnum::TIDAK_SEDANG_SEKOLAH], // Tamat D-4 ~ S1
        17 => [PendidikanKKEnum::SLTA, PendidikanSedangEnum::SEDANG_S_1_SEDERAJAT],
        18 => [PendidikanKKEnum::STRATA_I, PendidikanSedangEnum::TIDAK_SEDANG_SEKOLAH],
        19 => [PendidikanKKEnum::STRATA_I, PendidikanSedangEnum::SEDANG_S_2_SEDERAJAT],
        20 => [PendidikanKKEnum::STRATA_II, PendidikanSedangEnum::TIDAK_SEDANG_SEKOLAH],
        21 => [PendidikanKKEnum::STRATA_II, PendidikanSedangEnum::SEDANG_S_3_SEDERAJAT],
        22 => [PendidikanKKEnum::STRATA_III, PendidikanSedangEnum::TIDAK_SEDANG_SEKOLAH],
        23 => [PendidikanKKEnum::BELUM_SEKOLAH, PendidikanSedangEnum::SEDANG_SLB_A_SEDERAJAT],
        24 => [PendidikanKKEnum::TAMAT_SD, PendidikanSedangEnum::TIDAK_SEDANG_SEKOLAH],
        25 => [PendidikanKKEnum::BELUM_SEKOLAH, PendidikanSedangEnum::SEDANG_SLB_B_SEDERAJAT],
        26 => [PendidikanKKEnum::TAMAT_SD, PendidikanSedangEnum::TIDAK_SEDANG_SEKOLAH],
        27 => [PendidikanKKEnum::BELUM_SEKOLAH, PendidikanSedangEnum::SEDANG_SLB_C_SEDERAJAT],
        28 => [PendidikanKKEnum::TAMAT_SD, PendidikanSedangEnum::TIDAK_SEDANG_SEKOLAH],
        29 => [PendidikanKKEnum::BELUM_SEKOLAH, PendidikanSedangEnum::TIDAK_DAPAT_MEMBACA_DAN_MENULIS_HURUF_LATIN_ARAB],
        30 => [PendidikanKKEnum::AKADEMI, PendidikanSedangEnum::TIDAK_SEDANG_SEKOLAH],
    ];

    /**
     * Gabung pendidikan OpenSID -> satu kode PRODESKEL.
     * Bila sedang bersekolah (sedang_id ada & bukan "Tidak Sedang Sekolah"), pakai itu;
     * selain itu pakai pendidikan yang ditamatkan (kk_id).
     */
    public static function pendidikanToPd(?int $kkId, ?int $sedangId): int
    {
        if ($sedangId !== null
            && $sedangId !== PendidikanSedangEnum::TIDAK_SEDANG_SEKOLAH
            && isset(self::SEDANG_OS_TO_PD[$sedangId])) {
            return self::SEDANG_OS_TO_PD[$sedangId];
        }

        return self::KK_OS_TO_PD[$kkId] ?? 3; // default: Tidak pernah sekolah
    }

    /** @return array{kk:int, sedang:int} */
    public static function pendidikanToOs(?int $pd): array
    {
        $pair = self::PD_TO_OS_PENDIDIKAN[$pd] ?? [PendidikanKKEnum::BELUM_SEKOLAH, PendidikanSedangEnum::TIDAK_SEDANG_SEKOLAH];

        return ['kk' => $pair[0], 'sedang' => $pair[1]];
    }

    // ================= Akseptor KB =================
    public static function kbToPd(?int $os): int
    {
        return match ($os) {
            CaraKBEnum::PIL                => 6,
            CaraKBEnum::IUD                => 2,  // Spiral
            CaraKBEnum::SUNTIK             => 1,
            CaraKBEnum::KONDOM             => 3,
            CaraKBEnum::SUSUK_KB           => 10, // Implant
            CaraKBEnum::STERILISASI_WANITA => 5,  // Tubektomi
            CaraKBEnum::STERILISASI_PRIA   => 4,  // Vasektomi
            CaraKBEnum::LAINNYA            => 8,  // Obat Tradisional
            default                        => 9,  // Tidak Menggunakan
        };
    }

    public static function kbToOs(?int $pd): int
    {
        return match ($pd) {
            6       => CaraKBEnum::PIL,
            2       => CaraKBEnum::IUD,
            1       => CaraKBEnum::SUNTIK,
            3       => CaraKBEnum::KONDOM,
            10      => CaraKBEnum::SUSUK_KB,
            5       => CaraKBEnum::STERILISASI_WANITA,
            4       => CaraKBEnum::STERILISASI_PRIA,
            7, 8    => CaraKBEnum::LAINNYA,
            default => CaraKBEnum::TIDAK_MENGGUNAKAN,
        };
    }

    // ================= Cacat (OpenSID 1 nilai -> checkbox PRODESKEL) =================
    /** @return array{fisik:string[], mental:string[]} */
    public static function cacatToPd(?int $os): array
    {
        return match ($os) {
            CacatEnum::CACAT_FISIK            => ['fisik' => ['Lumpuh'], 'mental' => []],
            CacatEnum::CACAT_NETRA_BUTA       => ['fisik' => ['Tuna Netra'], 'mental' => []],
            CacatEnum::CACAT_RUNGU_WICARA     => ['fisik' => ['Tuna Rungu', 'Tuna Wicara'], 'mental' => []],
            CacatEnum::CACAT_MENTAL_JIWA      => ['fisik' => [], 'mental' => ['Gila']],
            CacatEnum::CACAT_FISIK_DAN_MENTAL => ['fisik' => ['Lumpuh'], 'mental' => ['Gila']],
            default                           => ['fisik' => [], 'mental' => []],
        };
    }

    /** Checkbox PRODESKEL -> OpenSID cacat_id (satu nilai, lossy). */
    public static function cacatToOs(array $fisik, array $mental): int
    {
        $adaFisik  = $fisik !== [];
        $adaMental = $mental !== [];
        if ($adaFisik && $adaMental) {
            return CacatEnum::CACAT_FISIK_DAN_MENTAL;
        }
        if ($adaMental) {
            return CacatEnum::CACAT_MENTAL_JIWA;
        }
        if ($adaFisik) {
            $set = array_map([self::class, 'normalize'], $fisik);
            if (in_array(self::normalize('Tuna Netra'), $set, true)) {
                return CacatEnum::CACAT_NETRA_BUTA;
            }
            if (in_array(self::normalize('Tuna Rungu'), $set, true) || in_array(self::normalize('Tuna Wicara'), $set, true)) {
                return CacatEnum::CACAT_RUNGU_WICARA;
            }

            return CacatEnum::CACAT_FISIK;
        }

        return CacatEnum::TIDAK_CACAT;
    }

    // ================= Pekerjaan (best-effort, taksonomi berbeda) =================
    /** Override khusus OpenSID pekerjaan_id -> kode PRODESKEL untuk kasus umum. */
    private const PEKERJAAN_OVERRIDE_OS_TO_PD = [
        // key = normalisasi label OpenSID (SIAK), value = kode PRODESKEL
    ];

    public static function pekerjaanToPd(?int $os): int
    {
        if ($os === null) {
            return 36; // Tidak Mempunyai Pekerjaan Tetap
        }
        $label = PekerjaanEnum::valueOf($os);
        if (! is_string($label) || $label === '') {
            return 36;
        }
        $norm = self::normalize($label);

        // Override spesifik untuk pekerjaan SIAK yang labelnya beda dengan PRODESKEL.
        $siakOverride = [
            self::normalize('BELUM/TIDAK BEKERJA')            => 37, // Belum Bekerja
            self::normalize('MENGURUS RUMAH TANGGA')          => 39, // Ibu Rumah Tangga
            self::normalize('PELAJAR/MAHASISWA')              => 38, // Pelajar
            self::normalize('PENSIUNAN')                      => 40, // Purnawirawan/Pensiunan
            self::normalize('PEGAWAI NEGERI SIPIL (PNS)')     => 5,
            self::normalize('TENTARA NASIONAL INDONESIA (TNI)') => 16,
            self::normalize('KEPOLISIAN RI (POLRI)')          => 17,
            self::normalize('PERDAGANGAN')                    => 8,  // Pedagang kelontong
            self::normalize('PETANI/PEKEBUN')                 => 1,  // Petani
            self::normalize('PETERNAK')                       => 9,
            self::normalize('NELAYAN/PERIKANAN')              => 10,
            self::normalize('KARYAWAN SWASTA')                => 32,
            self::normalize('WIRASWASTA')                     => 34,
            self::normalize('TRANSPORTASI')                   => 70, // Sopir
            self::normalize('KONSTRUKSI')                     => 25, // Tukang Batu
            self::normalize('GURU')                           => 19, // Guru swasta
            self::normalize('DOSEN')                          => 20,
            self::normalize('DOKTER')                         => 12,
            self::normalize('PERAWAT')                        => 13,
            self::normalize('BIDAN')                          => 14,
            self::normalize('SOPIR')                          => 70,
            self::normalize('PENGACARA')                      => 28,
            self::normalize('NOTARIS')                        => 29,
            self::normalize('WARTAWAN')                       => 87,
            self::normalize('APOTEKER')                       => 96,
        ];
        if (isset($siakOverride[$norm])) {
            return $siakOverride[$norm];
        }

        // Coba cocokkan langsung ke label PRODESKEL (normalisasi).
        foreach (ProdeskelCodes::PEKERJAAN as $code => $pdLabel) {
            if (self::normalize($pdLabel) === $norm) {
                return $code;
            }
        }

        return 36; // fallback: Tidak Mempunyai Pekerjaan Tetap
    }

    public static function pekerjaanToOs(?int $pd): int
    {
        $default = PekerjaanEnum::keyOf('BELUM/TIDAK BEKERJA', 1);
        if ($pd === null || ! isset(ProdeskelCodes::PEKERJAAN[$pd])) {
            return (int) $default;
        }
        $pdNorm = self::normalize(ProdeskelCodes::PEKERJAAN[$pd]);

        // Override balik untuk kasus umum.
        $pdOverride = [
            37 => 'BELUM/TIDAK BEKERJA',
            39 => 'MENGURUS RUMAH TANGGA',
            38 => 'PELAJAR/MAHASISWA',
            40 => 'PENSIUNAN',
            5  => 'PEGAWAI NEGERI SIPIL (PNS)',
            16 => 'TENTARA NASIONAL INDONESIA (TNI)',
            17 => 'KEPOLISIAN RI (POLRI)',
            1  => 'PETANI/PEKEBUN',
            9  => 'PETERNAK',
            10 => 'NELAYAN/PERIKANAN',
            32 => 'KARYAWAN SWASTA',
            34 => 'WIRASWASTA',
        ];
        if (isset($pdOverride[$pd])) {
            $k = PekerjaanEnum::keyOf($pdOverride[$pd], null);
            if ($k !== null) {
                return (int) $k;
            }
        }

        // Cocokkan label PRODESKEL ke label OpenSID (normalisasi).
        foreach (PekerjaanEnum::all() as $code => $osLabel) {
            if (self::normalize($osLabel) === $pdNorm) {
                return (int) $code;
            }
        }

        return (int) $default;
    }

    // ================= util =================
    public static function normalize(string $s): string
    {
        return preg_replace('/[^A-Z0-9]/', '', strtoupper($s)) ?? '';
    }
}
