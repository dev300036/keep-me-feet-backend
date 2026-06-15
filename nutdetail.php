<?php
session_start();
include("commonfiles/config.php");
if($_SESSION['name'] || $_SESSION['user_password']){
$sql=mysqli_query($con,"SELECT * FROM user WHERE user_id='".$_SESSION['user_id']."'");
$result=mysqli_fetch_assoc($sql);
extract($result);

}else
{
header("location:login.php");	
	
}

?>

<?php

include("commonfiles/config.php");

$sql=mysqli_query($con,"SELECT * FROM user WHERE user_id='".$_GET['id']."'");
$res=mysqli_fetch_assoc($sql);
extract($res);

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
		<div class="nutritionist">
			<!-- =================================================
						1. Start Header Area
			=================================================== -->
			<?php include("commonfiles/header.php"); ?>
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
										
									</div>
									<div class="breadcrumb_list">
										<ul>
											<li>
												<a href="profile.php">Profile</a>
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
			<br />
             
            <?php 	
	 //$show=mysqli_query($con,"select * from user where user_id=$user_id");
	 //while($re=mysqli_fetch_assoc($show)){ ?>
     
            <div class="nutritionist_area">
				<div class="container">
					<div class="row">
						<div class="col-md-12">
								<div class="single_nutrotionist clearfix">
									<div class="nutrotionist_img">
										<img src="image/<?php echo $re['image'] ?>" width="400" height="400"/>
									</div>
                                    
									<div class="nutrotionist_detail"><br />
                                    
                                    
                                                                                                            
										<div class="nutritionist_name">
											<a href="#">
												<h3></h3>
											</a>
											<span><h4>Nutritionist</span></h4><br />
										</div><h4>
										<div class="nutritionist_content">
											<tbody>
                                            <tr> Name :- <?php echo $res['user_fname']; ?>
                                            </tr><br /><br />
                                             <tr>Address :- <?php echo $res['user_address']; ?>
	</tr> <br /><br />
     <tr>Email_id :- <?php echo $res['user_emailid']; ?>
	</tr> 
     <br /><br />
     <tr>Contact-no :- <?php echo $res['user_contactno']; ?></tr>
	<br /><br />
    
     <?php
		$show=mysqli_query($con,"select * from package where user_id='".$_GET['id']."'");
	
while($ab=mysqli_fetch_assoc($show)){ 
		
	 ?>
     <input type="checkbox" name="package_name[]" value="<?php echo $ab['package_name'] ?>" /> <?php echo $ab['package_name'
				];
				 echo "  ".$ab['package_price']; ?> <br />
     <?php } ?>
    </h4>
    <br />
    <p>
    Select Package
    <select name="package">
    <option value="">Select</option>
    <option value="w">Weekly</option>
    <option value="m">Monthly</option>
    <option value="y">Yearly</option>
    </select>
      	 <?php
		include("commonfiles\config.php");
		if(isset($_POST["submit"])){
	$dietitian_id=$_POST["dietitian_id"];
	$user_id=$_POST["user_id"];
	$package_id=$_POST["package_id"];
	$description=$_POST["description"];
	$package_dur=$_POST["package_dur"];
	

	
	
	$sql = "INSERT INTO dietplan(dietitian_id,user_id,package_id,description,package_dur)VALUES('$dietitian_id','$user_id','$package_id','$description','$package_dur')";
	
	mysqli_query($con,$sql);
	//header("location: index.php");
}
?>
 <div class="container">
        <div class="spacer">
  		<div class="row register">
        
        <div class="col-lg-6 col-lg-offset-3 col-sm-6 col-sm-offset-3 col-xs-12 ">
        </br>
        <form action="" method="post" class="form-horizontal" enctype="multipart/form-data">
        
 		   </form>
          </div>
          </div>
          </div>
          </div>
          
     
     
    </p>
    <td><a href="" class="btn btn-info">Buy Now</a>
    </td>
     
                              
                                            </tbody>
											
        								</div>
									<br />	<div class="nutritionist_social">
											<a href="#">
												<span class="ti-facebook"></span>
											</a>
											<a href="#">
												<span class="ti-linkedin"></span>
											</a>
											<a href="#">
												<span class="ti-twitter-alt"></span>
											</a>
											<a href="#">
												<span class="ti-dribbble"></span>
											</a>
										</div>
									</div>
								</div>
								
			<!-- =================================================
						3. End Nutrotionist Area
			=================================================== -->
			
			<!-- =================================================
						4. Start Footer Area
			=================================================== -->
			<?php include("commonfiles/footer.php"); ?>
    		<!-- =================================================
						4. End Footer Area
			=================================================== -->
		</div>
		<!-- jquery -->
		<script src="assets/js/jquery-3.2.1.min.js"></script>
		
		<!-- bootstrap -->
		<script src="assets/js/bootstrap.min.js"></script>
		
		<!-- bootstrap -->
		<script src="assets/js/jquery.meanmenu.min.js"></script>
		
		<!-- bootstrap -->
		<script src="assets/js/owl.carousel.min.js"></script>
		
		<!--  Google map api  -->
		<script src="https://maps.googleapis.com/maps/api/js"></script>
		
		<!-- main -->
		<script src="assets/js/main.js"></script>
	</body>

</html>
