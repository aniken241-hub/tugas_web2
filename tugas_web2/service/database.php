<?php

$hostname = "localhost";
$username = "root";
$password = "";
$database_name = "tugas_web2";

$db = mysqli_connect($hostname, $username, $password, $database_name);

if($db->connect_error) {
    echo "koneksi database rusak";
    die("error!");
}
?>