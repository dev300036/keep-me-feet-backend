<?php
session_start();
include("../commonfiles/config.php");
if($_SESSION['name'] || $_SESSION['user_password']){
$sql=mysqli_query($con,"SELECT * FROM user WHERE user_id='".$_SESSION['user_id']."'");
$result=mysqli_fetch_assoc($sql);
extract($result);

}else
{
header("location:../login.php");	
	
}

?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<header class="header_area">
				<div class="container">
					<div class="row">
						<div class="col-lg-2 col-md-2 col-sm-2">
							<div class="header_logo">
								<a href="index.php">
									<img src="../assets/images/head-logo.png" alt="logo">
								</a>
							</div>
						</div>
						<div class="col-lg-10 col-md-10 col-sm-10">
							<div class="nav_right">
								<nav class="mainmenu">
									<ul>
                                    	
										<li class="current">
											<a href="profile.php">Profile</a>
											
										</li>
                                        <li>
                                        	<a href="package.php">Package</a>
                                        </li>
                                        
                                        
                                        
                                        <li>
                                        	<a href="detail.php">Personal Detail</a>
                                        	
                                        </li>	
                                        <li>
                                        	<a href="payment.php">Payment</a>
                                        </li>		
                                        <li>
                                        	<a href="../logout.php">Log Out</a>
                                        </li>						
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="mobile_menu">
					<div class="container">
						<div class="row">
							<div class="col-xs-12">
								<div class="mobile_mean_logo">
									<a href="index.php">
										<img src="assets/images/head-logo.png" alt="">
									</a>
								</div>
								<div class="mobile_mean_menu">
									<ul>
                                    	<li class="current">
											<a href="../index.php">Home</a>
											
										</li>
										<li>
											<a href="package.php">Package</a>
											
										</li>
										<li>
                                        	<a href="report.php"> Report</a>
                                        </li>
                                        <li>
                                        	<a href="detail.php">Add Detail</a>
                                        </li>
                                        <li>
                                        	<a href="payment.php">Payment</a>
                                        </li>		
                                        <li>
                                        	<a href="../logout.php">Log Out</a>
                                        </li>	
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
			</header>
</body>
</html>