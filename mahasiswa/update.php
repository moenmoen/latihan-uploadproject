<?php
include 'koneksi.php';
$kode_mahasiswa = $_GET['kode_mahasiswa'];
$data = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE kode_mahasiswa='$kode_mahasiswa'");
while($d = mysqli_fetch_array($data)){
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>EDIT DATA MAHASISWA</h2>
    <a href="index.php">KEMBALI</a>
    <br><br>

    <form method="post" action="ubah.php">
        <input type="hidden" name="kode_mahasiswa" value="<?php echo $d['kode_mahasiswa']; ?>">

        <table>
            <tr>
                <td><strong>Kode Mahasiswa</strong></td>
                <td><?php echo $d['kode_mahasiswa']; ?></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td><input type="text" name="nama" value="<?php echo $d['nama']; ?>"></td>
            </tr>
            <tr>
                <td>NIM</td>
                <td><input type="number" name="nim" value="<?php echo $d['nim']; ?>"></td>
            </tr>
            <tr>
                <td>Jurusan</td>
                <td><input type="text" name="jurusan" value="<?php echo $d['jurusan']; ?>"></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><input type="text" name="alamat" value="<?php echo $d['alamat']; ?>"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" value="SIMPAN"></td>
            </tr>
        </table>
    </form>
</body>
</html>
<?php } ?>
