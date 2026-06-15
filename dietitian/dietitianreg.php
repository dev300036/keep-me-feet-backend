<!DOCTYPE html>
<html lang="en">
	
<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>NUTRITION : Dietitian Registration</title>
		
		<!-- fonts -->
		<link href="https://fonts.googleapis.com/css?family=Nunito:300,300i,400,600,700|Quicksand:300,400,700" rel="stylesheet" type="text/css"> 
		
		<!-- themify icon -->
		<link href="..\assets/css/themify-icons.css" rel="stylesheet">
		
		<!-- animate -->
		<link href="..\assets/css/animate.css" rel="stylesheet">
		
		<!-- meanmenu -->
		<link href="..\assets/css/meanmenu.min.css" rel="stylesheet">
		
		<!-- bootstrap -->
		<link href="..\assets/css/bootstrap.min.css" rel="stylesheet">
		
		<!-- carousel -->
		<link href="..\assets/css/owl.carousel.min.css" rel="stylesheet">
		
		<!-- fevicon-->
		<link rel="shortcut icon" type="image/png" href="..\assets/images/fevicon.png">
		
		<!-- style -->
		<link href="..\style.css" rel="stylesheet">	
	</head>
	<body>
		<div class="contact">
			<!-- =================================================
						1. Start Header Area
			=================================================== -->

			<?php include("..\commonfiles\header.php"); ?>	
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
										<h2>Sign Up</h2>
									</div>
									<div class="breadcrumb_list">
										<ul>
											<li>
												<a href="../index.php">Home</a>
											</li>
											<li class="current">
												Sign Up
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
						3. Start Subscribe Area
			=================================================== -->
			
			<!-- =================================================
						3. End Subscribe Area
			=================================================== -->
			
			<!-- =================================================
						4. Start Contact Area
			=================================================== -->
  	 <?php
		include("..\commonfiles\config.php");
		if(isset($_POST["submit"])){
		$desc=$_POST["description"];
	
		
	
	$sql = "INSERT INTO dietitian(description) VALUES('$desc')";
	
	mysqli_query($con,$sql);
	//header("location: index.php");
}
?>

     
     
     
        <div class="container">
        <div class="spacer">
  		<div class="row register">
        
        <div class="col-lg-6 col-lg-offset-3 col-sm-6 col-sm-offset-3 col-xs-12 ">
        </br>
        <form action="" method="post" class="form-horizontal">
        
          
          <textarea rows="6" class="form-control" placeholder="Description" name="description" required="required"></textarea> </br>
          
           
          
             <center> <button type="submit" class="btn btn-success" name="submit"> Sign Up </button>
			             
             </center>
             
             </form>
             
              
    
        	<!-- =================================================
						4. End Contact Area
			=================================================== -->
			
			<!-- =================================================
						5. Start Footer Area
			=================================================== -->
           	<?php include("..\commonfiles/footer.php"); ?>	
			<!-- =================================================
						5. End Footer Area
			=================================================== -->
		</div>
		<!-- jquery -->
		<script src="..\assets/js/jquery-3.2.1.min.js"></script>
		
		<!-- bootstrap -->
		<script src="..\assets/js/bootstrap.min.js"></script>
		
		<!-- meanmenu -->
		<script src="..\assets/js/jquery.meanmenu.min.js"></script>
		
		<!-- bootstrap -->
		<script src="..\assets/js/owl.carousel.min.js"></script>
		
		<!--  Google map api  -->
		<script src="https://maps.googleapis.com/maps/api/js"></script>
		
		<!-- main -->
		<script src="..\assets/js/main.js"></script>
	</body>


</html>