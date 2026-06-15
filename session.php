<?php
session_start();
if(empty($_SESSION["user_emailid"])){
	header("location:../index.php");
	}


?>