<?php

/*
 * File ini bagian dari OpenSID — modul Sinkronisasi PRODESKEL.
 * Lisensi GPL V3. https://github.com/OpenSID/OpenSID
 */

namespace App\Libraries\Prodeskel;

defined('BASEPATH') || exit('No direct script access allowed');

/**
 * HTTP client PRODESKEL (ScriptCase) server-to-server.
 * Menangani: login (scrape token script_case_session + POST kredensial), mengikuti
 * form bootstrap "fmenu" untuk membuka grid/form (openApp), mengambil HTML grid,
 * dan submit form (incluir/alterar) untuk PUSH. Pola ini sudah diverifikasi lewat POC
 * (prodeskel-sync/login_test.php): login server-side & buka grid BERHASIL.
 *
 * Catatan keamanan: kredensial tak pernah di-log. Cookie jar disimpan di file temp
 * per-instance dan dihapus saat close().
 */
class Client
{
    private string $base;
    private string $cookieFile;
    private string $ua = 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120 Safari/537.36';
    private bool $loggedIn = false;
    private string $lastError = '';
    private int $timeout;

    public function __construct(string $base = 'https://prodeskel.binapemdes.kemendagri.go.id', int $timeout = 60)
    {
        $this->base       = rtrim($base, '/');
        $this->timeout    = $timeout;
        $this->cookieFile = tempnam(sys_get_temp_dir(), 'prodeskel_cj_');
    }

    public function __destruct()
    {
        $this->close();
    }

    public function close(): void
    {
        if ($this->cookieFile !== '' && is_file($this->cookieFile)) {
            @unlink($this->cookieFile);
        }
    }

    public function isLoggedIn(): bool
    {
        return $this->loggedIn;
    }

    public function lastError(): string
    {
        return $this->lastError;
    }

