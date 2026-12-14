<?php

/*
 * File ini bagian dari OpenSID — modul Sinkronisasi PRODESKEL.
 * Lisensi GPL V3. https://github.com/OpenSID/OpenSID
 */

namespace App\Libraries\Prodeskel;

defined('BASEPATH') || exit('No direct script access allowed');

/**
 * Tabel kode PRODESKEL (DDK) hasil penangkapan langsung dari form PRODESKEL
 * (form_ddk02) akun Desa Kajai, 2026-12-14. Nilai = atribut value radio/checkbox
 * asli PRODESKEL. Dipakai oleh Mapper untuk translasi dua arah dengan enum OpenSID.
 *
 * Catatan:
 * - GOLONGAN_DARAH: label A/B/AB/O untuk kode 0..3 belum terverifikasi dari UI
 *   (hanya "Tidak Tahu"=4 yang pasti). Ditandai TENTATIF — verifikasi saat PRODESKEL
 *   dapat diakses, lalu sesuaikan.
 * - PEKERJAAN: daftar PRODESKEL (mata pencaharian) ~115 kode; di sini subset besar
 *   yang tertangkap. Taksonomi berbeda dari pekerjaan SIAK OpenSID, jadi Mapper
 *   mencocokkan via label + override.
 */
class ProdeskelCodes
{
    /** value => label */
    public const JENIS_KELAMIN = [
        1 => 'Laki-Laki',
        0 => 'Perempuan',
    ];

    public const HUBUNGAN = [
        1  => 'Kepala Keluarga',
        2  => 'Suami',
        3  => 'Istri',
        4  => 'Anak Kandung',
        5  => 'Anak Angkat',
        6  => 'Ayah',
        7  => 'Ibu',
        8  => 'Paman',
        9  => 'Tante',
        10 => 'Kakak',
        11 => 'Adik',
        12 => 'Kakek',
        13 => 'Nenek',
        14 => 'Sepupu',
        15 => 'Keponakan',
        16 => 'Teman',
        17 => 'Mertua',
        18 => 'Cucu',
        19 => 'Famili lain',
        21 => 'Menantu',
        22 => 'Lainnya',
        23 => 'Anak Tiri',
    ];

    public const STATUS_KAWIN = [
        0 => 'Belum Kawin',
        1 => 'Kawin',
        2 => 'Janda/Duda',
    ];

    public const AGAMA = [
        1 => 'Islam',
        2 => 'Kristen',
        3 => 'Katholik',
        4 => 'Hindu',
        5 => 'Budha',
        6 => 'Konghucu',
        7 => 'Kepercayaan Kepada Tuhan YME',
    ];

    /** TENTATIF — verifikasi label 0..3 dari UI PRODESKEL. */
    public const GOLONGAN_DARAH = [
        0 => 'A',
        1 => 'B',
        2 => 'AB',
        3 => 'O',
        4 => 'Tidak Tahu',
    ];

    public const KEWARGANEGARAAN = [
        1 => 'Warga Negara Indonesia',
        2 => 'Warga Negara Asing',
        3 => 'Dwi Kewarganegaraan',
    ];

