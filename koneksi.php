<?php
$host = 'localhost';
$user = 'root';
$pass = '';        
$db   = 'db_bukutamu'; 

$koneksi = new mysqli($host, $user, $pass, $db);
if ($koneksi->connect_error) {
    die('Koneksi DB gagal: ' . $koneksi->connect_error);
}
?>
