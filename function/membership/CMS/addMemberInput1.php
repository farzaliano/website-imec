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

// Check voucher
$query_check_voucher = "SELECT voucher_id FROM voucher WHERE ((voucher_active_date <= DATE(NOW()) AND voucher_expire_date >= DATE(NOW())) AND voucher_status = ?) AND voucher_category = ?";

$params = array("ss", '1', 'first member');

$result_check_voucher = queryReadAll($query_check_voucher,$params);

// if ($_POST['nama'] != "" && $_POST['email'] != "" && $_POST['phone'] != "")  
if ($_POST['nama'] != "" && $_POST['email'] != "") 

{

	// Inisialisasi

	$nama = mysqli_real_escape_string($dbconn, strtolower(stripslashes(htmlspecialchars($_POST['nama']))));

	$email = mysqli_real_escape_string($dbconn, strtolower(stripslashes(htmlspecialchars($_POST['email']))));

	$phone = mysqli_real_escape_string($dbconn, strtolower(stripslashes(htmlspecialchars($_POST['phone']))));

	$kategori_member = mysqli_real_escape_string($dbconn, strtolower(stripslashes(htmlspecialchars($_POST['kategori']))));


	// Cek username sudah ada atau belum
	$query_email = "SELECT email FROM applicant WHERE email = ?";

	$params = array("s" , $email);

	$result_email = queryReadAll($query_email,$params);

	// Cek email
	if(!empty($result_email))
	{
		echo "ERROR_EMAIL_EXIST";
		return false;
	}

	$str = "";

	$characters = array_merge(range('A','Z'), range('a','z'), range('0','9'));

	$max = count($characters) - 1;

	for ($i = 0; $i < 5; $i++) {

		$rand = mt_rand(0, $max);

		$str .= $characters[$rand];

	}

	$new_pwd = $str;

	$password = password_hash($new_pwd, PASSWORD_DEFAULT);

	$id = noapplicantbaru();

	if ($kategori_member == "centre") {
		$kategori = "Exam Centre/Sekolah Musik";
	}
	elseif ($kategori_member == "studio") {
		$kategori = "Private Studio/Guru Musik";
	}
		

	$query1 = "INSERT INTO applicant(applicant_id, kategori_applicant, nama, email, telepon, password, applicant_status, applicant_membership, create_date, update_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

	$params = array("ssssssssss", $id, $kategori, $nama, $email, $phone, $password, '0', '1', date('Y-m-d'), date('Y-m-d'));
	
	if (queryExecute($query1,$params)) 
	{
		
		if (count($result_check_voucher) > 0) {
			for ($i=0; $i < count($result_check_voucher); $i++) { 
				// Gift Voucher
				$query_insert_voucher = "INSERT INTO applicant_voucher(voucher_id, applicant_id, voucher_receive_date, status) VALUES (?,?,?,?)";
				
				$params = array("ssss", $result_check_voucher[$i]['voucher_id'], $id, date('Y-m-d'), '1');
				
				$result_insert_voucher = queryExecute($query_insert_voucher,$params);
			}
		}

		$from = $data_phpmailer[0]['email'];

		$mail = new PHPMailer;

		$mail->isSMTP();


		$query = "SELECT applicant_id FROM applicant WHERE email = ?";

		$params = array("s" , $email);

		$result = queryReadAll($query,$params);

		$id = $result[0]["applicant_id"];


		//Set password hash for sending values.

		$valid = password_hash(date('Y-m-d', time() + 60 * 60 * 24), PASSWORD_DEFAULT);

		$id_hash = password_hash($id, PASSWORD_DEFAULT);

		

		$link_get = $id_hash ."-". $valid;

		$direct = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/membership/verifikasi_id.php?id=" . $link_get;


		$message = file_get_contents('format_activate_member.html'); 
		$message = str_replace('%nama%', $nama, $message); 
		$message = str_replace('%id%', $id, $message); 
		$message = str_replace('%email%', $email, $message); 
		$message = str_replace('%direct%', $direct, $message);
		$message = str_replace('%pwd%', $new_pwd, $message);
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

		$mail->Subject = "Notifikasi Verifikasi ID";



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

}

else

{

	echo "ERROR_FIELD_NULL";

}

?>