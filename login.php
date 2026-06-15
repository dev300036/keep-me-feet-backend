
 <?php
	session_start();
	include('commonfiles\config.php');
	if(isset($_POST["submit"])){
			//session_start();
		$uemail=$_POST["user_emailid"];
		$pwd=$_POST["user_password"];
		
		$sql=mysqli_query($con,"SELECT * FROM user WHERE user_emailid='$uemail' AND user_password='$pwd'");
		$result=mysqli_fetch_assoc($sql);
		

		
			
		
	
		if($result["user_emailid"] == $uemail && $result["user_password"] == $pwd){
			
	        if($result['user_roleid']=='1'){
		    $_SESSION['user_password']=$result['user_password'];
			$_SESSION['user_id']=$result['user_id'];
			$_SESSION['name']=$result['user_fname'];
			$_SESSION['user_roleid']=$result['user_roleid'];
			//$_SESSION['age']=$result['user_age'];

			$url = 'Mails.php?user_emailid='.$uemail;

       //session_start();
			echo "<script language='javascript'>alert('You are Successfully Logged In..');
			window.location.href = 'index.php';</script>";
			 $_SESSION['user_emailid']=$result['user_emailid'];
			 $uemail=$_SESSION['user_emailid'];
			// $uemail=$_SESSION['user_emailid'];

			$_SESSION['user_id']=$result['user_id'];
			

			//header("location:client/profile.php");
			
			}
			elseif($result['user_roleid']=='2'){
				 $_SESSION['user_password']=$result['user_password'];
				$_SESSION['user_id']=$result['user_id'];
			$_SESSION['name']=$result['user_fname'];
			echo "<script language='javascript'>alert('You are Successfully Logged In..');
			window.location = 'index.php';</script>";
					//header("location:dietitian/profile.php");
				}
		}
		else{
			echo "<script language='javascript'>alert('Enter Valid Username or Password....');
			window.location = 'login.php';</script>";
		}
	}
?>


<!DOCTYPE html>
<html lang="en">
	
<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>NUTRITION : LogIn</title>
		
		
		
		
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
		<div class="contact">
			<!-- =================================================
						1. Start Header Area
			=================================================== -->
			<?php include("commonfiles\header.php"); ?>	
			<!-- =================================================
						1. End Header Area
			=================================================== -->
			
			<!-- =================================================
						2. Start Breadcrumb Area
			=================================================== -->
<div style="background-image:url(images/1.jpg); background-size:contain ; background-position:bottom"></div>
			<div class="breadcrumb_area">
				<div class="container">
					<div class="row">
						<div class="col-md-12">
							<div class="breadcrumb_content">
								<div class="breadcrumb_cell">
									<div class="breadcrumb_title">
										<h2>Login Nutrition</h2>
									</div>
									<div class="breadcrumb_list">
										<ul>
											<li>
												<a href="index.php">Home</a>
											</li>
											<li class="current">
												Login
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
						3. Start Subscribe Area
			=================================================== -->
			
			<!-- =================================================
						3. End Subscribe Area
			=================================================== -->
			
			<!-- =================================================
						4. Start Contact Area
			=================================================== -->
  	
     
     
     
        <div class="container">
        <div class="spacer">
  		<div class="row register">
        
        <div class="col-lg-6 col-lg-offset-3 col-sm-6 col-sm-offset-3 col-xs-12 ">
        </br>
        <form action="" method="post" class="form-horizontal" id="form-validate">
        <?php if(!empty($success_message)) { ?>	
		<div class="success-message"><?php if(isset($success_message)) echo $success_message; ?></div>
		<?php } ?>
		<?php if(!empty($error_message)) { ?>	
		<div class="error-message"><?php if(isset($error_message)) echo $error_message; ?></div>
		<?php } ?>
         <table border="0" width="500" align="center">
        <tr>
               <td><label>E-mail:</label></td>   
          <td><input class="form-control" name="user_emailid" placeholder="E-Mail" data-error="Your email address is invalid" required type="email"/></br></td>
           </tr>
           <tr>
           <td><label>Password:</label></td>
          <td><input class="form-control" name="user_password" placeholder="Password" type="password" value="" /></br></td>
           </tr>
             
             
           
             
            
             </table>
              <center> <button type="submit" class="btn btn-success" name="submit"> Login </button>
 
 
            <!-- <a href="forgotpass.php" class="btn btn-success">Forgot Password</a> -->
            <a href="signup.php" class="btn btn-success">sign-up</a>
              </center>
             </form>
             <br />
              </div>
              </div>
              </div>
              </div>
    
        	<!-- =================================================
						4. End Contact Area
			=================================================== -->
			
			<!-- =================================================
						5. Start Footer Area
			=================================================== -->
			<?php include("commonfiles/footer.php"); ?>	
        	<!-- =================================================
						5. End Footer Area
			=================================================== -->
		
	
		<!-- jquery -->
		<script src="assets/js/jquery-3.2.1.min.js"></script>
		
		<!-- bootstrap -->
		<script src="assets/js/bootstrap.min.js"></script>
		
		<!-- meanmenu -->
		<script src="assets/js/jquery.meanmenu.min.js"></script>
		
		<!-- bootstrap -->
		<script src="assets/js/owl.carousel.min.js"></script>
		
		<!--  Google map api  -->
		<script src="https://maps.googleapis.com/maps/api/js"></script>
		
		<!-- main -->
		<script src="assets/js/main.js"></script>

	</body>


</html>