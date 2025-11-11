<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Form Mahasiswa</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <h2>FORM MAHASISWA</h2>
    <a href="tambah.php">+ TAMBAH DATA</a>
    <br><br>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Kode Mahasiswa</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php
        $no = 1;
        $data = mysqli_query($koneksi, "SELECT * FROM mahasiswa");
        while($d = mysqli_fetch_array($data)){
        ?>
        <tr>
            <td><?php echo $d['kode_mahasiswa']; ?></td>
            <td><?php echo $d['nama']; ?></td>
            <td><?php echo $d['nim']; ?></td>
            <td><?php echo $d['jurusan']; ?></td>
            <td><?php echo $d['alamat']; ?></td>
            <td>
                <a href="update.php?kode_mahasiswa=<?php echo $d['kode_mahasiswa']; ?>">EDIT</a> |
                <a href="delete.php?kode_mahasiswa=<?php echo $d['kode_mahasiswa']; ?>" onclick="return confirm('Yakin hapus data ini?')">HAPUS</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
