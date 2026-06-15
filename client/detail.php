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
			
	$age=$_POST["age"];
	$height=$_POST["height"];
	$weight=$_POST["weight"];
	$bldgrp=$_POST["bloodgroup"];
	$disease=$_POST["disease_name"];
	$user_id=$_POST['user_id'];
	
		
	
	$sql = "INSERT INTO client(user_id,user_age,user_height,user_weight,user_bloodgroup,user_disease) VALUES('$user_id','$age','$height','$weight','$bldgrp','$disease')";
	
	$abc=mysqli_query($con,$sql);
	if($abc) {
		
		echo "<script language='javascript'>alert('Add Client Information...');
			window.location = 'detail.php';</script>";	
		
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
        <table border="0" width="500" align="center">
         
        <input class="form-control" name="user_id" type="hidden" value="<?php echo $result['user_id']; ?>"/>
      
       <tr>
        <td><label>Age:</label></td>
       <td> <input class="form-control" name="age" placeholder="Your Age" type="number" value="" required /></br></td>
         </tr>
         <tr>
        <td><label>Height(Inch):</label></td>
		<td> <input class="form-control" name="height" placeholder="Height in Inch" type="text" value="" required /></br></td>
         </tr>
         <tr>
        <td><label>Weight(Kg):</label></td>
          <td><input class="form-control" name="weight" placeholder="Weight in Kg" type="text" value="" required /></br></td>
          </td>
          </tr>
          <tr>
        <td><label>Blood Group:</label></td>
          
         <td>  
		 
				 <select name="bloodgroup" class="form-control" required="required" >
						<option value="">---Select Blood Group---</option>
						<option value="O+">O+</option>
						<option value="O-">O-</option>
						<option value="A+">A+</option>
						<option value="A-">A-</option>
						<option value="B+">B+</option>
						<option value="B-">B-</option>
						<option value="AB+">AB+</option>
						<option value="AB-">AB-</option>
						
				 
				 </select></br></td>
		 </tr>
         <tr>
        <td><label>Disease:</label></td>
        <td><select class="form-control" name="disease_name" required="required">
             <option value="">Select Disease</option>
        <?php
			 include('../commonfiles/config.php');
			 $show=mysqli_query($con,"select * from disease");
			while($row=mysqli_fetch_row($show)){ ?>
        <option value="<?php echo $row[1]; ?>" ><?php echo $row[1]; ?></option>
       
         
     	<?php } ?>
        </select><br />
        </td>
           
           </tr>
            </table>
            <center> <button type="submit" class="btn btn-success" name="submit"> Add </button>

          
</center>    
<br />
<table class="table table-bordered table-responsive">
     <thead>
     	<th>Age</th>
        <th>Height</th>
        <th>Weight</th>
        <th>Blood Group</th>
        <th>Disease</th>
        <th colspan="2">Action</th>
     </thead>
     <?php 	
	 $show=mysqli_query($con,"select * from client where user_id=$user_id");
	 while($re=mysqli_fetch_assoc($show)){ ?>
     <tbody>
     
     <td><?php echo $re['user_age']; ?>
	</td> 
     <td><?php echo $re['user_height']; ?>
	</td> 
     <td><?php echo $re['user_weight']; ?>
	</td> 
     <td><?php echo $re['user_bloodgroup']; ?>
	</td> 
     <td><?php echo $re['user_disease']; ?>
	</td>
     <td><a href="detailedit.php?id=<?php echo $re['client_id'];?>" class="btn btn-info">EDIT</a>
     <td><a href="delete.php?id=<?php echo $re['client_id'];?>" class="btn btn-danger">DELETE</a>
	</td> 
     </tbody>
     <?php } ?>
     </table>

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