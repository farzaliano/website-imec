<?php  
require '../function/dbc.php';
require '../function/query.php';
require '../PHPMailer/PHPMailerAutoload.php';

$query_data_schedule = "SELECT * FROM member_schedule s join member m on s.member_id = m.member_id join exam_schedule e on e.exam_schedule_id = s.exam_schedule_id WHERE exam_schedule_start_date >= DATE(NOW()) OR exam_schedule_end_date >= DATE(NOW());";
$data_schedule = query($query_data_schedule);

$query_data_phpmailer = "SELECT * FROM phpmailer";
$data_phpmailer = query($query_data_phpmailer);

$query_navigasi_logo = "SELECT navigasi_site_url, navigasi_logo_url, navigasi_logo_title, navigasi_logo_image FROM navigasi_logo ORDER BY position";
$data_navigasi_logo = query($query_navigasi_logo);

$imec_img = "https://i-mec.id/img/".$data_navigasi_logo[0]["navigasi_logo_image"];
$imec_alt = $data_navigasi_logo[0]["navigasi_logo_title"];
$trinity_img = "https://i-mec.id/img/".$data_navigasi_logo[1]["navigasi_logo_image"];
$trinity_alt = $data_navigasi_logo[1]["navigasi_logo_title"];
$imec_url = $data_navigasi_logo[0]["navigasi_logo_url"];

$url_button = "https://i-mec.id/membership/masuk";

$date = strtotime(date("Y-m-d") . ' +7 day');

foreach ($data_schedule as $row) {
    
	// Jika sudah mencapai atau dibawah 7 hari expired
	if (strtotime($row["exam_schedule_start_date"]) <= $date) {
        if(strtotime($row["exam_schedule_start_date"]) >= strtotime(date("Y-m-d")))
        {
            $from = $data_phpmailer[0]['email'];

            $mail = new PHPMailer;
            $mail->isSMTP();

            $message = file_get_contents('format_reminder_schedule.html'); 
            $message = str_replace('%nama%', $row["nama"], $message); 
            $message = str_replace('%nama_ujian%', $row["exam_schedule_name"], $message); 
            $message = str_replace('%tanggal%', date("d F Y", strtotime($row["exam_schedule_start_date"])), $message);
            $message = str_replace('%imec_img%', $imec_img, $message); 
            $message = str_replace('%imec_alt%', $imec_alt, $message); 
            $message = str_replace('%trinity_img%', $trinity_img, $message); 
            $message = str_replace('%trinity_alt%', $trinity_alt, $message); 
            $message = str_replace('%imec_url%', $imec_url, $message); 
            $message = str_replace('%url_button%', $url_button, $message); 

            // Server configuration
            $mail->Host = 'mail.i-mec.id';
            $mail->Port = 465;
            $mail->SMTPSecure = 'ssl';
            $mail->SMTPAuth = true;
            $mail->Username = $data_phpmailer[0]['email'];
            $mail->Password = $data_phpmailer[0]['password'];

            // Message Configuration
            $mail->setFrom($from, 'I-MEC');
            $mail->addAddress($row["email"], '');
            $mail->Subject = "Jadwal Ujian";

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
	}
    else{
        echo "no schedule";
    }
}

?>