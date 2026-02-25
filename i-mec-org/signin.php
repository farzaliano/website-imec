<?php 
session_start();
require '../function/dbc.php';
require '../function/query.php';
require '../PHPMailer/PHPMailerAutoload.php';

$expire_time = 60 * 60 * 24;
$isSuccess = 0;
$failure_reason = null;
$username_exist = 0;

unset($_SESSION['username']);

// --- AUTO LOGIN VIA COOKIE ---
if(isset($_COOKIE['key'])) {   
    $key = mysqli_real_escape_string($dbconn,$_COOKIE['key']);
    $query1 = "SELECT a.username, email, id FROM admin a join detail_admin d on a.username = d.username";
    $result = mysqli_query($dbconn, $query1);
    $row = mysqli_fetch_assoc($result);
    if($row && (password_verify($row['username'], $key) || password_verify($row['email'], $key))) {
        $_SESSION["bypass"] = true;
        $_SESSION['id'] = $row['id'];
    }
}

if(isset($_SESSION['bypass'])) {
    header("Location: ../content-mgmt/cms.php");
    exit;
}

// --- PROSES LOGIN ---
if(isset($_POST['login'])) {
    $username = mysqli_real_escape_string($dbconn, $_POST['username']);
    $password = mysqli_real_escape_string($dbconn, $_POST['password']);
    
    $query2 = "SELECT a.username, email, password, status_id, id, first_name, last_name FROM admin a join detail_admin d on a.username = d.username WHERE a.username = '$username'";
    $result = mysqli_query($dbconn, $query2);
    $username_exist = mysqli_num_rows($result);
    
    $userData = null; // Simpan data user untuk keperluan email nanti

    if($username_exist === 1) {
        $userData = mysqli_fetch_assoc($result);
        if(password_verify($password, $userData["password"])) {
            if($userData["status_id"] == 0) {
                $failure_reason = "error-verification";
            } else if($userData["status_id"] == 1) {
                $_SESSION['id'] = $userData["id"];
                if(isset($_POST['remember'])) {
                    setcookie('key', password_hash($username, PASSWORD_DEFAULT), time()+$expire_time,'/');
                }
                $_SESSION['bypass'] = true;
                $isSuccess = 1;
            } else if($userData["status_id"] == -1) {
                $failure_reason = "error-account-locked";
            } else {
                $failure_reason = "error-incorrect";
            }
        } else {
            $failure_reason = "error-incorrect";
        }
    } else {
        $failure_reason = "error-incorrect";
    }
    
    // Log attempt ke database
    $browser = $_SERVER['HTTP_USER_AGENT'];
    $ipaddress = $_SERVER['REMOTE_ADDR'];
    $query3 = "INSERT INTO admin_login_attempt (username,time,ip_address,browser,is_success,failure_reason) VALUES (?,now(),?,?,?,?);";
    $params3 = array("ssssss" ,$username,$ipaddress,$browser,$isSuccess,$failure_reason);
    // Asumsi Anda punya fungsi queryExecute untuk INSERT ini
    queryExecute($query3, $params3);
    
    if ($isSuccess == 1) {
        header('Location: ../content-mgmt/cms.php');
        exit;
    } else {   
        // LOGIKA PENGECEKAN ATTEMPT (PROTEKSI BRUTE FORCE)
        if($username_exist === 1) {
            $query4 = "SELECT is_success FROM admin_login_attempt WHERE username= ? ORDER BY attempt_id DESC LIMIT 5";
            $params4 = array("s", $username);
            $result4 = queryReadAll($query4, $params4);

            $attempt_remaining = false;
            $total_fetched_record = 0;

            // PROTEKSI ERROR array_column
            if (is_array($result4) && !empty($result4)) {
                $column_is_success = array_column($result4, 'is_success');
                $attempt_remaining = array_search('1', $column_is_success);
                $total_fetched_record = count($result4);
            }

            // Jika sudah 5x salah dan tidak ada yang sukses ('1') di 5 record terakhir
            if ($total_fetched_record >= 5 && $attempt_remaining === false) { 
                $query5 = "UPDATE admin SET status_id = -1 WHERE username = ?";
                queryExecute($query5, array("s", $username));

                // Ambil setting mailer
                $data_phpmailer = query("SELECT * FROM phpmailer");
                $data_navigasi_logo = query("SELECT navigasi_logo_title, navigasi_logo_image, navigasi_logo_url FROM navigasi_logo ORDER BY position");

                // Persiapan Email Aktivasi
                $first_name = $userData['first_name'];
                $last_name = $userData['last_name'];
                $email_dest = $userData['email'];
                $id_enc = password_hash($userData['id'], PASSWORD_DEFAULT);
                $valid_until = password_hash(date('Y-m-d', time() + 86400), PASSWORD_DEFAULT);
                $link_get = $id_enc . "-" . $valid_until;
                $direct = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]/content-mgmt/ActivateBlockAccount.php?id=" . $link_get;

                // Kirim Email (PHPMailer)
                $mail = new PHPMailer;
                $mail->isSMTP();
                $mail->Host = 'mail.vista.lab';
                $mail->Port = 465;
                $mail->SMTPSecure = 'ssl';
                $mail->SMTPAuth = true;
                $mail->Username = $data_phpmailer[0]['email'];
                $mail->Password = $data_phpmailer[0]['password'];
                $mail->setFrom($data_phpmailer[0]['email'], 'I-MEC');
                $mail->addAddress($email_dest, $first_name);
                $mail->Subject = "Aktivasi Akun Terblokir";
                $mail->isHTML(true);
                
                // Isi pesan (Sederhana atau via template)
                $mail->Body = "Halo $first_name, akun Anda terblokir karena terlalu banyak percobaan login. Klik link ini untuk mengaktifkan kembali: <a href='$direct'>Aktivasi Sekarang</a>";
                
                $mail->send();
                $failure_reason = "error-account-locked";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>LOGIN</title>
 	<meta charset="utf-8">
  	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="../css/bootstrap/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="../css/admin/login.css">
	<link rel="stylesheet" href="../css/admin/index.css">
</head>
<body id="LoginForm">

	<div class="container-fluid">
		<h1>Admin Login</h1>
        <div class='pb-3'></div>
		<form action="" method="POST">
		  <div class="container">

			<?php if ($failure_reason == "error-account-locked"): ?>
				<div class="error" style="font-size: 100%; color: red; font-weight: bold;">
				<p>Akun Anda telah di-lock. Silahkan re-aktivasi via email terlebih dahulu</p>
				</div>
			<?php endif; ?>

			<?php if ($failure_reason == "error-verification"): ?>
				<div class="error" style="font-size: 100%; color: red; font-weight: bold;">
					<p>Silahkan verifikasi terlebih dahulu</p>
				</div>
			<?php endif; ?>

			<?php if ($failure_reason == "error-incorrect"): ?>
				<div class="error" style="font-size: 100%; color: red; font-weight: bold;">
					<p>Username atau Password yang Anda masukkan salah</p>
				</div>
			<?php endif; ?>

			<label for="username"><b>Username</b></label>
			<input type="text" placeholder="Enter Username" name="username" id="username" required>

			<label for="password"><b>Password</b></label>
			<input type="password" placeholder="Enter Password" name="password" required>

			<button type="submit" name="login">Login</button>
			<label><input type="checkbox" name="remember"> Remember me</label>
		    <span class="psw"><a href="#forget_modal" data-toggle="modal" data-target="#forget_modal">Forgot Account?</a></span>
		  </div>
		</form>

	<!-- Modal forget -->
	<div class="modal fade" id="forget_modal" tabindex="-1" role="dialog">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header"><h4 class="modal-title">Forgot Account</h4></div>
				<form method="POST" id="modalForm">
					<div class="modal-body">
						<h4 class="modal-title">Please Input Your Username</h4><br>
						<div class="form-group">
							<label>Username :</label>
							<input type="text" name="forget_username" id="forget_username" class="form-control">
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-primary" onclick="GetPassword()">Get Password</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
	<div class="loader" style="z-index: 25000;"></div>
	<script src="../js/jquery-3.3.1.min.js"></script>
	<script src="../js/bootstrap/bootstrap.min.js"></script>
	<script src="../js/admin/admin.js"></script>
</body>
</html>
