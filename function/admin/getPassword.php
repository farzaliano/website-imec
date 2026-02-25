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
$username = $_POST['username'];

$query = "SELECT id, email, first_name, last_name FROM detail_admin WHERE username = '$username'";
$result = mysqli_query($dbconn, $query);

if($row = mysqli_fetch_assoc($result))
{
    $id = $row["id"];
    $email_name = $row["email"];
    $first_name = $row["first_name"];
    $last_name = $row["last_name"];

    
    //Set password hash for sending values.
    $valid = password_hash(date('Y-m-d', time() + 60 * 60 * 24), PASSWORD_DEFAULT);
    $id = password_hash($id, PASSWORD_DEFAULT);
    
    $link_get = $id ."-".$valid;
    $direct = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/content-mgmt/ResetID.php?id=" . $link_get;
    // $direct = "http://team2umt.epizy.com/i-mec-login/content-mgmt/ResetID.php?id=" . $link_get;

    $mail = new PHPMailer;
    $mail->isSMTP();

    // Server configuration
    $message = file_get_contents('getPassword.html'); 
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
    $mail->Subject = "Pemulihan Akun";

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
  echo "nouser";
  return false;
}


?>      