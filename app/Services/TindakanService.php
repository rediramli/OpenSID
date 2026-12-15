<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Agenda;
use App\Models\Dtks;
use App\Models\PermohonanSurat;
use App\Models\Tindakan;
use App\Models\User;
use App\Models\UserGrup;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Modules\BukuTamu\Models\TamuModel;

/**
 * Mesin aturan Tindakan Hari Ini (OpenSID): menghasilkan alert dari
 * kondisi modul sumber yang sudah ada, tanpa AI.
 *
 * Aturan sumber:
 * - surat_menunggu: permohonan surat berstatus belum lengkap/diperiksa/
 *   menunggu tanda tangan (belum siap diambil/selesai/dibatalkan).
 * - dtks_draft_macet: pendataan DTKS masih draft dan tidak berubah 7 hari.
 * - agenda_hari_ini: agenda terjadwal hari ini.
 * - tamu_baru: tamu buku tamu hari ini yang belum ditindaklanjuti.
 *
 * Selesai hanya bila kondisi sumbernya sudah tidak ada (cek ulang
 * pada kondisiMasihAda) — bukan sekadar klik selesai.
 */
class TindakanService
{
    /**
     * Grup bawaan per jenis tindakan (PIC awal bila belum ditetapkan).
     */
    private const GRUP_PIC = [
        Tindakan::JENIS_SURAT => 'kasi-pelayanan',
        Tindakan::JENIS_DTKS => 'kasi-pemerintahan',
        Tindakan::JENIS_AGENDA => 'sekretaris-desa',
        Tindakan::JENIS_TAMU => 'kaur-umum-dan-perencanaan',
    ];

    /**
     * Bangun/memutakhirkan baris tindakan dari kondisi sumber saat ini.
     * Idempoten per (config_id, jenis, referensi_id).
     */
    public function generasikan(): void
    {
        $this->generasikanSurat();
        $this->generasikanDtks();
        $this->generasikanAgenda();
        $this->generasikanTamu();
        $this->bersihkanSelesai();
    }

    /**
     * Prioritas dari umur kondisi (hari). Pure agar mudah dites.
     * ≥7 hari: tinggi, ≥2 hari: sedang, selain itu rendah.
     */
    public static function prioritasDariUmurHari(int $umurHari): string
    {
        return match (true) {
            $umurHari >= 7 => Tindakan::PRIORITAS_TINGGI,
            $umurHari >= 2 => Tindakan::PRIORITAS_SEDANG,
            default => Tindakan::PRIORITAS_RENDAH,
        };
    }

    /**
     * Apakah kondisi sumber masih ada? Bila false, tindakan boleh/telah
     * selesai secara nyata (bukan sekadar ditandai).
     */
    public function kondisiMasihAda(Tindakan $tindakan): bool
    {
        return match ($tindakan->jenis) {
            Tindakan::JENIS_SURAT => PermohonanSurat::where('id', $tindakan->referensi_id)
                ->whereIn('status', [
                    PermohonanSurat::BELUM_LENGKAP,
                    PermohonanSurat::SEDANG_DIPERIKSA,
                    PermohonanSurat::MENUNGGU_TANDA_TANGAN,
                ])->exists(),
            Tindakan::JENIS_DTKS => Dtks::where('id', $tindakan->referensi_id)
                ->where('is_draft', 1)->exists(),
            Tindakan::JENIS_AGENDA => Agenda::where('id', $tindakan->referensi_id)
                ->where('tgl_agenda', '>=', Carbon::now()->startOfDay())->exists(),
            Tindakan::JENIS_TAMU => TamuModel::where('id', $tindakan->referensi_id)
                ->where('status', TamuModel::BARU)->exists(),
            default => false,
        };
    }

    /**
     * Tutup otomatis tindakan yang kondisi sumbernya sudah beres.
     */
    public function bersihkanSelesai(): void
    {
        Tindakan::whereIn('status', [Tindakan::STATUS_BARU, Tindakan::STATUS_DIKERJAKAN, Tindakan::STATUS_DITUNDA])
            ->get()
            ->each(function (Tindakan $tindakan): void {
                if (! $this->kondisiMasihAda($tindakan)) {
                    $tindakan->update([
                        'status' => Tindakan::STATUS_SELESAI,
                        'tgl_selesai' => Carbon::now(),
                        'deskripsi' => trim(($tindakan->deskripsi ?? '') . ' [Selesai otomatis: kondisi sumber sudah tidak ada.]'),
                    ]);
                }
            });
    }

