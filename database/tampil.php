<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Data Siswa</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <div class="card">
    <h2>Data Siswa</h2>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NISN</th>
            <th>Gender</th>
            <th>Kelas</th>
            <th>Alamat</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          $data = mysqli_query($koneksi, "SELECT * FROM siswa");

          while ($d = mysqli_fetch_array($data)) {
          ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama']; ?></td>
            <td><?= $d['nisn']; ?></td>
            <td><?= $d['jenis_kelamin']; ?></td>
            <td><?= $d['kelas']; ?></td>
            <td><?= $d['alamat']; ?></td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>

  </div>
</div>

</body>
</html>