    public const PENDIDIKAN = [
        1  => 'Belum masuk TK/Kelompok Bermain',
        2  => 'Sedang TK/Kelompok Bermain',
        3  => 'Tidak pernah sekolah',
        4  => 'Sedang SD/sederajat',
        5  => 'Tamat SD/sederajat',
        6  => 'Tidak tamat SD/sederajat',
        7  => 'Sedang SLTP/Sederajat',
        8  => 'Tamat SLTP/sederajat',
        9  => 'Sedang SLTA/sederajat',
        10 => 'Tamat SLTA/sederajat',
        11 => 'Sedang D-1/sederajat',
        12 => 'Tamat D-1/sederajat',
        13 => 'Sedang D-2/sederajat',
        14 => 'Tamat D-2/sederajat',
        15 => 'Sedang D-3/sederajat',
        16 => 'Tamat D-4/sederajat',
        17 => 'Sedang S-1/sederajat',
        18 => 'Tamat S-1/sederajat',
        19 => 'Sedang S-2/sederajat',
        20 => 'Tamat S-2/sederajat',
        21 => 'Sedang S-3/sederajat',
        22 => 'Tamat S-3/sederajat',
        23 => 'Sedang SLB A/sederajat',
        24 => 'Tamat SLB A/sederajat',
        25 => 'Sedang SLB B/sederajat',
        26 => 'Tamat SLB B/sederajat',
        27 => 'Sedang SLB C/sederajat',
        28 => 'Tamat SLB C/sederajat',
        29 => 'Tidak dapat membaca dan menulis huruf Latin/Arab',
        30 => 'Tamat D-3/sederajat',
    ];

    /**
     * Akseptor KB PRODESKEL.
     */
    public const KB = [
        1  => 'Suntik',
        2  => 'Spiral',
        3  => 'Kondom',
        4  => 'Vasektomi',
        5  => 'Tubektomi',
        6  => 'Pil',
        7  => 'KB Alamiah/Kalender',
        8  => 'Obat Tradisional',
        9  => 'Tidak Menggunakan kontrasepsi',
        10 => 'Susuk KB (Implant)',
        11 => 'Tidak Menjawab',
    ];

    /** Cacat Fisik — checkbox (nama = value). */
    public const CACAT_FISIK = ['Lumpuh', 'Sumbing', 'Tuna Netra', 'Tuna Rungu', 'Tuna Wicara'];

    /** Cacat Mental — checkbox (nama = value). */
    public const CACAT_MENTAL = ['Gila', 'Idiot', 'Stress'];

    /**
     * Mata Pencaharian Pokok PRODESKEL (subset besar yang tertangkap). value => label.
     * Lengkapi dari UI PRODESKEL bila diperlukan kode yang belum ada di sini.
     */
    public const PEKERJAAN = [
        1   => 'Petani',
        2   => 'Buruh Tani',
        3   => 'Buruh Migran',
        5   => 'Pegawai Negeri Sipil',
        7   => 'Pengrajin',
        8   => 'Pedagang barang kelontong',
        9   => 'Peternak',
        10  => 'Nelayan',
        11  => 'Montir',
        12  => 'Dokter swasta',
        13  => 'Perawat swasta',
        14  => 'Bidan swasta',
        16  => 'TNI',
        17  => 'POLRI',
        18  => 'Pengusaha kecil, menengah dan besar',
        19  => 'Guru swasta',
        20  => 'Dosen swasta',
        21  => 'Seniman/artis',
        22  => 'Pedagang Keliling',
        24  => 'Tukang Kayu',
        25  => 'Tukang Batu',
        27  => 'Pembantu rumah tangga',
        28  => 'Pengacara',
        29  => 'Notaris',
        32  => 'Karyawan Perusahaan Swasta',
        33  => 'Karyawan Perusahaan Pemerintah',
        34  => 'Wiraswasta',
        36  => 'Tidak Mempunyai Pekerjaan Tetap',
        37  => 'Belum Bekerja',
        38  => 'Pelajar',
        39  => 'Ibu Rumah Tangga',
        40  => 'Purnawirawan/Pensiunan',
        41  => 'Perangkat Desa',
        42  => 'Buruh Harian Lepas',
        70  => 'Sopir',
        84  => 'Karyawan Honorer',
        87  => 'Wartawan',
        92  => 'Pemuka Agama',
        93  => 'Anggota Legislatif',
        96  => 'Apoteker',
        106 => 'Pelaut',
        107 => 'Peneliti',
        108 => 'Satpam/Security',
        110 => 'Bupati/walikota',
        114 => 'Pegawai Pemerintah dengan Perjanjian Kerja',
        115 => 'Kepala Desa/Lurah',
    ];
}
