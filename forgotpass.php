
 <?php
		//require_once('PHPMailer_v5.1/class.phpmailer.php');
		
	include('commonfiles\config.php');
	session_start();
	$user_id=$_SESSION['user_id'];
	// print_r($user_id);
	// exit();
	//$uemail=$_GET['user_emailid'];
	if(isset($_POST["submit"]))
	{
		
		$uemail=$_POST["user_emailid"];
		
		$url = 'Mails.php?user_emailid='.$uemail;
		$sql=mysqli_query($con,"SELECT * FROM user WHERE user_emailid='$uemail'");
		$result=mysqli_fetch_assoc($sql);
		if($result["user_emailid"] == $uemail)
		{ 	         $message = '<html><body><center>';
	
// 		 $message .= '<marquee align="left" style="background-color:#88C057;">Nutrition</marquee>';
    
// 		 $message .= '<h2 style="background-color:#88C057;">'.$result['user_password'].'</h2>';
       
       
		
// 		 $message .= "</table>";
		 
		 
//         $message .= "</center></body></html>";
//     $subj = 'Nutrition';
// 	//$to='nutrition631@gmail.com';
//     $to   = $_POST["user_emailid"]; 
//     $from = 'nutrition631@gmail.com';
//     $name = 'Nutrition';
//     // Always set content-type when sending HTML email
//     $headers = "MIME-Version: 1.0" . "\r\n";
//     $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

    
    
//     function smtpmailer($to, $from, $from_name = 'Nutrition', $subject, $body, $is_gmail = true)
//     {
//         global $error;
//         $mail = new PHPMailer();
//         $mail->IsSMTP();
//         $mail->SMTPAuth = true; 
//         if($is_gmail)
//         {
//             $mail->SMTPSecure = 'ssl'; 
//             $mail->Host = 'smtp.gmail.com';
//             $mail->Port = 465;  
//             $mail->Username = 'nutrition631@gmail.com';  
//             $mail->Password = '12536266';   
//         }
//         else
//         {
//             $mail->Host = 'smtp.mail.google.com';
//             $mail->Username = 'nutrition631@gmail.com';  
//             $mail->Password = '12536266';
//         }
//         $mail->IsHTML(true);
//         $mail->From="nutrition631@gmail.com";
//         $mail->FromName="Nutrition";
//         $mail->Sender=$from; // indicates ReturnPath header
//         $mail->AddReplyTo($from, $from_name); // indicates ReplyTo headers
//         // $mail->AddCC('cc@site.com.com', 'CC: to site.com');
//         $mail->Subject = $subject;
//         $mail->Body = $body;	
//         $mail->AddAddress($to);
//         if(!$mail->Send())
//         {
//             $error = 'Mail error: '.$mail->ErrorInfo;
//             return true;
//         }
//         else
//         {
//           // echo $error = 'Message sent!';
//             return false;
//         }
//     }

// echo smtpmailer($to,$from, $name ,$subj, $message);
	
			//header("location:login.php");
			}
			
		}
		
	?>

<!DOCTYPE html>
<html lang="en">
	
<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>NUTRITION : Login</title>
		
		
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
<div style="background-image:url(images/25.jpg); background-size:cover" </div>
			<div class="breadcrumb_area">
				<div class="container">
					<div class="row">
						<div class="col-md-12">
							<div class="breadcrumb_content">
								<div class="breadcrumb_cell">
									<div class="breadcrumb_title">
										<h2>Login</h2>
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
  	
    <?php
    include('commonfiles\config.php');
//    session_start();
    //$uemail=$_GET['user_emailid'];
    $abc=$_SESSION['user_emailid'];
    //print_r($abc);
    //exit();
    //$uemail=$_GET["user_emailid"]; 
   $sql=mysqli_query($con,"SELECT * FROM user WHERE user_emailid='$abc'");
    $row=mysqli_fetch_assoc($sql);
   
     ?>

     <?php
if(isset($_POST['send']))
{
$pwd=$_POST['user_password'];
//$user_id=$_SESSION['user_id'];

$update = "UPDATE user SET  user_password = '$pwd' WHERE user_id = '$user_id'";

			 $data  = mysqli_query($con,$update);

			 if($data)
			 {
			 	echo "<script>alert('Password updated succesfully..');
			 	window.location='login.php';</script>";
			 	 
			 }
			 else
			 {
			 	 echo "could not update this data sry";
			 }
			}
?>
     
        <div class="container">
        <div class="spacer">
  		<div class="row register">
        
        <div class="col-lg-6 col-lg-offset-3 col-sm-6 col-sm-offset-3 col-xs-12 ">
        </br>
        <form action="" method="post" class="form-horizontal">
         <table border="0" width="500" align="center">
        <tr>
               <td><label>E-mail:</label></td>   
          <td><input class="form-control" name="user_emailid" placeholder="E-Mail" type="email" value="" required /></br></td>
		</tr>
           <tr><td><label>New Password:</label></td>   
          <td><input class="form-control" name="user_password" 
          	placeholder="Password" type="text" value="" required /></br></td>
           </tr>
          </table>
               <center> <button type="submit" class="btn btn-success" name="send"> Submit </button>
              	<!--  <a href="<?php echo $mailes='Mails.php?user_emailid='.$uemail?>"class="btn btn-success">Send Mail</a> -->
           <?php  
             
           ?>
             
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