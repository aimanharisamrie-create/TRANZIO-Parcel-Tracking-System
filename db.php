<?php
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'tranzio_db';


$mysqli = mysqli_connect($host, $username, $password, $dbname);
if ($mysqli->connect_errno) {
    die('DB connect failed: ' . $mysqli->connect_error);
}

?>