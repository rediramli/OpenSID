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
 * @package   OpenSID
 * @author    Tim Pengembang OpenDesa
 * @copyright Hak Cipta 2009 - 2015 Combine Resource Institution (http://lumbungkomunitas.net/)
 * @copyright Hak Cipta 2016 - 2025 Perkumpulan Desa Digital Terbuka (https://opendesa.id)
 * @license   http://www.gnu.org/licenses/gpl.html GPL V3
 * @link      https://github.com/OpenSID/OpenSID
 *
 */

namespace Tests\Unit\Issue12175;

use App\Models\FormatSurat;
use PHPUnit\Framework\TestCase;

defined('BASEPATH') || define('BASEPATH', __DIR__);

/**
 * Issue: #12175 — flag/label TTE pada template surat.
 */
class TteFlagTest extends TestCase
{
    public function test_kolom_tte_masuk_fillable_dan_cast_boolean(): void
    {
        $model = new FormatSurat();

        $this->assertContains('tte', $model->getFillable());
        $this->assertSame('boolean', $model->getCasts()['tte']);
    }

    public function test_nilai_tte_dibaca_sebagai_boolean(): void
    {
        $aktif = new FormatSurat();
        $aktif->setRawAttributes(['tte' => 1]);

        $tidak = new FormatSurat();
        $tidak->setRawAttributes(['tte' => 0]);

        $this->assertTrue($aktif->tte);
        $this->assertFalse($tidak->tte);
    }
}
