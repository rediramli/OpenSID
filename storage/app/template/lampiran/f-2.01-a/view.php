<?php defined('BASEPATH') || exit('No direct script access allowed'); ?>

<style type="text/css">
    <?php include FCPATH . '/assets/css/lampiran-surat.css'; ?>
</style>

<page orientation="portrait" format="210x330" style="font-size: 9pt">

    <!-- Awal Halaman 1 -->
    <table id="kode" align="right">
        <tr><td><strong>Kode . F-2.01A</strong></td></tr>
    </table>
    <table id="kop" class="disdukcapil">
        <col span="48" style="width: 2.0833%;">
        <tr><td colspan="48">&nbsp;</td></tr>
        <tr>
            <td colspan="10">Pemerintah Desa/Kelurahan</td>
            <td>: </td>
            <td colspan="36"><?= $config['nama_desa']; ?></td>
            <td colspan="1">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="10">Kecamatan</td>
            <td>: </td>
            <td colspan="7"><?= $config['nama_kecamatan']; ?></td>
            <td colspan="30">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="10">Kabupaten/Kota</td>
            <td>:</td>
            <td colspan="7"><?= $config['nama_kabupaten']; ?></td>
            <td colspan="30">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="11">&nbsp;</td>
            <?php for ($i = 0; $i < 10; $i++): ?>
                <td style="border-bottom: 1px solid black;">&nbsp;</td>
            <?php endfor; ?>
            <td colspan="30">&nbsp;</td>
        </tr>
        <tr>
            <td colspan="10">Kode Wilayah</td>
            <td style="border-right: 1px solid black;">:</td>
            <?= kotak($config['kode_desa'], 10); ?>
        </tr>
        <tr>
            <?php for ($i = 0; $i < 48; $i++): ?>
                <td>&nbsp;</td>
            <?php endfor; ?>
        </tr>
    </table>

    <p style="text-align: center; margin: 0px; padding: 0px;">
        <strong style="font-size: 11pt;">FORMULIR PELAPORAN PENCATATAN SIPIL DI DALAM WILAYAH NKRI</strong>
    </p>

    <p><b>Jenis Pelaporan Pencatatan Sipil</b></p>
    <table class="disdukcapil" style="margin-top: -5px; border: 0px;">
        <col span="48" style="width: 2.0833%;">
        <tr>
            <?= checklist($format_f201, 1); ?>
            <td colspan="13">Kelahiran</td>
            <?= checklist($format_f201, 2); ?>
            <td colspan="14">Lahir Mati</td>
            <?= checklist($format_f201, 7); ?>
            <td colspan="14">Kematian</td>
        </tr>
    </table>

    <?php if ($tampil_data_pelapor): ?>
    <table class="disdukcapil" style="margin-top: 5px;">
        <col span="48" style="width: 2.0833%;">
        <tr>
            <td colspan="48"><strong>DATA PELAPOR</strong></td>
        </tr>
        <tr>
            <td colspan="13">Nama</td>
            <td class="kanan">:</td>
            <?= kotak($input['nama_pelapor'], 34); ?>
        </tr>
        <tr>
            <td colspan="13">NIK</td>
            <td class="kanan">:</td>
            <?= kotak($input['nik_pelapor'], 16); ?>
        </tr>
        <tr>
            <td colspan="13">Nomor Dokumen Perjalanan*</td>
            <td class="kanan">:</td>
            <?= kotak($input['dokumen_perjalanan_pelapor'], 16); ?>
        </tr>
        <tr>
            <td colspan="13">Nomor Kartu Keluarga</td>
            <td class="kanan">:</td>
            <?= kotak($input['no_kk_pelapor'], 16); ?>
        </tr>
        <tr>
            <td colspan="13">Kewarganegaraan</td>
            <td class="kanan">:</td>
            <?= kotak($input['kewarganegaraan_pelapor'], 34); ?>
        </tr>
    </table>
    <?php endif ?>

    <?php if ($tampil_data_subjek_akta_1): ?>
    <table class="disdukcapil" style="margin-top: 5px;">
        <col span="48" style="width: 2.0833%;">
        <tr>
            <td colspan="48"><strong>DATA SUBJEK AKTA</strong></td>
        </tr>
        <tr>
            <td colspan="13">Nama</td>
            <td class="kanan">:</td>
            <?= kotak($input['nama_akta1'], 34); ?>
        </tr>
        <tr>
            <td colspan="13">NIK</td>
            <td class="kanan">:</td>
            <?= kotak($input['nik_akta1'], 16); ?>
        </tr>
        <tr>
            <td colspan="13">Nomor Dokumen Perjalanan*</td>
            <td class="kanan">:</td>
            <?= kotak($input['dokumen_perjalanan_akta1'], 34); ?>
        </tr>
        <tr>
            <td colspan="13">Nomor Kartu Keluarga</td>
            <td class="kanan">:</td>
            <?= kotak($input['no_kk_akta1'], 16); ?>
        </tr>
        <tr>
            <td colspan="13">Kewarganegaraan</td>
            <td class="kanan">:</td>
            <?= kotak($input['kewarganegaraan_akta1'], 34); ?>
        </tr>
    </table>
    <?php endif ?>

    <?php if ($tampil_data_orang_tua): ?>
    <table class="disdukcapil" style="margin-top: 5px;">
        <col span="48" style="width: 2.0833%;">
        <tr>
            <td colspan="48"><strong>DATA ORANG TUA** <i>( hanya diisi untuk keperluan pencatatan kelahiran, lahir mati dan kematian)</i></strong></td>
        </tr>
        <tr>
            <td colspan="13">Nama Ayah</td>
            <td class="kanan">:</td>
            <?= kotak($input['nama_ayah'], 34); ?>
        </tr>
        <tr>
            <td colspan="13">NIK Ayah</td>
            <td class="kanan">:</td>
            <?= kotak($input['nik_ayah'], 16); ?>
        </tr>
        <tr>
            <td colspan="13">Tempat Lahir Ayah</td>
            <td class="kanan">:</td>
            <?= kotak($input['tempat_lahir_ayah'], 34); ?>
        </tr>
        <tr>
            <td colspan="13">Tanggal Lahir Ayah</td>
            <td class="kanan">:</td>
            <td>Tgl</td>
            <td class="kanan">:</td>
            <?= kotak(! empty($input['tanggal_lahir_ayah']) ? date('dd', strtotime($input['tanggal_lahir_ayah'])) : '', 2); ?>
            <td>Bln</td>
            <td class="kanan">:</td>
            <?= kotak(! empty($input['tanggal_lahir_ayah']) ? date('mm', strtotime($input['tanggal_lahir_ayah'])) : '', 2); ?>
            <td>Thn</td>
            <td class="kanan">:</td>
            <?= kotak(! empty($input['tanggal_lahir_ayah']) ? date('Y', strtotime($input['tanggal_lahir_ayah'])) : '', 4); ?>
        </tr>
        <tr>
            <td colspan="13">Kewarganegaraan</td>
            <td class="kanan">:</td>
            <?= kotak($input['kewarganegaraan_ayah'], 34); ?>
        </tr>
        <tr>
            <td colspan="13">Nama Ibu</td>
            <td class="kanan">:</td>
            <?= kotak($input['nama_ibu'], 34); ?>
        </tr>
        <tr>
            <td colspan="13">NIK Ibu</td>
            <td class="kanan">:</td>
            <?= kotak($input['nik_ibu'], 16); ?>
        </tr>
        <tr>
            <td colspan="13">Tempat Lahir Ibu</td>
            <td class="kanan">:</td>
            <?= kotak($input['tempat_lahir_ibu'], 34); ?>
        </tr>
        <tr>
            <td colspan="13">Tanggal Lahir Ibu</td>
            <td class="kanan">:</td>
            <td>Tgl</td>
            <td class="kanan">:</td>
            <?= kotak(! empty($input['tanggal_lahir_ibu']) ? date('dd', strtotime($input['tanggal_lahir_ibu'])) : '', 2); ?>
            <td>Bln</td>
            <td class="kanan">:</td>
            <?= kotak(! empty($input['tanggal_lahir_ibu']) ? date('mm', strtotime($input['tanggal_lahir_ibu'])) : '', 2); ?>
            <td>Thn</td>
            <td class="kanan">:</td>
            <?= kotak(! empty($input['tanggal_lahir_ibu']) ? date('Y', strtotime($input['tanggal_lahir_ibu'])) : '', 4); ?>
        </tr>
        <tr>
            <td colspan="13">Kewarganegaraan</td>
            <td class="kanan">:</td>
            <?= kotak($input['kewarganegaraan_ibu'], 34); ?>
        </tr>
    </table>
    <?php endif ?>

    <?php if ($tampil_data_saksi): ?>
    <table class="disdukcapil" style="margin-top: 5px;">
        <col span="48" style="width: 2.0833%;">
        <tr>
            <td colspan="48"><strong>DATA SAKSI I</strong></td>
        </tr>
        <tr>
            <td colspan="13">Nama</td>
            <td class="kanan">:</td>
            <?= kotak($input['nama_saksi1'], 34); ?>
        </tr>
        <tr>
            <td colspan="13">NIK</td>
            <td class="kanan">:</td>
            <?= kotak($input['nik_saksi1'], 16); ?>
        </tr>
        <tr>
            <td colspan="13">Nomor Kartu Keluarga</td>
            <td class="kanan">:</td>
            <?= kotak($input['no_kk_saksi1'], 16); ?>
        </tr>
        <tr>
            <td colspan="13">Kewarganegaraan</td>
            <td class="kanan">:</td>
            <?= kotak($input['kewarganegaraan_saksi1'], 34); ?>
        </tr>
        <tr>
            <td colspan="48"><strong><u>DATA SAKSI II</u></strong></td>
        </tr>
        <tr>
            <td colspan="13">Nama</td>
            <td class="kanan">:</td>
            <?= kotak($input['nama_saksi2'], 34); ?>
        </tr>
        <tr>
            <td colspan="13">NIK</td>
            <td class="kanan">:</td>
            <?= kotak($input['nik_saksi2'], 16); ?>
        </tr>
        <tr>
            <td colspan="13">Nomor Kartu Keluarga</td>
            <td class="kanan">:</td>
            <?= kotak($input['no_kk_saksi2'], 16); ?>
        </tr>
        <tr>
            <td colspan="13">Kewarganegaraan</td>
            <td class="kanan">:</td>
            <?= kotak($input['kewarganegaraan_saksi2'], 34); ?>
        </tr>
    </table>
    <?php endif ?>

    <?php if ($tampil_data_anak): ?>
    <table class="disdukcapil" style="margin-top: 5px;">
        <col span="48" style="width: 2.0833%;">
        <tr>
            <td colspan="48"><strong>KELAHIRAN</strong></td>
        </tr>
        <tr>
            <td>1.</td>
            <td colspan="12">Nama</td>
            <td class="kanan">:</td>
            <?= kotak($individu['nama'], 34); ?>
        </tr>
        <tr>
            <td>2.</td>
            <td colspan="12">Jenis kelamin</td>
            <td class="kanan">:</td>
            <?= checklist($individu['sex'], 'Laki-laki'); ?>
            <td colspan="6">1. Laki-laki </td>
            <?= checklist($individu['sex'], 'Perempuan'); ?>
            <td colspan="7">2. Perempuan</td>
        </tr>
        <tr>
            <td>3.</td>
            <td colspan="12">Tempat dilahirkan</td>
            <td class="kanan">:</td>
            <?= checklist($individu['tempat_dilahirkan'], 1); ?>
            <td colspan="4">1. RS/SB</td>
            <?= checklist($individu['tempat_dilahirkan'], 2); ?>
            <td colspan="5">2. Puskesmas </td>
            <?= checklist($individu['tempat_dilahirkan'], 3); ?>
            <td colspan="4">3. Polindes</td>
            <?= checklist($individu['tempat_dilahirkan'], 4); ?>
            <td colspan="4">4. Rumah </td>
            <?= checklist($individu['tempat_dilahirkan'], 5); ?>
            <td colspan="4">5. Lainnya &nbsp; </td>
        </tr>
        <tr>
            <td>4.</td>
            <td colspan="12">Tempat kelahiran </td>
            <td class="kanan">:</td>
            <?= kotak($individu['tempatlahir'], 34); ?>
        </tr>
        <tr>
            <td>5.</td>
            <td colspan="12">Hari dan Tanggal Lahir </td>
            <td class="kanan">:</td>
            <td>Hari</td>
            <td class="kanan">:</td>
            <?= kotak(hari($individu['tanggallahir']), 6); ?>
            <td colspan="4">&nbsp;</td>
            <td>Tgl</td>
            <td class="kanan">:</td>
            <?= kotak(date('dd', strtotime($individu['tanggallahir'])), 2); ?>
            <td>Bln</td>
            <td class="kanan">:</td>
            <?= kotak(date('mm', strtotime($individu['tanggallahir'])), 2); ?>
            <td>Thn</td>
            <td class="kanan">:</td>
            <?= kotak(date('Y', strtotime($individu['tanggallahir'])), 4); ?>
        </tr>
        <tr>
            <td>6.</td>
            <td colspan="12">Pukul </td>
            <td class="kanan">:</td>
            <?= kotak($individu['waktu_lahir'], 5); ?>
        </tr>
        <tr>
            <td>7.</td>
            <td colspan="12">Jenis kelahiran </td>
            <td class="kanan">:</td>
            <?= checklist($individu['jenis_kelahiran'], 1); ?>
            <td colspan="4">1. Tunggal</td>
            <?= checklist($individu['jenis_kelahiran'], 2); ?>
            <td colspan="4">2. Kembar 2 </td>
            <?= checklist($individu['jenis_kelahiran'], 3); ?>
            <td colspan="5">3. Kembar 3</td>
            <?= checklist($individu['jenis_kelahiran'], 4); ?>
            <td colspan="4">4. Kembar 4 </td>
            <?= checklist($individu['jenis_kelahiran'], 5); ?>
            <td colspan="4">5. Lainnya &nbsp; </td>
        </tr>
        <tr>
            <td>8.</td>
            <td colspan="12">Kelahiran anak ke- </td>
            <td class="kanan">:</td>
            <?= kotak($individu['kelahiran_anak_ke'], 1); ?>
        </tr>
        <tr>
            <td>9.</td>
            <td colspan="12">Penolong kelahiran</td>
            <td class="kanan">:</td>
            <?= checklist($individu['penolong_kelahiran'], 1); ?>
            <td colspan="4">1. Dokter</td>
            <?= checklist($individu['penolong_kelahiran'], 2); ?>
            <td colspan="6">2. Bidan/Perawat</td>
            <?= checklist($individu['penolong_kelahiran'], 3); ?>
            <td colspan="4">3. Dukun</td>
            <?= checklist($individu['penolong_kelahiran'], 4); ?>
            <td colspan="4">4. Lainnya</td>
        </tr>
        <tr>
            <td>10.</td>
            <td colspan="12">Berat Bayi</td>
            <td class="kanan">:</td>
            <td colspan="2" class="kotak padat tengah">
                <?= $individu['berat_lahir'] ?>
            </td>
            <td> gram</td>
        </tr>
        <tr>
            <td>11.</td>
            <td colspan="12">Panjang Bayi</td>
            <td class="kanan">:</td>
            <td colspan="2" class="kotak padat tengah">
                <?= $individu['panjang_lahir'] ?>
            </td>
            <td> cm</td>
        </tr>
    </table>
    <?php endif ?>



    <!-- Awal Halaman 2 -->
    <?php if ($tampil_data_lahir_mati): ?>
    <table class="disdukcapil" style="margin-top: 5px;">
        <col span="48" style="width: 2.0833%;">
        <tr>
            <td colspan="48"><strong>YANG LAHIR MATI</strong></td>
        </tr>
        <tr>
            <td>1.</td>
            <td colspan="12">Lamanya dalam kandungan</td>
            <td class="kanan">:</td>
            <?= kotak($input['lamanya_dalam_kandungan'], 34); ?>
        </tr>
        <tr>
            <td>2.</td>
            <td colspan="12">Jenis kelamin</td>
            <td class="kanan">:</td>
            <?= checklist($input['sex'], 1); ?>
            <td colspan="6">1. Laki-laki </td>
            <?= checklist($input['sex'], 2); ?>
            <td colspan="7">2. Perempuan </td>
            <td colspan="11">&nbsp;</td>
        </tr>
        <tr>
            <td>3.</td>
            <td colspan="12">Tanggal lahir mati</td>
            <td class="kanan">:</td>
            <td>Tgl</td>
            <td class="kanan">:</td>
            <?= kotak(! empty($input['tanggal_lahir_lahir_mati']) ? date('dd', strtotime($input['tanggal_lahir_lahir_mati'])) : '', 2); ?>
            <td>Bln</td>
            <td class="kanan">:</td>
            <?= kotak(! empty($input['tanggal_lahir_lahir_mati']) ? date('mm', strtotime($input['tanggal_lahir_lahir_mati'])) : '', 2); ?>
            <td>Thn</td>
            <td class="kanan">:</td>
            <?= kotak(! empty($input['tanggal_lahir_lahir_mati']) ? date('Y', strtotime($input['tanggal_lahir_lahir_mati'])) : '', 4); ?>
        </tr>
        <tr>
            <td>4.</td>
            <td colspan="12">Jenis kelahiran </td>
            <td class="kanan">:</td>
            <?= checklist($input['jenis_kelahiran_lahir_mati'], 1); ?>
            <td colspan="4">1. Tunggal</td>
            <?= checklist($input['jenis_kelahiran_lahir_mati'], 2); ?>
            <td colspan="4">2. Kembar 2 </td>
            <?= checklist($input['jenis_kelahiran_lahir_mati'], 3); ?>
            <td colspan="5">3. Kembar 3</td>
            <?= checklist($input['jenis_kelahiran_lahir_mati'], 4); ?>
            <td colspan="4">4. Kembar 4 </td>
            <?= checklist($input['jenis_kelahiran_lahir_mati'], 5); ?>
            <td colspan="4">5. Lainnya &nbsp; </td>
        </tr>
        <tr>
            <td>5.</td>
            <td colspan="12">Anak ke- </td>
            <td class="kanan">:</td>
            <?= kotak($input['anak_ke_yg_lahir_mati'], 34); ?>
        </tr>
        <tr>
            <td>6.</td>
            <td colspan="12">Tempat dilahirkan </td>
            <td class="kanan">:</td>
            <?= checklist($input['tempat_dilahirkan_lahir_mati'], 1); ?>
            <td colspan="4">1. RS/SB</td>
            <?= checklist($input['tempat_dilahirkan_lahir_mati'], 2); ?>
            <td colspan="5">2. Puskesmas </td>
            <?= checklist($input['tempat_dilahirkan_lahir_mati'], 3); ?>
            <td colspan="4">3. Polindes</td>
            <?= checklist($input['tempat_dilahirkan_lahir_mati'], 4); ?>
            <td colspan="4">4. Rumah </td>
            <?= checklist($input['tempat_dilahirkan_lahir_mati'], 5); ?>
            <td colspan="4">5. Lainnya &nbsp; </td>
        </tr>
        <tr>
            <td>7.</td>
            <td colspan="12">Penolong kelahiran </td>
            <td class="kanan">:</td>
            <?= checklist($input['penolong_kelahiran_lahir_mati'], 1); ?>
            <td colspan="4">1. Dokter</td>
            <?= checklist($input['penolong_kelahiran_lahir_mati'], 2); ?>
            <td colspan="6">2. Bidan/Perawat</td>
            <?= checklist($input['penolong_kelahiran_lahir_mati'], 3); ?>
            <td colspan="4">3. Dukun</td>
            <?= checklist($input['penolong_kelahiran_lahir_mati'], 4); ?>
            <td colspan="4">4. Lainnya</td>
        </tr>
        <tr>
            <td>8.</td>
            <td colspan="12">Sebab lahir mati</td>
            <td class="kanan">:</td>
            <?= kotak($input['sebab_lahir_mati'], 34); ?>
        </tr>
        <tr>
            <td>9.</td>
            <td colspan="12">Yang menentukan</td>
            <td class="kanan">:</td>
            <?= checklist($input['penentu_kelahiran_lahir_mati'], 1); ?>
            <td colspan="4">1. Dokter</td>
            <?= checklist($input['penentu_kelahiran_lahir_mati'], 2); ?>
            <td colspan="6">2. Bidan/Perawat</td>
            <?= checklist($input['penentu_kelahiran_lahir_mati'], 3); ?>
            <td colspan="8">3. Tenaga Kesehatan</td>
            <?= checklist($input['penentu_kelahiran_lahir_mati'], 4); ?>
            <td colspan="5">4. Kepolisian</td>
            <?= checklist($input['penentu_kelahiran_lahir_mati'], 5); ?>
            <td colspan="5">5. Lainnya</td>
        </tr>
        <tr>
            <td>10.</td>
            <td colspan="12">Tempat kelahiran</td>
            <td class="kanan">:</td>
            <?= kotak($input['tempat_kelahiran'], 34); ?>
        </tr>
    </table>
    <?php endif ?>

    <?php if ($tampil_data_kematian): ?>
    <table class="disdukcapil" style="margin-top: 5px;">
        <col span="48" style="width: 2.0833%;">
        <tr>
            <td colspan="48"><strong>KEMATIAN</strong></td>
        </tr>
        <tr>
            <td>1.</td>
            <td colspan="12">NIK</td>
            <td class="kanan">:</td>
            <?= kotak($surat->url_surat == 'surat-keterangan-kelahiran' ? '' : $input['nik_kematian'], 16); ?>
        </tr>
        <tr>
            <td>2.</td>
            <td colspan="12">Nama Lengkap</td>
            <td class="kanan">:</td>
            <?= kotak($surat->url_surat == 'surat-keterangan-kelahiran' ? '' : $input['nama_kematian'], 34); ?>
        </tr>
        <tr>
            <td>3.</td>
            <td colspan="12">Tanggal kematian</td>
            <td class="kanan">:</td>
            <td>Tgl</td>
            <td class="kanan">:</td>
            <?= kotak(! empty($input['tanggal_kematian']) ? date('dd', strtotime($input['tanggal_kematian'])) : '', 2); ?>
            <td>Bln</td>
            <td class="kanan">:</td>
            <?= kotak(! empty($input['tanggal_kematian']) ? date('mm', strtotime($input['tanggal_kematian'])) : '', 2); ?>
            <td>Thn</td>
            <td class="kanan">:</td>
            <?= kotak(! empty($input['tanggal_kematian']) ? date('Y', strtotime($input['tanggal_kematian'])) : '', 4); ?>
        </tr>
        <tr>
            <td>4.</td>
            <td colspan="12">Pukul </td>
            <td class="kanan">:</td>
            <?= kotak($input['jam_kematian'], 5); ?>
        </tr>
        <tr>
            <td>5.</td>
            <td colspan="12">Sebab kematian</td>
            <td class="kanan">:</td>
            <?= checklist($input['sebab_kematian'], 1); ?>
            <td colspan="7">1. Sakit biasa / tua</td>
            <?= checklist($input['sebab_kematian'], 2); ?>
            <td colspan="7">2. Wabah Penyakit</td>
            <?= checklist($input['sebab_kematian'], 3); ?>
            <td colspan="7">3. Kecelakaan</td>
        </tr>
        <tr>
            <td colspan="22">&nbsp;</td>
            <?= checklist($input['sebab_kematian'], 4); ?>
            <td colspan="7">4. Kriminalitas</td>
            <?= checklist($input['sebab_kematian'], 5); ?>
            <td colspan="7">5. Bunuh Diri</td>
            <?= checklist($input['sebab_kematian'], 6); ?>
            <td colspan="7">6. Lainnya</td>
        </tr>
        <tr>
            <td>6.</td>
            <td colspan="12">Tempat kematian</td>
            <td class="kanan">:</td>
            <?= kotak($input['tempat_kematian'], 34); ?>
        </tr>
        <tr>
            <td>7.</td>
            <td colspan="12">Yang menerangkan</td>
            <td class="kanan">:</td>
            <?= checklist($input['penolong_kematian'], 1); ?>
            <td colspan="4">1. Dokter</td>
            <?= checklist($input['penolong_kematian'], 2); ?>
            <td colspan="8">2. Tenaga Kesehatan</td>
            <?= checklist($input['penolong_kematian'], 3); ?>
            <td colspan="5">3. Kepolisian</td>
            <?= checklist($input['penolong_kematian'], 4); ?>
            <td colspan="5">4. Lainnya</td>
        </tr>
    </table>
    <?php endif ?>
    <!-- Akhir Halaman 2 -->


    <!-- Penandatangan -->
    <br><br><br>
    <table style="border-collapse: collapse; width: 100%; height: 144px;" border="0">
        <tbody>
            <tr style="height: 18px;">
                <td style="width: 30%; text-align: center; height: 18px;">Mengetahui :</td>
                <td style="width: 40%; height: 18px;"> </td>
                <td style="width: 30%; text-align: center; height: 18px;">[NAma_desa], [TgL_surat]</td>
            </tr>
            <tr style="height: 18px;">
                <td style="width: 30%; text-align: center; height: 18px;">Pejabat Dukcapil Yang Membidangi</td>
                <td style="width: 40%; height: 18px;"> </td>
                <td style="width: 30%; text-align: center; height: 18px;">Pelapor</td>
            </tr>
            <tr style="height: 72px;">
                <td style="width: 30%; text-align: center; height: 72px;"> </td>
                <td style="width: 40%; height: 72px;"><br><br><br><br></td>
                <td style="width: 30%; height: 72px;"> </td>
            </tr>
            <tr style="height: 18px;">
                <td style="width: 30%; text-align: center; height: 18px;"><strong>(<?= str_pad('.', 50, '.', STR_PAD_LEFT); ?>)</strong></td>
                <td style="width: 40%; height: 18px;"> </td>
                <td style="width: 30%; text-align: center; height: 18px;"><strong>(<?= padded_string_center(strtoupper($input['nama_pelapor']), 30) ?>)</strong></td>
            </tr>
            <tr style="height: 18px;">
                <td style="width: 30%; height: 18px;"> </td>
                <td style="width: 40%; height: 18px;"> </td>
                <td style="width: 30%; text-align: center; height: 18px;"> </td>
            </tr>
        </tbody>
    </table>
    <!-- Akhir Halaman 4 -->
