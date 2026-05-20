<?php
$koneksi = mysqli_connect("localhost", "root", "", "sekolah");

if($koneksi) {
    echo "koneksi berhasil";
} else {
    echo "koneksi gagal";
}

?>