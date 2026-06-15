
<!DOCTYPE html>
<html lang="en">
	
<!-- Mirrored from nutrition.themeebit.com/about-us.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 08 Dec 2017 21:29:42 GMT -->
<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>NUTRITION : ABOUT US</title>
		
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
	<body>
		<div class="about">
			<!-- =================================================
						1. Start Header Area
			=================================================== -->
			<?php include 'header.php'; ?>
			<!-- =================================================
						1. End Header Area
			=================================================== -->
			
			<!-- =================================================
						2. Start Breadcrumb Area
			=================================================== -->
			<div class="breadcrumb_area">
				<div class="container">
					<div class="row">
						<div class="col-md-12">
							<div class="breadcrumb_content">
								<div class="breadcrumb_cell">
									<div class="breadcrumb_title">
										<h2>ABOUT US</h2>
									</div>
									<div class="breadcrumb_list">
										<ul>
											<li>
												<a href="index.php">Home</a>
											</li>
											<li class="current">
												About Us
											</li>
										</ul>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- =================================================
						2. End Breadcrumb Area
			=================================================== -->
			
			<!-- =================================================
						3. Start About Us Area
			=================================================== -->
			<div style="background-image:url(images/25.jpg); background-size:cover"> 
			<div class="abous_us_area">
				<div class="container">
					<div class="row">
						<div class="col-lg-6 col-sm-6 col-xs-12">
							<div class="about_img_total">
								<div class="about_us_img">
									<img src="assets/images/about-us.jpg" alt="abus">
								</div>
								<div class="about_us_desig">
									<a href="#">
										<h3>SURYA</h3>
										<span>Nutrition</span>
									</a>
								</div>
							</div>
						</div>
						<div class="col-lg-6 col-sm-6 col-xs-12">
							<div class="about_us_content">
								<p>Optimum Nutrition, Inc. (ON) is part of Glanbia, a leading international cheese and nutritional ingredients group. ON owns and operates two premium sports nutrition brands, Optimum Nutrition and American Body Building (A.B.B.). Together, these brands provide active adults around the world with a comprehensive line of powdered, bar, tablet, capsule and ready to drink products.</p>
								<p>Ultimate Nutrition was founded in 1979 by Victor H. Rubino. At the time Victor was one of the top amateur power lifters in the United States. Driven by a goal to become the best, Victor knew that supplements were the key to improving his performance through increased strength and faster recovery. Not satisfied with the current supplements that were available to him the 1970’s and being a biochemist himself, Victor decided to launch his own company Ultimate Nutrition. Victor’s goal was to create high quality, thoroughly researched products at an affordable price for everyone.</p>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- =================================================
						3. End About Us Area
			=================================================== -->
			
			<!-- =================================================
						4. Start Nutrotionist Area
			=================================================== -->
			<?php include 'commonfiles/config.php'; ?>
			<div class="nutritionist_area">
				<div class="container">
					<div class="section_title">
						<h2>nutritionist & dietitian</h2>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="nutrotionist_slider owl-carousel">
								<?php
									$select = mysqli_query($con,"SELECT * FROM user WHERE user_roleid='2'");
									while($result = mysqli_fetch_assoc($select)) {
							
								?>
								<div class="single_nutrotionist">
									<div class="nutrotionist_img">
										<img src="image/<?php echo $result['image']; ?>" alt="" height="300" width="300">
									</div>
									<div class="nutrotionist_detail">
										<div class="nutritionist_name">
											<a href="nutrotionist.php">
												<h3><?php echo $result['user_fname']; ?> <?php echo $result['user_lname']; ?></h3>
											</a>
											<span>Nutritionist</span>
										</div>
										
										
									</div>
								</div>
								<?php 
									}
								?>
							</div>
						</div>
					</div>
				</div>
			</div>
			</div>
			<!-- =================================================
						4. End Nutrotionist Area
			=================================================== -->
			
			
			
			
			<!-- =================================================
						7. Start Footer Area
			=================================================== -->
			<?php include 'commonfiles/footer.php'; ?>
			<!-- =================================================
						7. End Footer Area
			=================================================== -->
		</div>
		<!-- jquery -->
		<script src="assets/js/jquery-3.2.1.min.js"></script>
		
		<!-- bootstrap -->
		<script src="assets/js/bootstrap.min.js"></script>
		
		<!-- meanmenu -->
		<script src="assets/js/jquery.meanmenu.min.js"></script>
		
		<!-- bootstrap -->
		<script src="assets/js/owl.carousel.min.js"></script>
		
		<!--  Google map api  -->
		<script src="https://maps.googleapis.com/maps/api/js"></script>
		
		<!-- main -->
		<script src="assets/js/main.js"></script>
	</body>

<!-- Mirrored from nutrition.themeebit.com/about-us.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 08 Dec 2017 21:29:43 GMT -->
</html>