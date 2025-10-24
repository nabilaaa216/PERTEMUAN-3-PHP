<?php
// ubah_item_penjualan.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "koneksi.php";

// cek akses
if (!isset($_SESSION['tb_user'])) {
    header('Location: login.php');
    exit;
}

// ambil id detail dan id penjualan dari URL
$iddetail = isset($_GET['iddetail']) ? intval($_GET['iddetail']) : 0;
$id_penjualan = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($iddetail <= 0 || $id_penjualan <= 0) {
    echo "<script>alert('Data tidak valid'); location.href='index.php?page=detail_penjualan&id=$id_penjualan';</script>";
    exit;
}

// ambil data item yang akan diubah
$sql = "SELECT * FROM tb_detailpenjualan WHERE Id_Detail = $iddetail";
$res = mysqli_query($koneksi, $sql);
if (!$res || mysqli_num_rows($res) == 0) {
    echo "<script>alert('Item tidak ditemukan'); location.href='index.php?page=detail_penjualan&id=$id_penjualan';</script>";
    exit;
}
$item = mysqli_fetch_assoc($res);

// proses simpan update
if (isset($_POST['simpan'])) {
    $id_produk = intval($_POST['Id_Produk']);
    $jumlah = intval($_POST['Jumlah_Produk']);

    if ($id_produk > 0 && $jumlah > 0) {
        // update detail
        mysqli_query($koneksi, "UPDATE tb_detailpenjualan 
            SET Id_Produk = $id_produk, Jumlah_Produk = $jumlah 
            WHERE Id_Detail = $iddetail");

        // update total harga penjualan
        $produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT Harga_Produk FROM tb_produk WHERE Id_Produk = $id_produk"));
        $harga = $produk['Harga_Produk'];
        $subtotal = $harga * $jumlah;

        // hitung total baru dari semua item
        $qtot = "SELECT SUM(pr.Harga_Produk * d.Jumlah_Produk) AS total
                 FROM tb_detailpenjualan d
                 LEFT JOIN tb_produk pr ON d.Id_Produk = pr.Id_Produk
                 WHERE d.Id_Penjualan = $id_penjualan";
        $rtot = mysqli_fetch_assoc(mysqli_query($koneksi, $qtot));
        $total_baru = $rtot['total'];

        mysqli_query($koneksi, "UPDATE tb_penjualan SET Total_Harga = $total_baru WHERE Id_Penjualan = $id_penjualan");

        echo "<script>alert('Item berhasil diubah'); location.href='index.php?page=detail_penjualan&id=$id_penjualan';</script>";
        exit;
    } else {
        echo "<script>alert('Masukkan data yang valid'); location.href='index.php?page=ubah_item_penjualan&iddetail=$iddetail&id=$id_penjualan';</script>";
        exit;
    }
}
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Ubah Item Penjualan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php?page=penjualan">Penjualan</a></li>
        <li class="breadcrumb-item"><a href="index.php?page=detail_penjualan&id=<?php echo $id_penjualan; ?>">Detail Penjualan</a></li>
        <li class="breadcrumb-item active">Ubah Item</li>
    </ol>

    <form method="post">
        <div class="mb-3">
            <label>Pilih Produk</label>
            <select name="Id_Produk" class="form-control" required>
                <option value="">-- Pilih Produk --</option>
                <?php
                $produk = mysqli_query($koneksi, "SELECT * FROM tb_produk ORDER BY Nama_Produk ASC");
                while ($p = mysqli_fetch_assoc($produk)) {
                    $sel = ($p['Id_Produk'] == $item['Id_Produk']) ? 'selected' : '';
                    echo "<option value='{$p['Id_Produk']}' $sel>{$p['Nama_Produk']} - Rp" . number_format($p['Harga_Produk'],0,',','.') . "</option>";
                }
                ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="Jumlah_Produk" class="form-control" required min="1" value="<?php echo $item['Jumlah_Produk']; ?>">
        </div>

        <button type="submit" name="simpan" class="btn btn-primary">Simpan Perubahan</button>
        <a href="index.php?page=detail_penjualan&id=<?php echo $id_penjualan; ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>