    private function generasikanSurat(): void
    {
        PermohonanSurat::whereIn('status', [
            PermohonanSurat::BELUM_LENGKAP,
            PermohonanSurat::SEDANG_DIPERIKSA,
            PermohonanSurat::MENUNGGU_TANDA_TANGAN,
        ])->get()->each(function (PermohonanSurat $item): void {
            $umur = Carbon::parse($item->created_at)->diffInDays(Carbon::now());
            $labelStatus = PermohonanSurat::STATUS_PERMOHONAN[$item->status] ?? $item->status;

            $this->upsert(Tindakan::JENIS_SURAT, $item->id,
                'Permohonan surat menunggu: ' . ($item->surat->nama ?? 'Surat #' . $item->id),
                $labelStatus . ' sejak ' . Carbon::parse($item->created_at)->format('d-m-Y'),
                self::prioritasDariUmurHari((int) $umur),
                'permohonan_surat_admin/periksa/' . $item->id);
        });
    }

    private function generasikanDtks(): void
    {
        Dtks::where('is_draft', 1)
            ->where('updated_at', '<', Carbon::now()->subDays(7))
            ->get()
            ->each(function (Dtks $item): void {
                $nama = $item->keluarga?->kepalaKeluarga?->nama ?? ('DTKS #' . $item->id);
                $this->upsert(Tindakan::JENIS_DTKS, $item->id,
                    'Pendataan DTKS macet: ' . $nama,
                    'Masih draf sejak ' . Carbon::parse($item->updated_at)->format('d-m-Y'),
                    Tindakan::PRIORITAS_TINGGI,
                    'dtks/form/' . $item->id);
            });
    }

    private function generasikanAgenda(): void
    {
        Agenda::whereBetween('tgl_agenda', [Carbon::now()->startOfDay(), Carbon::now()->endOfDay()])
            ->get()
            ->each(function (Agenda $item): void {
                $judul = method_exists($item, 'artikel') ? ($item->artikel?->judul ?? ('Agenda #' . $item->id)) : ('Agenda #' . $item->id);
                $this->upsert(Tindakan::JENIS_AGENDA, $item->id,
                    'Agenda hari ini: ' . $judul,
                    trim(($item->lokasi_kegiatan ?? '') . ' — Koordinator: ' . ($item->koordinator_kegiatan ?? '-')),
                    Tindakan::PRIORITAS_SEDANG,
                    'web/form/agenda/' . $item->id_artikel);
            });
    }

    private function generasikanTamu(): void
    {
        TamuModel::where('status', TamuModel::BARU)
            ->whereDate('created_at', Carbon::now())
            ->get()
            ->each(function (TamuModel $item): void {
                $this->upsert(Tindakan::JENIS_TAMU, $item->id,
                    'Tamu baru hari ini: ' . ($item->nama ?? 'Tamu #' . $item->id),
                    trim(($item->instansi ?? '') . ' — Keperluan: ' . ($item->keperluan ?? '-')),
                    Tindakan::PRIORITAS_RENDAH,
                    'buku_tamu');
            });
    }

    private function upsert(string $jenis, int $referensiId, string $judul, ?string $deskripsi, string $prioritas, ?string $url): void
    {
        $tindakan = Tindakan::firstOrNew([
            'jenis' => $jenis,
            'referensi_id' => $referensiId,
        ]);

        if (! $tindakan->exists) {
            $tindakan->pic_user_id = $this->picDefault($jenis);
            $tindakan->status = Tindakan::STATUS_BARU;
        }

        $tindakan->fill([
            'judul' => $judul,
            'deskripsi' => $deskripsi ?: null,
            'prioritas' => $prioritas,
            'url' => $url,
        ]);
        $tindakan->save();
    }

    private function picDefault(string $jenis): ?int
    {
        $slugGrup = self::GRUP_PIC[$jenis] ?? null;

        if (! $slugGrup) {
            return null;
        }

        $grupId = UserGrup::where('slug', $slugGrup)->value('id');

        return $grupId ? User::where('id_grup', $grupId)->value('id') : null;
    }
}
