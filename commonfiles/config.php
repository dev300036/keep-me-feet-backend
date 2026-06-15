<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "wbll";


$con = mysqli_connect($host, $user, $password, $db);
if (!$con) {
	die("can not connect" . mysqli_connect_error());
}
?>