<?php

declare(strict_types=1);

namespace App\Services;

/**
 * Estimasi lokal desil DTSEN per keluarga (OpenSID/OpenSID#10936).
 *
 * BUKAN desil resmi BPS: rumus PMT resmi BPS tidak dipublikasikan.
 * Skor dihitung dari variabel kuisioner DTSEN/Regsosek yang sudah
 * terkumpul di modul DTKS (bobot mengikuti rancangan algoritma
 * estimasi lokal pada issue #10936), lalu keluarga diranking dalam
 * satu desa dan dibagi 10 kelompok (NTILE) — skor terendah = Desil 1.
 * Hasilnya hanya indikasi relatif antar-keluarga di desa yang sama.
 */
class EstimasiDesilService
{
    /**
     * Hitung skor PMT satu keluarga dari jawaban terstruktur.
     * $data kunci: jenis_lantai, jenis_dinding, jenis_atap, sumber_air,
     * jenis_jamban, daya_listrik, kepemilikan_kendaraan,
     * punya_tv/kulkas/mesin_cuci/ac/komputer/hp (bool),
     * luas_lahan_ha, pendidikan_kk, pekerjaan_kk, status_usaha,
     * ada_disabilitas, ada_lansia_tidak_kerja, jumlah_balita,
     * kk_perempuan, bpjs_pbi, punya_jaminan_kes, jumlah_jiwa.
     */
    public static function hitungSkor(array $data): float
    {
        $skor = 0;

        // A. Kondisi bangunan (maks 25)
        $skor += self::lookup($data['jenis_lantai'] ?? '', [
            'tanah' => 0, 'bambu' => 0,
            'papan' => 3, 'kayu' => 3,
            'semen' => 6, 'bata' => 6,
            'keramik' => 10, 'granit' => 10,
        ]);
        $skor += self::lookup($data['jenis_dinding'] ?? '', [
            'bambu' => 0, 'anyaman' => 0,
            'papan' => 2, 'kayu' => 2,
            'tembok' => 8, 'bata_merah' => 4,
        ]);
        $skor += self::lookup($data['jenis_atap'] ?? '', [
            'daun' => 0, 'ijuk' => 0, 'rumbia' => 0,
            'seng' => 4, 'asbes' => 4,
            'genteng' => 6, 'beton' => 7, 'metal' => 7,
        ]);

        // B. Fasilitas dasar (maks 20)
        $skor += self::lookup($data['sumber_air'] ?? '', [
            'sungai' => 0, 'hujan' => 0, 'waduk' => 0,
            'sumur_tdk' => 2,
            'sumur' => 5, 'pompa' => 5,
            'pdam' => 8, 'perpipaan' => 8, 'kemasan' => 8,
        ]);
        $skor += self::lookup($data['jenis_jamban'] ?? '', [
            'tidak_ada' => 0, 'sungai' => 0,
            'cemplung' => 2, 'cubluk' => 2,
            'cubluk_tutup' => 4,
            'kloset' => 7, 'septik' => 7,
        ]);
        $skor += self::lookup($data['daya_listrik'] ?? '', [
            'tidak_ada' => 0,
            'non_pln' => 2, 'genset' => 2,
            '450va' => 3,
            '900va' => 4,
            '1300va' => 5, '2200va' => 5, 'diatas_1300' => 5,
        ]);

        // C. Kepemilikan aset (maks 25)
        $skor += self::lookup($data['kepemilikan_kendaraan'] ?? '', [
            'tidak_ada' => 0,
            'sepeda' => 1,
            'motor_1' => 5,
            'motor_2plus' => 7,
            'mobil' => 10,
        ]);

        $elektronik = 0;
        $elektronik += ! empty($data['punya_tv']) ? 2 : 0;
        $elektronik += ! empty($data['punya_kulkas']) ? 2 : 0;
        $elektronik += ! empty($data['punya_mesin_cuci']) ? 2 : 0;
        $elektronik += ! empty($data['punya_ac']) ? 1 : 0;
        $elektronik += ! empty($data['punya_komputer']) ? 2 : 0;
        $elektronik += ! empty($data['punya_hp']) ? 1 : 0;
        $skor += min(8, $elektronik);

        $lahanHa = (float) ($data['luas_lahan_ha'] ?? 0);
        if ($lahanHa >= 1) {
            $skor += 7;
        } elseif ($lahanHa > 0) {
            $skor += $lahanHa < 0.5 ? 2 : 4;
        }

        // D. Demografi & kerentanan (maks 15 + penyesuaian)
        $skor += self::lookup($data['pendidikan_kk'] ?? '', [
            'tidak_sekolah' => 0, 'tidak_tamat_sd' => 0,
            'sd' => 2, 'mi' => 2,
            'smp' => 4, 'mts' => 4,
            'sma' => 6, 'smk' => 6, 'ma' => 6,
            'diploma' => 8, 'sarjana' => 8, 's2' => 8, 's3' => 8,
        ]);

        if (! empty($data['ada_disabilitas'])) {
            $skor -= 3;
        }
        if (! empty($data['ada_lansia_tidak_kerja'])) {
            $skor -= 2;
        }
        if ((int) ($data['jumlah_balita'] ?? 0) >= 2) {
            $skor -= 1;
        }
        if (! empty($data['kk_perempuan'])) {
            $skor -= 2;
        }
        if (! empty($data['bpjs_pbi'])) {
            $skor -= 3;
        } elseif (empty($data['punya_jaminan_kes'])) {
            $skor -= 1;
        }

        $jiwa = (int) ($data['jumlah_jiwa'] ?? 1);
        if ($jiwa <= 1) {
            $skor += 7;
        } elseif ($jiwa <= 3) {
            $skor += 6;
        } elseif ($jiwa <= 5) {
            $skor += 4;
        } elseif ($jiwa <= 7) {
            $skor += 2;
        }

        // E. Pekerjaan & usaha (maks 15)
        $skor += self::lookup($data['pekerjaan_kk'] ?? '', [
            'tidak_bekerja' => 0, 'pengangguran' => 0,
            'buruh_tani' => 1, 'nelayan' => 1, 'buruh_lepas' => 1,
            'petani' => 3, 'pedagang_kecil' => 3,
            'karyawan_swasta' => 5, 'wirausaha' => 5,
            'pns' => 8, 'tni' => 8, 'polri' => 8, 'bumn' => 8,
            'profesional' => 10, 'pengusaha' => 10,
        ]);
        $skor += self::lookup($data['status_usaha'] ?? '', [
            'tidak_ada' => 0,
            'sampingan' => 2,
            'tetap' => 5,
        ]);

        return max(0.0, (float) $skor);
    }

