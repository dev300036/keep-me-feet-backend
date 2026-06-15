
<!DOCTYPE html>
<html lang="en">
	
<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>NUTRITION : CONTACT US</title>
		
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
		<div class="contact">
			<!-- =================================================
						1. Start Header Area
			=================================================== -->
			<?php include("header.php"); ?>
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
										<h2>Contact Us</h2>
									</div>
									<div class="breadcrumb_list">
										<ul>
											<li>
												<a href="index.php">Home</a>
											</li>
											<li class="current">
												Contact Us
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
						4. Start Contact Area
			=================================================== -->
			<div style="background-image:url(images/25.jpg); background-size:cover" </div>
			<?php
		include("commonfiles\config.php");
		if(isset($_POST["submit"])){
	$email=$_POST["E-Mail"];
	$contactno=$_POST["contactno"];
	$msg=$_POST["message"];
	
	
	$sql = "INSERT INTO Inquiry(email_id,contact_no,message) VALUES('$email','$contactno','$msg')";
	
	$abc=mysqli_query($con,$sql);
	if($abc) {
		
		echo "<script language='javascript'>alert('Your Inquiry submitted successfully..');
			window.location = 'contact.php';</script>";	
		
	}
	//header("location: index.php");
}
?>

     
     
     
        <div class="container">
        <div class="spacer">
  		<div class="row register">
        
        <div class="col-lg-6 col-lg-offset-3 col-sm-6 col-sm-offset-3 col-xs-12 ">
        </br>
        <form action="" method="post" class="form-horizontal">
        <div class="h2" align="center">Inquiry</div><br /> 
       
		 
          
           <input class="form-control" name="E-Mail" placeholder="E-Mail" type="email" value="" required /></br>
           
            
             <input class="form-control" name="contactno" placeholder="contactno" type="text" value=""  maxlength="10"   required="required"/></br>
              <textarea rows="6" class="form-control" placeholder="Message" name="message" required></textarea> </br>
             <center> <button type="submit" class="btn btn-success" name="submit">Send Message</button>
             
             
             </center><br />
             
             </form>
             </div>
             </div></div></div>
     
			<!-- =================================================
						4. End Contact Area
			=================================================== -->
			
			<!-- =================================================
						5. Start Footer Area
			=================================================== -->
			<?php include("commonfiles/footer.php"); ?>
			<!-- =================================================
						5. End Footer Area
			=================================================== -->
		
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

</html>
	