<?php
include('smtp/PHPMailerAutoload.php');

function smtp_mailer($to,$subject, $msg){
	$smtpUsername = getenv('SMTP_USERNAME');
	$smtpPassword = getenv('SMTP_PASSWORD');
	if (!$smtpUsername || $smtpPassword === false || $smtpPassword === '') return false;
	$mail = new PHPMailer(); 
	//$mail->SMTPDebug  = 3;
	$mail->IsSMTP(); 
	$mail->SMTPAuth = true; 
	$mail->SMTPSecure = 'ssl'; 
	$mail->Host = "mail.onlineagriservices.in";
	$mail->Port = 465; 
	$mail->IsHTML(true);
	$mail->CharSet = 'UTF-8';
	$mail->Username = $smtpUsername;
	$mail->Password = $smtpPassword;
	$mail->SetFrom(getenv('SMTP_FROM_ADDRESS') ?: $smtpUsername);
	$mail->Subject = $subject;
	$mail->Body =$msg;
	$mail->AddAddress($to);
	$mail->SMTPOptions=array('ssl'=>array(
		'verify_peer'=>true,
		'verify_peer_name'=>true,
		'allow_self_signed'=>false
	));
	if(!$mail->Send()){
		//echo $mail->ErrorInfo;
		return false;
	}else{
		return true;
	}
}
?>