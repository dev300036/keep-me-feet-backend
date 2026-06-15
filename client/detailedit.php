<!DOCTYPE html>
<html lang="en">
	
<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>NUTRITION : Client Profile</title>
		
		<!-- fonts -->
		<link href="../https://fonts.googleapis.com/css?family=Nunito:300,300i,400,600,700|Quicksand:300,400,700" rel="stylesheet"> 
		
		<!-- themify icon -->
		<link href="../assets/css/themify-icons.css" rel="stylesheet">
		
		<!-- animate -->
		<link href="../assets/css/animate.css" rel="stylesheet">
		
		<!-- meanmenu -->
		<link href="../assets/css/meanmenu.min.css" rel="stylesheet">
		
		<!-- bootstrap -->
		<link href="../assets/css/bootstrap.min.css" rel="stylesheet">
		
		<!-- carousel -->
		<link href="../assets/css/owl.carousel.min.css" rel="stylesheet">
		
		<!-- fevicon-->
		<link rel="shortcut icon" type="image/png" href="../assets/images/fevicon.png">
		
		<!-- style -->
		<link href="../style.css" rel="stylesheet">
		
	</head>
	<body>
		<div class="nutritionist">
			<!-- =================================================
						1. Start Header Area
			=================================================== -->
			<?php include("../client/header.php"); ?>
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
										<h2>Client Profile</h2>
									</div>
									<div class="breadcrumb_list">
										<ul>
											<li>
												<a href="#">Home</a>
											</li>
											<li class="current">
												Client Profile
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
						3. Start Nutrotionist Area
			=================================================== -->
			<?php
		include("../commonfiles/config.php");
		if(isset($_POST["submit"])){
			$client_id=$_POST["client_id"];
	$age=$_POST["age"];
	$height=$_POST["height"];
	$weight=$_POST["weight"];
	$bldgrp=$_POST["bloodgroup"];
	$disease=$_POST["disease"];

	
		
	
	$update="UPDATE client SET user_age='$age',user_height='$height',user_weight='$weight',user_bloodgroup='$bldgrp',user_disease='$disease' WHERE client_id=$client_id";
	
	$abc=mysqli_query($con,$update);
	if($abc) {
		
		echo "<script language='javascript'>alert('Update Client Information...');
			window.location = 'detail.php';</script>";	
		
	}
	//header("location: index.php");
}
?>
<?php 
include("../commonfiles/config.php");
$ab=mysqli_query($con,"select * from client where client_id='".$_GET['id']."'");
	 $rd2=mysqli_fetch_assoc($ab);

?>

     
     
     
        <div class="container">
        <div class="spacer">
  		<div class="row register">
        
        <div class="col-lg-6 col-lg-offset-3 col-sm-6 col-sm-offset-3 col-xs-12 ">
        </br>
        <table border="0" width="500" align="center">
        <form action="" method="post" class="form-horizontal">
        <input class="form-control" name="client_id" type="hidden" value="<?php echo $rd2['client_id']; ?>"/>
        <tr>
<td><label>Age:</label></td>
        <td><input class="form-control" name="age" placeholder="Your Age" type="number" value="<?php echo $rd2['user_age']; ?>" required/></br></td>
        </tr>
<tr>
   <td><label>Height:</label></td>
     
		<td> <input class="form-control" name="height" placeholder="Height" type="text" value="<?php echo $rd2['user_height']; ?>" required /></br></td>
        </tr>
        <tr>
         <td><label>Weight:</label></td>

          <td><input class="form-control" name="weight" placeholder="Weight" type="text" value="<?php echo $rd2['user_weight']; ?>" required /></br></td>
          </tr>
  			<tr>
            <td><label>Blood Group:</label></td>
        
          
          <td> <input class="form-control" name="bloodgroup" placeholder="Blood Group" type="text" value="<?php echo $rd2['user_bloodgroup']; ?>" required /></br></td>
          </tr>
          <tr>
          <td><label>Disease:</label></td>

          <td> <textarea rows="6" class="form-control" placeholder="Disease" name="disease" required><?php echo $rd2['user_disease']; ?></textarea> 
          </br></td>
          </tr>
          </table>
            <center> <button type="submit" class="btn btn-success" name="submit"> Update Details</button>

          
</center>    
<br />
</div> </div> </div>
</div>   
		</form>		
				
			
			<!-- =================================================
						3. End Nutrotionist Area
			=================================================== -->
			
			<!-- =================================================
						4. Start Footer Area
			=================================================== -->
			<?php include("../commonfiles/footer.php"); ?>
    		<!-- =================================================
						4. End Footer Area
			=================================================== -->
		</div>
		<!-- jquery -->
		<script src="../assets/js/jquery-3.2.1.min.js"></script>
		
		<!-- bootstrap -->
		<script src="../assets/js/bootstrap.min.js"></script>
		
		<!-- bootstrap -->
		<script src="../assets/js/jquery.meanmenu.min.js"></script>
		
		<!-- bootstrap -->
		<script src="../assets/js/owl.carousel.min.js"></script>
		
		<!--  Google map api  -->
		<script src="https://maps.googleapis.com/maps/api/js"></script>
		
		<!-- main -->
		<script src="../assets/js/main.js"></script>
	</body>

</html>