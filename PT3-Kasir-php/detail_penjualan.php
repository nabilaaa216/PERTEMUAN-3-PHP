<?php
// detail_penjualan.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "koneksi.php";

// cek akses
if (!isset($_SESSION['tb_user'])) {
    header('Location: login.php');
    exit;
}

// ambil id penjualan dari URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo "<script>alert('ID penjualan tidak valid'); location.href='index.php?page=penjualan';</script>";
    exit;
}

// ambil data penjualan + nama pelanggan
$sql = "SELECT p.*, c.Nama_Pelanggan
        FROM tb_penjualan p
        LEFT JOIN tb_pelanggan c ON p.Id_Pelanggan = c.Id_Pelanggan
        WHERE p.Id_Penjualan = $id";
$res = mysqli_query($koneksi, $sql);
if (!$res || mysqli_num_rows($res) == 0) {
    echo "<script>alert('Data penjualan tidak ditemukan'); location.href='index.php?page=penjualan';</script>";
    exit;
}
$pen = mysqli_fetch_assoc($res);

// ambil detail produk pada penjualan
$qdet = "SELECT d.*, pr.Nama_Produk, pr.Harga_Produk
         FROM tb_detailpenjualan d
         LEFT JOIN tb_produk pr ON d.Id_Produk = pr.Id_Produk
         WHERE d.Id_Penjualan = $id";
$rdet = mysqli_query($koneksi, $qdet);

// hitung total dari detail (jika total disimpan di tb_penjualan gunakan itu, ini cek)
$total_from_details = 0;
$details = [];
while ($row = mysqli_fetch_assoc($rdet)) {
    $row['Sub_Total'] = (float)$row['Jumlah_Produk'] * (float)$row['Harga_Produk'];
    $total_from_details += $row['Sub_Total'];
    $details[] = $row;
}
?>
<div class="container-fluid px-4">
    <h1 class="mt-4">Detail Penjualan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php?page=penjualan">Penjualan</a></li>
        <li class="breadcrumb-item active">Detail Penjualan #<?php echo $pen['Id_Penjualan']; ?></li>
    </ol>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>ID:</strong> <?php echo $pen['Id_Penjualan']; ?></p>
            <p><strong>Tanggal:</strong> <?php echo $pen['Tanggal_Penjualan']; ?></p>
            <p><strong>Pelanggan:</strong> <?php echo $pen['Nama_Pelanggan'] ?: '-'; ?></p>
            <p><strong>Total (tb_penjualan):</strong> Rp <?php echo number_format($pen['Total_Harga'],0,',','.'); ?></p>
            <p><strong>Total (hitung detail):</strong> Rp <?php echo number_format($total_from_details,0,',','.'); ?></p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            Daftar Item
            <a href="index.php?page=tambah_item_penjualan&id=<?php echo $id; ?>" class="btn btn-sm btn-primary float-end">Tambah Item</a>
        </div>
        <div class="card-body">
            <?php if (count($details) === 0): ?>
                <div class="alert alert-warning">Belum ada item untuk penjualan ini.</div>
            <?php else: ?>
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; foreach ($details as $d): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($d['Nama_Produk']); ?></td>
                            <td>Rp <?php echo number_format($d['Harga_Produk'],0,',','.'); ?></td>
                            <td><?php echo $d['Jumlah_Produk']; ?></td>
                            <td>Rp <?php echo number_format($d['Sub_Total'],0,',','.'); ?></td>
                            <td>
                                <a href="index.php?page=ubah_item_penjualan&iddetail=<?php echo $d['Id_Detail']; ?>&id=<?php echo $id; ?>" class="btn btn-sm btn-warning">Ubah</a>
                                <a href="hapus_detail.php?iddetail=<?php echo $d['Id_Detail']; ?>&id=<?php echo $id; ?>" onclick="return confirm('Hapus item ini?')" class="btn btn-sm btn-danger">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <div class="mt-3">
        <a href="index.php?page=penjualan" class="btn btn-secondary">Kembali</a>
        <!-- tombol hapus penjualan -->
        <a href="hapus_penjualan.php?id=<?php echo $id; ?>" onclick="return confirm('Hapus seluruh penjualan ini beserta item?')" class="btn btn-danger">Hapus Penjualan</a>
        
    </div>
</div>
