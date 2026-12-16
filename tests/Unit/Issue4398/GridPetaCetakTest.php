<?php

namespace Tests\Unit\Issue4398;

use PHPUnit\Framework\TestCase;

class GridPetaCetakTest extends TestCase
{
    private string $petaJs;

    protected function setUp(): void
    {
        $this->petaJs = (string) file_get_contents(__DIR__ . '/../../../assets/js/peta.js');
    }

    public function test_fungsi_grid_terdaftar_di_cetak_peta(): void
    {
        $this->assertStringContainsString('function langkahGridPeta', $this->petaJs);
        $this->assertStringContainsString('function garisGridPeta', $this->petaJs);
        $this->assertStringContainsString('function formatKoordinatPeta', $this->petaJs);
        $this->assertStringContainsString('function tambahGridCetak', $this->petaJs);
        $this->assertStringContainsString("layerpeta.on('browser-pre-print'", $this->petaJs);
        $this->assertStringContainsString('tambahGridCetak(e.printMap, batasCetak)', $this->petaJs);
    }

    public function test_helper_grid_berjalan_di_node(): void
    {
        if (! shell_exec('command -v node 2>/dev/null')) {
            $this->markTestSkipped('node tidak tersedia');
        }

        $mulai = strpos($this->petaJs, '// Grid koordinat untuk peta hasil cetak');
        $akhir = strpos($this->petaJs, '// Tambahkan grid koordinat ke peta cetak.');
        $this->assertNotFalse($mulai);
        $this->assertNotFalse($akhir);

        $helper = substr($this->petaJs, $mulai, $akhir - $mulai);
        $skrip  = $helper . <<<'JS'

const assert = require('assert');
assert.strictEqual(langkahGridPeta(0.12), 0.02);
assert.strictEqual(langkahGridPeta(0.004), 0.001);
assert.strictEqual(langkahGridPeta(3), 0.5);
assert.deepStrictEqual(garisGridPeta(106.79, 106.87, 0.02), [106.8, 106.82, 106.84, 106.86]);
assert.deepStrictEqual(garisGridPeta(-6.21, -6.19, 0.01), [-6.21, -6.2, -6.19]);
assert.strictEqual(formatKoordinatPeta(106.816666, 'bujur'), '106°49\'00" BT');
assert.strictEqual(formatKoordinatPeta(-6.2, 'lintang'), '6°12\'00" LS');
assert.strictEqual(formatKoordinatPeta(116.71875, 'bujur'), '116°43\'08" BT');
console.log('GRID_OK');
JS;

        $file = tempnam(sys_get_temp_dir(), 'gridpeta') . '.js';
        file_put_contents($file, $skrip);

        try {
            $keluaran = shell_exec('node ' . escapeshellarg($file) . ' 2>&1');
            $this->assertStringContainsString('GRID_OK', (string) $keluaran);
        } finally {
            @unlink($file);
        }
    }
}
