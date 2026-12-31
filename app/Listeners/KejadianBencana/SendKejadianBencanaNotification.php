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

namespace App\Listeners\KejadianBencana;

use App\Events\KejadianBencana\KejadianBencanaSubmitted;
use App\Models\User;
use App\Notifications\KejadianBencana\KejadianBencanaBaru;
use Exception;
use GuzzleHttp\Client;
use Modules\KejadianBencana\Enums\JenisBencanaEnum;
use NotificationChannels\Telegram\Telegram;

/**
 * Kirim pemberitahuan kejadian bencana berstatus berlangsung (issue #12436):
 * - notifikasi database ke pengguna desa yang berhak atas modul,
 * - Telegram bila diaktifkan desa,
 * - webhook POST ke OpenKab/OpenDK bila URL webhook diisi di pengaturan.
 */
class SendKejadianBencanaNotification
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
    }

    /**
     * Handle the event.
     */
    public function handle(KejadianBencanaSubmitted $event): void
    {
        User::status()->get()->filter(static fn (User $user) => can(akses: 'b', slugModul: 'data-kejadian-bencana', user: $user))
            ->each(static function (User $user) use ($event) {
                $user->notify(new KejadianBencanaBaru(kejadian: $event->kejadian));
            });

        if (setting('telegram_notifikasi') && cek_koneksi_internet()) {
            $this->sendTelegramNotification($event);
        }

        $this->sendWebhook($event);
    }

    private function sendTelegramNotification(KejadianBencanaSubmitted $event): void
    {
        try {
            $kejadian = $event->kejadian;
            $jenis = JenisBencanaEnum::valueOf($kejadian->jenis_bencana) ?? $kejadian->jenis_bencana;

            $pesan = '<b>Kejadian Bencana Baru</b>' . "\n\n"
                . '<b>Judul:</b> ' . $kejadian->judul . "\n"
                . '<b>Jenis:</b> ' . $jenis . "\n"
                . '<b>Waktu:</b> ' . $kejadian->waktu_kejadian . "\n"
                . '<b>Lokasi:</b> ' . trim(($kejadian->dusun ? $kejadian->dusun . ' ' : '') . ($kejadian->rw ? 'RW ' . $kejadian->rw . ' ' : '') . ($kejadian->rt ? 'RT ' . $kejadian->rt : '')) . "\n"
                . '<b>Terdampak:</b> ' . ($kejadian->jumlah_terdampak ?? 0) . ' jiwa';

            $telegram = new Telegram(setting('telegram_token'));
            $telegram->sendMessage([
                'text'       => $pesan,
                'parse_mode' => 'HTML',
                'chat_id'    => setting('telegram_user_id'),
            ]);
        } catch (Exception $e) {
            log_message('error', $e->getMessage());
        }
    }

    /**
     * Beritahu OpenKab/OpenDK melalui webhook. Kegagalan hanya dicatat,
     * tidak menggagalkan pencatatan kejadian di desa.
     */
    private function sendWebhook(KejadianBencanaSubmitted $event): void
    {
        $url = setting('bencana_webhook_url');

        if (! $url) {
            return;
        }

        try {
            $kejadian = $event->kejadian;
            $headers = ['Content-Type' => 'application/json'];

            if ($token = setting('bencana_api_token')) {
                $headers['X-Api-Key'] = $token;
            }

            (new Client(['timeout' => 5]))->post($url, [
                'headers' => $headers,
                'json'    => [
                    'event'  => 'kejadian_bencana.berlangsung',
                    'desa'   => [
                        'kode_desa' => identitas('kode_desa'),
                        'nama_desa' => identitas('nama_desa'),
                    ],
                    'data'   => [
                        'id'               => $kejadian->id,
                        'judul'            => $kejadian->judul,
                        'jenis_bencana'    => $kejadian->jenis_bencana,
                        'waktu_kejadian'   => $kejadian->waktu_kejadian?->toIso8601String(),
                        'status'           => $kejadian->status,
                        'jumlah_terdampak' => $kejadian->jumlah_terdampak,
                        'updated_at'       => $kejadian->updated_at?->toIso8601String(),
                    ],
                ],
            ]);
        } catch (Exception $e) {
            log_message('error', 'Gagal mengirim webhook kejadian bencana: ' . $e->getMessage());
        }
    }
}
