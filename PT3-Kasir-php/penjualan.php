<div class="container-fluid px-4">
    <h1 class="mt-4">Data Penjualan</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Penjualan</li>
    </ol>

    <a href="?page=tambah_penjualan" class="btn btn-primary mb-3">Tambah Penjualan</a>

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Nama Pelanggan</th>
            <th>Total Harga</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $query = mysqli_query($koneksi, "
            SELECT p.*, c.Nama_Pelanggan 
            FROM tb_penjualan p 
            LEFT JOIN tb_pelanggan c ON p.Id_Pelanggan = c.Id_Pelanggan
            ORDER BY p.Id_Penjualan DESC
        ");
        while ($data = mysqli_fetch_array($query)) {
        ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $data['Tanggal_Penjualan']; ?></td>
                <td><?= $data['Nama_Pelanggan']; ?></td>
                <td>Rp <?= number_format($data['Total_Harga'], 0, ',', '.'); ?></td>
                <td>
                    <a href="?page=detail_penjualan&id=<?= $data['Id_Penjualan']; ?>" class="btn btn-info btn-sm">Detail</a>
                    <a href="?page=hapus_penjualan&id=<?= $data['Id_Penjualan']; ?>" onclick="return confirm('Yakin hapus data ini?')" class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</div>
