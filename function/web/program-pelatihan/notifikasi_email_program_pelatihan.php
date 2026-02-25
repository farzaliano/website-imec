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

$url_button = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/admin/login.php";

$from = $data_phpmailer[0]['email'];
$to = $data_phpmailer[0]['receive_email'];

$mail = new PHPMailer;
$mail->isSMTP();

// Server configuration
if (isset($_POST["genre"]) && isset($_POST["instrument"]) && isset($_POST["grade"]) && isset($_POST["layanan"]) && isset($_POST["id"]) && isset($_POST["nama"]) && isset($_POST["email"]) && isset($_POST["telp"]) && isset($_POST["date"])) {
  
	$genre = $_POST["genre"];
    $instrument = $_POST["instrument"];
    $grade = $_POST["grade"];
    $layanan = $_POST["layanan"];
    $id = $_POST["id"];
    $nama = $_POST["nama"];
    $email = $_POST["email"];
    $telp = $_POST["telp"];
    $date = date('d-m-Y', strtotime($_POST["date"]));

    if ($genre == "" && $instrument == "" && $grade == "" && $layanan == "") {

      $layanan = "";
      $genre = "";
      $instrument = "";
      $grade = "";

      $message = file_get_contents('format_pelatihan.html'); 
      $message = str_replace('%id%', $id, $message); 
      $message = str_replace('%nama%', $nama, $message); 
      $message = str_replace('%email%', $email, $message); 
      $message = str_replace('%layanan%', $layanan, $message);
      $message = str_replace('%grade%', $grade, $message);
      $message = str_replace('%instrument%', $instrument, $message);
      $message = str_replace('%genre%', $genre, $message);
      $message = str_replace('%telp%', $telp, $message);
      $message = str_replace('%date%', $date, $message);
      $message = str_replace('%imec_img%', $imec_img, $message); 
      $message = str_replace('%imec_alt%', $imec_alt, $message); 
      $message = str_replace('%trinity_img%', $trinity_img, $message); 
      $message = str_replace('%trinity_alt%', $trinity_alt, $message); 
      $message = str_replace('%imec_url%', $imec_url, $message); 
      $message = str_replace('%url_button%', $url_button, $message); 

    }
    elseif ($genre == "" && $instrument == "" && $grade == "" && $layanan != "") {

      $layanan = "Layanan : " . $layanan;
      $genre = "";
      $instrument = "";
      $grade = "";

      $message = file_get_contents('format_pelatihan.html'); 
      $message = str_replace('%id%', $id, $message); 
      $message = str_replace('%nama%', $nama, $message); 
      $message = str_replace('%email%', $email, $message); 
      $message = str_replace('%layanan%', $layanan, $message);
      $message = str_replace('%grade%', $grade, $message);
      $message = str_replace('%instrument%', $instrument, $message);
      $message = str_replace('%genre%', $genre, $message);
      $message = str_replace('%telp%', $telp, $message);
      $message = str_replace('%date%', $date, $message);
      $message = str_replace('%imec_img%', $imec_img, $message); 
      $message = str_replace('%imec_alt%', $imec_alt, $message); 
      $message = str_replace('%trinity_img%', $trinity_img, $message); 
      $message = str_replace('%trinity_alt%', $trinity_alt, $message); 
      $message = str_replace('%imec_url%', $imec_url, $message); 
      $message = str_replace('%url_button%', $url_button, $message); 

    }
    elseif ($genre != "" && $instrument != "" && $grade != "" && $layanan == "") {

      $layanan = "";
      $genre = "Genre : " . $genre;
      $instrument = "Instrument : " . $instrument;
      $grade = "Grade : " . $grade;

      $message = file_get_contents('format_pelatihan.html'); 
      $message = str_replace('%id%', $id, $message); 
      $message = str_replace('%nama%', $nama, $message); 
      $message = str_replace('%email%', $email, $message); 
      $message = str_replace('%layanan%', $layanan, $message);
      $message = str_replace('%grade%', $grade, $message);
      $message = str_replace('%instrument%', $instrument, $message);
      $message = str_replace('%genre%', $genre, $message);
      $message = str_replace('%telp%', $telp, $message);
      $message = str_replace('%date%', $date, $message);
      $message = str_replace('%imec_img%', $imec_img, $message); 
      $message = str_replace('%imec_alt%', $imec_alt, $message); 
      $message = str_replace('%trinity_img%', $trinity_img, $message); 
      $message = str_replace('%trinity_alt%', $trinity_alt, $message); 
      $message = str_replace('%imec_url%', $imec_url, $message); 
      $message = str_replace('%url_button%', $url_button, $message); 
      
    }

      $mail->Host = 'mail.i-mec.id';
      $mail->Port = 465;
      $mail->SMTPSecure = 'ssl';
      $mail->SMTPAuth = true;
      $mail->Username = $data_phpmailer[0]['email'];
      $mail->Password = $data_phpmailer[0]['password'];

      // Message Configuration
      $mail->setFrom($from, 'I-MEC');
      $mail->addAddress($to, '');
      $mail->Subject = 'Notifikasi Pemesanan - Program Pelatihan - '.$id;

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
}



?>			