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
			<?php include("../dietitian/header.php"); ?>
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
										<h2>Package</h2>
									</div>
									<div class="breadcrumb_list">
										<ul>
											<li>
												<a href="../index.html">Home</a>
											</li>
											<li class="current">
												Package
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
	$package_name=$_POST["package_name"];
	$user_id=$_POST["user_id"];
	$package_description=$_POST["package_description"];
	$package_image=$_FILES["package_image"]["name"];
	$src=$_FILES["package_image"]["tmp_name"];
	$destination="../upload/" . $package_image;
	move_uploaded_file($src,$destination);
	$package_date=$_POST["package_date"];
	$package_price=$_POST["package_price"];
		
	
	$sql = "INSERT INTO package(user_id,package_name,package_description,package_image,package_date,package_price) VALUES('$user_id','$package_name','$package_description','$package_image','$package_date','$package_price')";
	
	
	$abc=mysqli_query($con,$sql);
	if($abc) {
		
		echo "<script language='javascript'>alert('Package Add Completed..');
			window.location = 'package.php';</script>";	
		
	}
	//header("location: index.php");
}
?>
    
     
     
        <div class="container">
        <div class="spacer">
  		<div class="row register">
        
        <div class="col-lg-6 col-lg-offset-3 col-sm-6 col-sm-offset-3 col-xs-12 ">
        </br>
        <form action="" method="post" class="form-horizontal" enctype="multipart/form-data">
       
        <table border="0" width="500" align="center">
       
 			<input class="form-control" name="user_id" type="hidden" value="<?php echo $result['user_id']; ?>"/> 
                <tr>
        <td><label>Package Name:</label></td>
          	<td><input class="form-control" name="package_name" placeholder="Package_name" type="text" value="" required /></br></td>
            </tr>   
            <tr>
        <td><label>Package Description:</label></td>
       		<td><textarea rows="6" class="form-control" placeholder="Package Description" name="package_description" required ></textarea> </br></td>
            </tr>
            <tr>
        <td><label>Package Image:</label></td>
          <td>   <input class="form-control" name="package_image" placeholder="" type="file" value="" required /></br></td>
          </tr>
          <tr>
        <td><label>Package Date:</label></td>
            <td><input class="form-control" name="package_date" placeholder="date" type="date" value="" required /></br></td>
            </tr>
            <tr>
        <td><label>Package Price(6 months):</label></td>
            <td><input class="form-control" name="package_price" placeholder="price" type="number" value=""  required/></br></td>
            </tr>
           </table>
           <center> <button type="submit" class="btn btn-success" name="submit"> Add </button>
	</center>
    </form>
     
    </div>
    </div>
    </div>
    
    
    </div>
    <br />
    <br/>
    
    <div class="container">
    <div class="spacer">
     <div class="row register">
     <div class="col-lg-6 col-lg-offset-3 col-sm-6 col-sm-offset-3 col-xs-12">
     <table class="table table-bordered table-responsive">
     <thead>
     	<th>Name</th>
        <th>Des</th>
        <th>Img</th>
        <th>Date</th>
        <th>Price</th>
        <th colspan="2">Action</th>
     </thead>
     <?php 	
	 $show=mysqli_query($con,"select * from package where user_id=$user_id");
	 while($re=mysqli_fetch_assoc($show)){ ?>
     <tbody>
     
     <td><?php echo $re['package_name']; ?>
	</td> 
     <td><?php echo $re['package_description']; ?>
	</td> 
     <td><img src="../upload/<?php echo $re['package_image'] ?>" width="80" height="50"/>
	</td> 
     <td><?php echo $re['package_date']; ?>
	</td> 
     <td><?php echo $re['package_price']; ?>
	</td>
     <td><a href="packageedit.php?id=<?php echo $re['package_id'];?>" class="btn btn-info">EDIT</a>
     <td><a href="packagedelete.php?id=<?php echo $re['package_id'];?>" class="btn btn-danger">DELETE</a>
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