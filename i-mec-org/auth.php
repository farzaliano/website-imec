<?php 

session_start();
require '../function/dbc.php';
require '../function/query.php';
require '../vendor/autoload.php';

if(isset($_SESSION['bypass']))
{
	unset($_SESSION['bypass']);
}

if(!isset($_SESSION['username']))
{
	header("Location: ../i-mec-org/signin.php");
}

if(isset($_POST['login']))
{
	// Set variabel value.
	$username = $_SESSION['username'];
	$gauth = new \Google\Authenticator\GoogleAuthenticator();
	$username = mysqli_real_escape_string($dbconn, $_SESSION['username']);
	$mfa_code = mysqli_real_escape_string($dbconn, str_replace(' ', '', $_POST['mfa_code']));
	$isSuccess = 0;
	$failure_reason = null;

	$query2 = "SELECT twofa_status, twofa_token FROM admin a join detail_admin d on a.username = d.username WHERE a.username = '$username'";
	$result = mysqli_query($dbconn, $query2);

	if(mysqli_num_rows($result) === 1)
	{
		$row = mysqli_fetch_assoc($result);

		if($gauth->checkCode($row['twofa_token'], $mfa_code))
		{

			if($row['twofa_status'] == 1)
			{
				$isSuccess = 1;
			}

			else
			{
				$errorVerifikasi = true;
				$failure_reason = "error-mfa-code-invalid";
				$isSuccess = 0;
			}
		}
		else
		{
			$errorVerifikasi = true;
			$failure_reason = "error-mfa-code-invalid";
			$isSuccess = 0;
		}

 	}
	 
	//Get Visitor's Detail
	$browser = $_SERVER['HTTP_USER_AGENT'];
	$ipaddress = $_SERVER['REMOTE_ADDR'];
	
	// Record login attempt
	$query3 = "INSERT INTO admin_login_attempt (username,time,ip_address,browser,is_success,failure_reason) VALUES (?,now(),?,?,?,?);";
	$params3 = array("sssss" ,$username,$ipaddress,$browser,$isSuccess,$failure_reason);
	queryExecute($query3,$params3);

	 // If Login was successful
	if ($isSuccess == '1')
	{
		// Unset SESSION USERNAME
		unset($_SESSION['username']);
		$_SESSION['bypass'] = true;
		header('Location: ../content-mgmt/cms.php');
		exit;
	}
}
?>

<!DOCTYPE html>
<html>
<head>

	<title>Multi-factor Authentication</title>
 	<meta charset="utf-8">
  	<meta name="viewport" content="width=device-width, initial-scale=1">

	<!-- link -->
	<!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css"> -->
	<link rel="stylesheet" href="../css/bootstrap/bootstrap.min.css">
	<link rel="stylesheet" type="text/css" href="../css/admin/login.css">
	<link rel="stylesheet" href="../css/admin/index.css">

</head>
<body id="LoginForm">

	<div class="container-fluid">
		<h1>Multi-factor Authentication</h1>
        <div class='pb-3'></div>
		<form action="" method="POST">
		  <div class="container">
		  	<?php if (isset($errorVerifikasi)): ?>
				<div class="error" style="font-size: 100%; color: red; font-weight: bold;">
					<p>MFA Code tidak valid atau sudah expire</p>
				</div>
			<?php endif; ?>

			<div>
				<small>Masukkan MFA code untuk dapat sign-in</small>
			</div>
			<br>
		    <label for="username"><b>MFA Code</b></label>
		    <input type="text" placeholder="Enter MFA Code" name="mfa_code" id="mfa_code" maxlength="6" required>

		    <button type="submit" name="login">Submit</button>
		  </div>
		</form>
	<div class="loader" style="z-index: 25000;"></div>
	
  <script src="../js/jquery-3.3.1.min.js"></script>
  <script src="../js/bootstrap/bootstrap.min.js"></script>
  <script src="../js/admin/admin.js"></script>

</body>

</html>