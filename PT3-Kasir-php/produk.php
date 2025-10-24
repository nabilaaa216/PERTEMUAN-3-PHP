<div class="container-fluid px-4">
  <h1 class="mt-4">Produk</h1>
  <ol class="breadcrumb mb-4">
    <li class="breadcrumb-item active">Produk</li>
  </ol>
  <a href="?page=tambah_produk" class="btn btn-primary mb-3">Tambah Data</a>
  <hr>
  <table class="table table-bordered">
      <tr>
          <th>No</th>
          <th>Nama Produk</th>
          <th>Harga</th>
          <th>Stok</th>
          <th>Aksi</th>
      </tr>
      <?php
      $no = 1;
      $query = mysqli_query($koneksi, "SELECT * FROM tb_produk");
      while ($data = mysqli_fetch_array($query)) { 
      ?>
      <tr>
          <td><?php echo $no; ?></td>
          <td><?php echo $data['Nama_Produk']; ?></td>
          <td><?php echo $data['Harga_Produk']; ?></td>
          <td><?php echo $data['Stok_Produk']; ?></td>
          <td>
              <a href="?page=ubah_produk&id=<?php echo $data['Id_Produk']; ?>" class="btn btn-warning">Ubah</a>
              <a href="?page=hapus_produk&id=<?php echo $data['Id_Produk']; ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">Hapus</a>
          </td>
      </tr>
      <?php
      $no++;
      } 
      ?>
  </table>
</div>