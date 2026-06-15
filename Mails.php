<?php
//error_reporting (E_ALL ^ E_NOTICE);
error_reporting(0);
include('smtp/PHPMailerAutoload.php');
include("commonfiles/config.php");

//execute the query
$uemail = $_GET['user_emailid'];
//$user_id=$GET['user_id'];
// echo $user_emailid;
// print_r($user_emailid);
//  exit();

$sql = "SELECT * FROM `user` WHERE `user_emailid`= '$uemail' LIMIT 1;";
$result = mysqli_query($con,$sql);
$row = mysqli_fetch_assoc($result);	
$uemail = $row['user_emailid'];
//echo $uemail;
$bodys = "Your Profile is created..";
$body2="your Password is here..";

//$email = 'gamitkrunal007@gmail.com';
echo smtp_mailer($uemail,'Profile',$bodys);
function smtp_mailer($to,$subject, $msg)
{
	
	$mail = new PHPMailer(); 
	//$mail->SMTPDebug  = 3;
	$mail->IsSMTP(); 
	$mail->SMTPAuth = true; 
	$mail->SMTPSecure = 'tls'; 
	$mail->Host = "smtp.gmail.com";
	$mail->Port = 587; 
	$mail->IsHTML(true);
	$mail->CharSet = 'UTF-8';
	$mail->Username = "unityofsouthgujaratuos@gmail.com";
	$mail->Password = "unity@2015";
	$mail->SetFrom("unityofsouthgujaratuos@gmail.com");
	$mail->Subject = $subject;
	$mail->Body =$msg;
//	$mail->AddAttachment($pdf_name,'Invoice');
	$mail->AddAddress($to);
	$mail->SMTPOptions=array('ssl'=>array(
		'verify_peer'=>false,
		'verify_peer_name'=>false,
		'allow_self_signed'=>false
	));
	if(!$mail->Send())
	{
//		echo $mail->ErrorInfo;
		$response['error'] = $mail->ErrorInfo;
	}
	else
	{
		//$response['message']="SEND EMAIL";
		
		 //$site = "viewconfirmation.php";
		include("commonfiles/config.php");

		//execute the query
		$user_emailid = $_GET['user_emailid'];
		
		$checkUser="SELECT * FROM user WHERE user_emailid='$uemail'";
  
		  $result=mysqli_query($con,$checkUser);
		 
		  if(mysqli_num_rows($result)>0)
		  { 
			$checkUserquery="SELECT * FROM user WHERE user_emailid='$uemail' ";
			$resultant=mysqli_query($con,$checkUserquery);
		 
			if(mysqli_num_rows($resultant)>0)
		  {
				$response['error']="200";
				$response['message']="Succesfully";
				echo "<script LANGUAGE='JavaScript'>
				window.alert('Succesfully');
				window.location='client/Profile.php';
				</script>";

				//location change to redirect another page after send mail success
			}
			else
			{
			  $response['error']="400";
			  $response['message']="Please Check Mail";
			}  
			 
		  }
		  
		  else
		  {
		 
			$response['error']="100";
			$response['message']="user does not exist";

		  }

}
	
	echo json_encode ($response);
}

?>
