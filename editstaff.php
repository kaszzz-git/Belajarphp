<?php
    echo "halaman edit staff";

    include 'koneksi.php';  

    $nomorlangka = $_GET['id'];

    $query = "SELECT * FROM staff WHERE ID = $nomorlangka";
    $data = mysqli_query($koneksi, $query);

    $take = mysqli_fetch_assoc($data);


    if (isset($_POST['tombol']))
    {
        echo "tombol sudah di klik";

        $nama = $_POST['nama'];
        $jabatan = $_POST['jabatan'];
        $alamat = $_POST['alamat'];

        $query = "UPDATE staff SET nama= '$nama', jabatan= '$jabatan', alamat='$alamat' WHERE id= $nomorlangka";
        
        mysqli_query($koneksi, $query);
        header('Location: staff.php');
    }



?>

<form action="" method="post">
    <input type="text" name="nama" id="" value="<?php echo $take['nama'] ?>">
    <input type="text" name="jabatan" id="" value="<?php echo $take['jabatan'] ?>">
    <input type="text" name="alamat" id="" value="<?php echo $take['alamat'] ?>">
    <button type="submit" name="tombol">Submit</button>
</form>