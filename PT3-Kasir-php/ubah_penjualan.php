<?php
// ubah_penjualan.php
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
$id_penjualan = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id_penjualan <= 0) {
    echo "<script>alert('ID penjualan tidak valid'); location.href='index.php?page=penjualan';</script>";
    exit;
}

// ambil data penjualan
$sql = "SELECT * FROM tb_penjualan WHERE Id_Penjualan = $id_penjualan";
$res = mysqli_query($koneksi, $sql);
if (!$res || mysqli_num_rows($res) == 0) {
    echo "<script>alert('Data penjualan tidak ditemukan'); location.href='index.php?page=penjualan';</script>";
    exit;
}
$penjualan = mysqli_fetch_assoc($res);

// proses simpan update
if (isset($_POST['simpan'])) {
    $id_pelanggan = intval($_POST['Id_Pelanggan']);
    mysqli_query($koneksi, "UPDATE tb_penjualan SET Id_Pelanggan = $id_pelanggan WHERE Id_Penjualan = $id_penjualan");
    echo "<script>alert('Penjualan berhasil diubah'); location.href='index.php?page=detail_penjualan&id=$id_penjualan';</script>";
    exit;
}

// ambil daftar pelanggan
$pelanggan_res = mysqli_query($koneksi, "SELECT * FROM tb_pelanggan ORDER BY Nama_Pelanggan ASC");
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Ubah Penjualan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php?page=penjualan">Penjualan</a></li>
        <li class="breadcrumb-item active">Ubah Penjualan #<?php echo $id_penjualan; ?></li>
    </ol>

    <form method="post">
        <div class="mb-3">
            <label>Pilih Pelanggan</label>
            <select name="Id_Pelanggan" class="form-control" required>
                <option value="">-- Pilih Pelanggan --</option>
                <?php
                while ($p = mysqli_fetch_assoc($pelanggan_res)) {
                    $sel = ($p['Id_Pelanggan'] == $penjualan['Id_Pelanggan']) ? 'selected' : '';
                    echo "<option value='{$p['Id_Pelanggan']}' $sel>{$p['Nama_Pelanggan']}</option>";
                }
                ?>
            </select>
        </div>

        <button type="submit" name="simpan" class="btn btn-primary">Simpan Perubahan</button>
        <a href="index.php?page=detail_penjualan&id=<?php echo $id_penjualan; ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>
