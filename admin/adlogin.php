<?php
session_start();
$id="niral@gmail.com";
$pass="12598";
if(isset($_POST["id"]) && isset($_POST["pass"])){
	if($_POST["id"] === $id && $_POST["pass"]===$pass){
		
		$_SESSION["inloggedin"]=true;
		header("location:profile.php");
		exit;
	}
	else{
		$wrong="Bad Id and password,the system could not log you in";}
}
?>