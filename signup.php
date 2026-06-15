<!DOCTYPE html>
<html lang="en">
	
<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>NUTRITION : Sign Up</title>
		
		<!-- fonts -->
		<link href="https://fonts.googleapis.com/css?family=Nunito:300,300i,400,600,700|Quicksand:300,400,700" rel="stylesheet" type="text/css"> 
		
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
		<script src="js/jquery.min.js"></script>
<script type="text/javascript">
$(document).ready(function(){
    $('#country').on('change',function(){
        var countryID = $(this).val();
        if(countryID){
            $.ajax({
                type:'POST',
                url:'ajaxData.php',
                data:'country_id='+countryID,
                success:function(html){
                    $('#state').html(html);
                    $('#city').html('<option value="">Select state first</option>'); 
                }
            }); 
        }else{
            $('#state').html('<option value="">Select country first</option>');
            $('#city').html('<option value="">Select state first</option>'); 
        }
    });
    
    $('#state').on('change',function(){
        var stateID = $(this).val();
        if(stateID){
            $.ajax({
                type:'POST',
                url:'ajaxData.php',
                data:'state_id='+stateID,
                success:function(html){
                    $('#city').html(html);
                }
            }); 
        }else{
            $('#city').html('<option value="">Select state first</option>'); 
        }
    });
});
</script>

	</head>
	<body>
		<div class="contact">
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
<div style="background-image:url(images/25.jpg); background-size:cover ;"/>
			<div class="breadcrumb_area">
				<div class="container">
					<div class="row">
						<div class="col-md-12">
							<div class="breadcrumb_content">
								<div class="breadcrumb_cell">
									<div class="breadcrumb_title">
										<h2>Sign Up</h2>
									</div>
									<div class="breadcrumb_list">
										<ul>
											<li>
												<a href="index.php">Home</a>
											</li>
											<li class="current">
												Sign Up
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
	
		include("commonfiles\config.php");
		require_once('PHPMailer_v5.1\class.phpmailer.php');
		if(isset($_POST["submit"])){
	$fname=$_POST["Fname"];
	$lname=$_POST["Lname"];
	$dob=$_POST["DOB"];
	$gender=$_POST["gender"];
	$address=$_POST["address"];
	$userrole_id=$_POST["user_roleid"];
	$email=$_POST["E-Mail"];
	 $coun=$_POST["country"];
	 $states=$_POST["state"];
	 $citys=$_POST["city"];
	$pwd=$_POST["Password"];
	$image=rand(1000000,100000000)."_".$_FILES["image"]["name"];
	$src=$_FILES["image"]["tmp_name"];
	$destination="image/" . $image;
	move_uploaded_file($src,$destination);
	
	//$EncryptPassword=md5($pwd);
	$contactno=$_POST["contactno"];

	$sql = mysqli_query($con, "SELECT * FROM user WHERE user_emailid='$email'");
		if(mysqli_num_rows($sql) >= 1){
			echo "<script language='javascript'>alert('This email id is already registered here.');
			window.location = 'index.php';</script>";	
		}
		else{
    $message = '<html><body><center>';
	
		 $message .= '<marquee align="left" style="background-color:#88C057;">Nutrition</marquee>';
    
		 $message .= '<h2 style="background-color:#88C057;">'.$_POST['Fname'].'</h2>';
       
        $message .= '<table rules="all" style="border-color: #88C057;" cellpadding="10" border="1">';
        $message .= "<tr style='background: #eee;'><td><strong>Name:</strong> </td><td>$fname</td></tr>";
        $message .= "<tr><td><strong>Email:</strong> </td><td>$email </td></tr>";
        $message .= "<tr><td><strong>Address:</strong> </td><td> $address </td></tr>";
		
		 $message .= "</table>";
		 $message .= '<marquee align="left" style="background-color:#88C057;">Thanks For SignUp Our Website  '.$_POST['E-Mail'].'</marquee>';
       
		 
        $message .= "</center></body></html>";
    $subj = 'Nutrition';
	//$to='nutrition631@gmail.com';
    $to   = $_POST["E-Mail"]; 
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
	  
	$sql = "INSERT INTO user(user_roleid,user_fname,user_lname,user_dob,user_address,country_id,state_id,city_id,user_emailid,user_password,user_contactno,image,user_gender) VALUES('$userrole_id','$fname','$lname','$dob','$address','$coun','$states','$citys','$email','$pwd','$contactno','$image','$gender')";
	
	
	$abc=mysqli_query($con,$sql);
	if($abc) {
		
		echo "<script language='javascript'>alert('Your Account Is Registered..');
			window.location = 'index.php';</script>";	
		
	} else {
		echo "<script language='javascript'>alert('This Account is not Registered....');
			window.location = 'index.php';</script>";	
	}
	//header("location: index.php");
		}
}
?>

     
     
     
        <div class="container">
        <div class="spacer">
  		<div class="row register">
        
        <div class="col-lg-6 col-lg-offset-3 col-sm-6 col-sm-offset-3 col-xs-12 ">
        </br>
        <form action="" method="post" class="form-horizontal" enctype="multipart/form-data">
        
         <?php if(!empty($success_message)) { ?>	
		<div class="success-message"><?php if(isset($success_message)) echo $success_message; ?></div>
		<?php } ?>
		<?php if(!empty($error_message)) { ?>	
		<div class="error-message"><?php if(isset($error_message)) echo $error_message; ?></div>
		<?php } ?>
        <table border="0" width="600" align="center">
       
        <tr>
        <td><label>First Name:</label></td>
        
      <td><input class="form-control" name="Fname" placeholder="Your First Name" type="text" value="" required/><br /></td>
      <td><font color="#FF0000" size="-6">*This Field is required</font></td>
     </tr>
    <tr>
   <td><label>Last Name:</label></td> 
	<td><input class="form-control" name="Lname" placeholder="Your Last Name" type="text" value="" required /></br></td>
     <td><font color="#FF0000" size="-6">*This Field is required</font></td>
    </tr>
    <tr>
    <td><label>Date of birth:</label></td>
    <td>
         
          <input class="form-control" name="DOB" placeholder="Date Of Birth" type="date" value="" required /></br></td>
           <td><font color="#FF0000" size="-6">*This Field is required</font></td>
          </tr>
          <tr>
          <td><label>Address:</label></td>
          <td>
         
          <textarea rows="6" class="form-control" placeholder="Address" name="address" required></textarea> </br>
          </td>
           <td><font color="#FF0000" size="-6">*This Field is required</font></td>
          </tr>
          <tr>
          <td><label>Email-id:</label></td>
          <td>
           <input class="form-control" name="E-Mail"  type="email" placeholder="Enter email"  required="required" autocomplete="off"/></br>
           </td>
            <td><font color="#FF0000" size="-6">*This Field is required</font></td>
           </tr>
           <tr>
           <td><label>Password:</label></td>
           <td>
            <input class="form-control" name="Password" placeholder="Password" type="password" value="" required /></br>
             </td>
              <td><font color="#FF0000" size="-6">*This Field is required</font></td>
             </tr>
             <tr>
             <td><label>Image:</label></td>
             <td>
             <input class="form-control" name="image" placeholder="" type="file" value="" required /></br>
            </td>
             <td><font color="#FF0000" size="-6">*This Field is required</font></td>
            </tr>
            <tr>
            <td><label>Contact No:</label></td>
            <td>
             <input class="form-control" name="contactno" placeholder="contactno" type="number"  required="required" maxlength="10"  /></br>
             
             </td>
              <td><font color="#FF0000" size="-6">*This Field is required</font></td>
             </tr>
             <tr>
             <td><label>Gender:</label></td>
             <td>
             <input type="radio" class="" name="gender" placeholder="gender" value="M" required /> Male
             
             <input type="radio" class="" name="gender" placeholder="gender" value="F" required /> Female</br><br />
             </td>
              <td><font color="#FF0000" size="-6">*This Field is required</font></td>
             </tr>
             <tr>
			 <?php
			 include('commonfiles/config.php');
			$query = $con->query("SELECT * FROM countries WHERE status = 1 ORDER BY country_name ASC");

