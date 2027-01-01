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

namespace App\Services;

use App\Enums\CacatEnum;
use App\Enums\JenisKelaminEnum;
use App\Enums\PeristiwaKeluargaEnum;
use App\Enums\PeristiwaPendudukEnum;
use App\Enums\SakitMenahunEnum;
use App\Enums\StatusEnum;
use App\Enums\StatusPengaduanEnum;
use App\Models\SettingAplikasi;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;
use Throwable;

defined('BASEPATH') || exit('No direct script access allowed');

class RingkasanCerdasService
{
    public const CACHE_KEY_PREFIX = 'ringkasan_cerdas_';
    public const CACHE_TTL_SECOND = 300;

    public const SETTING_PUBLIK_AKTIF     = 'ringkasan_cerdas_publik_aktif';
    public const SETTING_PUBLIK_INDIKATOR = 'ringkasan_cerdas_publik_indikator';
    public const SETTING_PUBLIK_NARASI    = 'ringkasan_cerdas_publik_narasi';
    public const SETTING_PUBLIK_DATASET   = 'ringkasan_cerdas_publik_dataset';

    public const DEFAULT_INDIKATOR_PUBLIK = [
        'penduduk',
        'keluarga',
        'surat',
        'anggaran',
    ];

    public const DEFAULT_DATASET_PUBLIK = [
        'penduduk-jenis-kelamin',
        'penduduk-kelompok-usia',
        'penduduk-wilayah',
        'keuangan-apbdes',
    ];

    public const SEMUA_INDIKATOR = [
        'penduduk'    => 'Penduduk',
        'surat'       => 'Surat Selesai',
        'pengaduan'   => 'Pengaduan Terbuka',
        'anggaran'    => 'Realisasi APBDes',
        'keluarga'    => 'Keluarga (KK)',
        'bantuan'     => 'Penerima Bantuan',
        'rentan'      => 'Lansia & Rentan',
        'pembangunan' => 'Pembangunan',
    ];

    /**
     * Daftar topik Ruang Data Desa.
     */
    public function daftarTopik(): array
    {
        return [
            ['slug' => 'semua', 'label' => 'Semua Topik', 'icon' => 'fa-th-large'],
            ['slug' => 'kependudukan', 'label' => 'Kependudukan', 'icon' => 'fa-users'],
            ['slug' => 'surat', 'label' => 'Layanan surat', 'icon' => 'fa-envelope-open-o'],
            ['slug' => 'keuangan', 'label' => 'Keuangan', 'icon' => 'fa-money'],
            ['slug' => 'pengaduan', 'label' => 'Pengaduan', 'icon' => 'fa-comments-o'],
            ['slug' => 'pembangunan', 'label' => 'Pembangunan', 'icon' => 'fa-building-o'],
            ['slug' => 'bantuan', 'label' => 'Bantuan', 'icon' => 'fa-handshake-o'],
        ];
    }

    /**
     * Katalog metadata seluruh dataset yang tersedia di Ruang Data Desa.
     */
    public function katalogDataset(): array
    {
        return [
            [
                'slug'        => 'penduduk-jenis-kelamin',
                'judul'       => 'Penduduk menurut Jenis Kelamin',
                'deskripsi'   => 'Sebaran penduduk hidup berdasarkan jenis kelamin laki-laki dan perempuan.',
                'topik'       => 'kependudukan',
                'topik_label' => 'Kependudukan',
                'satuan'      => 'Jiwa',
                'chart_type'  => 'pie',
                'sumber'      => 'penduduk_hidup',
            ],
            [
                'slug'        => 'penduduk-kelompok-usia',
                'judul'       => 'Penduduk menurut Kelompok Usia',
                'deskripsi'   => 'Komposisi penduduk berdasarkan kelompok umur produktif, anak, dan lansia (60+).',
                'topik'       => 'kependudukan',
                'topik_label' => 'Kependudukan',
                'satuan'      => 'Jiwa',
                'chart_type'  => 'column',
                'sumber'      => 'penduduk_hidup',
            ],
            [
                'slug'        => 'penduduk-wilayah',
                'judul'       => 'Sebaran Penduduk per Dusun',
                'deskripsi'   => 'Jumlah penduduk hidup yang terdata di setiap wilayah dusun/lingkungan.',
                'topik'       => 'kependudukan',
                'topik_label' => 'Kependudukan',
                'satuan'      => 'Jiwa',
                'chart_type'  => 'bar',
                'sumber'      => 'tweb_wil_clusterdesa',
            ],
            [
                'slug'        => 'keluarga-tren-bulanan',
                'judul'       => 'Mutasi Penduduk 6 Bulan Terakhir',
                'deskripsi'   => 'Tren peristiwa lahir, datang, meninggal, dan pindah dalam 6 bulan terakhir.',
                'topik'       => 'kependudukan',
                'topik_label' => 'Kependudukan',
                'satuan'      => 'Peristiwa',
                'chart_type'  => 'line',
                'sumber'      => 'log_penduduk',
            ],
            [
                'slug'        => 'surat-bulanan',
                'judul'       => 'Surat Selesai 6 Bulan Terakhir',
                'deskripsi'   => 'Jumlah layanan surat berstatus cetak/selesai setiap bulan.',
                'topik'       => 'surat',
                'topik_label' => 'Layanan surat',
                'satuan'      => 'Surat',
                'chart_type'  => 'column',
                'sumber'      => 'log_surat',
            ],
            [
                'slug'        => 'surat-jenis-terbanyak',
                'judul'       => '10 Jenis Surat Terbanyak',
                'deskripsi'   => 'Daftar jenis surat yang paling banyak diterbitkan pada tahun berjalan.',
                'topik'       => 'surat',
                'topik_label' => 'Layanan surat',
                'satuan'      => 'Surat',
                'chart_type'  => 'bar',
                'sumber'      => 'log_surat',
            ],
            [
                'slug'        => 'pengaduan-status',
                'judul'       => 'Pengaduan Warga menurut Status',
                'deskripsi'   => 'Rekap pengaduan masyarakat berdasarkan status penanganan.',
                'topik'       => 'pengaduan',
                'topik_label' => 'Pengaduan',
                'satuan'      => 'Laporan',
                'chart_type'  => 'pie',
                'sumber'      => 'pengaduan',
            ],
            [
                'slug'        => 'keuangan-apbdes',
                'judul'       => 'Anggaran & Realisasi APBDes',
                'deskripsi'   => 'Perbandingan nilai anggaran dan realisasi APBDes tahun terbaru per kelompok akun.',
                'topik'       => 'keuangan',
                'topik_label' => 'Keuangan',
                'satuan'      => 'Rupiah',
                'chart_type'  => 'column',
                'sumber'      => 'keuangan',
            ],
            [
                'slug'        => 'pembangunan-tahun',
                'judul'       => 'Kegiatan Pembangunan per Tahun',
                'deskripsi'   => 'Jumlah kegiatan, total anggaran, dan realisasi pembangunan per tahun anggaran.',
                'topik'       => 'pembangunan',
                'topik_label' => 'Pembangunan',
                'satuan'      => 'Kegiatan',
                'chart_type'  => 'column',
                'sumber'      => 'pembangunan',
            ],
            [
                'slug'        => 'bantuan-program',
                'judul'       => 'Penerima Program Bantuan',
                'deskripsi'   => 'Jumlah penerima terdaftar pada setiap program bantuan aktif.',
                'topik'       => 'bantuan',
                'topik_label' => 'Bantuan',
                'satuan'      => 'Penerima',
                'chart_type'  => 'bar',
                'sumber'      => 'program_peserta',
            ],
        ];
    }

