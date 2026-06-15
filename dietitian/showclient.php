	 
<?php

include("../commonfiles/config.php");

$sql=mysqli_query($con,"SELECT * FROM user WHERE user_id='".$_GET['id']."'");
$res=mysqli_fetch_assoc($sql);
//extract($res);

?>

<!DOCTYPE html>
<html lang="en">
	
<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>NUTRITION : Dietitian Profile</title>
		
		<!-- fonts -->
		<link href="https://fonts.googleapis.com/css?family=Nunito:300,300i,400,600,700|Quicksand:300,400,700" rel="stylesheet"> 
		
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
			<?php include("header.php"); ?>
			<!-- =================================================
						1. End Header Area
			=================================================== -->
			
			<!-- =================================================
						2. Start Breadcrumb Area
			=================================================== -->
			<div style="background-image:url(../images/bmi-calc.jpg); background-size:cover" </div>
            <div class="breadcrumb_area">
				<div class="container">
					<div class="row">
						<div class="col-md-12">
							<div class="breadcrumb_content">
								<div class="breadcrumb_cell">
									<div class="breadcrumb_title">
										
									</div>
									<div class="breadcrumb_list">
										<ul>
											<li>
												<a href="profile.php">Profile</a>
											</li>
											<li class="current">
												client Profile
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
			<br />
             
           
                                <div class="nutritionist_area">
				<div class="container">
					
           <div class="row">
          
        <div class="col-md-5">
                                  <center> 	
                                  <div class="nutrotionist_img">
										<img src="../image/<?php echo $res['image'] ?>" width="200" height="150"/>
									</div></center><br />
                                    <?php 	
	 $show=mysqli_query($con,"select * from user where user_id='".$_GET['id']."'");
	 $result=mysqli_fetch_assoc($show) ?>
     <?php 
	 $s=mysqli_query($con,"select * from client where user_id='".$_GET['id']."'");
	 $r=mysqli_fetch_assoc($s) 
	 ?>
                                      <h3 class="profile-username text-center"><?php echo $result['user_fname']; ?></h3>

              <p class="text-muted text-center">Client</p>
              

              <ul class="list-group list-group-unbordered">
                <li class="list-group-item"=>
                
                  <b>Location</b> <a class="pull-right"><?php echo $result['user_address']; ?></a>
                </li>
                <li class="list-group-item">
                  <b>Email-Id</b> <a class="pull-right"> <?php echo $result['user_emailid']; ?></a>
                </li>
                <li class="list-group-item">
                  <b>Contact-no</b> <a class="pull-right"><?php echo $result['user_contactno']; ?></a>
                </li>
                
                <li class="list-group-item">
                  <b>Age</b> <a class="pull-right"><?php echo $r['user_age']; ?> </a>
                </li>
                <li class="list-group-item">
                  <b>Height</b> <a class="pull-right"><?php echo $r['user_height']; ?> </a>
                </li>
                 <li class="list-group-item">
                  <b>Weight</b> <a class="pull-right"><?php echo $r['user_weight']; ?> </a>
                </li>
                <li class="list-group-item">
                  <b>Blood Group</b> <a class="pull-right"><?php echo $r['user_bloodgroup']; ?> </a>
                </li>
                <li class="list-group-item">
                  <b>Disease</b> <a class="pull-right"><?php echo $r['user_disease']; ?> </a>
                </li>
              </ul>
              
     </center>
              </div>
              </div>

   
	</td> 
     
                                            </tbody>
											
        								</div>
									<br />	
                                   
								</div>
								</div>
</div>
   
								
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
