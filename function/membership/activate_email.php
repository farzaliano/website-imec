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

$from = $data_phpmailer[0]['email'];

$mail = new PHPMailer;
$mail->isSMTP();

// Server configuration
if ((isset($_POST["email"]) && isset($_POST["kode"])) && $_POST["email"] != "") {
      $email = $_POST["email"];
      $kode = $_POST["kode"];
}
else
{
	echo "ERROR_FIELD_NULL";
	return false;
}

$kode_kategori = substr($kode, 4, 2);


if ($kode_kategori == '01') {

    $query_cek_applicant = "SELECT applicant_id, nama FROM applicant WHERE email = ?";

    $params = array("s" , $email);

    $result_cek_applicant = queryReadAll($query_cek_applicant,$params);

	if (empty($result_cek_applicant)) {
		echo  "DATA_NOT_FOUND";
		return false;
	}

}
else
{
    $query_cek_member = "SELECT member_id, nama FROM member WHERE email = ?";

    $params = array("s" , $email);

    $result_cek_member = queryReadAll($query_cek_member,$params);

	if (empty($result_cek_member)) {
		echo  "DATA_NOT_FOUND";
		return false;
	}
}

if ($kode_kategori == '01') 
{

    $query = "SELECT applicant_id, nama FROM applicant WHERE email = ?";

    $params = array("s" , $email);

    $result = queryReadAll($query,$params);

	if ($result) {
		$id = $result[0]["applicant_id"];
		$nama = $result[0]["nama"];
	}
	else
	{
	    $query = "SELECT member_id, nama FROM member WHERE email = ?";

	    $params = array("s" , $email);

	    $result = queryReadAll($query,$params);

		$id = $result[0]["member_id"];
		$nama = $result[0]["nama"];
	}

}
else
{
    $query = "SELECT member_id, nama FROM member WHERE email = ?";

    $params = array("s" , $email);

    $result = queryReadAll($query,$params);

	if ($result) {
		$id = $result[0]["member_id"];
		$nama = $result[0]["nama"];
	}
	else
	{
	    $query = "SELECT applicant_id, nama FROM applicant WHERE email = ?";

	    $params = array("s" , $email);

	    $result = queryReadAll($query,$params);

		$id = $result[0]["applicant_id"];
		$nama = $result[0]["nama"];
	}

}


//Set password hash for sending values.
$valid = password_hash(date('Y-m-d', time() + 60 * 60 * 24), PASSWORD_DEFAULT);
$id_hash = password_hash($id, PASSWORD_DEFAULT);

$link_get = $id_hash ."-".$valid;

$direct = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/membership/verifikasi_id.php?id=" . $link_get;

$message = file_get_contents('format_activate.html'); 
$message = str_replace('%nama%', $nama, $message); 
$message = str_replace('%id%', $id, $message); 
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
$mail->addAddress($email, '');
$mail->Subject = "Notifikasi Aktivasi Akun";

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