	 <?php
	 $paypal_link = 'https://www.sandbox.paypal.com/cgi-bin/webscr'; //Test PayPal API URL
$paypal_username = 'DesireInfoTech@gmail.com';
		include("../commonfiles/config.php");
 //Business Email

		if(isset($_POST["submit"])){
	$dietitian_id=$_POST["dietitian_id"];
	$user_id=$_POST["user_id"];
	$package_id=$_POST["package_id"];
	
	$package_dur=$_POST["package_dur"];
	

	
	
	$sql = "INSERT INTO dietplan(dietitian_id,user_id,package_id,package_dur)VALUES('$dietitian_id','$user_id','$package_id','$package_dur')";
	
	$ans=mysqli_query($con,$sql);
	if($ans){
				echo "<script language='javascript'>alert('Buy Package..');
			window.location = 'payment.php';</script>";	
		
		
	}
	
	//header("location: index.php");
}
?>
<?php

include("../commonfiles/config.php");

$sql=mysqli_query($con,"SELECT * FROM user WHERE user_id='".$_GET['id']."'");
$res=mysqli_fetch_assoc($sql);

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
			<div style="background-image:url(../images/bmi-calc.jpg); background-size:cover"> </div>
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
             
           
    
    
                                <div class="nutritionist_area">
				<div class="container">
					
           <div class="row">
          
        <div class="col-md-5">
                                  <center> 	
                                  <div class="nutrotionist_img">
										<img src="../image/<?php echo $res['image'] ?>" width="200" height="150"/>
									</div></center><br />
                                      <h3 class="profile-username text-center"><?php echo $res['user_fname']; ?></h3>

              <p class="text-muted text-center">Dietitian</p>

              <ul class="list-group list-group-unbordered">
                <li class="list-group-item">
                
                  <b>Location</b> <a class="pull-right"><?php echo $res['user_address']; ?></a>
                </li>
                <li class="list-group-item">
                  <b>Email-Id</b> <a class="pull-right"> <?php echo $res['user_emailid']; ?></a>
                </li>
                <li class="list-group-item">
                  <b>Contact-no</b> <a class="pull-right"><?php echo $res['user_contactno']; ?></a>
                </li>
                <?php
		$show=mysqli_query($con,"select * from dietitian  where user_id='".$_GET['id']."'");
	
while($res=mysqli_fetch_assoc($show)){ 
		
	 ?>
                <li class="list-group-item">
                  <b>Speciality</b> <a class="pull-right"><?php echo $res['disease_name']; ?> </a>
                </li>
                <li class="list-group-item">
                  <b>Education</b> <a class="pull-right"><?php echo $res['education']; ?> </a>
                </li>
                 <li class="list-group-item">
                  <b>Experience</b> <a class="pull-right"><?php echo $res['experience']; ?> </a>
                </li>
                 <li class="list-group-item">
                <div class="box-body">
              <strong><i class="fa fa-book margin-r-5"></i> Description</strong>

              <p class="text-muted">
               <?php echo $res['description']; ?> 
              </p>
</li>
                 <?php } ?>
              </ul>
             
             <div class="container">
        <div class="spacer">
  		<div class="row register">
        
        
        <div class="col-lg-5  col-sm-5  ">
        
        <form action="<?php echo $paypal_link; ?>" method="post" class="form-horizontal">
         <input type="hidden" name="business" value="<?php echo $paypal_username; ?>">
        
        <!-- Specify a Buy Now button. -->
        <input type="hidden" name="cmd" value="_xclick">
         <input type="hidden" name="currency_code" value="USD">
        </br>
        <p>
        Select Package
        <select name="package_id" class="form-control">
        
		<option>Select</option>
        
     <?php
		$show=mysqli_query($con,"select * from package where user_id='".$_GET['id']."'");
	
while($ab=mysqli_fetch_assoc($show)){ 
		
	 ?>
        <option value="<?php echo $ab['package_id'] ?>"><?php echo $ab['package_name'];?></option>
      
     <?php
	 
	 
	  } ?>
     
     </select>
      <?php
		$soo=mysqli_query($con,"select * from package where user_id='".$_GET['id']."'");
	
