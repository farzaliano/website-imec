<?php  
require '../function/dbc.php';
require '../function/query.php';
require '../PHPMailer/PHPMailerAutoload.php';

$query_data_phpmailer = "SELECT * FROM phpmailer";
$data_phpmailer = query($query_data_phpmailer);

$query_navigasi_logo = "SELECT navigasi_site_url, navigasi_logo_url, navigasi_logo_title, navigasi_logo_image FROM navigasi_logo ORDER BY position";
$data_navigasi_logo = query($query_navigasi_logo);

$imec_img = "https://i-mec.id/img/".$data_navigasi_logo[0]["navigasi_logo_image"];
$imec_alt = $data_navigasi_logo[0]["navigasi_logo_title"];
$trinity_img = "https://i-mec.id/img/".$data_navigasi_logo[1]["navigasi_logo_image"];
$trinity_alt = $data_navigasi_logo[1]["navigasi_logo_title"];
$imec_url = $data_navigasi_logo[0]["navigasi_logo_url"];

$url_button = "https://i-mec.id/admin/login.php";

$from = $data_phpmailer[0]['email'];
$to = $data_phpmailer[0]['receive_email'];

$mail = new PHPMailer;
$mail->isSMTP();

// Server configuration
$message = file_get_contents('format_reminder_log.html'); 
$message = str_replace('%imec_img%', $imec_img, $message); 
$message = str_replace('%imec_alt%', $imec_alt, $message); 
$message = str_replace('%trinity_img%', $trinity_img, $message); 
$message = str_replace('%trinity_alt%', $trinity_alt, $message); 
$message = str_replace('%imec_url%', $imec_url, $message); 
$message = str_replace('%url_button%', $url_button, $message); 

$mail->Host = 'mail.i-mec.id';
$mail->Port = 465;
$mail->SMTPSecure = 'ssl';
$mail->SMTPAuth = true;
$mail->Username = $data_phpmailer[0]['email'];
$mail->Password = $data_phpmailer[0]['password'];

// Message Configuration
$mail->setFrom($from, 'I-MEC');
$mail->addAddress($to, '');
$mail->Subject = 'Backup Admin Log';

$mail->MsgHTML($message);
$mail->IsHTML(true); 
$mail->CharSet="utf-8";

if ($mail->send()) {
  echo "success";
  return false;
} else {
  
  echo "failed";
  return false;
}
echo 'Mailer Error: ' . $mail->ErrorInfo;
?>			