    /**
     * Ambil seluruh data angka kunci (KPI) dengan pembanding bulan sebelumnya.
     */
    public function ringkasanAngkaKunci(bool $forceRefresh = false): array
    {
        $cacheKey = $this->cacheKey('angka_kunci');

        if ($forceRefresh) {
            $this->hapusCache($cacheKey);
        }

        return $this->ingatCache($cacheKey, function (): array {
            $now          = Carbon::now();
            $awalBulan    = $now->copy()->startOfMonth();
            $akhirBulan   = $now->copy()->endOfMonth();
            $awalLalu     = $now->copy()->subMonthNoOverflow()->startOfMonth();
            $akhirLalu    = $now->copy()->subMonthNoOverflow()->endOfMonth();
            $batas7Hari   = $now->copy()->subDays(7);
            $tahunBerjalan = (int) $now->year;

            $penduduk    = $this->hitungKpiPenduduk($awalBulan, $akhirBulan);
            $keluarga    = $this->hitungKpiKeluarga($awalBulan, $akhirBulan);
            $rentan      = $this->hitungKpiRentan($awalBulan, $akhirBulan);
            $bantuan     = $this->hitungKpiBantuan();
            $surat       = $this->hitungKpiSurat($awalBulan, $akhirBulan, $awalLalu, $akhirLalu);
            $pengaduan   = $this->hitungKpiPengaduan($batas7Hari);
            $anggaran    = $this->hitungKpiAnggaran($tahunBerjalan);
            $pembangunan = $this->hitungKpiPembangunan($tahunBerjalan);

            return [
                'penduduk'        => $penduduk,
                'surat'           => $surat,
                'pengaduan'       => $pengaduan,
                'anggaran'        => $anggaran,
                'keluarga'        => $keluarga,
                'bantuan'         => $bantuan,
                'rentan'          => $rentan,
                'pembangunan'     => $pembangunan,
                'diperbarui_pada' => $now->format('Y-m-d H:i:s'),
            ];
        });
    }

    /**
     * Hasilkan ringkasan otomatis dalam bahasa Indonesia dari angka kunci.
     */
    public function ringkasanOtomatis(array $angkaKunci): array
    {
        $namaDesa = $this->namaDesa();

        return $this->buatRingkasanOtomatis($angkaKunci, $namaDesa);
    }

    /**
     * Fungsi murni penyusun narasi otomatis (mudah diuji unit tanpa database).
     */
    public function buatRingkasanOtomatis(array $angkaKunci, ?string $namaDesa = null): array
    {
        $sebutan = trim((string) ($namaDesa ?: 'Desa'));
        $kalimat = [];

        // 1. Penduduk
        if (isset($angkaKunci['penduduk'])) {
            $p     = $angkaKunci['penduduk'];
            $total = (int) ($p['nilai'] ?? 0);
            $delta = (int) ($p['delta'] ?? 0);
            $persen = (float) ($p['persen'] ?? 0);

            if ($delta > 0) {
                $kalimat[] = sprintf(
                    'Jumlah penduduk %s tercatat %s jiwa, bertambah %s jiwa (+%s%%) dibanding bulan lalu.',
                    $sebutan,
                    $this->formatAngka($total),
                    $this->formatAngka($delta),
                    $this->formatDesimal($persen)
                );
            } elseif ($delta < 0) {
                $kalimat[] = sprintf(
                    'Jumlah penduduk %s tercatat %s jiwa, berkurang %s jiwa (%s%%) dibanding bulan lalu.',
                    $sebutan,
                    $this->formatAngka($total),
                    $this->formatAngka(abs($delta)),
                    $this->formatDesimal($persen)
                );
            } else {
                $kalimat[] = sprintf(
                    'Jumlah penduduk %s tercatat %s jiwa (stabil dibanding bulan lalu).',
                    $sebutan,
                    $this->formatAngka($total)
                );
            }
        }

        // 2. Keluarga (KK)
        if (isset($angkaKunci['keluarga'])) {
            $k     = $angkaKunci['keluarga'];
            $total = (int) ($k['nilai'] ?? 0);
            $delta = (int) ($k['delta'] ?? 0);
            $arah  = $delta > 0
                ? 'bertambah ' . $this->formatAngka($delta) . ' KK'
                : ($delta < 0 ? 'berkurang ' . $this->formatAngka(abs($delta)) . ' KK' : 'tidak berubah');

            $kalimat[] = sprintf(
                'Tercatat %s kepala keluarga (KK) aktif (%s bulan ini).',
                $this->formatAngka($total),
                $arah
            );
        }

        // 3. Lansia & kelompok rentan
        if (isset($angkaKunci['rentan'])) {
            $r            = $angkaKunci['rentan'];
            $lansia       = (int) ($r['lansia'] ?? 0);
            $lansiaPersen = (float) ($r['lansia_persen'] ?? 0);
            $lansiaDelta  = (int) ($r['lansia_delta'] ?? 0);
            $disabilitas  = (int) ($r['disabilitas'] ?? 0);

            if ($lansiaDelta > 0) {
                $kalimat[] = sprintf(
                    'Jumlah lansia (60+ tahun) tercatat %s jiwa, naik %s%% dibanding bulan lalu, dengan %s penyandang disabilitas.',
                    $this->formatAngka($lansia),
                    $this->formatDesimal(abs($lansiaPersen)),
                    $this->formatAngka($disabilitas)
                );
            } elseif ($lansiaDelta < 0) {
                $kalimat[] = sprintf(
                    'Jumlah lansia (60+ tahun) tercatat %s jiwa, turun %s%% dibanding bulan lalu, dengan %s penyandang disabilitas.',
                    $this->formatAngka($lansia),
                    $this->formatDesimal(abs($lansiaPersen)),
                    $this->formatAngka($disabilitas)
                );
            } else {
                $kalimat[] = sprintf(
                    'Jumlah lansia (60+ tahun) tercatat %s jiwa (stabil dibanding bulan lalu) dan %s penyandang disabilitas.',
                    $this->formatAngka($lansia),
                    $this->formatAngka($disabilitas)
                );
            }
        }

        // 4. Layanan surat
        if (isset($angkaKunci['surat'])) {
            $s      = $angkaKunci['surat'];
            $nilai  = (int) ($s['nilai'] ?? 0);
            $rata   = $s['rata_hari'] ?? null;
            $suffix = $rata !== null ? sprintf(' dengan rata-rata waktu layanan %s hari', $this->formatDesimal((float) $rata)) : '';

            $kalimat[] = sprintf(
                'Sebanyak %s surat telah selesai diterbitkan bulan ini%s.',
                $this->formatAngka($nilai),
                $suffix
            );
        }

        // 5. Pengaduan
        if (isset($angkaKunci['pengaduan'])) {
            $pg     = $angkaKunci['pengaduan'];
            $terbuka = (int) ($pg['nilai'] ?? 0);
            $lewat7 = (int) ($pg['lewat_7_hari'] ?? 0);

            if ($terbuka === 0) {
                $kalimat[] = 'Seluruh pengaduan warga telah tertangani (tidak ada pengaduan terbuka).';
            } elseif ($lewat7 > 0) {
                $kalimat[] = sprintf(
                    'Terdapat %s pengaduan warga yang masih terbuka, di antaranya %s pengaduan telah melewati 7 hari dan perlu segera ditindaklanjuti.',
                    $this->formatAngka($terbuka),
                    $this->formatAngka($lewat7)
                );
            } else {
                $kalimat[] = sprintf(
                    'Terdapat %s pengaduan warga yang masih terbuka dan seluruhnya masih dalam batas waktu 7 hari.',
                    $this->formatAngka($terbuka)
                );
            }
        }

        // 6. Realisasi APBDes
        if (isset($angkaKunci['anggaran'])) {
            $a         = $angkaKunci['anggaran'];
            $persen    = (float) ($a['persen'] ?? 0);
            $realisasi = (float) ($a['realisasi'] ?? 0);
            $anggaran  = (float) ($a['anggaran'] ?? 0);
            $tahun     = $a['tahun'] ?? date('Y');

            if ($anggaran > 0) {
                $kalimat[] = sprintf(
                    'Realisasi APBDes tahun %s mencapai %s%% (Rp %s dari total anggaran Rp %s).',
                    $tahun,
                    $this->formatDesimal($persen),
                    $this->formatAngka((int) round($realisasi)),
                    $this->formatAngka((int) round($anggaran))
                );
            } else {
                $kalimat[] = sprintf('Data anggaran APBDes tahun %s belum diinput atau belum memiliki pagu anggaran.', $tahun);
            }
        }

        // 7. Bantuan
        if (isset($angkaKunci['bantuan'])) {
            $b       = $angkaKunci['bantuan'];
            $peserta = (int) ($b['nilai'] ?? 0);
            $program = (int) ($b['program_aktif'] ?? 0);
            $kalimat[] = sprintf(
                'Terdapat %s penerima bantuan yang tersebar pada %s program bantuan aktif.',
                $this->formatAngka($peserta),
                $this->formatAngka($program)
            );
        }

        // 8. Pembangunan
        if (isset($angkaKunci['pembangunan'])) {
            $pb       = $angkaKunci['pembangunan'];
            $kegiatan = (int) ($pb['nilai'] ?? 0);
            $tahun    = $pb['tahun'] ?? date('Y');
            $persen   = (float) ($pb['persen'] ?? 0);

            if ($kegiatan > 0) {
                $kalimat[] = sprintf(
                    'Pada sektor pembangunan tahun %s tercatat %s kegiatan dengan tingkat realisasi anggaran %s%%.',
                    $tahun,
                    $this->formatAngka($kegiatan),
                    $this->formatDesimal($persen)
                );
            }
        }

        return [
            'paragraf'        => implode(' ', $kalimat),
            'kalimat'         => $kalimat,
            'diperbarui_pada' => $angkaKunci['diperbarui_pada'] ?? date('Y-m-d H:i:s'),
        ];
    }

