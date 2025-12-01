<?php
//include , require
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        $action = $_POST['action'];
        if ($action == 'update') {
            //update
            $id = $_POST['id'];
            $nama = $_POST['nama'];
            $email = $_POST['email'];
            $komentar = $_POST['komentar'];

            $query = "UPDATE tamu SET nama='$nama', email='$email', komentar='$komentar' WHERE id=$id";

            $sql = $koneksi->query($query);  //eksekusi query

            if ($sql) {
                header("Location: index.php");
                exit();
            } else {
                echo "Error updating record: " . mysqli_error($koneksi);
            }
        } elseif ($action == 'delete') {
            //delete
            $id = $_POST['id'];

            $query = "DELETE FROM tamu WHERE id=$id";

            $sql = $koneksi->query($query);  //eksekusi query

            if ($sql) {
                header("Location: index.php");
                exit();
            } else {
                echo "Error deleting record: " . mysqli_error($koneksi);
            }
        }
    } else {
        //insert
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        $komentar = $_POST['komentar'];

        $query = "INSERT INTO tamu(nama, email, komentar)
                    VALUES('$nama', '$email', '$komentar')";

        $sql = $koneksi->query($query);  //eksekusi query

        if ($sql) {
            header("Location: index.php");
            exit();
        } else {
            echo "Error inserting record: " . mysqli_error($koneksi);
        }
    }
} else {
    echo "Invalid request method.";
}
?>