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
 * Hak Cipta 2016 - 2026 Perkumpulan Desa Digital Terbuka (https://opendesa.id)
 *
 * @package   OpenSID
 * @author    Tim Pengembang OpenDesa
 * @license   http://www.gnu.org/licenses/gpl.html GPL V3
 * @link      https://github.com/OpenSID/OpenSID
 *
 */

use App\Models\Modul;
use App\Traits\Migrator;

defined('BASEPATH') || exit('No direct script access allowed');

class Migrasi_2026121451
{
    use Migrator;

    public function up()
    {
        $this->buatTabelProdeskel();
        $this->tambahModulSinkronisasiProdeskel();
    }

    public function buatTabelProdeskel()
    {
        $this->runMigration('2026_12_14_000000_create_prodeskel_tables');
    }

    public function tambahModulSinkronisasiProdeskel()
    {
        $this->createModul([
            'modul'      => 'Sinkronisasi PRODESKEL',
            'slug'       => 'sinkronisasi-prodeskel',
            'url'        => 'prodeskel',
            'aktif'      => 1,
            'ikon'       => 'fa-exchange',
            'level'      => 2,
            'hidden'     => 0,
            'ikon_kecil' => 'fa-exchange',
            'parent'     => Modul::PARENT,
        ]);
    }
}
