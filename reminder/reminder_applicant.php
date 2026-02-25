<?php  
require '../function/dbc.php';
require '../function/query.php';
require '../PHPMailer/PHPMailerAutoload.php';

$query_data_applicant = "SELECT expire_date, applicant_status, nama, email, applicant_id FROM applicant WHERE applicant_status = '1'";
$data_applicant = query($query_data_applicant);

$query_data_phpmailer = "SELECT * FROM phpmailer";
$data_phpmailer = query($query_data_phpmailer);

$query_navigasi_logo = "SELECT navigasi_site_url, navigasi_logo_url, navigasi_logo_title, navigasi_logo_image FROM navigasi_logo ORDER BY position";
$data_navigasi_logo = query($query_navigasi_logo);

$imec_img = "https://i-mec.id/img/".$data_navigasi_logo[0]["navigasi_logo_image"];
$imec_alt = $data_navigasi_logo[0]["navigasi_logo_title"];
$trinity_img = "https://i-mec.id/img/".$data_navigasi_logo[1]["navigasi_logo_image"];
$trinity_alt = $data_navigasi_logo[1]["navigasi_logo_title"];
$imec_url = $data_navigasi_logo[0]["navigasi_logo_url"];

$url_button = "https://i-mec.id/img/membership/masuk";

$date = strtotime(date("Y-m-d") . ' +7 day');

// Member Applicant
foreach ($data_applicant as $row1) {
    
	// Jika sudah mencapai atau dibawah 7 hari expired
	if (strtotime($row1["expire_date"]) <= $date && $row1["applicant_status"] == '1') {

		$from = $data_phpmailer[0]['email'];

		$mail = new PHPMailer;
		$mail->isSMTP();

	    $message = file_get_contents('format_reminder_member.html'); 
	    $message = str_replace('%nama%', $row1["nama"], $message); 
	    $message = str_replace('%berlaku%', date("d F Y", strtotime($row1["expire_date"])), $message);
	    $message = str_replace('%imec_img%', $imec_img, $message); 
	    $message = str_replace('%imec_alt%', $imec_alt, $message); 
	    $message = str_replace('%trinity_img%', $trinity_img, $message); 
	    $message = str_replace('%trinity_alt%', $trinity_alt, $message); 
	    $message = str_replace('%imec_url%', $imec_url, $message); 
	    
	    // Server configuration
        $mail->Host = 'mail.i-mec.id';
        $mail->Port = 465;
        $mail->SMTPSecure = 'ssl';
        $mail->SMTPAuth = true;
        $mail->Username = $data_phpmailer[0]['email'];
        $mail->Password = $data_phpmailer[0]['password'];

	    // Message Configuration
	    $mail->setFrom($from, 'I-MEC');
	    $mail->addAddress($row1["email"], '');
	    $mail->Subject = "Masa Berlaku Membership";

	    $mail->MsgHTML($message);
	    $mail->IsHTML(true); 
	    $mail->CharSet="utf-8";

        if ($mail->send()) {
            echo "success";
            echo "<br>";
        } else {
            echo "failed";
            echo "<br>";
        }
	}

	if($row1["expire_date"] < date("Y-m-d"))
	{
		$id = $row1["applicant_id"];
		$query = "UPDATE applicant SET applicant_status = 0 WHERE applicant_id = '$id'";
      	mysqli_query($dbconn, $query);
	}
}
?>