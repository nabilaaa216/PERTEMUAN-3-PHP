<?php
// proses simpan data
if (isset($_POST['simpan'])) { // ← hanya jalan kalau tombol 'Simpan' diklik
    $nama = $_POST['Nama_Pelanggan'];
    $alamat = $_POST['Alamat_Pelanggan'];
    $telepon = $_POST['No_Telp_Pelanggan'];

    $query = mysqli_query($koneksi, "INSERT INTO tb_pelanggan (Nama_Pelanggan, Alamat_Pelanggan, No_Telp_Pelanggan)
        VALUES ('$nama', '$alamat', '$telepon')");

    if ($query) {
        echo '<script>alert("Data berhasil disimpan"); location.href="?page=pelanggan";</script>';
    } else {
        echo '<script>alert("Gagal menyimpan data");</script>';
    }
}
?>

<div class="container-fluid px-4">
    <h1 class="mt-4">Tambah Pelanggan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Tambah Pelanggan</li>
    </ol>

    <a href="?page=pelanggan" class="btn btn-warning">Kembali</a>
    <hr>

    <form method="post">
        <table class="table table-bordered">
            <tr>
                <td width="200">Nama Pelanggan</td>
                <td width="1">:</td>
                <td><input class="form-control" type="text" name="Nama_Pelanggan" required></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td><textarea class="form-control" name="Alamat_Pelanggan" required></textarea></td>
            </tr>
            <tr>
                <td>No Telepon</td>
                <td>:</td>
                <td><input class="form-control" type="text" name="No_Telp_Pelanggan" required></td>
            </tr>
            <tr>
                <td></td><td></td>
                <td>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                    <button type="reset" class="btn btn-secondary">Cancel</button>
                </td>
            </tr>
        </table>
    </form>
</div>
