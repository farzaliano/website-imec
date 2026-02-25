<?php  

session_start();
require '../../dbc.php';
require '../../query.php';
require '../../../PHPMailer/PHPMailerAutoload.php';

$query_data_phpmailer = "SELECT * FROM phpmailer";
$data_phpmailer = query($query_data_phpmailer);

$query_navigasi_logo = "SELECT navigasi_site_url, navigasi_logo_url, navigasi_logo_title, navigasi_logo_image FROM navigasi_logo ORDER BY position";
$data_navigasi_logo = query($query_navigasi_logo);

$imec_img = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/img/".$data_navigasi_logo[0]["navigasi_logo_image"];
$imec_alt = $data_navigasi_logo[0]["navigasi_logo_title"];
$trinity_img = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/img/".$data_navigasi_logo[1]["navigasi_logo_image"];
$trinity_alt = $data_navigasi_logo[1]["navigasi_logo_title"];
$imec_url = $data_navigasi_logo[0]["navigasi_logo_url"];

$from = $data_phpmailer[0]['email'];
$to = $data_phpmailer[0]['receive_email'];

$mail = new PHPMailer;
$mail->isSMTP();

// Server configuration
if ((isset($_POST["nama"]) && isset($_POST["email"]) && isset($_POST["pesan"]) && isset($_POST["phone"])) && ($_POST["nama"] != "" && $_POST["email"] != "" && $_POST["pesan"] != "" && $_POST["phone"] != "" ))
{
	    $nama = $_POST["nama"];
        $email = $_POST["email"];
        $pesan = $_POST["pesan"];
        $phone = $_POST["phone"];


        // Cek format email
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
	  		echo "ERROR_EMAIL_FORMAT";
	  		return false; 
		}

		$message = file_get_contents('format_sendemail.html'); 
		$message = str_replace('%nama%', $nama, $message);
		$message = str_replace('%email%', $email, $message);
		$message = str_replace('%phone%', $phone, $message);
		$message = str_replace('%pesan%', $pesan, $message);
	    $message = str_replace('%imec_img%', $imec_img, $message); 
	    $message = str_replace('%imec_alt%', $imec_alt, $message); 
	    $message = str_replace('%trinity_img%', $trinity_img, $message); 
	    $message = str_replace('%trinity_alt%', $trinity_alt, $message); 
	    $message = str_replace('%imec_url%', $imec_url, $message); 

        $mail->Host = 'mail.i-mec.id';
        $mail->Port = 465;
        $mail->SMTPSecure = 'ssl';
        $mail->SMTPAuth = true;
        $mail->Username = $data_phpmailer[0]['email'];
        $mail->Password = $data_phpmailer[0]['password'];

		// Message Configuration
		$mail->setFrom($from, 'I-MEC');
		$mail->addAddress($to, '');
		$mail->Subject = "Notifikasi Pesan - Kontak Kami";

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
}
else
{
	echo "ERROR_FIELD_NULL";
	return false;
}
?>			