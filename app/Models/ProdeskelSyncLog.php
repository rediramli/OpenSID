<?php

/*
 * File ini bagian dari OpenSID — modul Sinkronisasi PRODESKEL.
 * Lisensi GPL V3. https://github.com/OpenSID/OpenSID
 */

namespace App\Models;

defined('BASEPATH') || exit('No direct script access allowed');

/**
 * Riwayat/log proses sinkronisasi PRODESKEL (pull/push) per desa.
 */
class ProdeskelSyncLog extends BaseModel
{
    public const ARAH_PULL = 'pull';
    public const ARAH_PUSH = 'push';

    public const STATUS_PROSES  = 'proses';
    public const STATUS_SUKSES  = 'sukses';
    public const STATUS_SEBAGIAN = 'sebagian';
    public const STATUS_GAGAL   = 'gagal';

    protected $table = 'prodeskel_sync_log';

    protected $guarded = ['id'];

    protected $casts = [
        'total'        => 'integer',
        'berhasil'     => 'integer',
        'gagal'        => 'integer',
        'mulai_pada'   => 'datetime',
        'selesai_pada' => 'datetime',
    ];
}
