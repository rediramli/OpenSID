<?php

/*
 * File ini bagian dari OpenSID — modul Sinkronisasi PRODESKEL.
 * Lisensi GPL V3. https://github.com/OpenSID/OpenSID
 */

namespace App\Models;

use Throwable;

defined('BASEPATH') || exit('No direct script access allowed');

/**
 * Setelan koneksi PRODESKEL per desa (config_id).
 *
 * Kata sandi disimpan terenkripsi bila enkripsi Laravel tersedia; bila tidak
 * (lingkungan pilot), disimpan apa adanya. TODO: wajibkan enkripsi untuk produksi.
 */
class ProdeskelSetting extends BaseModel
{
    protected $table = 'prodeskel_setting';

    protected $guarded = ['id'];

    protected $casts = [
        'aktif'        => 'boolean',
        'last_pull_at' => 'datetime',
        'last_push_at' => 'datetime',
    ];

    public function setPasswordAttribute($value): void
    {
        $this->attributes['password'] = self::tryEncrypt((string) $value);
    }

    public function getPasswordAttribute($value): string
    {
        return self::tryDecrypt((string) $value);
    }

    private static function crypt()
    {
        $cls = 'Illuminate\Support\Facades\Crypt';

        return class_exists($cls) ? $cls : null;
    }

    private static function tryEncrypt(string $plain): string
    {
        if ($plain === '') {
            return '';
        }

        try {
            if ($c = self::crypt()) {
                return 'enc:' . $c::encryptString($plain);
            }
        } catch (Throwable $e) {
            // jatuh ke plaintext
        }

        return $plain;
    }

    private static function tryDecrypt(string $stored): string
    {
        if ($stored === '' || strncmp($stored, 'enc:', 4) !== 0) {
            return $stored;
        }

        try {
            if ($c = self::crypt()) {
                return $c::decryptString(substr($stored, 4));
            }
        } catch (Throwable $e) {
            // kembalikan apa adanya
        }

        return $stored;
    }
}