    /**
     * Ambil daftar dataset dengan filter topik, kata kunci pencarian, dan opsional whitelist publik.
     */
    public function daftarDataset(?string $topik = null, ?string $cari = null, bool $hanyaPublik = false): array
    {
        $whitelist = $hanyaPublik ? ($this->pengaturanPublikasi()['dataset'] ?? []) : [];

        return $this->filterDaftarDataset($this->katalogDataset(), $topik, $cari, $hanyaPublik, $whitelist);
    }

    /**
     * Fungsi murni pemfilteran katalog dataset.
     */
    public function filterDaftarDataset(array $datasets, ?string $topik = null, ?string $cari = null, bool $hanyaPublik = false, array $whitelist = []): array
    {
        $topikNorm = strtolower(trim((string) $topik));
        $cariNorm  = strtolower(trim((string) $cari));

        $hasil = array_filter($datasets, static function (array $item) use ($topikNorm, $cariNorm, $hanyaPublik, $whitelist): bool {
            if ($hanyaPublik && ! in_array($item['slug'], $whitelist, true)) {
                return false;
            }

            if ($topikNorm !== '' && $topikNorm !== 'semua' && strtolower($item['topik']) !== $topikNorm) {
                return false;
            }

            if ($cariNorm !== '') {
                $haystack = strtolower($item['judul'] . ' ' . $item['deskripsi'] . ' ' . $item['topik_label']);

                if (! str_contains($haystack, $cariNorm)) {
                    return false;
                }
            }

            return true;
        });

        return array_values($hasil);
    }

    /**
     * Ambil data detail (kolom, baris tabel, dan konfigurasi grafik) untuk sebuah dataset.
     */
    public function ambilDataDataset(string $slug, bool $forceRefresh = false): ?array
    {
        $meta = $this->cariMetaDataset($slug);
        if ($meta === null) {
            return null;
        }

        $cacheKey = $this->cacheKey('dataset_' . $slug);
        if ($forceRefresh) {
            $this->hapusCache($cacheKey);
        }

        return $this->ingatCache($cacheKey, function () use ($slug, $meta): array {
            $data = match ($slug) {
                'penduduk-jenis-kelamin' => $this->datasetPendudukJenisKelamin(),
                'penduduk-kelompok-usia' => $this->datasetPendudukKelompokUsia(),
                'penduduk-wilayah'       => $this->datasetPendudukWilayah(),
                'keluarga-tren-bulanan'  => $this->datasetMutasiBulanan(),
                'surat-bulanan'          => $this->datasetSuratBulanan(),
                'surat-jenis-terbanyak'  => $this->datasetSuratTerbanyak(),
                'pengaduan-status'       => $this->datasetPengaduanStatus(),
                'keuangan-apbdes'        => $this->datasetKeuanganApbdes(),
                'pembangunan-tahun'      => $this->datasetPembangunanTahun(),
                'bantuan-program'        => $this->datasetBantuanProgram(),
                default                  => ['columns' => [], 'rows' => [], 'chart' => ['type' => 'column', 'categories' => [], 'series' => []]],
            };

            return [
                'meta'            => $meta,
                'columns'         => $data['columns'],
                'rows'            => $data['rows'],
                'chart'           => $data['chart'],
                'diperbarui_pada' => Carbon::now()->format('Y-m-d H:i:s'),
            ];
        });
    }

    /**
     * Ambil pengaturan publikasi Ringkasan Cerdas.
     */
    public function pengaturanPublikasi(): array
    {
        $aktif     = $this->bacaSetting(self::SETTING_PUBLIK_AKTIF, '0');
        $narasi    = $this->bacaSetting(self::SETTING_PUBLIK_NARASI, '1');
        $indikator = $this->decodeListSetting(
            $this->bacaSetting(self::SETTING_PUBLIK_INDIKATOR, null),
            self::DEFAULT_INDIKATOR_PUBLIK
        );
        $dataset = $this->decodeListSetting(
            $this->bacaSetting(self::SETTING_PUBLIK_DATASET, null),
            self::DEFAULT_DATASET_PUBLIK
        );

        $indikatorValid = array_values(array_intersect($indikator, array_keys(self::SEMUA_INDIKATOR)));
        $slugValid      = array_column($this->katalogDataset(), 'slug');
        $datasetValid   = array_values(array_intersect($dataset, $slugValid));

        return [
            'aktif'     => in_array((string) $aktif, ['1', 'true', 'ya'], true),
            'narasi'    => in_array((string) $narasi, ['1', 'true', 'ya'], true),
            'indikator' => $indikatorValid,
            'dataset'   => $datasetValid,
        ];
    }

    /**
     * Simpan pengaturan publikasi ke tabel setting_aplikasi.
     */
    public function simpanPengaturanPublikasi(array $input): array
    {
        $aktif = ! empty($input['aktif']) ? '1' : '0';
        $narasi = ! empty($input['narasi']) ? '1' : '0';

        $indikatorInput = is_array($input['indikator'] ?? null) ? $input['indikator'] : [];
        $indikator      = array_values(array_intersect(array_map('strval', $indikatorInput), array_keys(self::SEMUA_INDIKATOR)));

        $slugValid    = array_column($this->katalogDataset(), 'slug');
        $datasetInput = is_array($input['dataset'] ?? null) ? $input['dataset'] : [];
        $dataset      = array_values(array_intersect(array_map('strval', $datasetInput), $slugValid));

        $entries = [
            [
                'key'        => self::SETTING_PUBLIK_AKTIF,
                'judul'      => 'Publikasi Ringkasan Cerdas',
                'value'      => $aktif,
                'keterangan' => 'Aktifkan penayangan Ringkasan Cerdas Desa pada halaman publik dan API tema.',
                'jenis'      => 'boolean',
                'kategori'   => 'Ringkasan Cerdas',
            ],
            [
                'key'        => self::SETTING_PUBLIK_NARASI,
                'judul'      => 'Publikasi Narasi Ringkasan Cerdas',
                'value'      => $narasi,
                'keterangan' => 'Tampilkan kalimat ringkasan otomatis pada tampilan publik.',
                'jenis'      => 'boolean',
                'kategori'   => 'Ringkasan Cerdas',
            ],
            [
                'key'        => self::SETTING_PUBLIK_INDIKATOR,
                'judul'      => 'Indikator Publik Ringkasan Cerdas',
                'value'      => json_encode($indikator),
                'keterangan' => 'Daftar indikator angka kunci yang boleh ditampilkan ke publik.',
                'jenis'      => 'textarea',
                'kategori'   => 'Ringkasan Cerdas',
            ],
            [
                'key'        => self::SETTING_PUBLIK_DATASET,
                'judul'      => 'Dataset Publik Ringkasan Cerdas',
                'value'      => json_encode($dataset),
                'keterangan' => 'Daftar slug dataset Ruang Data yang boleh diakses dan diunduh publik.',
                'jenis'      => 'textarea',
                'kategori'   => 'Ringkasan Cerdas',
            ],
        ];

        $configId = $this->configId();

        foreach ($entries as $entry) {
            $entry['config_id'] = $configId;
            SettingAplikasi::withoutGlobalScope('config_id')->updateOrCreate(
                ['config_id' => $configId, 'key' => $entry['key']],
                $entry
            );
        }

        if (function_exists('cache')) {
            cache()->forget('setting_aplikasi');
        }
        (new SettingAplikasi())->flushQueryCache();
        $this->hapusSemuaCache();

        return $this->pengaturanPublikasi();
    }

