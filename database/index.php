<!DOCTYPE html>
<html>
<head>
   <title>Pendaftaran Siswa</title>
   <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <div class="card">
    <h2>Form Pendaftaran Siswa</h2>

    <form method="POST" action="proses.php">
      <div>
        <div class="label">Nama</div>
        <input type="text" name="nama" />
      </div>

      <div>
        <div class="label">NISN</div>
        <input type="text" name="nisn" />
      </div>

      <div>
        <div class="label">Jenis Kelamin</div>
        <select name="jk">
          <option>Laki-laki</option>
          <option>Perempuan</option>
        </select>
      </div>

      <div>
        <div class="label">Kelas</div>
        <input type="text" name="kelas" />
      </div>

      <div>
        <div class="label">Alamat</div>
        <textarea name="alamat"></textarea>
      </div>

      <div class="actions">
        <button type="submit">Simpan</button>
      </div>
    </form>
  </div>
</div>


</body>
</html>
