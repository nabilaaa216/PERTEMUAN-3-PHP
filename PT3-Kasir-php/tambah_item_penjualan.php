<?php
include "koneksi.php";

$id_penjualan = isset($_GET['id']) ? intval($_GET['id']) : 0;

// proses simpan item
if (isset($_POST['simpan'])) {
    $id_produk = intval($_POST['Id_Produk']);
    $jumlah = intval($_POST['Jumlah_Produk']);  // pastikan jadi integer

    if ($id_produk > 0 && $jumlah > 0) {
        // ambil harga produk
        $produk = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT Harga_Produk FROM tb_produk WHERE Id_Produk = $id_produk"));
        $harga = $produk['Harga_Produk'];
        $subtotal = $harga * $jumlah;

        // Ambil harga produk
        $qproduk = mysqli_query($koneksi, "SELECT Harga_Produk FROM tb_produk WHERE Id_Produk = '$id_produk'");
        $data_produk = mysqli_fetch_assoc($qproduk);
        $harga = $data_produk['Harga_Produk'];

        // Hitung subtotal
        $sub_total = $harga * $jumlah;

        // Simpan ke detail penjualan
        mysqli_query($koneksi, "INSERT INTO tb_detailpenjualan (Id_Penjualan, Id_Produk, Jumlah_Produk, Sub_Total)
        VALUES ('$id_penjualan', '$id_produk', '$jumlah', '$sub_total')");


        // update total harga di tb_penjualan
        mysqli_query($koneksi, "UPDATE tb_penjualan 
            SET Total_Harga = Total_Harga + $subtotal 
            WHERE Id_Penjualan = $id_penjualan");

        echo "<script>alert('Produk berhasil ditambahkan'); location.href='index.php?page=detail_penjualan&id=$id_penjualan';</script>";
        exit;
    } 
    else {
        echo "<script>alert('Pilih produk dan masukkan jumlah yang valid'); location.href='index.php?page=tambah_item_penjualan&id=$id_penjualan';</script>";
        exit;
    }
}
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Tambah Item Penjualan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="index.php?page=penjualan">Penjualan</a></li>
        <li class="breadcrumb-item active">Tambah Item</li>
    </ol>

    <form method="post">
        <div class="mb-3">
            <label>Pilih Produk</label>
            <select name="Id_Produk" class="form-control" required>
                <option value="">-- Pilih Produk --</option>
                <?php
                $produk = mysqli_query($koneksi, "SELECT * FROM tb_produk ORDER BY Nama_Produk ASC");
                while ($p = mysqli_fetch_assoc($produk)) {
                    echo "<option value='{$p['Id_Produk']}'>{$p['Nama_Produk']} - Rp" . number_format($p['Harga_Produk'], 0, ',', '.') . "</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="Jumlah_Produk" class="form-control" required min="1">
        </div>
        <button type="submit" name="simpan" class="btn btn-primary">Tambah</button>
        <a href="index.php?page=detail_penjualan&id=<?php echo $id_penjualan; ?>" class="btn btn-secondary">Kembali</a>
    </form>
</div>
