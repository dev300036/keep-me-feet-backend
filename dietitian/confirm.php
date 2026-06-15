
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
			<?php include("header.php"); ?>
			<!-- =================================================
						1. End Header Area
			=================================================== -->
			
			<!-- =================================================
						2. Start Breadcrumb Area
			=================================================== -->
			<div style="background-image:url(../images/25.jpg); background-size:cover" </div>
            <div class="breadcrumb_area">
				<div class="container">
					<div class="row">
						<div class="col-md-12">
							<div class="breadcrumb_content">
								<div class="breadcrumb_cell">
									<div class="breadcrumb_title">
										<h2>Confirm</h2>
									</div>
									<div class="breadcrumb_list">
										<ul>
											<li>
												<a href="../index.php">Home</a>
											</li>
											<li class="current">
												Confirm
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
    <br/>
   
  

    <div class="container">
    <div class="spacer">
     <div class="row register">
     <div class="col-lg-6 col-lg-offset-3 col-sm-6 col-sm-offset-3 col-xs-12">
     
     <table class="table table-bordered table-responsive">
     <thead>
     	<th>Package Id</th>
        <th>Package Dur</th>
        <th>Client Name</th>
      	<th>Email-Id</th>
        
        <th colspan="4">Action</th>
   		
 	   
     </thead>
      <?php
	
	include("../commonfiles/config.php");

$sql=mysqli_query($con,"SELECT * FROM dietitian WHERE user_id='".$_SESSION['user_id']."'");
while($res=mysqli_fetch_assoc($sql)){
	
	// echo $res['dietitian_id'];

	?>
     <?php 	
}
	 $show=mysqli_query($con,"select * from dietplan where dietitian_id='".$_SESSION['user_id']."'");

	 while($re=mysqli_fetch_assoc($show)){ 
	 $ab=mysqli_query($con,"select * from user where user_id='".$re['user_id']."'");
	 $rd=mysqli_fetch_assoc($ab)
	 ?>
     <tbody>
     
     <td><?php echo $re['package_id']; ?></td> 
     <td><?php echo $re['package_dur']; ?>
	</td> 
    
    
     <td><?php echo $rd['user_fname']; ?>
	</td> 
     
      <td><?php echo $rd['user_emailid']; ?>
	</td> 
   
     
     <td><a href="clientcon.php?id=<?php echo $re['diet_id'];?>" class="btn btn-info">Confirm</a></td>
    <td><a href="showclient.php?id=<?php echo $re['user_id'];?>" class="btn btn-info">Show</a></td>
	</td> 
     </tbody>
    <?php } ?>
     </table>
     </div>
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