    /**
     * Payload publik terfilter sesuai pengaturan publikasi (untuk API dan partial tema).
     */
    public function payloadPublik(): array
    {
        $pengaturan = $this->pengaturanPublikasi();

        if (! $pengaturan['aktif']) {
            return [
                'aktif'           => false,
                'nama_desa'       => $this->namaDesa(),
                'angka_kunci'     => [],
                'ringkasan'       => null,
                'datasets'        => [],
                'diperbarui_pada' => Carbon::now()->format('Y-m-d H:i:s'),
            ];
        }

        $semuaAngka = $this->ringkasanAngkaKunci();
        $angkaPublik = [];
        foreach ($pengaturan['indikator'] as $kunci) {
            if (isset($semuaAngka[$kunci])) {
                $angkaPublik[$kunci] = $semuaAngka[$kunci];
            }
        }

        $ringkasan = null;
        if ($pengaturan['narasi']) {
            $ringkasan = $this->ringkasanOtomatis($angkaPublik + ['diperbarui_pada' => $semuaAngka['diperbarui_pada'] ?? date('Y-m-d H:i:s')]);
        }

        return [
            'aktif'           => true,
            'nama_desa'       => $this->namaDesa(),
            'angka_kunci'     => $angkaPublik,
            'ringkasan'       => $ringkasan,
            'datasets'        => $this->daftarDataset(null, null, true),
            'topik'           => $this->daftarTopik(),
            'diperbarui_pada' => $semuaAngka['diperbarui_pada'] ?? Carbon::now()->format('Y-m-d H:i:s'),
        ];
    }

    /**
     * Cek apakah dataset boleh diakses secara publik.
     */
    public function datasetBolehPublik(string $slug): bool
    {
        $pengaturan = $this->pengaturanPublikasi();

        return $pengaturan['aktif'] && in_array($slug, $pengaturan['dataset'], true);
    }

    /**
     * Ekspor dataset ke format CSV (mengembalikan filename, mime, content).
     */
    public function eksporCsv(string $slug): ?array
    {
        $dataset = $this->ambilDataDataset($slug);
        if ($dataset === null) {
            return null;
        }

        return $this->formatCsv($dataset);
    }

    /**
     * Fungsi murni pembuat isi CSV dari array dataset (UTF-8 BOM + proteksi formula injection).
     */
    public function formatCsv(array $dataset): array
    {
        $slug     = Str::slug($dataset['meta']['slug'] ?? 'dataset');
        $filename = 'ringkasan-cerdas-' . $slug . '-' . date('Ymd') . '.csv';

        $stream = fopen('php://temp', 'r+');
        // UTF-8 BOM agar Excel membaca karakter dengan benar
        fwrite($stream, "\xEF\xBB\xBF");

        $columns = $dataset['columns'] ?? [];
        if (! empty($columns)) {
            fputcsv($stream, array_map(fn ($col) => $this->amanCsv($col), $columns), ',', '"', '');
        }

        foreach ($dataset['rows'] ?? [] as $row) {
            $baris = is_array($row) ? array_values($row) : [$row];
            fputcsv($stream, array_map(fn ($val) => $this->amanCsv($val), $baris), ',', '"', '');
        }

        rewind($stream);
        $content = stream_get_contents($stream) ?: '';
        fclose($stream);

        return [
            'filename' => $filename,
            'mime'     => 'text/csv; charset=UTF-8',
            'content'  => $content,
        ];
    }

