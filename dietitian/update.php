<?php 

include "../commonfiles/config.php";

if(isset($_POST['submit']))
{
	$id = $_GET['dietitian_id'];
    $Disease=$_POST['disease_name'];
    $Education=$_POST['education'];
    $Experience=$_POST['experience'];
    $Description=$_POST['description'];
	$update = "UPDATE `dietitian` SET `disease_name`='$Disease',`education`='$Education',`experience`='$Experience',`description`='$Description' WHERE `dietitian_id`='$id'";
	$data=mysqli_query($con,$update);
	if($data) {
		echo "<script language='javascript'>alert('data Update Completed..');
			window.location = 'detail.php';</script>";	
		
	}
}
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
		<link rel="stylesheet" href="a.css"/>
		
	</head>
	<body>
		<div class="nutritionist">
			<!-- =================================================
						1. Start Header Area
			=================================================== -->
			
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
										<h2>Update Data</h2>
									</div>
									<div class="breadcrumb_list">
										<ul>
											<li>
												<a href="../index.php">Home</a>
											</li>
											<li class="current">
												<a href="profile.php">nutrition profile</a>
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
$ab=mysqli_query($con,"select * from dietitian where dietitian_id ='".$_GET['dietitian_id']."'");
	 $rd1=mysqli_fetch_assoc($ab);

?>
     
        <div class="container">
        <div class="spacer">
  		<div class="row register">
        
        <div class="col-lg-6 col-lg-offset-3 col-sm-6 col-sm-offset-3 col-xs-12 ">
        </br>
        <form action="" method="post" class="form-horizontal">
        <input class="form-control" name="user_id" type="hidden" value="<?php echo $rd1['dietitian_id']; ?>"/>
		  <label>Select Speciality :</label><br />
		<div class="cscroll">
     
        
         <?php
			 include('../commonfiles/config.php');
			 $show=mysqli_query($con,"select * from disease");
			while($re=mysqli_fetch_assoc($show)){ ?>
        <input type="checkbox" name="disease_name[]" value="<?php echo $re['disease_name']; ?>"/><?php echo $re['disease_name']; ?> <br/>
				
         
     	<?php } ?>
        </div>
          <br /><br />
          <label>Education :</label>
          <input class="form-control" name="education" type="text" value="<?php echo $rd1['education'];?>" required="required" />
            <br />
            <label>Experience : </label>
            <input class="form-control" name="experience" type="text" value="<?php echo $rd1['experience'];?>"  required="required"/>
            <br />
           <label>Description :</label>
       		<textarea rows="6" class="form-control" name="description" required="required"><?php echo $rd1['description'];?></textarea> </br>
			
            <center> <button type="submit" class="btn btn-success" name="submit"> Update Data </button></center>

				
				<br />
			</form>
			</div>
                </div>
                </div>
