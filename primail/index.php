<?php
    require_once('PHPMailer_v5.1/class.phpmailer.php'); //library added in download source.
    // $msg  = 'Hello World';
    $message = '<html><body>';
        $message .= '<table rules="all" style="border-color: #666;" cellpadding="10" border="1">';
        $message .= "<tr style='background: #eee;'><td><strong>Name:</strong> </td><td></td></tr>";
        $message .= "<tr><td><strong>Email:</strong> </td><td> </td></tr>";
        $message .= "<tr style='background: #eee;'><td><strong>Contact No.</strong> </td><td> </td></tr>";
        $message .= "<tr><td><strong>Address:</strong> </td><td> a </td></tr>";
        $message .= "<tr style='background: #eee;'><td><strong>City:</strong> </td><td> Kadi </td></tr>";
        $message .= "<tr><td><strong>State:</strong> </td><td> Gujarat</td></tr>";
        $message .= "<tr style='background: #eee;'><td><strong>Country:</strong> </td><td> India </td></tr>";
        $message .= "<tr style='background: #eee;'><td><strong>Profule:</strong> </td><td> <img src=''> </td></tr>";
        $message .= "</table>";
        $message .= "</body></html>";
    $subj = 'Nutrition';
	$to='nutrition631@gmail.com';
    //$to   =  $_POST['email']; 
    $from = 'nutrition631@gmail.com';
    $name = 'Nutrition';
    // Always set content-type when sending HTML email
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";

    echo smtpmailer($to,$from, $name ,$subj, $message);
    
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
           echo $error = 'Message sent!';
            return false;
        }
    }


?>