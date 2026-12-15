<?php

namespace Tests\Unit\Tindakan;

use App\Services\TindakanService;
use PHPUnit\Framework\TestCase;

defined('BASEPATH') || define('BASEPATH', __DIR__);

/**
 * Tindakan Hari Ini: prioritas dari umur kondisi sumber.
 */
class TindakanServiceTest extends TestCase
{
    public function test_prioritas_berdasarkan_umur_kondisi(): void
    {
        $this->assertSame('tinggi', TindakanService::prioritasDariUmurHari(7));
        $this->assertSame('tinggi', TindakanService::prioritasDariUmurHari(30));
        $this->assertSame('sedang', TindakanService::prioritasDariUmurHari(2));
        $this->assertSame('sedang', TindakanService::prioritasDariUmurHari(6));
        $this->assertSame('rendah', TindakanService::prioritasDariUmurHari(0));
        $this->assertSame('rendah', TindakanService::prioritasDariUmurHari(1));
    }
}
