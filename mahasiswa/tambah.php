=<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>crud</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>FORM MAHASISWA</h2>
    <br>
    <a href="index.php"> KEMBALI</a>
    <br>
    <br>
    <h3> TAMBAH DATA MAHASISWA</h3>
    <form method="post" action="tambah_aksi.php">
        <table>
            <tr>
                <td> Kode Mahasiswa </td>
                <td><input type="text" name="kode mahasiswa"></td>
            </tr>
            <tr>
                <td> Nama </td>
                <td><input type="text" name="nama"></td>
            </tr>
            <tr>
                <td> NIM </td>
                <td> <input type="number" name="nim"> </td>
            </tr>
            <tr>
                <td> Jurusan </td>
                <td><input type="text" name="jurusan"></td>
            </tr>
            <tr>
                <td> Alamat </td>
                <td><input type="text" name="alamat"></td>
            </tr>
                <td><input type="Submit" value="submit"></td>
        </table>
    </form>  
</body>
</html>