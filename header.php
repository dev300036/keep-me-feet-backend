<?php
// Start output buffering
ob_start();

// Start the session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include necessary configuration
include "commonfiles/config.php";
?>
<!DOCTYPE html>
<html lang="en">
	
<!-- Mirrored from nutrition.themeebit.com/index.php by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 08 Dec 2017 21:27:40 GMT -->
<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>NUTRITION : HOME ONE</title>
		
		<!-- fonts -->
		<link href="https://fonts.googleapis.com/css?family=Nunito:300,300i,400,600,700|Quicksand:300,400,700" rel="stylesheet"> 
		
		<!-- themify icon -->
		<link href="assets/css/themify-icons.css" rel="stylesheet">
		
		<!-- animate -->
		<link href="assets/css/animate.css" rel="stylesheet">
		
		<!-- meanmenu -->
		<link href="assets/css/meanmenu.min.css" rel="stylesheet">
		
		<!-- bootstrap -->
		<link href="assets/css/bootstrap.min.css" rel="stylesheet">
		
		<!-- carousel -->
		<link href="assets/css/owl.carousel.min.css" rel="stylesheet">
		
		<!-- fevicon-->
		<link rel="shortcut icon" type="image/png" href="assets/images/fevicon.png">
		
		<!-- style -->
		<link href="style.css" rel="stylesheet">
	</head>
	<style>
		
#login{
	margin-right:-80px;
	margin-left: 50px;
}
		
		
	</style>
	<body>
		<div class="home1">
			<!-- =================================================
						1. Start Header Area
			=================================================== -->
			<header class="header_area">
				<div class="container">
					<div class="row">
						<div class="col-lg-2 col-md-2 col-sm-2">
							<div class="header_logo">
								<a href="index.php">
									<img src="assets/images/head-logo.png" alt="logo">
								</a>
							</div>
						</div>
						<div class="col-lg-9 col-md-9 col-sm-9">
							<div class="nav_right">
								<nav class="mainmenu">
									<ul>
										<li class="current">
											<a href="index.php">Home</a>
											<ul class="dropdown">
												<li><a href="index.php" style="padding:20px;">Home One</a></li>
												<li><a href="index2.php">Home Two</a></li>
											</ul>
										</li>
										<li>
											<a href="nutritionist.php">Nutritionist & Dietitian</a>
										</li>
										<li>
											<a href="#">Pages</a>
											<ul class="dropdown">
												<li><a href="about-us.php" style="padding:20px;">About Us</a></li>
												<li><a href="healthy-reciepe.php" style="padding:20px;">Healthy Reciepe</a></li>
												<li><a href="contact.php" style="padding:20px;">Contact</a></li>
												<li><a href="error.php">Error</a></li>
											</ul>
										</li>
										<li>
											<a>Free Diet Plan</a>
											<ul class="dropdown">
												<li><a href="blog2.php" style="padding:20px;">Blog One</a></li>
												<li><a href="blog3.php" style="padding:20px;">Blog Two</a></li>
												<li><a href="blog4.php" style="padding:20px;">Blog Three</a></li>
												<li><a href="blog5.php" style="padding:20px;">Blog Four</a></li>
												<!-- <li><a href="blog5.php" style="padding:20px;">Blog Five</a></li> -->
												<li><a href="single-blog.php">Blog Detail</a></li>
											</ul>
										</li>
										<li>
											<a href="contact.php">Contact</a>
										</li>
									</ul>
								</nav>
								<div class="search_bar">
									<span class="ti-search"></span>
									<form action="https://www.google.com/search" method="GET" class="search_hover">
										<input type="search" placeholder="search....">
										<button type="submit" class="ti-search"></button>
									</form>
									</div>
									<?php 
	
									if (isset($_SESSION['user_id']))
									{
											$data = $_SESSION['name'];
											$data2 = isset($_SESSION['user_roleid']) ? $_SESSION['user_roleid'] : '';
										
										if($data2 == '1')
										{
											echo "<a href='client/profile.php' class='btn btn-warning'id='login'>$data</a>"; 
										}
									    else{
											
											echo "<a href='dietitian/profile.php' class='btn btn-warning'id='login'>$data</a>";
										 }
										
										 
									}
								
									else {
										
									echo "<a href='login.php' class='btn btn-warning'id='login'>Login</a>";
									 }
								
									 ?>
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
										<li>
											<a href="index.php">Home</a>
											<ul>
												<li>
													<a href="index.php">Home One</a>
												</li>
												<li>
													<a href="index2.php">Home Two</a>
												</li>
											</ul>
										</li>
										<li>
											<a href="about-us.php">About</a>
										</li>
										<li>
											<a href="blog.php">Blog</a>
											<ul>
												<li>
													<a href="blog1.php">Blog One</a>
												</li>
												<li>
													<a href="blog2.php">Blog Two
</a>
												</li>
												<li>
													<a href="blog3.php">Blog Three</a>
												</li>
												<li>
													<a href="blog4.php">Blog Four</a>
												</li>
												<li>
													<a href="blog5.php">Blog Five</a>
												</li>
												<li>
													<a href="blog6.php">Blog Detail</a>
												</li>
											</ul>
										</li>
										<li>
											<a href="contact.php">Contact</a>
										</li>
										<li>
											<a href="#">Pages</a>
											<ul>
												<li>
													<a href="about-us.php">About Us</a>
												</li>
												<li>
													<a href="/nutritionist.php">Nutrotionist</a>
												</li>
												<li>
													<a href="healthy-reciepe.php">Healthy Reciepe</a>
												</li>
				
												<li>
													<a href="contact.php">Contact</a>
												</li>
												<li>
													<a href="error.php">Error</a>
												</li>
												<li>
													<a href="login.php">Login</a>
												</li>
											</ul>
										</li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
			</header> 
			<?php
// Flush the output buffer
ob_end_flush();
?>