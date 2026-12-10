<?php
session_start();
require_once 'classes/keuangan.php';

if (!isset($_SESSION['keuangan_data'])) {
    $_SESSION['keuangan_data'] = [];
}

// Instansiasi Object dari class Keuangan
$keuangan = new Keuangan($_SESSION['keuangan_data']);
$pesan = "";

// Proses simpan transaksi baru
if (isset($_POST['simpan'])) {
    $statusSimpan = $keuangan->tambahTransaksi(
        $_POST['keterangan'] ?? '',
        $_POST['jenis'] ?? 'Pengeluaran',
        $_POST['kategori'] ?? 'Lainnya',
        $_POST['nominal'] ?? 0
    );

    if ($statusSimpan === "OK") {
        $_SESSION['keuangan_data'] = $keuangan->getSemuaTransaksi();
        $pesan = "<div class='alert alert-success'>Transaksi berhasil disimpan.</div>";
    } else {
        $pesan = "<div class='alert alert-danger'>" . htmlspecialchars($statusSimpan) . "</div>";
    }
}

// Proses hapus satu transaksi
if (isset($_GET['hapus'])) {
    $keuangan->hapusTransaksi((int)$_GET['hapus']);
    $_SESSION['keuangan_data'] = $keuangan->getSemuaTransaksi();
    header("Location: index.php");
    exit;
}

// Proses reset semua transaksi
if (isset($_POST['reset'])) {
    $_SESSION['keuangan_data'] = [];
    header("Location: index.php");
    exit;
}

$listTransaksi = $keuangan->getSemuaTransaksi();
$ringkasan = $keuangan->hitungRingkasan();
$statusKeuangan = $keuangan->cekStatusKeuangan($ringkasan['saldo'], $ringkasan['keluar']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Keuangan Pribadi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h2 class="mb-3 fw-bold text-center">Sistem Manajemen Keuangan Pribadi</h2>

    <div class="alert alert-<?= $statusKeuangan['warna'] ?>">
        <strong>Status:</strong> <?= $statusKeuangan['teks'] ?>
    </div>

    <div class="row g-3 mb-4 text-center">
        <div class="col-md-4">
            <div class="card border-success">
                <div class="card-body">
                    <small class="text-muted">Total Pemasukan</small>
                    <h4 class="text-success mt-1">Rp <?= number_format($ringkasan['masuk'], 0, ',', '.') ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-danger">
                <div class="card-body">
                    <small class="text-muted">Total Pengeluaran</small>
                    <h4 class="text-danger mt-1">Rp <?= number_format($ringkasan['keluar'], 0, ',', '.') ?></h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-primary">
                <div class="card-body">
                    <small class="text-muted">Saldo Saat Ini</small>
                    <h4 class="text-primary mt-1">Rp <?= number_format($ringkasan['saldo'], 0, ',', '.') ?></h4>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white fw-semibold">Input Transaksi</div>
                <div class="card-body">
                    <?= $pesan ?>
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Makan siang">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jenis</label>
                            <select name="jenis" class="form-select">
                                <option value="Pengeluaran">Pengeluaran</option>
                                <option value="Pemasukan">Pemasukan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select">
                                <option value="Makanan">Makanan</option>
                                <option value="Transportasi">Transportasi</option>
                                <option value="Kuliah">Kuliah</option>
                                <option value="Pemasukan">Pemasukan</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nominal (Rp)</label>
                            <input type="number" name="nominal" class="form-control" placeholder="20000">
                        </div>
                        <button type="submit" name="simpan" class="btn btn-primary w-100">Simpan</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">Daftar Transaksi</span>
                    <form method="POST" class="m-0">
                        <button type="submit" name="reset" class="btn btn-sm btn-outline-light">Reset Semua</button>
                    </form>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th>Kategori</th>
                                <th>Jenis</th>
                                <th>Nominal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($listTransaksi)): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted">Belum ada transaksi.</td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; foreach ($listTransaksi as $idx => $row): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= $row['tanggal'] ?></td>
                                        <td><?= $row['keterangan'] ?></td>
                                        <td><?= $row['kategori'] ?></td>
                                        <td>
                                            <span class="badge bg-<?= $row['jenis'] === 'Pemasukan' ? 'success' : 'danger' ?>">
                                                <?= $row['jenis'] ?>
                                            </span>
                                        </td>
                                        <td>Rp <?= number_format($row['nominal'], 0, ',', '.') ?></td>
                                        <td>
                                            <a href="?hapus=<?= $idx ?>" class="btn btn-sm btn-danger">Hapus</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>