    /**
     * Request HTTP. $post=null => GET; array => POST (urlencoded).
     *
     * @return array{0:string,1:array,2:string} [body, curlInfo, error]
     */
    private function req(string $url, ?array $post = null, ?string $referer = null): array
    {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_COOKIEJAR      => $this->cookieFile,
            CURLOPT_COOKIEFILE     => $this->cookieFile,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS      => 5,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_USERAGENT      => $this->ua,
            CURLOPT_TIMEOUT        => $this->timeout,
            CURLOPT_CONNECTTIMEOUT => 20,
            CURLOPT_HTTPHEADER     => ['Accept: text/html,application/xhtml+xml'],
        ]);
        if ($referer !== null) {
            curl_setopt($ch, CURLOPT_REFERER, $referer);
        }
        if ($post !== null) {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post));
        }
        $body = curl_exec($ch);
        $info = curl_getinfo($ch);
        $err  = curl_error($ch);
        curl_close($ch);

        return [is_string($body) ? $body : '', $info, $err];
    }

    private function loginPageUrl(): string
    {
        return $this->base . '/mpublik/mpublik_form_php.php?sc_item_menu=item_3&sc_apl_menu=app_Login&sc_apl_link=%2F&sc_usa_grupo=';
    }

    /**
     * Login ke PRODESKEL. Mengembalikan true bila berhasil masuk area desa.
     */
    public function login(string $kodeRegistrasi, string $password): bool
    {
        $this->loggedIn = false;

        // 1) GET halaman login -> cookie + token script_case_session
        [$body, $info, $err] = $this->req($this->loginPageUrl());
        if ($err !== '') {
            $this->lastError = "GET login gagal: {$err}";

            return false;
        }
        $scs = $this->scrapeSession($body);
        if ($scs === '') {
            $this->lastError = 'Token script_case_session tak ditemukan di halaman login.';

            return false;
        }

        // 2) POST kredensial
        $fields = [
            'nm_form_submit'      => '1',
            'bok'                 => 'OK',
            'nmgp_opcao'          => '',
            'nmgp_url_saida'      => '',
            'nmgp_ancora'         => '',
            'nmgp_num_form'       => '',
            'nmgp_parms'          => '',
            'nmgp_idioma_novo'    => '',
            'nmgp_schema_f'       => '',
            'links'               => '',
            'script_case_init'    => '1',
            'script_case_session' => $scs,
            'login'               => $kodeRegistrasi,
            'pswd'                => $password,
        ];
        [, $info, $err] = $this->req($this->base . '/app_Login/', $fields, $this->loginPageUrl());
        if ($err !== '') {
            $this->lastError = "POST login gagal: {$err}";

            return false;
        }

        // 3) Verifikasi: GET /mdesa/
        [$body, $info, $err] = $this->req($this->base . '/mdesa/', null, $this->base . '/app_Login/');
        if ($err !== '') {
            $this->lastError = "GET /mdesa/ gagal: {$err}";

            return false;
        }
        if (stripos($body, 'Keluar aplikasi') === false && stripos($body, 'Data Dasar Keluarga') === false) {
            $this->lastError = 'Login ditolak: kredensial salah atau alur login berbeda.';

            return false;
        }

        $this->loggedIn  = true;
        $this->lastError = '';

        return true;
    }

    private function scrapeSession(string $html): string
    {
        if (preg_match('/name=["\']script_case_session["\']\s+value=["\']([A-Za-z0-9]+)["\']/i', $html, $m)) {
            return $m[1];
        }
        if (preg_match('/script_case_session["\']?\s*[:=]\s*["\']([A-Za-z0-9]+)["\']/i', $html, $m)) {
            return $m[1];
        }

        return '';
    }

    /**
     * Buka aplikasi ScriptCase lewat URL menu: GET menu -> ikuti form bootstrap
     * "fmenu" (POST ke URL aplikasi) -> kembalikan HTML aplikasi ter-render.
     */
    public function openApp(string $menuUrl): string
    {
        [$body, , $err] = $this->req($menuUrl, null, $this->base . '/mdesa/');
        if ($err !== '') {
            $this->lastError = "GET menu gagal: {$err}";

            return '';
        }
        if (! preg_match('/<form[^>]*name=["\']fmenu["\'][^>]*action=["\']([^"\']+)["\']/i', $body, $ma)) {
            return $body; // sudah halaman aplikasi
        }
        $action = $ma[1];
        $fields = [];
        if (preg_match_all('/<input[^>]*name=["\']([^"\']+)["\'][^>]*value=["\']([^"\']*)["\']/i', $body, $mm, PREG_SET_ORDER)) {
            foreach ($mm as $x) {
                $fields[$x[1]] = html_entity_decode($x[2], ENT_QUOTES);
            }
        }
        $url = (strpos($action, 'http') === 0) ? $action : ($this->base . $action);
        [$body2, , $err2] = $this->req($url, $fields, $menuUrl);
        if ($err2 !== '') {
            $this->lastError = "POST app gagal: {$err2}";

            return '';
        }

        return $body2;
    }

    /** URL menu /mdesa/ untuk sebuah aplikasi ScriptCase (grid/form). */
    public function menuUrl(string $scAplMenu, string $itemMenu = 'btn_10'): string
    {
        return $this->base . '/mdesa/mdesa_form_php.php?sc_item_menu=' . rawurlencode($itemMenu)
            . '&sc_apl_menu=' . rawurlencode($scAplMenu) . '&sc_apl_link=%2F&sc_usa_grupo=';
    }

    /** Ambil HTML grid (mis. grid_agtkeluarga, grid_ddk01, grid_ddk02). */
    public function getGrid(string $scAplMenu, string $itemMenu = 'btn_10'): string
    {
        return $this->openApp($this->menuUrl($scAplMenu, $itemMenu));
    }

    /**
     * Submit form aplikasi (untuk PUSH). $appPath mis. '/form_ddk02/'.
     * $fields harus sudah termasuk script_case_session, nm_form_submit, dsb.
     *
     * @return array{0:string,1:array,2:string} [body, info, error]
     */
    public function submitForm(string $appPath, array $fields, ?string $referer = null): array
    {
        $url = $this->base . '/' . ltrim($appPath, '/');

        return $this->req($url, $fields, $referer ?? ($this->base . '/mdesa/'));
    }

    public function base(): string
    {
        return $this->base;
    }
}
