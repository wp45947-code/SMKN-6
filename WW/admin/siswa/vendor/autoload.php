<?php
include "../../config/database.php";

if (isset($_POST['simpan'])) {

    $file = $_FILES['file_csv']['tmp_name'];

    if (($handle = fopen($file, "r")) !== FALSE) {

        fgetcsv($handle); // skip header

        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $nama    = $data[0];
            $kelas   = $data[1];
            $jurusan = $data[2];

            mysqli_query($conn, "INSERT INTO siswa (nama, kelas, jurusan)
                                 VALUES ('$nama','$kelas','$jurusan')");
        }

        fclose($handle);
        header("Location: index.php?status=berhasil");
        exit;
    }
}
?>