    /**
     * Bagi daftar KK menjadi desil lokal NTILE(10) berdasarkan skor.
     * Input: [['kk_id' => ..., 'skor' => float], ...]
     * Output urut skor naik, ditambah 'desil_estimasi' (1 = termiskin).
     */
    public static function hitungDesil(array $listKk): array
    {
        if ($listKk === []) {
            return [];
        }

        usort($listKk, static fn (array $a, array $b): int => ($a['skor'] <=> $b['skor']) ?: (($a['kk_id'] ?? 0) <=> ($b['kk_id'] ?? 0)));

        $total = count($listKk);

        return array_map(static function (array $kk, int $index) use ($total): array {
            $kk['desil_estimasi'] = min(10, (int) floor($index / $total * 10) + 1);

            return $kk;
        }, $listKk, array_keys($listKk));
    }

    /**
     * Ringkasan jumlah KK per desil estimasi (1-10) beserta persennya,
     * untuk tabel statistik yang angkanya dapat diklik (#12129).
     *
     * @param  array<int, array{desil_estimasi?: int}>  $hasil  Keluaran hitungDesil().
     * @return array<int, array{desil: int, jumlah: int, persen: float}>
     */
    public static function ringkasanPerDesil(array $hasil): array
    {
        $ringkasan = [];
        $total = count($hasil);

        for ($desil = 1; $desil <= 10; $desil++) {
            $jumlah = 0;
            foreach ($hasil as $item) {
                if ((int) ($item['desil_estimasi'] ?? 0) === $desil) {
                    $jumlah++;
                }
            }
            $ringkasan[] = [
                'desil' => $desil,
                'jumlah' => $jumlah,
                'persen' => $total > 0 ? round($jumlah / $total * 100, 2) : 0.0,
            ];
        }

        return $ringkasan;
    }

