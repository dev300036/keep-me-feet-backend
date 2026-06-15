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
												<a href="../index.php">Home</a>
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
		require_once('PHPMailer_v5.1/class.phpmailer.php');
		if(isset($_POST["submit"])){
	$date=$_POST["date"];
	
	$time=$_POST["time"];
	$dietitian_id=$_POST["dietitian_id"];
	$client_id=$_POST["client_id"];
	$price=$_POST['package_price'];
	$dur=$_POST['package_dur'];
	$pri=$price*$dur/180;
	
	
	$message = '<html><body><center>';
	
		 $message .= '<marquee align="left" style="background-color:#88C057;">Nutrition</marquee>';
    
		 $message .= '<h2 style="background-color:#88C057;">'.$_POST['package_name'].'</h2>';
       
        $message .= '<table rules="all" style="border-color: #88C057;" bgcolor="#FFCCFF" cellpadding="10" border="1">';
        $message .= "<tr style='background: #eee;'><td><strong>Package Price:</strong> </td><td>$pri</td></tr>";
        $message .= "<tr><td><strong>Issue Date:</strong> </td><td>$date </td></tr>";
		
		$message .= "<tr><td><strong>Time:</strong> </td><td>$time </td></tr>";
		$message .= "<tr><td><strong>Package Duration:</strong> </td><td>".$_POST['package_dur']." </td></tr>";
        
		
		 $message .= "</table>";
		 $message .= '<marquee align="left" style="background-color:#88C057;">Thanks For Selecting Package   '.$_POST['user_emailid'].'</marquee>';
       
		 
        $message .= "</center></body></html>";
    $subj = 'Nutrition';
	//$to='nutrition631@gmail.com';
    $to   = $_POST["user_emailid"]; 
    $from = 'nutrition631@gmail.com';
    $name = 'Nutrition';
    // Always set content-type when sending HTML email
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

    
    
    function smtpmailer($to, $from, $from_name = 'Nutrition', $subject, $body, $is_gmail = true)
    {
        global $error;
        $mail = new PHPMailer();
        $mail->IsSMTP();
        $mail->SMTPAuth = true; 
        if($is_gmail)
        {
            $mail->SMTPSecure = 'ssl'; 
            $mail->Host = 'smtp.gmail.com';
            $mail->Port = 465;  
            $mail->Username = 'nutrition631@gmail.com';  
            $mail->Password = '12536266';   
        }
        else
        {
            $mail->Host = 'smtp.mail.google.com';
            $mail->Username = 'nutrition631@gmail.com';  
            $mail->Password = '12536266';
        }
        $mail->IsHTML(true);
        $mail->From="nutrition631@gmail.com";
        $mail->FromName="Nutrition";
        $mail->Sender=$from; // indicates ReturnPath header
        $mail->AddReplyTo($from, $from_name); // indicates ReplyTo headers
        // $mail->AddCC('cc@site.com.com', 'CC: to site.com');
        $mail->Subject = $subject;
        $mail->Body = $body;	
        $mail->AddAddress($to);
        if(!$mail->Send())
        {
            $error = 'Mail error: '.$mail->ErrorInfo;
            return true;
        }
        else
        {
          // echo $error = 'Message sent!';
            return false;
        }
    }

echo smtpmailer($to,$from, $name ,$subj, $message);
	
	 $sql = "INSERT INTO schedule(dietitian_id,client_id,issue_date,time) VALUES('$dietitian_id','$client_id','$date','$time')";
	 
	
	$ok=mysqli_query($con,$sql);
	if($ok){
	echo "<script language='javascript'>alert('Schedule Send...');</script>";	
			
		
	}
	//header("location: index.php");
}
?>

	
	
<?php

include("../commonfiles/config.php");

$sql=mysqli_query($con,"SELECT * FROM dietplan WHERE diet_id='".$_GET['id']."'");
$res=mysqli_fetch_assoc($sql);
extract($res);

$s=mysqli_query($con,"SELECT * FROM package WHERE package_id='".$res['package_id']."'");
$re=mysqli_fetch_assoc($s);

 $ab=mysqli_query($con,"select * from user where user_id='".$res['user_id']."'");
	 $rd=mysqli_fetch_assoc($ab);

	$xy=mysqli_query($con,"SELECT * FROM dietitian WHERE user_id='".$_SESSION['user_id']."'");
($r=mysqli_fetch_assoc($xy));
	
	//echo $r['dietitian_id'];
	
$xy1=mysqli_query($con,"SELECT * FROM client WHERE user_id='".$res['user_id']."'");
($r1=mysqli_fetch_assoc($xy1));
	
	//echo $r1['client_id'];
	
?>
     
     
     
        <div class="container">
        <div class="spacer">
  		<div class="row register">
        
        <div class="col-lg-6 col-lg-offset-3 col-sm-6 col-sm-offset-3 col-xs-12 ">
        </br>
        <form action="" method="post" class="form-horizontal" enctype="multipart/form-data">
        <table border="0" width="500" align="center">
        
 			<input class="form-control" name="diet_id" type="hidden" value="<?php echo $res['diet_id']; ?>"/> 
            <input class="form-control" name="dietitian_id" type="hidden" value="<?php echo $r['dietitian_id']; ?>"/>
            <input class="form-control" name="client_id" type="hidden" value="<?php echo $r1['client_id']; ?>"/>       
            <tr>
        <td><label>Package Name:</label></td>
          <td><input class="form-control" name="package_name" placeholder="Package_name" type="text" value="<?php echo $re['package_name']; ?>" required="required" /></br></td>
          </tr>
          <tr>
        <td><label>Email-id:</label></td>
                 <td>  	<input class="form-control" name="user_emailid" placeholder="Email-id" type="email" value="<?php echo $rd['user_emailid']; ?>" required="required" /></br></td>
                 </tr>
   <tr>
        <td><label>Package Duration:</label></td>
       	<td>	 <input class="form-control" name="package_dur" placeholder="package duration" type="text" 
             value="<?php echo $res['package_dur'];?>" required="required" /></br></td>
             </tr>
             <?php
             $price=$re['package_price'];
	$dur=$res['package_dur'];
	$pri=$price*$dur/180; ?>
             <tr>
        <td><label>Package Price:</label></td>
         <td>   <input class="form-control" name="package_price" placeholder="price" type="number" value="<?php echo $pri; ?>" required="required"/></br></td>
         </tr>
         <tr>
        <td><label>Time:</label></td>
           <td> <input class="form-control" name="time" placeholder="Time" type="time" value="" required="required" /></br></td>
           </tr>
           <tr>
        <td><label>Issue Date:</label></td>
           <td> <input class="form-control" name="date" placeholder="Date" type="date" value="" required="required" /></br></td>
           </tr>
      
           </table>
            <center> <button type="submit" class="btn btn-success" name="submit"> Send E-mail </button>
	</center>
    </form>
    </div>
    </div>
    </div>
    
    
    </div>
    <br />
    <br/>
    
   
				
				
			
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