    /**
     * Ekspor dataset ke file XLSX menggunakan OpenSpout (bawaan OpenSID).
     * Mengembalikan array ['filename', 'path'] — pemanggil bertanggung jawab menghapus file sementara.
     */
    public function eksporXlsx(string $slug): ?array
    {
        $dataset = $this->ambilDataDataset($slug);
        if ($dataset === null) {
            return null;
        }

        if (! class_exists(XlsxWriter::class)) {
            return null;
        }

        $slugClean = Str::slug($dataset['meta']['slug'] ?? 'dataset');
        $filename  = 'ringkasan-cerdas-' . $slugClean . '-' . date('Ymd') . '.xlsx';
        $tmpPath   = tempnam(sys_get_temp_dir(), 'rc_xlsx_');
        if ($tmpPath === false) {
            return null;
        }

        $xlsxPath = $tmpPath . '.xlsx';
        @rename($tmpPath, $xlsxPath);

        $writer = new XlsxWriter();
        $writer->openToFile($xlsxPath);

        if (! empty($dataset['columns'])) {
            $writer->addRow(Row::fromValues(array_map(fn ($col) => $this->amanCsv($col), $dataset['columns'])));
        }

        foreach ($dataset['rows'] ?? [] as $row) {
            $baris = is_array($row) ? array_values($row) : [$row];
            $writer->addRow(Row::fromValues(array_map(static function ($val) {
                if (is_int($val) || is_float($val)) {
                    return $val;
                }

                $text = (string) $val;
                if ($text !== '' && in_array($text[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
                    return "'" . $text;
                }

                return $text;
            }, $baris)));
        }

        $writer->close();

        return [
            'filename' => $filename,
            'mime'     => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'path'     => $xlsxPath,
        ];
    }

    /**
     * Hapus cache Ringkasan Cerdas untuk config_id aktif.
     */
    public function hapusSemuaCache(): void
    {
        $this->hapusCache($this->cacheKey('angka_kunci'));
        foreach ($this->katalogDataset() as $item) {
            $this->hapusCache($this->cacheKey('dataset_' . $item['slug']));
        }
    }

    // -------------------------------------------------------------------------
    // Perhitungan KPI
    // -------------------------------------------------------------------------

    private function hitungKpiPenduduk(Carbon $awalBulan, Carbon $akhirBulan): array
    {
        $total = 0;
        if ($this->hasTable('penduduk_hidup')) {
            $total = (int) $this->tableQuery('penduduk_hidup')->count();
        }

        $masuk = 0;
        $keluar = 0;
        if ($this->hasTable('log_penduduk') && $this->hasColumn('log_penduduk', 'kode_peristiwa') && $this->hasColumn('log_penduduk', 'tgl_peristiwa')) {
            $masuk = (int) $this->tableQuery('log_penduduk')
                ->whereIn('kode_peristiwa', [
                    PeristiwaPendudukEnum::BARU_LAHIR->value,
                    PeristiwaPendudukEnum::BARU_PINDAH_MASUK->value,
                ])
                ->whereBetween('tgl_peristiwa', [$awalBulan->toDateString(), $akhirBulan->toDateString()])
                ->count();

            $keluar = (int) $this->tableQuery('log_penduduk')
                ->whereIn('kode_peristiwa', [
                    PeristiwaPendudukEnum::MATI->value,
                    PeristiwaPendudukEnum::PINDAH_KELUAR->value,
                    PeristiwaPendudukEnum::HILANG->value,
                ])
                ->whereBetween('tgl_peristiwa', [$awalBulan->toDateString(), $akhirBulan->toDateString()])
                ->count();
        }

        $delta = $masuk - $keluar;
        $basis = max(1, $total - $delta);
        $persen = $total > 0 ? round(($delta / $basis) * 100, 1) : 0.0;

        return [
            'label'       => 'Penduduk',
            'nilai'       => $total,
            'satuan'      => 'Jiwa',
            'delta'       => $delta,
            'persen'      => $persen,
            'masuk'       => $masuk,
            'keluar'      => $keluar,
            'keterangan'  => ($delta >= 0 ? '+' : '') . $this->formatAngka($delta) . ' bulan ini',
            'arah'        => $delta > 0 ? 'naik' : ($delta < 0 ? 'turun' : 'stabil'),
        ];
    }

    private function hitungKpiKeluarga(Carbon $awalBulan, Carbon $akhirBulan): array
    {
        $total = 0;
        if ($this->hasTable('keluarga_aktif')) {
            $total = (int) $this->tableQuery('keluarga_aktif')->count();
        }

        $masuk = 0;
        $keluar = 0;
        if ($this->hasTable('log_keluarga') && $this->hasColumn('log_keluarga', 'id_peristiwa') && $this->hasColumn('log_keluarga', 'tgl_peristiwa')) {
            $masuk = (int) $this->tableQuery('log_keluarga')
                ->whereIn('id_peristiwa', [
                    PeristiwaKeluargaEnum::KELUARGA_BARU->value,
                    PeristiwaKeluargaEnum::KELUARGA_BARU_DATANG->value,
                ])
                ->whereBetween('tgl_peristiwa', [$awalBulan->toDateString(), $akhirBulan->toDateString()])
                ->count();

            $keluar = (int) $this->tableQuery('log_keluarga')
                ->whereIn('id_peristiwa', [
                    PeristiwaKeluargaEnum::KEPALA_KELUARGA_MATI->value,
                    PeristiwaKeluargaEnum::KEPALA_KELUARGA_PINDAH->value,
                    PeristiwaKeluargaEnum::KEPALA_KELUARGA_HILANG->value,
                    PeristiwaKeluargaEnum::KELUARGA_HAPUS->value,
                ])
                ->whereBetween('tgl_peristiwa', [$awalBulan->toDateString(), $akhirBulan->toDateString()])
                ->count();
        }

        $delta  = $masuk - $keluar;
        $basis  = max(1, $total - $delta);
        $persen = $total > 0 ? round(($delta / $basis) * 100, 1) : 0.0;

        return [
            'label'      => 'Keluarga (KK)',
            'nilai'      => $total,
            'satuan'     => 'KK',
            'delta'      => $delta,
            'persen'     => $persen,
            'keterangan' => ($delta >= 0 ? '+' : '') . $this->formatAngka($delta) . ' KK bulan ini',
            'arah'       => $delta > 0 ? 'naik' : ($delta < 0 ? 'turun' : 'stabil'),
        ];
    }

    private function hitungKpiRentan(Carbon $awalBulan, Carbon $akhirBulan): array
    {
        $lansia      = 0;
        $lansiaLalu  = 0;
        $disabilitas = 0;
        $sakit       = 0;

        if ($this->hasTable('penduduk_hidup') && $this->hasColumn('penduduk_hidup', 'tanggallahir')) {
            $batas60Sekarang = Carbon::now()->subYears(60)->toDateString();
            $batas60BulanLalu = $awalBulan->copy()->subDay()->subYears(60)->toDateString();

            $lansia = (int) $this->tableQuery('penduduk_hidup')
                ->whereNotNull('tanggallahir')
                ->where('tanggallahir', '<=', $batas60Sekarang)
                ->count();

            $lansiaLalu = (int) $this->tableQuery('penduduk_hidup')
                ->whereNotNull('tanggallahir')
                ->where('tanggallahir', '<=', $batas60BulanLalu)
                ->count();

            if ($this->hasColumn('penduduk_hidup', 'cacat_id')) {
                $disabilitas = (int) $this->tableQuery('penduduk_hidup')
                    ->whereNotNull('cacat_id')
                    ->where('cacat_id', '!=', 0)
                    ->where('cacat_id', '!=', CacatEnum::TIDAK_CACAT)
                    ->count();
            }

            if ($this->hasColumn('penduduk_hidup', 'sakit_menahun_id')) {
                $sakit = (int) $this->tableQuery('penduduk_hidup')
                    ->whereNotNull('sakit_menahun_id')
                    ->where('sakit_menahun_id', '!=', 0)
                    ->where('sakit_menahun_id', '!=', SakitMenahunEnum::TIDAK_ADA_TIDAK_SAKIT)
                    ->count();
            }
        }

        $lansiaDelta  = $lansia - $lansiaLalu;
        $lansiaPersen = $lansiaLalu > 0 ? round(($lansiaDelta / $lansiaLalu) * 100, 1) : 0.0;

        return [
            'label'         => 'Lansia & Rentan',
            'nilai'         => $lansia + $disabilitas,
            'lansia'        => $lansia,
            'lansia_delta'  => $lansiaDelta,
            'lansia_persen' => $lansiaPersen,
            'disabilitas'   => $disabilitas,
            'sakit_menahun' => $sakit,
            'satuan'        => 'Jiwa',
            'keterangan'    => 'Lansia ' . $this->formatAngka($lansia) . ' · Disabilitas ' . $this->formatAngka($disabilitas),
            'arah'          => $lansiaDelta > 0 ? 'naik' : ($lansiaDelta < 0 ? 'turun' : 'stabil'),
        ];
    }

    private function hitungKpiBantuan(): array
    {
        $programAktif = 0;
        $peserta      = 0;

        if ($this->hasTable('program')) {
            $query = DB::table('program');
            $configId = $this->configId();
            if ($configId !== null && $this->hasColumn('program', 'config_id')) {
                $query->where(static function ($q) use ($configId): void {
                    $q->where('config_id', $configId)->orWhereNull('config_id');
                });
            }
            if ($this->hasColumn('program', 'status')) {
                $query->where('status', StatusEnum::YA);
            }
            $programAktif = (int) $query->count();
        }

        if ($this->hasTable('program_peserta')) {
            $query = $this->tableQuery('program_peserta');
            if ($this->hasTable('program') && $this->hasColumn('program', 'status')) {
                $query->join('program', 'program.id', '=', 'program_peserta.program_id')
                    ->where('program.status', StatusEnum::YA);
            }
            $peserta = (int) $query->count();
        }

        return [
            'label'         => 'Penerima Bantuan',
            'nilai'         => $peserta,
            'program_aktif' => $programAktif,
            'satuan'        => 'Penerima',
            'keterangan'    => $this->formatAngka($programAktif) . ' program aktif',
            'arah'          => 'stabil',
        ];
    }

    private function hitungKpiSurat(Carbon $awalBulan, Carbon $akhirBulan, Carbon $awalLalu, Carbon $akhirLalu): array
    {
        $bulanIni  = 0;
        $bulanLalu = 0;
        $rataHari  = null;

        if ($this->hasTable('log_surat') && $this->hasColumn('log_surat', 'tanggal')) {
            $base = $this->tableQuery('log_surat');
            if ($this->hasColumn('log_surat', 'deleted_at')) {
                $base->whereNull('deleted_at');
            }
            if ($this->hasColumn('log_surat', 'status')) {
                $base->where('status', 1);
            }

            $bulanIni = (int) (clone $base)
                ->whereBetween('tanggal', [$awalBulan->toDateTimeString(), $akhirBulan->toDateTimeString()])
                ->count();

            $bulanLalu = (int) (clone $base)
                ->whereBetween('tanggal', [$awalLalu->toDateTimeString(), $akhirLalu->toDateTimeString()])
                ->count();

            if ($this->hasColumn('log_surat', 'created_at')) {
                $rows = (clone $base)
                    ->whereBetween('tanggal', [$awalBulan->toDateTimeString(), $akhirBulan->toDateTimeString()])
                    ->whereNotNull('created_at')
                    ->select(['created_at', 'tanggal'])
                    ->limit(500)
                    ->get();

                if ($rows->isNotEmpty()) {
                    $totalJam = 0.0;
                    $hitung   = 0;
                    foreach ($rows as $row) {
                        try {
                            $mulai   = Carbon::parse($row->created_at);
                            $selesai = Carbon::parse($row->tanggal);
                            if ($selesai->gte($mulai)) {
                                $totalJam += $mulai->diffInMinutes($selesai) / 60;
                                $hitung++;
                            }
                        } catch (Throwable) {
                            // Lewati baris dengan format tanggal tidak valid
                        }
                    }

                    if ($hitung > 0) {
                        $rataHari = round(($totalJam / $hitung) / 24, 1);
                    }
                }
            }
        }

        $delta  = $bulanIni - $bulanLalu;
        $persen = $bulanLalu > 0 ? round(($delta / $bulanLalu) * 100, 1) : 0.0;

        return [
            'label'      => 'Surat Selesai',
            'nilai'      => $bulanIni,
            'bulan_lalu' => $bulanLalu,
            'delta'      => $delta,
            'persen'     => $persen,
            'rata_hari'  => $rataHari,
            'satuan'     => 'Surat',
            'keterangan' => $rataHari !== null ? 'Rata-rata ' . $this->formatDesimal($rataHari) . ' hari' : 'Bulan ini',
            'arah'       => $delta > 0 ? 'naik' : ($delta < 0 ? 'turun' : 'stabil'),
        ];
    }

    private function hitungKpiPengaduan(Carbon $batas7Hari): array
    {
        $terbuka = 0;
        $lewat7  = 0;
        $selesai = 0;

        if ($this->hasTable('pengaduan') && $this->hasColumn('pengaduan', 'status')) {
            $base = $this->tableQuery('pengaduan');
            if ($this->hasColumn('pengaduan', 'id_pengaduan')) {
                $base->whereNull('id_pengaduan');
            }

            $terbuka = (int) (clone $base)
                ->whereIn('status', [
                    StatusPengaduanEnum::MENUNGGU_DIPROSES,
                    StatusPengaduanEnum::SEDANG_DIPROSES,
                ])
                ->count();

            $selesai = (int) (clone $base)
                ->where('status', StatusPengaduanEnum::SELESAI_DIPROSES)
                ->count();

            if ($this->hasColumn('pengaduan', 'created_at')) {
                $lewat7 = (int) (clone $base)
                    ->whereIn('status', [
                        StatusPengaduanEnum::MENUNGGU_DIPROSES,
                        StatusPengaduanEnum::SEDANG_DIPROSES,
                    ])
                    ->where('created_at', '<=', $batas7Hari->toDateTimeString())
                    ->count();
            }
        }

        return [
            'label'        => 'Pengaduan Terbuka',
            'nilai'        => $terbuka,
            'lewat_7_hari' => $lewat7,
            'selesai'      => $selesai,
            'satuan'       => 'Laporan',
            'keterangan'   => $lewat7 > 0 ? $this->formatAngka($lewat7) . ' lewat 7 hari' : 'Tidak ada lewat 7 hari',
            'arah'         => $lewat7 > 0 ? 'peringatan' : 'stabil',
        ];
    }

    private function hitungKpiAnggaran(int $tahunDefault): array
    {
        $tahun     = $tahunDefault;
        $anggaran  = 0.0;
        $realisasi = 0.0;
        $updateAt  = null;

        if ($this->hasTable('keuangan') && $this->hasColumn('keuangan', 'tahun')) {
            $tahunTersedia = $this->tableQuery('keuangan')->max('tahun');
            if ($tahunTersedia) {
                $tahun = (int) $tahunTersedia;
            }

            $query = $this->tableQuery('keuangan')->where('tahun', $tahun);
            if ($this->hasTable('keuangan_template') && $this->hasColumn('keuangan', 'template_uuid')) {
                // Ambil akun level 1/belanja utama (prefix '5') agar tidak ganda; fallback ke semua baris bila tidak ada.
                $belanja = (clone $query)
                    ->join('keuangan_template', 'keuangan_template.uuid', '=', 'keuangan.template_uuid')
                    ->whereRaw('LENGTH(keuangan.template_uuid) = 1')
                    ->where('keuangan.template_uuid', '5')
                    ->first();

                if ($belanja) {
                    $anggaran  = (float) ($belanja->anggaran ?? 0);
                    $realisasi = (float) ($belanja->realisasi ?? 0);
                } else {
                    $sum = (clone $query)
                        ->whereRaw('LENGTH(template_uuid) = 3')
                        ->where('template_uuid', 'like', '5.%')
                        ->selectRaw('COALESCE(SUM(anggaran), 0) as total_anggaran, COALESCE(SUM(realisasi), 0) as total_realisasi')
                        ->first();
                    $anggaran  = (float) ($sum->total_anggaran ?? 0);
                    $realisasi = (float) ($sum->total_realisasi ?? 0);
                }
            }

            if ($anggaran <= 0) {
                $sum = (clone $query)
                    ->selectRaw('COALESCE(SUM(anggaran), 0) as total_anggaran, COALESCE(SUM(realisasi), 0) as total_realisasi')
                    ->first();
                $anggaran  = (float) ($sum->total_anggaran ?? 0);
                $realisasi = (float) ($sum->total_realisasi ?? 0);
            }

            if ($this->hasColumn('keuangan', 'updated_at')) {
                $updateAt = (clone $query)->max('updated_at');
            }
        }

        $persen = $anggaran > 0 ? round(($realisasi / $anggaran) * 100, 1) : 0.0;
        $tglLabel = $updateAt ? Carbon::parse($updateAt)->format('d/m/Y') : '-';

        return [
            'label'      => 'Realisasi APBDes',
            'nilai'      => $persen,
            'tahun'      => $tahun,
            'anggaran'   => $anggaran,
            'realisasi'  => $realisasi,
            'persen'     => $persen,
            'satuan'     => '%',
            'update_at'  => $tglLabel,
            'keterangan' => 'Per ' . $tglLabel . ' · TA ' . $tahun,
            'arah'       => $persen >= 70 ? 'naik' : 'stabil',
        ];
    }

    private function hitungKpiPembangunan(int $tahunDefault): array
    {
        $tahun     = $tahunDefault;
        $kegiatan  = 0;
        $anggaran  = 0.0;
        $realisasi = 0.0;

        if ($this->hasTable('pembangunan')) {
            $query = $this->tableQuery('pembangunan');
            if ($this->hasColumn('pembangunan', 'tahun_anggaran')) {
                $tahunMax = (clone $query)->max('tahun_anggaran');
                if ($tahunMax) {
                    $tahun = (int) $tahunMax;
                }
                $query->where('tahun_anggaran', $tahun);
            }

            $kegiatan = (int) (clone $query)->count();
            if ($this->hasColumn('pembangunan', 'anggaran')) {
                $anggaran = (float) (clone $query)->sum('anggaran');
            }
            if ($this->hasColumn('pembangunan', 'realisasi_anggaran')) {
                $realisasi = (float) (clone $query)->sum('realisasi_anggaran');
            }
        }

        $persen = $anggaran > 0 ? round(($realisasi / $anggaran) * 100, 1) : 0.0;

        return [
            'label'      => 'Pembangunan',
            'nilai'      => $kegiatan,
            'tahun'      => $tahun,
            'anggaran'   => $anggaran,
            'realisasi'  => $realisasi,
            'persen'     => $persen,
            'satuan'     => 'Kegiatan',
            'keterangan' => 'TA ' . $tahun . ' · Realisasi ' . $this->formatDesimal($persen) . '%',
            'arah'       => 'stabil',
        ];
    }

    // -------------------------------------------------------------------------
    // Dataset Ruang Data
    // -------------------------------------------------------------------------

    private function datasetPendudukJenisKelamin(): array
    {
        $rows  = [];
        $data  = [];
        $total = 0;

        if ($this->hasTable('penduduk_hidup') && $this->hasColumn('penduduk_hidup', 'sex')) {
            $raw = $this->tableQuery('penduduk_hidup')
                ->selectRaw('sex, COUNT(*) as jumlah')
                ->groupBy('sex')
                ->pluck('jumlah', 'sex')
                ->all();

            $labels = [
                JenisKelaminEnum::LAKI_LAKI => 'Laki-laki',
                JenisKelaminEnum::PEREMPUAN => 'Perempuan',
            ];

            foreach ($labels as $kode => $label) {
                $jumlah = (int) ($raw[$kode] ?? 0);
                $total += $jumlah;
                $data[] = ['name' => $label, 'y' => $jumlah];
            }

            foreach ($data as $item) {
                $persen = $total > 0 ? round(($item['y'] / $total) * 100, 1) : 0.0;
                $rows[] = [$item['name'], $item['y'], $persen];
            }
        }

        return [
            'columns' => ['Jenis Kelamin', 'Jumlah (Jiwa)', 'Persentase (%)'],
            'rows'    => $rows,
            'chart'   => [
                'type'       => 'pie',
                'categories' => array_column($data, 'name'),
                'series'     => [['name' => 'Jumlah Penduduk', 'data' => $data]],
            ],
        ];
    }

    private function datasetPendudukKelompokUsia(): array
    {
        $kelompok = [
            'Balita (0-5)'       => 0,
            'Anak (6-17)'        => 0,
            'Dewasa (18-59)'     => 0,
            'Lansia (60+)'       => 0,
        ];

        if ($this->hasTable('penduduk_hidup') && $this->hasColumn('penduduk_hidup', 'tanggallahir')) {
            $now = Carbon::now();
            $dates = $this->tableQuery('penduduk_hidup')
                ->whereNotNull('tanggallahir')
                ->pluck('tanggallahir');

            foreach ($dates as $tgl) {
                try {
                    $umur = Carbon::parse($tgl)->diffInYears($now);
                    if ($umur <= 5) {
                        $kelompok['Balita (0-5)']++;
                    } elseif ($umur <= 17) {
                        $kelompok['Anak (6-17)']++;
                    } elseif ($umur <= 59) {
                        $kelompok['Dewasa (18-59)']++;
                    } else {
                        $kelompok['Lansia (60+)']++;
                    }
                } catch (Throwable) {
                    // Abaikan tanggal lahir tidak valid
                }
            }
        }

        $total = array_sum($kelompok);
        $rows  = [];
        foreach ($kelompok as $label => $jumlah) {
            $persen = $total > 0 ? round(($jumlah / $total) * 100, 1) : 0.0;
            $rows[] = [$label, $jumlah, $persen];
        }

        return [
            'columns' => ['Kelompok Usia', 'Jumlah (Jiwa)', 'Persentase (%)'],
            'rows'    => $rows,
            'chart'   => [
                'type'       => 'column',
                'categories' => array_keys($kelompok),
                'series'     => [['name' => 'Jumlah Penduduk', 'data' => array_values($kelompok)]],
            ],
        ];
    }

    private function datasetPendudukWilayah(): array
    {
        $rows       = [];
        $categories = [];
        $values     = [];

        if (
            $this->hasTable('penduduk_hidup')
            && $this->hasTable('tweb_wil_clusterdesa')
            && $this->hasColumn('penduduk_hidup', 'id_cluster')
        ) {
            $raw = $this->tableQuery('penduduk_hidup')
                ->join('tweb_wil_clusterdesa as w', 'w.id', '=', 'penduduk_hidup.id_cluster')
                ->selectRaw("COALESCE(NULLIF(TRIM(w.dusun), ''), 'Tanpa Dusun') as dusun, COUNT(*) as jumlah")
                ->groupBy('dusun')
                ->orderByDesc('jumlah')
                ->get();

            $total = (int) $raw->sum('jumlah');
            foreach ($raw as $item) {
                $jumlah       = (int) $item->jumlah;
                $persen       = $total > 0 ? round(($jumlah / $total) * 100, 1) : 0.0;
                $categories[] = $item->dusun;
                $values[]     = $jumlah;
                $rows[]       = [$item->dusun, $jumlah, $persen];
            }
        }

        return [
            'columns' => ['Dusun / Lingkungan', 'Jumlah (Jiwa)', 'Persentase (%)'],
            'rows'    => $rows,
            'chart'   => [
                'type'       => 'bar',
                'categories' => $categories,
                'series'     => [['name' => 'Penduduk', 'data' => $values]],
            ],
        ];
    }

    private function datasetMutasiBulanan(): array
    {
        $bulanList = $this->daftar6BulanTerakhir();
        $rows      = [];
        $masukData = [];
        $keluarData = [];

        $hasLog = $this->hasTable('log_penduduk')
            && $this->hasColumn('log_penduduk', 'kode_peristiwa')
            && $this->hasColumn('log_penduduk', 'tgl_peristiwa');

        foreach ($bulanList as $b) {
            $masuk  = 0;
            $keluar = 0;

            if ($hasLog) {
                $masuk = (int) $this->tableQuery('log_penduduk')
                    ->whereIn('kode_peristiwa', [
                        PeristiwaPendudukEnum::BARU_LAHIR->value,
                        PeristiwaPendudukEnum::BARU_PINDAH_MASUK->value,
                    ])
                    ->whereBetween('tgl_peristiwa', [$b['start'], $b['end']])
                    ->count();

                $keluar = (int) $this->tableQuery('log_penduduk')
                    ->whereIn('kode_peristiwa', [
                        PeristiwaPendudukEnum::MATI->value,
                        PeristiwaPendudukEnum::PINDAH_KELUAR->value,
                        PeristiwaPendudukEnum::HILANG->value,
                    ])
                    ->whereBetween('tgl_peristiwa', [$b['start'], $b['end']])
                    ->count();
            }

            $masukData[]  = $masuk;
            $keluarData[] = $keluar;
            $rows[]       = [$b['label'], $masuk, $keluar, $masuk - $keluar];
        }

        return [
            'columns' => ['Bulan', 'Lahir / Datang', 'Mati / Pindah', 'Selisih'],
            'rows'    => $rows,
            'chart'   => [
                'type'       => 'line',
                'categories' => array_column($bulanList, 'label'),
                'series'     => [
                    ['name' => 'Lahir / Datang', 'data' => $masukData],
                    ['name' => 'Mati / Pindah', 'data' => $keluarData],
                ],
            ],
        ];
    }

    private function datasetSuratBulanan(): array
    {
        $bulanList = $this->daftar6BulanTerakhir();
        $rows      = [];
        $values    = [];

        $hasSurat = $this->hasTable('log_surat') && $this->hasColumn('log_surat', 'tanggal');

        foreach ($bulanList as $b) {
            $jumlah = 0;
            if ($hasSurat) {
                $q = $this->tableQuery('log_surat')
                    ->whereBetween('tanggal', [$b['start'] . ' 00:00:00', $b['end'] . ' 23:59:59']);
                if ($this->hasColumn('log_surat', 'deleted_at')) {
                    $q->whereNull('deleted_at');
                }
                if ($this->hasColumn('log_surat', 'status')) {
                    $q->where('status', 1);
                }
                $jumlah = (int) $q->count();
            }

            $values[] = $jumlah;
            $rows[]   = [$b['label'], $jumlah];
        }

        return [
            'columns' => ['Bulan', 'Jumlah Surat Selesai'],
            'rows'    => $rows,
            'chart'   => [
                'type'       => 'column',
                'categories' => array_column($bulanList, 'label'),
                'series'     => [['name' => 'Surat Selesai', 'data' => $values]],
            ],
        ];
    }

    private function datasetSuratTerbanyak(): array
    {
        $rows       = [];
        $categories = [];
        $values     = [];

        if (
            $this->hasTable('log_surat')
            && $this->hasTable('tweb_surat_format')
            && $this->hasColumn('log_surat', 'id_format_surat')
        ) {
            $q = $this->tableQuery('log_surat')
                ->join('tweb_surat_format as f', 'f.id', '=', 'log_surat.id_format_surat')
                ->selectRaw('f.nama, COUNT(*) as jumlah')
                ->whereYear('log_surat.tanggal', Carbon::now()->year)
                ->groupBy('f.nama')
                ->orderByDesc('jumlah')
                ->limit(10);

            if ($this->hasColumn('log_surat', 'deleted_at')) {
                $q->whereNull('log_surat.deleted_at');
            }
            if ($this->hasColumn('log_surat', 'status')) {
                $q->where('log_surat.status', 1);
            }

            foreach ($q->get() as $item) {
                $jumlah       = (int) $item->jumlah;
                $categories[] = $item->nama;
                $values[]     = $jumlah;
                $rows[]       = [$item->nama, $jumlah];
            }
        }

        return [
            'columns' => ['Jenis Surat', 'Jumlah Diterbitkan'],
            'rows'    => $rows,
            'chart'   => [
                'type'       => 'bar',
                'categories' => $categories,
                'series'     => [['name' => 'Jumlah Surat', 'data' => $values]],
            ],
        ];
    }

    private function datasetPengaduanStatus(): array
    {
        $rows = [];
        $data = [];

        if ($this->hasTable('pengaduan') && $this->hasColumn('pengaduan', 'status')) {
            $q = $this->tableQuery('pengaduan')
                ->selectRaw('status, COUNT(*) as jumlah')
                ->groupBy('status');

            if ($this->hasColumn('pengaduan', 'id_pengaduan')) {
                $q->whereNull('id_pengaduan');
            }

            $raw   = $q->pluck('jumlah', 'status')->all();
            $total = 0;

            foreach (StatusPengaduanEnum::all() as $kode => $label) {
                $jumlah = (int) ($raw[$kode] ?? 0);
                $total += $jumlah;
                $data[] = ['name' => $label, 'y' => $jumlah];
            }

            foreach ($data as $item) {
                $persen = $total > 0 ? round(($item['y'] / $total) * 100, 1) : 0.0;
                $rows[] = [$item['name'], $item['y'], $persen];
            }
        }

        return [
            'columns' => ['Status Pengaduan', 'Jumlah Laporan', 'Persentase (%)'],
            'rows'    => $rows,
            'chart'   => [
                'type'       => 'pie',
                'categories' => array_column($data, 'name'),
                'series'     => [['name' => 'Pengaduan', 'data' => $data]],
            ],
        ];
    }

    private function datasetKeuanganApbdes(): array
    {
        $rows          = [];
        $categories    = [];
        $anggaranData  = [];
        $realisasiData = [];

        if (
            $this->hasTable('keuangan')
            && $this->hasTable('keuangan_template')
            && $this->hasColumn('keuangan', 'template_uuid')
        ) {
            $tahun = $this->tableQuery('keuangan')->max('tahun') ?: Carbon::now()->year;
            $items = $this->tableQuery('keuangan')
                ->join('keuangan_template as t', 't.uuid', '=', 'keuangan.template_uuid')
                ->where('keuangan.tahun', $tahun)
                ->whereRaw('LENGTH(keuangan.template_uuid) = 3')
                ->selectRaw('keuangan.template_uuid, t.uraian, COALESCE(keuangan.anggaran, 0) as anggaran, COALESCE(keuangan.realisasi, 0) as realisasi')
                ->orderBy('keuangan.template_uuid')
                ->get();

            foreach ($items as $item) {
                $ang    = (float) $item->anggaran;
                $rel    = (float) $item->realisasi;
                $persen = $ang > 0 ? round(($rel / $ang) * 100, 1) : 0.0;

                $categories[]    = $item->uraian;
                $anggaranData[]  = $ang;
                $realisasiData[] = $rel;
                $rows[]          = [$item->template_uuid . ' ' . $item->uraian, $ang, $rel, $persen];
            }
        }

        return [
            'columns' => ['Akun APBDes', 'Anggaran (Rp)', 'Realisasi (Rp)', 'Capaian (%)'],
            'rows'    => $rows,
            'chart'   => [
                'type'       => 'column',
                'categories' => $categories,
                'series'     => [
                    ['name' => 'Anggaran', 'data' => $anggaranData],
                    ['name' => 'Realisasi', 'data' => $realisasiData],
                ],
            ],
        ];
    }

    private function datasetPembangunanTahun(): array
    {
        $rows          = [];
        $categories    = [];
        $anggaranData  = [];
        $realisasiData = [];

        if ($this->hasTable('pembangunan') && $this->hasColumn('pembangunan', 'tahun_anggaran')) {
            $hasRealisasi = $this->hasColumn('pembangunan', 'realisasi_anggaran');
            $selectReal   = $hasRealisasi ? 'COALESCE(SUM(realisasi_anggaran), 0)' : '0';

            $items = $this->tableQuery('pembangunan')
                ->selectRaw("tahun_anggaran, COUNT(*) as jumlah, COALESCE(SUM(anggaran), 0) as anggaran, {$selectReal} as realisasi")
                ->groupBy('tahun_anggaran')
                ->orderBy('tahun_anggaran')
                ->get();

            foreach ($items as $item) {
                $ang    = (float) $item->anggaran;
                $rel    = (float) $item->realisasi;
                $persen = $ang > 0 ? round(($rel / $ang) * 100, 1) : 0.0;

                $categories[]    = (string) $item->tahun_anggaran;
                $anggaranData[]  = $ang;
                $realisasiData[] = $rel;
                $rows[]          = [(string) $item->tahun_anggaran, (int) $item->jumlah, $ang, $rel, $persen];
            }
        }

        return [
            'columns' => ['Tahun Anggaran', 'Jumlah Kegiatan', 'Anggaran (Rp)', 'Realisasi (Rp)', 'Capaian (%)'],
            'rows'    => $rows,
            'chart'   => [
                'type'       => 'column',
                'categories' => $categories,
                'series'     => [
                    ['name' => 'Anggaran', 'data' => $anggaranData],
                    ['name' => 'Realisasi', 'data' => $realisasiData],
                ],
            ],
        ];
    }

    private function datasetBantuanProgram(): array
    {
        $rows       = [];
        $categories = [];
        $values     = [];

        if ($this->hasTable('program') && $this->hasTable('program_peserta')) {
            $q = DB::table('program as p')
                ->leftJoin('program_peserta as pp', 'pp.program_id', '=', 'p.id')
                ->selectRaw('p.nama, COUNT(pp.id) as jumlah')
                ->groupBy('p.id', 'p.nama')
                ->orderByDesc('jumlah');

            $configId = $this->configId();
            if ($configId !== null && $this->hasColumn('program', 'config_id')) {
                $q->where(static function ($sub) use ($configId): void {
                    $sub->where('p.config_id', $configId)->orWhereNull('p.config_id');
                });
            }
            if ($this->hasColumn('program', 'status')) {
                $q->where('p.status', StatusEnum::YA);
            }

            foreach ($q->get() as $item) {
                $jumlah       = (int) $item->jumlah;
                $categories[] = $item->nama;
                $values[]     = $jumlah;
                $rows[]       = [$item->nama, $jumlah];
            }
        }

        return [
            'columns' => ['Nama Program Bantuan', 'Jumlah Penerima'],
            'rows'    => $rows,
            'chart'   => [
                'type'       => 'bar',
                'categories' => $categories,
                'series'     => [['name' => 'Penerima', 'data' => $values]],
            ],
        ];
    }

    // -------------------------------------------------------------------------
    // Helper internal
    // -------------------------------------------------------------------------

    private function cariMetaDataset(string $slug): ?array
    {
        foreach ($this->katalogDataset() as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }

        return null;
    }

    private function daftar6BulanTerakhir(): array
    {
        $namaBulan = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];

        $list = [];
        for ($i = 5; $i >= 0; $i--) {
            $dt = Carbon::now()->subMonthsNoOverflow($i);
            $list[] = [
                'label' => $namaBulan[$dt->month] . ' ' . $dt->year,
                'start' => $dt->copy()->startOfMonth()->toDateString(),
                'end'   => $dt->copy()->endOfMonth()->toDateString(),
            ];
        }

        return $list;
    }

    private function tableQuery(string $table): Builder
    {
        $query    = DB::table($table);
        $configId = $this->configId();

        if ($configId !== null && $this->hasColumn($table, 'config_id')) {
            $query->where($table . '.config_id', $configId);
        }

        return $query;
    }

    private array $tableExistsCache = [];

    private array $columnExistsCache = [];

    private function hasTable(string $table): bool
    {
        if (array_key_exists($table, $this->tableExistsCache)) {
            return $this->tableExistsCache[$table];
        }

        try {
            if (Schema::hasTable($table)) {
                return $this->tableExistsCache[$table] = true;
            }

            // Fallback untuk SQL VIEW (mis. penduduk_hidup, keluarga_aktif) di Laravel 10
            $dbName = DB::connection()->getDatabaseName();
            if ($dbName) {
                $exists = DB::table('information_schema.TABLES')
                    ->where('TABLE_SCHEMA', $dbName)
                    ->where('TABLE_NAME', $table)
                    ->whereIn('TABLE_TYPE', ['BASE TABLE', 'VIEW'])
                    ->exists();

                return $this->tableExistsCache[$table] = $exists;
            }
        } catch (Throwable) {
            return $this->tableExistsCache[$table] = false;
        }

        return $this->tableExistsCache[$table] = false;
    }

    private function hasColumn(string $table, string $column): bool
    {
        $cacheKey = $table . '.' . $column;
        if (array_key_exists($cacheKey, $this->columnExistsCache)) {
            return $this->columnExistsCache[$cacheKey];
        }

        try {
            if (Schema::hasColumn($table, $column)) {
                return $this->columnExistsCache[$cacheKey] = true;
            }

            $dbName = DB::connection()->getDatabaseName();
            if ($dbName) {
                $exists = DB::table('information_schema.COLUMNS')
                    ->where('TABLE_SCHEMA', $dbName)
                    ->where('TABLE_NAME', $table)
                    ->where('COLUMN_NAME', $column)
                    ->exists();

                return $this->columnExistsCache[$cacheKey] = $exists;
            }
        } catch (Throwable) {
            return $this->columnExistsCache[$cacheKey] = false;
        }

        return $this->columnExistsCache[$cacheKey] = false;
    }

    private function configId(): mixed
    {
        if (function_exists('identitas')) {
            try {
                return identitas('id');
            } catch (Throwable) {
                return null;
            }
        }

        return null;
    }

    private function namaDesa(): string
    {
        if (function_exists('identitas')) {
            try {
                $nama = identitas('nama_desa');
                if ($nama) {
                    $sebutan = function_exists('setting') ? (setting('sebutan_desa') ?: 'Desa') : 'Desa';

                    return trim($sebutan . ' ' . $nama);
                }
            } catch (Throwable) {
                // fallback
            }
        }

        return 'Desa';
    }

    private function bacaSetting(string $key, mixed $default = null): mixed
    {
        if (function_exists('setting')) {
            try {
                $val = setting($key);

                return $val !== null ? $val : $default;
            } catch (Throwable) {
                return $default;
            }
        }

        return $default;
    }

    private function decodeListSetting(mixed $raw, array $default): array
    {
        if (is_array($raw)) {
            return array_values(array_map('strval', $raw));
        }

        if (is_string($raw) && trim($raw) !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                return array_values(array_map('strval', $decoded));
            }

            return array_values(array_filter(array_map('trim', explode(',', $raw))));
        }

        return $default;
    }

    private function cacheKey(string $suffix): string
    {
        return self::CACHE_KEY_PREFIX . ($this->configId() ?? 'default') . '_' . $suffix;
    }

    private function ingatCache(string $key, callable $callback): mixed
    {
        if (function_exists('cache')) {
            try {
                return cache()->remember($key, self::CACHE_TTL_SECOND, $callback);
            } catch (Throwable) {
                return $callback();
            }
        }

        return $callback();
    }

    private function hapusCache(string $key): void
    {
        if (function_exists('cache')) {
            try {
                cache()->forget($key);
            } catch (Throwable) {
                // abaikan
            }
        }
    }

    private function formatAngka(int $nilai): string
    {
        return number_format($nilai, 0, ',', '.');
    }

    private function formatDesimal(float $nilai): string
    {
        return number_format($nilai, 1, ',', '.');
    }

    private function amanCsv(mixed $value): string
    {
        if (is_bool($value)) {
            return $value ? '1' : '0';
        }

        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        $text = (string) $value;
        if ($text !== '' && in_array($text[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $text;
        }

        return $text;
    }
}
