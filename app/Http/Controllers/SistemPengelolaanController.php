<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class SistemPengelolaanController extends Controller
{
    public function pengelolaan(): View
    {
        return view('dashboard.sistem_pengelolaan', [
            'tahapan' => $this->getTahapan(),
            'kpi'     => $this->getKpi(),
            'raci'    => $this->getRaci(),
        ]);
    }

    private function getTahapan(): array
    {
        return [
            [
                'judul' => 'Pendaftaran & Verifikasi',
                'ringkas' => 'Mitra dan unit mobil diverifikasi, lalu kontrak kerja sama ditandatangani.',
                'deliverables' => [
                    'Formulir pendaftaran mitra',
                    'Perjanjian kemitraan bermeterai',
                    'Dokumen legalitas & KYC mitra',
                    'Data unit mobil (STNK, BPKB)',
                ],
                'pic' => 'Tim Legal & Business Development CP AMBA PARCEL',
                'sla' => '3 - 5 hari kerja',
            ],
            [
                'judul' => 'Penyiapan & Inspeksi Armada',
                'ringkas' => 'Mobil diperiksa, dilengkapi atribut paket, dan diserahkan secara resmi.',
                'deliverables' => [
                    'Berita acara serah terima unit',
                    'Hasil uji kir & checklist inspeksi',
                    'Polis asuransi kendaraan & barang',
                    'Pemasangan GPS tracker',
                ],
                'pic' => 'Divisi Fleet & Maintenance',
                'sla' => '7 - 14 hari kerja',
            ],
            [
                'judul' => 'Penugasan Rute & Kurir',
                'ringkas' => 'Kurir terlatih ditempatkan dan rute pengiriman harian ditetapkan.',
                'deliverables' => [
                    'Daftar kurir tersertifikasi',
                    'Jadwal dan rute pengiriman',
                    'SOP keselamatan & penanganan paket',
                ],
                'pic' => 'Manajer Operasional',
                'sla' => '2 - 3 hari kerja',
            ],
            [
                'judul' => 'Monitoring Pengiriman Real-Time',
                'ringkas' => 'Posisi mobil dan status paket dipantau terus, dengan laporan berkala ke mitra.',
                'deliverables' => [
                    'Akses dashboard monitoring',
                    'Laporan kinerja mingguan',
                    'Catatan perawatan unit',
                    'Log insiden & paket bermasalah',
                ],
                'pic' => 'Tim Control Tower & Reporting',
                'sla' => 'Real-time; laporan tiap 7 hari',
            ],
            [
                'judul' => 'Rekap & Pembagian Hasil',
                'ringkas' => 'Pendapatan bersih dihitung dan bagi hasil dibayarkan kepada mitra.',
                'deliverables' => [
                    'Rekapitulasi pendapatan bulanan',
                    'Slip bagi hasil',
                    'Bukti transfer pembayaran',
                ],
                'pic' => 'Divisi Finance & Audit',
                'sla' => 'Maksimal tanggal 10 tiap bulan',
            ],
        ];
    }

    private function getKpi(): array
    {
        return [
            'minggu' => [
                'armada_aktif' => '24 / 28',
                'ketepatan' => '95,8%',
                'bagi_hasil' => 'Rp 41,2 jt',
                'grafik' => [92, 95, 94, 97, 96, 98, 93],
                'label' => [
                    'Sen',
                    'Sel',
                    'Rab',
                    'Kam',
                    'Jum',
                    'Sab',
                    'Min',
                ],
            ],
            'bulan' => [
                'armada_aktif' => '26 / 28',
                'ketepatan' => '96,4%',
                'bagi_hasil' => 'Rp 168,5 jt',
                'grafik' => [95, 96, 97, 98],
                'label' => [
                    'Mg 1',
                    'Mg 2',
                    'Mg 3',
                    'Mg 4',
                ],
            ],
        ];
    }

    private function getRaci(): array
    {
        return [
            [
                'aktivitas' => 'Perawatan rutin armada',
                'mitra' => 'I',
                'cp' => 'R/A',
                'catatan' => 'Servis berkala dijadwalkan dan dibiayai sesuai perjanjian.',
            ],
            [
                'aktivitas' => 'Asuransi kendaraan & paket',
                'mitra' => 'C',
                'cp' => 'R/A',
                'catatan' => 'CP AMBA PARCEL mengurus polis; mitra menyetujui cakupan.',
            ],
            [
                'aktivitas' => 'Rekrutmen & pelatihan kurir',
                'mitra' => 'I',
                'cp' => 'R/A',
                'catatan' => 'Seleksi, pelatihan, dan evaluasi oleh CP AMBA PARCEL.',
            ],
            [
                'aktivitas' => 'Penyediaan modal unit mobil',
                'mitra' => 'R/A',
                'cp' => 'C',
                'catatan' => 'Mitra menyediakan dana pengadaan armada.',
            ],
            [
                'aktivitas' => 'Monitoring pengiriman paket',
                'mitra' => 'I',
                'cp' => 'R/A',
                'catatan' => 'Mitra mengakses dashboard dan laporan.',
            ],
            [
                'aktivitas' => 'Audit keuangan',
                'mitra' => 'C',
                'cp' => 'R/A',
                'catatan' => 'Audit internal bulanan; mitra dapat meminta ringkasan.',
            ],
            [
                'aktivitas' => 'Persetujuan bagi hasil',
                'mitra' => 'A',
                'cp' => 'R',
                'catatan' => 'CP AMBA PARCEL menghitung; mitra menyetujui rekapitulasi.',
            ],
        ];
    }
}
