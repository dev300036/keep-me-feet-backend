<!DOCTYPE html>
<html lang="en">
	
<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>NUTRITION : Package</title>
		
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
			<div style="background-image:url(../images/25.jpg); background-size:cover" ></div>
            <div class="breadcrumb_area">
				<div class="container">
					<div class="row">
						<div class="col-md-12">
							<div class="breadcrumb_content">
								<div class="breadcrumb_cell">
									<div class="breadcrumb_title">
										<h2>Profile</h2>
									</div>
									<div class="breadcrumb_list">
										<ul>
											<li>
												<a href="#">Home</a>
											</li>
											<li class="current">
												Profile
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
	$user_id=$_POST["user_id"];
	$address=$_POST["address"];
	
	$email=$_POST["E-Mail"];
	$contactno=$_POST["contactno"];
	
	
	
	$update = "UPDATE user SET user_address='$address',user_emailid='$email',user_contactno='$contactno' WHERE user_id=$user_id";
	
	$abc=mysqli_query($con,$update);
	if($abc) {
		
		echo "<script language='javascript'>alert('Profile Update Completed..');
			window.location = 'profile.php';</script>";	
		
	}
	//header("location:profile.php");
}
	
		
	
	
?>
<?php 
include("../commonfiles/config.php");
$ab=mysqli_query($con,"select * from user where user_id='".$_GET['id']."'");
	 $rd=mysqli_fetch_assoc($ab);

?>

     
     
     
        <div class="container">
        <div class="spacer">
  		<div class="row register">
        
        
        <div class="col-lg-6 col-lg-offset-3 col-sm-6 col-sm-offset-3 col-xs-12 ">
        
        </br>
        <table border="0" width="500" align="center">
        <form action="" method="post" class="form-horizontal" enctype="multipart/form-data">
        
 			<input class="form-control" name="user_id" type="hidden" value="<?php echo $rd['user_id']; ?>"/>    
            <tr>
           
<tr>
<td><label>Firts Name:</label></td>
       		<td><input class="form-control" name="fname" placeholder="firts name" type="text" value="<?php echo $rd['user_fname']; ?>" required /></br></td>
        </tr>
		
<tr>
<td><label>Last Name:</label></td>
       		<td><input class="form-control" name="lname" placeholder="last name" type="text" value="<?php echo $rd['user_lname']; ?>" required /></br></td>
        </tr>
<tr>
<td><label>Address:</label></td>
       		<td><textarea  class="form-control" placeholder="Address" name="address" required ><?php echo $rd['user_address']; ?></textarea> </br></td>
        </tr>
        <tr>
        <td><label>Email:</label></td>
       <td> <input class="form-control" name="email" placeholder="Enter email" type="email" value="<?php echo $rd['user_emailid']; ?>" required />
        </br></td>
        </tr>
        <tr>
        <td><label>Contact-No:</label></td>
       <td> <input class="form-control" name="contactno" placeholder="Contact no" type="number" value="<?php echo $rd['user_contactno']; ?>" required />
        </br></td>
        </tr>
            
   
    
    </table>
    <center> <button type="submit" class="btn btn-success" name="submit"> Update Profile </button>
	</center>
     </form>
    </div>
    </div>
    </div>
    
    
    </div>
    <br />
    <br/>
    
   		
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