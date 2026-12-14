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
 * @package   OpenSID
 * @author    Tim Pengembang OpenDesa
 * @license   http://www.gnu.org/licenses/gpl.html GPL V3
 * @link      https://github.com/OpenSID/OpenSID
 *
 */

use App\Libraries\Prodeskel\Client;
use App\Models\ProdeskelSetting;
use App\Models\ProdeskelSyncLog;

defined('BASEPATH') || exit('No direct script access allowed');

class Prodeskel extends Admin_Controller
{
    public $modul_ini = 'sinkronisasi-prodeskel';

    public function __construct()
    {
        parent::__construct();
        isCan('b');
    }

    public function index()
    {
        $data['setting']  = ProdeskelSetting::first();
        $data['logs']     = ProdeskelSyncLog::orderBy('id', 'desc')->limit(20)->get();
        $data['subtitle'] = 'Sinkronisasi PRODESKEL';

        return view('admin.prodeskel.index', $data);
    }

    public function simpan_setting(): void
    {
        isCan('u');

        $setting = ProdeskelSetting::first() ?? new ProdeskelSetting();

        $setting->kode_registrasi = trim((string) $this->input->post('kode_registrasi'));

        // Kata sandi hanya diubah bila field diisi (agar tak terhapus saat edit setelan lain).
        $pwd = (string) $this->input->post('password');
        if ($pwd !== '') {
            $setting->password = $pwd;
        }

        $base             = trim((string) $this->input->post('base_url'));
        $setting->base_url = $base !== '' ? $base : 'https://prodeskel.binapemdes.kemendagri.go.id';
        $setting->aktif    = (bool) $this->input->post('aktif');

        if ($setting->save()) {
            redirect_with('success', 'Setelan PRODESKEL berhasil disimpan');
        }

        redirect_with('error', 'Gagal menyimpan setelan PRODESKEL');
    }

    /**
     * Uji koneksi/login ke PRODESKEL memakai kredensial tersimpan. Hanya membaca
     * (verifikasi login), tidak menulis apa pun.
     */
    public function tes_koneksi(): void
    {
        isCan('b');

        $setting = ProdeskelSetting::first();
        if (! $setting || ! $setting->kode_registrasi || ! $setting->password) {
            $this->jsonOut(0, 'Kode registrasi / kata sandi PRODESKEL belum diatur.');

            return;
        }

        $client = new Client($setting->base_url ?: 'https://prodeskel.binapemdes.kemendagri.go.id');
        $ok     = $client->login($setting->kode_registrasi, $setting->password);
        $this->jsonOut($ok ? 1 : 0, $ok ? 'Login PRODESKEL berhasil.' : ('Gagal login: ' . $client->lastError()));
    }

    /**
     * PULL: tarik data dari PRODESKEL ke OpenSID.
     * TODO: implementasi GridParser + PullService (perlu sampel HTML grid PRODESKEL).
     */
    public function tarik(): void
    {
        isCan('u');
        redirect_with('error', 'Tarik data (PULL) belum aktif: menunggu GridParser/PullService.');
    }

    /**
     * PUSH: kirim data OpenSID ke PRODESKEL.
     * TODO: pengikatan field form_ddk02 (perlu form live). Eksekusi tulis ke PRODESKEL
     * hanya dijalankan atas izin eksplisit pengguna, mulai dari 1 record uji.
     */
    public function kirim(): void
    {
        isCan('u');
        redirect_with('error', 'Kirim data (PUSH) belum aktif: menunggu pemetaan field form PRODESKEL live.');
    }

    private function jsonOut(int $status, string $pesan): void
    {
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => $status, 'pesan' => $pesan]));
    }
}
