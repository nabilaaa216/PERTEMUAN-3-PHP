<div class="container-fluid px-4">
  <h1 class="mt-4">Pelanggan</h1>
  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Pelanggan</li>
  </ol>
  <a href="?page=tambah_pelanggan" class="btn btn-primary mb-3">Tambah Data</a>
  <hr>
  <table class="table table-bordered">
    
        <tr>
            <th>No</th>
            <th>Nama Pelanggan</th>
            <th>Alamat</th>
            <th>No Telepon</th>
            <th>Aksi</th>
        </tr>
      
        <?php
        $no = 1;
        $query = mysqli_query($koneksi, "SELECT * FROM tb_pelanggan");
        while ($data = mysqli_fetch_array($query)) { 
            ?>
            <tr>
                <td><?php echo $no; ?></td>
                <td><?php echo $data['Nama_Pelanggan']; ?></td>
                <td><?php echo $data['Alamat_Pelanggan']; ?></td>
                <td><?php echo $data['No_Telp_Pelanggan']; ?></td>
                <td>
                    <a href="?page=ubah_pelanggan&id=<?php echo $data['Id_Pelanggan']; ?>" class="btn btn-warning">Ubah</a>
                    <a href="?page=hapus_pelanggan&id=<?php echo $data['Id_Pelanggan']; ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</a>
                </td>
            </tr>
        <?php
        $no++;
    } 
    
    ?>
</table>
</div>
