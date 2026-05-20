<?php

include 'koneksi.php';


$nomor_unik = $_GET['ID'];


$query = "SELECT * FROM siswa WHERE ID = $nomor_unik";
$data = mysqli_query($koneksi, $query);

$take = mysqli_fetch_assoc($data);
// echo $take['Nama']


?>


<form action="" method="post">
    <input type="text" name="nama" id="" value="<?php echo $take['nama'] ?>">
    <input type="text" name="kelas" id="" value="<?php echo $take['kelas'] ?>">
    <input type="text" name="nilai" id="" value="<?php echo $take['nilai'] ?>">
    <input type="text" name="asrama" id="" value="<?php echo $take['asrama'] ?>">
    <button type="submit" name="tombol">Submit</button>
</form>

<?php 
if (isset($_POST['tombol']))
    {
        echo "tombol sudah di klik";

        $nama = $_POST['nama'];
        $kelas = $_POST['kelas'];
        $nilai = $_POST['nilai'];
        $asrama = $_POST['asrama'];

        $query = "UPDATE siswa SET nama= '$nama', kelas= '$kelas', nilai='$nilai WHERE ID= $nomor_unik', asrama='$asrama'";
        
        mysqli_query($koneksi, $query);
        header('Location: index.php');
    }


?>