<?php 
$host = 'localhost';
$username = 'root';
$pass = '';
$db = 'my_shop_db';
$conn = mysqli_connect($host,$username,$pass,$db) or die("Connection error " . mysqli_connect_error());
?>