<?php 

session_start();
require '../function/dbc.php';
// require '../function/query.php';

//COOKIE EXPIRE TIME
$expire_time = 60 * 60 * 24; //dalam detik.

//cek cookie
if(isset($_COOKIE['key']))
{	

	//set variabel values.
	$key = mysqli_real_escape_string($dbconn,$_COOKIE['key']);
	
	//ambil username 
	$query1 = "SELECT a.username, email, id FROM admin a join detail_admin d on a.username = d.username";
	$result = mysqli_query($dbconn, $query1);

	$row = mysqli_fetch_assoc($result);
	
	//verify password.
	if(password_verify($row['username'], $key) || password_verify($row['email'], $key))
	{
		//set session.
		$_SESSION["bypass"] = true;
		$_SESSION['id'] = $row['id'];
	}
}

if(isset($_SESSION['bypass']))
{
	echo "ada bypass";
	header('Location: ../content-mgmt/cms.php');
	exit;
}

if(isset($_POST['login']))
{
	// Set variabel value.
	$username = mysqli_real_escape_string($dbconn, $_POST['username']);
	$password = mysqli_real_escape_string($dbconn, $_POST['password']);
	
	$query2 = "SELECT  a.username, email, password, status_id, id FROM admin a join detail_admin d on a.username = d.username WHERE a.username = '$username' OR email = '$username'";
	$result = mysqli_query($dbconn, $query2);

	if(mysqli_num_rows($result) === 1)
	{
		$row = mysqli_fetch_assoc($result);

		if(password_verify($password, $row["password"]))
		{
			if($row["status_id"] == 1)
			{
				// set session value.
				$_SESSION['bypass'] = true;

				$_SESSION['id'] = $row["id"];

				if(isset($_POST['remember']))
				{
					// set cookies value.
					setcookie('key', password_hash($username, PASSWORD_DEFAULT), time()+$expire_time,'/');
				}

				header('Location: ../content-mgmt/cms.php');
				exit;
			}
			else
			{
				$errorVerifikasi = true;
			}

		}
		else
 		{
 			$error = true;
 		}
 	}
 	else
 	{
 		$error = true;
 	}
}

?>

<!DOCTYPE html>
<html>
<head>
	<title>LOGIN</title>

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
		<h1>Admin Login</h1>
        <div class='pb-3'></div>
		<form action="" method="POST">
		  <div class="container">
		  	<?php if (isset($error)): ?>
				<div class="error" style="font-size: 100%; color: red; font-weight: bold;">
					<p>username / password salah</p>
				</div>
			<?php endif; ?>

			<?php if (isset($errorVerifikasi)): ?>
				<div class="error" style="font-size: 100%; color: red; font-weight: bold;">
					<p>Silahkan verifikasi terlebih dahulu</p>
				</div>
			<?php endif; ?>
		    <label for="username"><b>Username / Email</b></label>
		    <input type="text" placeholder="Enter Username / Email" name="username" id="username" required>

		    <label for="password"><b>Password</b></label>
		    <input type="password" placeholder="Enter Password" name="password" required>

		    <button type="submit" name="login">Login</button>
		    <label>
		      <input type="checkbox" name="remember"> Remember me
		    </label>

		    <span class="psw"> <a href="#forget_modal" data-toggle="modal" data-target="#forget_modal">Forgot Account?</a></span>
		  </div>
		</form>


	<!-- MODAL - Forget -->
	<div class="modal fade" id="forget_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
      <!-- MODAL CONTENT -->
			<div class="modal-content">
       <!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Forgot Account</h4>
					<!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button> -->
				</div>

        <!-- MODAL BODY -->
        	<form action="" method="POST" id="modalForm">
        		<div class="modal-body">
					<!-- SETUP ID -->
					<!--<h2 class="modal-title">Please Input Your ID</h2>-->
                    <h4 class="modal-title">Please Input Your Username</h4>
					<br>
					<form action="" method="POST">
					<div class="form-group">
						<label>Username :</label>
						<input type="text" name="forget_username" id="forget_username" class="form-control">
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<!-- Kalau pake type="submit" jadi refresh sendiri -->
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