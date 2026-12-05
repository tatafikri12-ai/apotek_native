<?php
$connection = mysqli_connect("localhost","root","","db_apotek");
if (!$connection) {
    die("connection failed : " . mysqli_connect_eror());
}