while($aob=mysqli_fetch_assoc($soo))
{ 
	
	?>
    
     
   <?php  }?>
    <br />
    <p>
    Package Duration
    <select name="package_dur" class="form-control">
    <option value="">Select</option>
    <option value="7">1 week</option>
    <option value="14">2 weeks</option>
    <option value="21">3 weeks</option>
    <option value="30">1 month</option>
   <option value="90">3 months</option>
   <option value="180">6 months</option>
    </select>
      </p>
         </h4>
 			<input class="form-control" name="user_id" type="hidden" value="<?php echo $result['user_id']; ?>"/>       
          <input class="form-control" name="dietitian_id" type="hidden" value="<?php echo $_GET['id']; ?>"/>  <br />
          
           <input type='hidden' name='cancel_return' value='http://localhost/WBLL/client/paypal_cancel.php'>
		<input type='hidden' name='return' value='http://localhost/WBLL/client/paypal_success.php'>
          <center>
        
        

   <button type="submit" class="btn btn-success" name="submit"> Buy Now </button>
   </center>
 
       
         </form>
         
         <form action="" method="post">
         <input class="form-control" name="user_id" type="hidden" value="<?php echo $result['user_id']; ?>"/>      
          <input class="form-control" name="dietitian_id" type="hidden" value="<?php echo $_GET['id']; ?>"/>  
           <button name="star1"  type="submit" value="1" class="glyphicon glyphicon-star" />
   <button name="star2" type="submit" value="2" class="glyphicon glyphicon-star" />
   <button name="star3" type="submit" value="3" class="glyphicon glyphicon-star" />
   <button name="star4" type="submit" value="4" class="glyphicon glyphicon-star" />
   <button name="star5" type="submit" value="5" class="glyphicon glyphicon-star" />
         </form>
         </div>
		 
     </div></div>
     </div>
     </div>
            
											
        								</div>
										
										
										
									<br />	
									</div>
								</div>   
     </center>
              </div>
              </div>

   
	</td> 
     
                                            
											
        								</div>
									<br />	
                                   
								</div>
								</div>
</div>

     
					
			
	 
      </table>  
	  
<?php
	if(isset($_POST['star1']))
	{
		
		$uid=$_POST['user_id'];
		$did=$_POST['dietitian_id'];
		$star1=$_POST['star1'];
		$sql="insert into rating(user_id,dietitian_id,rating_count) values('$uid','$did','$star1')";
		mysqli_query($con,$sql) or die("Error...");
	}
	if(isset($_POST['star2']))
	{
		
		$uid=$_POST['user_id'];
		$did=$_POST['dietitian_id'];
		$star1=$_POST['star2'];
		$sql="insert into rating(user_id,dietitian_id,rating_count) values('$uid','$did','$star1')";
		mysqli_query($con,$sql) or die("Error...");
	}
	if(isset($_POST['star3']))
	{
		
		$uid=$_POST['user_id'];
		$did=$_POST['dietitian_id'];
		$star1=$_POST['star3'];
		$sql="insert into rating(user_id,dietitian_id,rating_count) values('$uid','$did','$star1')";
		mysqli_query($con,$sql) or die("Error...");
	}
	if(isset($_POST['star4']))
	{
		
		$uid=$_POST['user_id'];
		$did=$_POST['dietitian_id'];
		$star1=$_POST['star4'];
		$sql="insert into rating(user_id,dietitian_id,rating_count) values('$uid','$did','$star1')";
		mysqli_query($con,$sql) or die("Error...");
	}
	if(isset($_POST['star5']))
	{
		
		$uid=$_POST['user_id'];
		$did=$_POST['dietitian_id'];
		$star1=$_POST['star5'];
		$sql="insert into rating(user_id,dietitian_id,rating_count) values('$uid','$did','$star1')";
		mysqli_query($con,$sql) or die("Error...");
	}
 ?>
 		
        <?php
	 
	 		$sq="select rating.rating_id,user.user_fname,rating.dietitian_id,rating.rating_count from rating inner join user on rating.user_id=user.user_id";
			$ress=mysqli_query($con,$sq);
			while($row=mysqli_fetch_assoc($ress))
			{ ?>
            <?php echo $row['user_fname']; 
				
			?>
		
            
           <?php
           $sqi="select * from rating where dietitian_id='".$_GET['id']."'";
			$ressl=mysqli_query($con,$sqi);
			$ro=mysqli_fetch_assoc($ressl);
			
				if($ro['rating_count']==1)
				{
					echo("<span style='color:red'>&#9733;</span>");
					echo "<br>";
				}
				if($ro['rating_count']==2)
				{
					echo("<span style='color:red'>&#9733; &#9733;</span>");
					echo "<br>";
				}
				if($ro['rating_count']==3)
				{
					echo("<span style='color:red'>&#9733; &#9733; &#9733; </span>");
					echo "<br>";
				}
				if($ro['rating_count']==4)
				{
					echo("<span style='color:red'>&#9733; &#9733; &#9733; &#9733;</span>");
					echo "<br>";
				}
				if($ro['rating_count']==5)
				{
					echo("<span style='color:red'>&#9733; &#9733; &#9733; &#9733;  &#9733;</span>");
					echo "<br>";
				}
			
			?>
            
            	​<?php  } ?>
               
           
      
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