    /**
     * Petakan baris dtks + anggota + data penduduk terkait ke jawaban
     * terstruktur untuk hitungSkor(). Kode kd_* mengikuti pilihan
     * Regsosek2022kEnum (bagian 3 perumahan, bagian 4 anggota, bagian 5 aset).
     *
     * @param  array<string, mixed>  $dtks
     * @param  array<int, array<string, mixed>>  $anggota  Baris dtks_anggota (termasuk relasi penduduk bila ada).
     */
    public static function dariDataDtks(array $dtks, array $anggota): array
    {
        $kepala = null;
        foreach ($anggota as $agt) {
            if ((string) ($agt['kd_hubungan_dg_kk'] ?? '') === '1') {
                $kepala = $agt;
                break;
            }
        }
        $kepala ??= $anggota[0] ?? [];

        $ada = static fn (mixed $nilai): bool => (string) $nilai === '1';

        $balita = 0;
        $adaDisabilitas = false;
        $adaLansiaTidakKerja = false;
        foreach ($anggota as $agt) {
            $penduduk = $agt['penduduk'] ?? [];
            $umur = null;
            if (! empty($penduduk['tanggallahir'])) {
                try {
                    $umur = (int) date_diff(date_create((string) $penduduk['tanggallahir']), date_create())->y;
                } catch (\Throwable) {
                    $umur = null;
                }
            }
            if ($umur !== null && $umur < 5) {
                $balita++;
            }
            if ($umur !== null && $umur >= 60 && (string) ($agt['kd_bekerja_seminggu_lalu'] ?? '') !== '1') {
                $adaLansiaTidakKerja = true;
            }
            foreach (['kd_sulit_penglihatan', 'kd_sulit_pendengaran', 'kd_sulit_jalan_naiktangga', 'kd_sulit_gerak_tangan_jari', 'kd_sulit_belajar_intelektual', 'kd_sulit_ingat_konsentrasi', 'kd_sulit_perilaku_emosi', 'kd_sulit_paham_bicara_kom', 'kd_sulit_mandiri'] as $kolomDisabilitas) {
                if ($ada($agt[$kolomDisabilitas] ?? null)) {
                    $adaDisabilitas = true;
                }
            }
        }

        $lantai = match ((string) ($dtks['kd_jenis_lantai_terluas'] ?? '')) {
            '1', '2' => 'keramik',
            '3', '4', '6' => 'semen',
            '5' => 'papan',
            '7' => 'bambu',
            '8' => 'tanah',
            default => '',
        };
        $dinding = match ((string) ($dtks['kd_jenis_dinding'] ?? '')) {
            '1' => 'tembok',
            '2', '4', '6' => 'anyaman',
            '3', '5' => 'papan',
            default => '',
        };
        $atap = match ((string) ($dtks['kd_jenis_atap'] ?? '')) {
            '1' => 'beton',
            '2' => 'genteng',
            '3' => 'seng',
            '4' => 'asbes',
            '7' => 'daun',
            default => '',
        };
        $air = match ((string) ($dtks['kd_sumber_air_minum'] ?? '')) {
            '1', '2' => 'kemasan',
            '3', '12', '13' => 'pdam',
            '4' => 'pompa',
            '5', '7' => 'sumur',
            '6', '8' => 'sumur_tdk',
            '9' => 'sungai',
            '10' => 'hujan',
            default => '',
        };
        $jamban = (string) ($dtks['kd_fasilitas_tempat_bab'] ?? '') === '6'
            ? 'tidak_ada'
            : match ((string) ($dtks['kd_jenis_kloset'] ?? '')) {
                '1' => 'kloset',
                '2' => 'cubluk_tutup',
                '3' => 'cubluk',
                '4' => 'cemplung',
                default => '',
            };

        $sumberListrik = (string) ($dtks['kd_sumber_penerangan_utama'] ?? '');
        $daya = (string) (($dtks['kd_daya_terpasang'] ?? null) ?: ($dtks['kd_daya_terpasang2'] ?? ''));
        $listrik = match (true) {
            $sumberListrik === '4' => 'tidak_ada',
            $sumberListrik === '3' => 'non_pln',
            $sumberListrik === '1' || $sumberListrik === '2' => match ($daya) {
                '1' => '450va',
                '2' => '900va',
                '3', '4', '5' => '1300va',
                default => '',
            },
            default => '',
        };

        $kendaraan = match (true) {
            $ada($dtks['kd_mobil'] ?? null) => 'mobil',
            $ada($dtks['kd_sepeda_motor'] ?? null) => 'motor_1',
            $ada($dtks['kd_sepeda'] ?? null) => 'sepeda',
            default => 'tidak_ada',
        };

        $pendidikanKepala = match ((string) ($kepala['kd_pendidikan_tertinggi'] ?? '')) {
            '1', '2', '3', '4', '5' => 'sd',
            '6', '7', '8', '9', '10' => 'smp',
            '11', '12', '13', '14', '15', '16', '17' => 'sma',
            '18' => 'diploma',
            '19', '20' => 'sarjana',
            '21' => 's2',
            '22' => 's3',
            default => '',
        };

        $bekerja = (string) ($kepala['kd_bekerja_seminggu_lalu'] ?? '') === '1';
        $pekerjaanKepala = ! $bekerja ? 'tidak_bekerja' : match ((string) ($kepala['kd_kedudukan_di_pekerjaan'] ?? '')) {
            '1', '2' => 'wirausaha',
            '3' => 'pengusaha',
            '4' => 'karyawan_swasta',
            '5' => 'pns',
            '6' => 'buruh_tani',
            '7' => 'buruh_lepas',
            default => '',
        };

        $kepalaPenduduk = $kepala['penduduk'] ?? [];

        return [
            'jenis_lantai' => $lantai,
            'jenis_dinding' => $dinding,
            'jenis_atap' => $atap,
            'sumber_air' => $air,
            'jenis_jamban' => $jamban,
            'daya_listrik' => $listrik,
            'kepemilikan_kendaraan' => $kendaraan,
            'punya_tv' => $ada($dtks['kd_televisi'] ?? null),
            'punya_kulkas' => $ada($dtks['kd_lemari_es'] ?? null),
            'punya_mesin_cuci' => $ada($dtks['kd_mesin_cuci'] ?? null),
            'punya_ac' => $ada($dtks['kd_ac'] ?? null),
            'punya_komputer' => $ada($dtks['kd_komputer_laptop'] ?? null),
            'punya_hp' => $ada($dtks['kd_smartphone'] ?? null),
            'luas_lahan_ha' => $ada($dtks['kd_lahan'] ?? null) ? ((float) ($dtks['luas_lahan'] ?? 0)) / 10000 : 0,
            'pendidikan_kk' => $pendidikanKepala,
            'pekerjaan_kk' => $pekerjaanKepala,
            'status_usaha' => $ada($dtks['kd_ada_art_usaha_sendiri_bersama'] ?? null) ? 'tetap' : 'tidak_ada',
            'ada_disabilitas' => $adaDisabilitas,
            'ada_lansia_tidak_kerja' => $adaLansiaTidakKerja,
            'jumlah_balita' => $balita,
            'kk_perempuan' => (string) ($kepalaPenduduk['sex'] ?? '') === '2',
            // Data jaminan kesehatan perorangan tidak tersedia di dtks;
            // dianggap ada agar tidak menghukum ketidaktahuan (netral).
            'bpjs_pbi' => false,
            'punya_jaminan_kes' => true,
            'jumlah_jiwa' => count($anggota),
        ];
    }

    private static function lookup(string $key, array $map, int $default = 0): int
    {
        $key = strtolower(trim($key));

        return $map[$key] ?? $default;
    }
}
