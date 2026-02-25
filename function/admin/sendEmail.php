<?php  

session_start();
require '../dbc.php';
require '../query.php';
require '../../PHPMailer/PHPMailerAutoload.php';

$query_data_phpmailer = "SELECT * FROM phpmailer";
$data_phpmailer = query($query_data_phpmailer);

$query_navigasi_logo = "SELECT navigasi_site_url, navigasi_logo_url, navigasi_logo_title, navigasi_logo_image FROM navigasi_logo ORDER BY position";
$data_navigasi_logo = query($query_navigasi_logo);

$imec_img = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/img/".$data_navigasi_logo[0]["navigasi_logo_image"];
$imec_alt = $data_navigasi_logo[0]["navigasi_logo_title"];
$trinity_img = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/img/".$data_navigasi_logo[1]["navigasi_logo_image"];
$trinity_alt = $data_navigasi_logo[1]["navigasi_logo_title"];
$imec_url = $data_navigasi_logo[0]["navigasi_logo_url"];

if( !isset($_SESSION["bypass"]))
{
	echo $_SESSION["bypass"];
	header("Location: ../../i-mec-org/signin.php");
	exit;
}

$from = $data_phpmailer[0]['email'];
$to = $data_phpmailer[0]['receive_email'];

$email_name = $_POST['email'];
$username = $_POST['username'];
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];

$query = "SELECT id FROM detail_admin WHERE username = '$username'";
$result = mysqli_query($dbconn, $query);
$row = mysqli_fetch_assoc($result);
$id = $row["id"];

//Set password hash for sending values.
$valid = password_hash(date('Y-m-d', time() + 60 * 60 * 24), PASSWORD_DEFAULT);
$id = password_hash($id, PASSWORD_DEFAULT);

$link_get = $id ."-".$valid;
  
//$username = password_hash($username, PASSWORD_DEFAULT);
$direct = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/content-mgmt/Verification.php?id=" . $link_get;
// $direct = "http://team2umt.epizy.com/i-mec-login1/content-mgmt/Verification.php?id=" . $link_get;

$mail = new PHPMailer;
$mail->isSMTP();

    // Server configuration
	$message = file_get_contents('sendemail.html'); 
	$message = str_replace('%first_name%', $first_name, $message);
	$message = str_replace('%last_name%', $last_name, $message);
	$message = str_replace('%username%', $username, $message);
	$message = str_replace('%direct%', $direct, $message);
    $message = str_replace('%imec_img%', $imec_img, $message); 
    $message = str_replace('%imec_alt%', $imec_alt, $message); 
    $message = str_replace('%trinity_img%', $trinity_img, $message); 
    $message = str_replace('%trinity_alt%', $trinity_alt, $message); 
    $message = str_replace('%imec_url%', $imec_url, $message); 
    $message = str_replace('%url_button%', $direct, $message); 

    $mail->Host = 'mail.i-mec.id';
    $mail->Port = 465;
    $mail->SMTPSecure = 'ssl';
    $mail->SMTPAuth = true;
    $mail->Username = $data_phpmailer[0]['email'];
    $mail->Password = $data_phpmailer[0]['password'];

	// Message Configuration
	$mail->setFrom($from, 'I-MEC');
	$mail->addAddress($email_name, $first_name);
	$mail->Subject = "Aktivasi Akun";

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
		  	
?>			