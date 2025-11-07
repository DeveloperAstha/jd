<?php function sendmail($emailid,$otp)
{
	require_once "vendor/autoload.php";
	//require 'vendor/phpmailer/phpmailer/src/phpmailer.php';
	$mail = new PHPMailer\PHPMailer\PHPMailer();

	//Enable SMTP debugging. 
	$mail->SMTPDebug = 0;                               
	//Set PHPMailer to use SMTP.
	$mail->isSMTP();            
	//Set SMTP host name                          
	$mail->Host = "smtp.gmail.com";
	//Set this to true if SMTP host requires authentication to send email
	$mail->SMTPAuth = true;                          
	//Provide username and password     
	$mail->Username = "raviarmys3@gmail.com";                 
	$mail->Password = "ravi@1210";                           
	//If SMTP requires TLS encryption then set it
	//$mail->SMTPSecure = "tls";                           
	//Set TCP port to connect to 
	$mail->Port = 587;                                   

	$mail->From = "raviarmys3@gmail.com";
	$mail->FromName = "ravi";

	$mail->smtpConnect(
	    array(
	        "ssl" => array(
	            "verify_peer" => false,
	            "verify_peer_name" => false,
	            "allow_self_signed" => true
	        )
	    )
	);

	$mail->addAddress("$emailid", "shipra");

	$mail->isHTML(true);

	$mail->Subject = "Otp for registeration on justdial";
	$mail->Body = "<h1>$otp</h1>";
	$mail->AltBody = "<p>$otp</p>";

	if(!$mail->send()) 
	{
	    echo "Mailer Error: " . $mail->ErrorInfo;
	} 
	else 
	{
	    echo "OTP has been sent successfully";
	}
}
sendmail("munmuns104@gmail.com","jdfslkd");
?>