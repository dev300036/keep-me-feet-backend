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
		<link rel="stylesheet" href="a.css"/>
		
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
			<div style="background-image:url(../images/25.jpg); background-size:cover" >
            <div class="breadcrumb_area">
				<div class="container">
					<div class="row">
						<div class="col-md-12">
							<div class="breadcrumb_content">
								<div class="breadcrumb_cell">
									<div class="breadcrumb_title">
										<h2>Dietitian Profile</h2>
									</div>
									<div class="breadcrumb_list">
										<ul>
											<li>
												<a href="../index.php">Home</a>
											</li>
											<li class="current">
												Dietitian Profile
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
			
	$disease_name=$_POST["disease_name"];
	$a=implode(",",$disease_name);
	$user_id=$_POST["user_id"];
	
	$description=$_POST["description"];
	$education=$_POST["education"];
	$experience=$_POST["experience"];
		
	
	$sql = "INSERT INTO dietitian(disease_name,user_id,description,education,experience) VALUES('$a','$user_id','$description','$education','$experience')";
	
	$ok=mysqli_query($con,$sql);
	if($ok){
			echo "<script language='javascript'>alert('Dietitian Add.');</script>";	
		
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
        <input class="form-control" name="user_id" type="hidden" value="<?php echo $result['user_id']; ?>"/>
		  <label>Select Speciality :</label><br />
		<div class="cscroll">
     
        
         <?php
			 include('../commonfiles/config.php');
			 $show=mysqli_query($con,"select * from disease");
			while($re=mysqli_fetch_assoc($show)){ ?>
        <input type="checkbox" name="disease_name[]" value="<?php echo $re['disease_name']; ?>" /><?php echo $re['disease_name']; ?> <br />
       
         
     	<?php } ?>
        </div>
          <br /><br />
          <label>Education :</label>
          <input class="form-control" name="education" placeholder="Education" type="text" value="" required="required" />
            <br />
            <label>Experience : </label>
            <input class="form-control" name="experience" placeholder="Experience" type="text" value=""  required="required"/>
            <br />
           <label>Description :</label>
       		<textarea rows="6" class="form-control" placeholder="Description" name="description" required="required"></textarea> </br>
			
            <center> <button type="submit" class="btn btn-success" name="submit"> Add </button></center>

				
				<br />
			</form>
			</div>
                </div>
                </div>
				
				
           <table border="1" class="table table-bordered table-responsive">
           	<thead>
            		<th>Disease Name</th>
                    <th>Education</th>
                    <th>Experience</th>
                    <th>Description </th>
                    <th>Action</th>
                   
            </thead>
            <?php
			 $shows=mysqli_query($con,"select * from dietitian");
			 while($row=mysqli_fetch_assoc($shows))
			 {
			 ?>
            <tbody>
            	<tr>
                	<td><?php echo $row['disease_name']; ?></td>
                    <td><?php echo $row['education']; ?></td>
                    <td><?php echo $row['experience']; ?></td>
                    <td><?php echo $row['description']; ?></td>
                    <td>
						<a href="update.php?dietitian_id=<?php echo $row['dietitian_id'];?>" class="btn btn-warning btn-sm">edit</a>
					<a href="delete.php?dietitian_id=<?php echo $row['dietitian_id'] ?>" class="btn btn-danger btn-sm">delete</a>
                <td>
				</tr>
            </tbody>
            <?php } ?>
           </table></div></div>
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