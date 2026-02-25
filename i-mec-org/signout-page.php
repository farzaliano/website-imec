<?php 

session_start();

if(isset($_SESSION["bypass"]))
{
	header("Location: ../content-mgmt/cms.php");
	// exit;
}

?>
<!DOCTYPE html>
<html>
<head>
	<title>Content Management System</title>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<link rel="stylesheet" href="../css/bootstrap/bootstrap.min.css">
	<link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
	<style>
		.center {
			position: fixed;
			top: 50%;
			left: 50%;
			transform: translate(-50%, -50%);
			}
		</style>
	</head>
	<body style="background:#7c002e;">
		<!-- <div class='fullscreenDiv'> -->
			<div class="center h1">Your session has expired.

				<div class="h2"><br>Please re-login.</div>
				<a class="btn btn-outline-primary float-right" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/i-mec-org/signin.php" ?>">LOGIN <i class="fa fa-arrow-right"></i></a>
			</div>
			<!-- </div> -->
		</body>
		</html>