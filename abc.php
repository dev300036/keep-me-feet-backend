<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<?php
	session_start();
	include('config.php');
	if(isset($_POST["submit"])){
		$uname=$_POST["uname"];
		$pwd=$_POST["password"];
		
		$sql=mysqli_query($con,"SELECT * FROM user WHERE name='$uname' AND password='$pwd'");
		$result=mysqli_fetch_assoc($sql);
		if($result["name"] == $uname && $result["password"] == $pwd){
			$_SESSION["username"]=$uname;
			/*echo "<script language='javascript'>window.location.href='user/show.php';</script>";*/
			header("location: contact.php");
			
		}
		else{
			echo "Invalid user name and password";
		}
	}
?>