<?php  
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

$url_button = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/admin/login.php";

$from = $data_phpmailer[0]['email'];
$to = $data_phpmailer[0]['receive_email'];

if (isset($_POST["upload_date"]) && isset($_POST["tipe_upload"]) && isset($_POST["nama"]) && isset($_POST["informasi"]) && isset($_POST["upload_file"])) 
{

		$tipe_upload = mysqli_real_escape_string($dbconn, strtolower(stripslashes(htmlspecialchars($_POST['tipe_upload']))));
		$nama = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['nama'])));
		$informasi = mysqli_real_escape_string($dbconn, strtolower(stripslashes(htmlspecialchars($_POST['informasi']))));
		$upload_file = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['upload_file'])));	
		$upload_date = mysqli_real_escape_string($dbconn, stripslashes(date('Y-m-d H:i:s', strtotime($_POST['upload_date']))));



		$query_master = "INSERT INTO upload_file VALUES (?, ?, ?, ?, ?, ?)";
		
		$params = array("isssss", '', $nama, $upload_file, $tipe_upload, $upload_date, $informasi);
		
		$result = queryExecute($query_master,$params);
		
		if ($result) 
		{
			$mail = new PHPMailer;
			$mail->isSMTP();

			// Server configuration
			$tipe = $_POST["tipe_upload"];
			$info = $_POST["informasi"];
			$nama = $_POST["nama"];
			$date = date('d-m-Y', strtotime($upload_date));

			$query_tipe = "SELECT tipe_upload_name FROM tipe_upload WHERE tipe_upload_id = '$tipe_upload'";
			$data_tipe = query($query_tipe);

			$tipe = $data_tipe[0]['tipe_upload_name'];

			$message = file_get_contents('format_uploadpage.html'); 
			$message = str_replace('%tipe%', $tipe, $message); 
			$message = str_replace('%tgl%', $date, $message);
			$message = str_replace('%nama%', $nama, $message); 
			$message = str_replace('%info%', $info, $message);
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
			$mail->Subject = "Notifikasi Halaman Upload - ".$tipe;
			$mail->addAttachment("../../../upload_file/upload_page/".$upload_file);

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
			echo "failed";
			return false;
		}
}
else
{
	echo "failed";
	return false;
}
?>