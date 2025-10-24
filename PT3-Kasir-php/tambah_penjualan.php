<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $id_pelanggan = $_POST['Id_Pelanggan'];
    $tgl = date('Y-m-d');
    $total = 0; // nanti dihitung otomatis saat tambah item
    echo "<script>console.log('ID Pelanggan: $id_pelanggan');</script>";

    $query = mysqli_query($koneksi, "INSERT INTO tb_penjualan (Tanggal_Penjualan, Id_Pelanggan, Total_Harga) 
    VALUES ('$tgl', '$id_pelanggan', '$total')");

    if ($query) {
        $id_baru = mysqli_insert_id($koneksi);
        echo "<script>alert('Penjualan baru berhasil dibuat'); location.href='index.php?page=detail_penjualan&id=$id_baru';</script>";
    } else {
        echo "<script>alert('Gagal membuat penjualan');</script>";
    }
}
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Tambah Penjualan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php?page=penjualan">Penjualan</a></li>
        <li class="breadcrumb-item active">Tambah Penjualan</li>
    </ol>

    <form method="post">
        <div class="form-group mb-3">
            <label for="Id_Pelanggan">Pilih Pelanggan</label>
            <select name="Id_Pelanggan" class="form-control" required>
                <option value="">-- Pilih Pelanggan --</option>
                <?php
                $pelanggan = mysqli_query($koneksi, "SELECT * FROM tb_pelanggan ORDER BY Nama_pelanggan ASC");
                while ($p = mysqli_fetch_assoc($pelanggan)) {
                    echo "<option value='{$p['Id_Pelanggan']}'>{$p['Nama_Pelanggan']} - {$p['No_Telp_Pelanggan']}</option>";
                }
                ?>
            </select>
        </div>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        <a href="index.php?page=penjualan" class="btn btn-secondary">Batal</a>
    </form>
</div>
