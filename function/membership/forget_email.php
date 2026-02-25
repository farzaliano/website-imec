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

$from = 'john@dhani.com';


if (isset($_POST["id_member"]) && isset($_POST["id_email"])) {
   $id_member = $_POST['id_member'];
   $id_email = $_POST['id_email'];
   $kategori_member = $_POST['kategori_member'];

   if ($id_member == "" && $id_email == "") {
        echo "ERROR_FIELD_NULL";
        return false;
   }
}
else
{
    echo "ERROR_FIELD_NULL";
    return false;
}

$mail = new PHPMailer;
$mail->isSMTP();

if ($id_member != "") {
    $kode_kategori = substr($id_member, 4, 2);

    if ($kode_kategori == '01') 
    {    

        $query = "SELECT applicant_id, email, nama FROM applicant WHERE applicant_id = ? AND password != ?";

        $params = array("ss" , $id_member, '');

        $result = queryReadAll($query,$params);

        if($result)
        {
            $id = $result[0]["applicant_id"];
            $email_name = $result[0]["email"];
            $nama = $result[0]["nama"];
          
            //Set password hash for sending values.
            $valid = password_hash(date('Y-m-d', time() + 60 * 60 * 24), PASSWORD_DEFAULT);
            $id_hash = password_hash($id, PASSWORD_DEFAULT);

            $link_get = $id_hash ."-".$valid;
            $direct = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/membership/reset_id.php?id=" . $link_get;
            // $direct = "http://imec-project.epizy.com/membership/reset_id.php?id=" . $link_get;
            // $direct = "http://localhost:99/imec-presentasi/imec-8/membership/reset_id.php?id=" . $link_get;

            $message = file_get_contents('format_recovery.html'); 
            $message = str_replace('%nama%', $nama, $message); 
            $message = str_replace('%direct%', $direct, $message);
            $message = str_replace('%imec_img%', $imec_img, $message); 
            $message = str_replace('%imec_alt%', $imec_alt, $message); 
            $message = str_replace('%trinity_img%', $trinity_img, $message); 
            $message = str_replace('%trinity_alt%', $trinity_alt, $message); 
            $message = str_replace('%imec_url%', $imec_url, $message); 
            $message = str_replace('%url_button%', $direct, $message); 

            // Server configuration
            $mail->Host = 'mail.dhani.com';
            $mail->Port = 25;
            $mail->SMTPSecure = '';
            $mail->SMTPAuth = true;
            $mail->Username = 'john@dhani.com';
            $mail->Password = 'Dhaniii.k95';

            // Message Configuration
            $mail->setFrom($from, 'I-MEC');
            $mail->addAddress($email_name, '');
            $mail->Subject = "Notifikasi Reset ID";

            $mail->MsgHTML($message);
            $mail->IsHTML(true); 
            $mail->CharSet="utf-8";

            if ($mail->send()) {
                echo "success";
                return false;
            } else {
                echo 'Mailer Error: ' . $mail->ErrorInfo;
                echo "failed";
                return false;
            }
        }
        else
        {
          echo "nouser";
          return false;
        }

    }
    else if($kode_kategori == '02')
    {

        $query = "SELECT member_id, email, nama FROM member WHERE member_id = ? AND password != ?";

        $params = array("ss" , $id_member, '');

        $result = queryReadAll($query,$params);

        if($result)
        {
            $id = $result[0]["member_id"];
            $email_name = $result[0]["email"];
            $nama = $result[0]["nama"];

            //Set password hash for sending values.
            $valid = password_hash(date('Y-m-d', time() + 60 * 60 * 24), PASSWORD_DEFAULT);
            $id_hash = password_hash($id, PASSWORD_DEFAULT);

            $link_get = $id_hash ."-".$valid;
            $direct = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/membership/reset_id.php?id=" . $link_get;
            // $direct = "http://imec-project.epizy.com/membership/reset_id.php?id=" . $link_get;
            // $direct = "http://localhost:99/imec-presentasi/imec-8/membership/reset_id.php?id=" . $link_get;

            $message = file_get_contents('format_recovery.html'); 
            $message = str_replace('%nama%', $nama, $message); 
            $message = str_replace('%direct%', $direct, $message);
            $message = str_replace('%imec_img%', $imec_img, $message); 
            $message = str_replace('%imec_alt%', $imec_alt, $message); 
            $message = str_replace('%trinity_img%', $trinity_img, $message); 
            $message = str_replace('%trinity_alt%', $trinity_alt, $message); 
            $message = str_replace('%imec_url%', $imec_url, $message); 
            $message = str_replace('%url_button%', $direct, $message); 
            
            // Server configuration
            $mail->Host = 'mail.dhani.com';
            $mail->Port = 25;
            $mail->SMTPSecure = '';
            $mail->SMTPAuth = true;
            $mail->Username = 'john@dhani.com';
            $mail->Password = 'Dhaniii.k95';

            // Message Configuration
            $mail->setFrom($from, 'I-MEC');
            $mail->addAddress($email_name, '');
            $mail->Subject = "Notifikasi Reset ID";

            $mail->MsgHTML($message);
            $mail->IsHTML(true); 
            $mail->CharSet="utf-8";

            if ($mail->send()) {
                echo "success";
                return false;
            } else {
                echo 'Mailer Error: ' . $mail->ErrorInfo;
                echo "failed";
                return false;
            }
        }
        else
        {
          echo "nouser";
          return false;
        }

    }
    else
    {
          echo "nouser";
          return false;
    }
}
else if ($id_email != "")
{
    if ($kategori_member == "centre" || $kategori_member == "studio") {
        $query = "SELECT applicant_id, email, nama FROM applicant WHERE email = ? AND password != ?";

        $params = array("ss" , $id_email, '');

        $result = queryReadAll($query,$params);

        if($result)
        {
            $id = $result[0]["applicant_id"];
            $email_name = $result[0]["email"];
            $nama = $result[0]["nama"];
          
            //Set password hash for sending values.
            $valid = password_hash(date('Y-m-d', time() + 60 * 60 * 24), PASSWORD_DEFAULT);
            $id_hash = password_hash($id, PASSWORD_DEFAULT);

            $link_get = $id_hash ."-".$valid;
            $direct = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/membership/reset_id.php?id=" . $link_get;
            // $direct = "http://imec-project.epizy.com/membership/reset_id.php?id=" . $link_get;
            // $direct = "http://localhost:99/imec-presentasi/imec-8/membership/reset_id.php?id=" . $link_get;

            $message = file_get_contents('format_recovery.html'); 
            $message = str_replace('%nama%', $nama, $message); 
            $message = str_replace('%direct%', $direct, $message);
            $message = str_replace('%imec_img%', $imec_img, $message); 
            $message = str_replace('%imec_alt%', $imec_alt, $message); 
            $message = str_replace('%trinity_img%', $trinity_img, $message); 
            $message = str_replace('%trinity_alt%', $trinity_alt, $message); 
            $message = str_replace('%imec_url%', $imec_url, $message); 
            $message = str_replace('%url_button%', $direct, $message); 

            // Server configuration
            $mail->Host = 'mail.dhani.com';
            $mail->Port = 25;
            $mail->SMTPSecure = '';
            $mail->SMTPAuth = true;
            $mail->Username = 'john@dhani.com';
            $mail->Password = 'Dhaniii.k95';

            // Message Configuration
            $mail->setFrom($from, 'I-MEC');
            $mail->addAddress($email_name, '');
            $mail->Subject = "Notifikasi Reset ID";

            $mail->MsgHTML($message);
            $mail->IsHTML(true); 
            $mail->CharSet="utf-8";

            if ($mail->send()) {
                echo "success";
                return false;
            } else {
                echo 'Mailer Error: ' . $mail->ErrorInfo;
                echo "failed";
                return false;
            }
        }
        else
        {
          echo "nouser";
          return false;
        }

    }
    else if ($kategori_member == "individual")
    {
        $query = "SELECT member_id, email, nama FROM member WHERE email = ? AND password != ?";

        $params = array("ss" , $id_email, '');

        $result = queryReadAll($query,$params);


        if($result)
        {
            $id = $result[0]["member_id"];
            $email_name = $result[0]["email"];
            $nama = $result[0]["nama"];
          
            //Set password hash for sending values.
            $valid = password_hash(date('Y-m-d', time() + 60 * 60 * 24), PASSWORD_DEFAULT);
            $id_hash = password_hash($id, PASSWORD_DEFAULT);

            $link_get = $id_hash ."-".$valid;
            $direct = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/membership/reset_id.php?id=" . $link_get;
            // $direct = "http://imec-project.epizy.com/membership/reset_id.php?id=" . $link_get;
            // $direct = "http://localhost:99/imec-presentasi/imec-8/membership/reset_id.php?id=" . $link_get;

            $message = file_get_contents('format_recovery.html'); 
            $message = str_replace('%nama%', $nama, $message); 
            $message = str_replace('%direct%', $direct, $message);
            $message = str_replace('%imec_img%', $imec_img, $message); 
            $message = str_replace('%imec_alt%', $imec_alt, $message); 
            $message = str_replace('%trinity_img%', $trinity_img, $message); 
            $message = str_replace('%trinity_alt%', $trinity_alt, $message); 
            $message = str_replace('%imec_url%', $imec_url, $message); 
            $message = str_replace('%url_button%', $direct, $message); 

            // Server configuration
            $mail->Host = 'mail.dhani.com';
            $mail->Port = 25;
            $mail->SMTPSecure = '';
            $mail->SMTPAuth = true;
            $mail->Username = 'john@dhani.com';
            $mail->Password = 'Dhaniii.k95';

            // Message Configuration
            $mail->setFrom($from, 'I-MEC');
            $mail->addAddress($email_name, '');
            $mail->Subject = "Notifikasi Reset ID";

            $mail->MsgHTML($message);
            $mail->IsHTML(true); 
            $mail->CharSet="utf-8";

            if ($mail->send()) {
                echo "success";
                return false;
            } else {
                echo 'Mailer Error: ' . $mail->ErrorInfo;
                echo "failed";
                return false;
            }
        }
        else
        {
          echo "nouser";
          return false;
        }
    }
    else
    {
      echo "nouser";
      return false;
    }
}
else
{
  echo "nouser";
  return false;
}

?>              