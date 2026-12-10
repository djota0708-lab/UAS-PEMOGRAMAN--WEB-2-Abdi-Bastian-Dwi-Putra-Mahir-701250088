<?php
class Keuangan {
    // Encapsulation: properti private agar tidak diubah sembarangan dari luar class
    private $transaksi = [];
    private $batasHemat = 500000;

    public function __construct($dataAwal = []) {
        $this->transaksi = $dataAwal;
    }

    // Logika 1 (if) & Logika 2 (switch-case): validasi input & format kategori
    public function tambahTransaksi($keterangan, $jenis, $kategori, $nominal) {
        if (empty(trim($keterangan)) || (int)$nominal <= 0) {
            return "Keterangan harus diisi dan nominal harus lebih dari 0.";
        }

        switch ($kategori) {
            case 'Makanan':
                $labelKategori = 'Makanan & Minuman';
                break;
            case 'Transportasi':
                $labelKategori = 'Transportasi';
                break;
            case 'Kuliah':
                $labelKategori = 'Keperluan Kuliah';
                break;
            case 'Pemasukan':
                $labelKategori = 'Uang Saku / Pemasukan';
                break;
            default:
                $labelKategori = 'Lainnya';
                break;
        }

        $this->transaksi[] = [
            'tanggal'    => date('d-m-Y H:i'),
            'keterangan' => htmlspecialchars(trim($keterangan)),
            'jenis'      => $jenis,
            'kategori'   => $labelKategori,
            'nominal'    => (int)$nominal
        ];

        return "OK";
    }

    public function getSemuaTransaksi() {
        return $this->transaksi;
    }

    // Perulangan foreach + if untuk menghitung pemasukan, pengeluaran, dan saldo
    public function hitungRingkasan() {
        $totalMasuk = 0;
        $totalKeluar = 0;

        foreach ($this->transaksi as $item) {
            if ($item['jenis'] === 'Pemasukan') {
                $totalMasuk += $item['nominal'];
            } else {
                $totalKeluar += $item['nominal'];
            }
        }

        return [
            'masuk'  => $totalMasuk,
            'keluar' => $totalKeluar,
            'saldo'  => $totalMasuk - $totalKeluar
        ];
    }

    // Logika 3 (if-elseif-else): menentukan status kondisi keuangan
    public function cekStatusKeuangan($saldo, $totalKeluar) {
        if ($saldo < 0) {
            return [
                'teks'  => 'Defisit! Pengeluaranmu sudah melebihi pemasukan.',
                'warna' => 'danger'
            ];
        } elseif ($totalKeluar > $this->batasHemat) {
            return [
                'teks'  => 'Waspada! Total pengeluaran sudah melewati batas hemat Rp 500.000.',
                'warna' => 'warning'
            ];
        } else {
            return [
                'teks'  => 'Aman! Kondisi keuanganmu masih terkendali.',
                'warna' => 'success'
            ];
        }
    }

    public function hapusTransaksi($index) {
        if (isset($this->transaksi[$index])) {
            unset($this->transaksi[$index]);
            $this->transaksi = array_values($this->transaksi);
        }
    }
}