//Count total number of rows
$rowCount = $query->num_rows;

				
				
			 //extract();
			  ?>
          
            <td>  <label>Select Country :</label></td>

<td>            <select id="country" class="form-control"   required="required" name="country">
    <option value="" >Select Country</option>
    <?php
    if($rowCount > 0){
        while($row = $query->fetch_assoc()){ 
            echo '<option value="'.$row['country_id'].'">'.$row['country_name'].'</option>';
        }
    }else{
        echo '<option value="">Country not available</option>';
    }
    ?>
</select>
<br />
            </td>
             <td><font color="#FF0000" size="-6">*This Field is required</font></td>
            </tr>
            <tr>
              <td><label>Select State:</label></td>
<td>

<select id="state" class="form-control" name="state" required="required" >
    <option>Select country first</option>
</select>


<br />   </td>
 <td><font color="#FF0000" size="-6">*This Field is required</font></td>
    </tr>
    <tr>
             
             <td><label>Select City:</label></td>
<td>
<select id="city" class="form-control" name="city" required="required" >
    <option>Select state first</option>
</select> <br />   </td>
 <td><font color="#FF0000" size="-6">*This Field is required</font></td>
    </tr>
    <tr>
                </td>
            </tr>
            <tr>
            <td><label>Are you?</label></td>
            
            <td> <select class="form-control" name="user_roleid" required="required">
             <option value="">Select</option>
            <?php
			include('commonfiles/config.php');
			
			 $result=mysqli_query($con,"select * from user_role");
			 while($row=mysqli_fetch_row($result)){
			?>
        <option value="<?php echo $row[0]; ?>"><?php echo $row[1]; ?></option>
            
               <?php } ?>
          </select><br />
         </td>
          <td><font color="#FF0000" size="-6">*This Field is required</font></td>
         </tr>
        
             

             <br />
          
    
             </table>
             <center> <button type="submit" class="btn btn-success" name="submit"> Sign Up </button>
			          <a href="login.php" class="btn btn-success"> Login</a>   
             </center><br />
             </form>
             
        </div></div></div></div>      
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