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

	// Inisialisasi
	$id = mysqli_real_escape_string($dbconn, strtolower(stripslashes(htmlspecialchars($_POST['id']))));

	$str = "";
	$characters = array_merge(range('A','Z'), range('a','z'), range('0','9'));
	$max = count($characters) - 1;

	for ($i = 0; $i < 5; $i++) {
		$rand = mt_rand(0, $max);
		$str .= $characters[$rand];
	}

	$new_pwd = $str;
	$password = password_hash($new_pwd, PASSWORD_DEFAULT);


	$from = $data_phpmailer[0]['email'];
	$mail = new PHPMailer;
	$mail->isSMTP();

	$query = "SELECT applicant_id, nama, email FROM applicant WHERE applicant_id = ?";
	$params = array("s" , $id);
	$result = queryReadAll($query,$params);

	if (empty($result)) {
		$query = "SELECT member_id, nama, email FROM member WHERE member_id = ?";
		$params = array("s" , $id);
		$result = queryReadAll($query,$params);

		$nama = $result[0]["nama"];
		$email = $result[0]["email"];

		$query1 = "UPDATE member SET password=?, update_date=? WHERE member_id = ?";	
		$params = array("sss", $password, date('Y-m-d'), $id);

		if (queryExecute($query1,$params)) {
			$status_exec = true;
		}
		else
		{
			$status_exec = false;
		}
	}
	else{
		$nama = $result[0]["nama"];
		$email = $result[0]["email"];

		$query1 = "UPDATE applicant SET password=?, update_date=? WHERE applicant_id = ?";	
		$params = array("sss", $password, date('Y-m-d'), $id);

		if (queryExecute($query1,$params)) {
			$status_exec = true;
		}
		else
		{
			$status_exec = false;
		}
	}

	if ($status_exec) {
		//Set password hash for sending values.
		$valid = password_hash(date('Y-m-d', time() + 60 * 60 * 24), PASSWORD_DEFAULT);
		$id_hash = password_hash($id, PASSWORD_DEFAULT);
		$link_get = $id_hash ."-". $valid;

		$direct = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/membership/verifikasi_id.php?id=" . $link_get;

		$message = file_get_contents('format_resend.html'); 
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

		$mail->Subject = "Notifikasi Resend Verifikasi ID";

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


?>