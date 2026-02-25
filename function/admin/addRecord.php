<?php 

session_start();
require '../dbc.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['username'] !="" && $_POST['password'] != "" && $_POST['email'] != "" && $_POST['first_name'] != "" 
	&& $_POST['birthplace'] != "" && $_POST['address'] != "" && $_POST['phone_number'] != "" )  
{
	// Inisialisasi
	$username = mysqli_real_escape_string($dbconn, strtolower(stripslashes(htmlspecialchars($_POST['username']))));
	$password = mysqli_real_escape_string($dbconn, htmlspecialchars($_POST['password']));
	$password2 = mysqli_real_escape_string($dbconn, htmlspecialchars($_POST['password2']));

	$status_id = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['status_id'])));

	$level_admin = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['level_admin'])));

	$first_name = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['first_name'])));

	$last_name = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['last_name'])));

	$gender = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['gender'])));

	$birthplace = mysqli_real_escape_string($dbconn, stripslashes(strtolower(htmlspecialchars($_POST['birthplace']))));

	$birthdate = mysqli_real_escape_string($dbconn, stripslashes(date('Y-m-d', strtotime($_POST['birthdate']))));

	$address = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['address'])));

	$phone_number = mysqli_real_escape_string($dbconn, strtolower(stripslashes(htmlspecialchars($_POST['phone_number']))));

	$email = mysqli_real_escape_string($dbconn, strtolower(stripslashes(htmlspecialchars($_POST['email']))));

	$user_create_date = mysqli_real_escape_string($dbconn, stripslashes(date('Y-m-d', strtotime($_POST['user_create_date']))));

	$user_update_date = mysqli_real_escape_string($dbconn, stripslashes(date('Y-m-d', strtotime($_POST['user_update_date']))));


	// Cek username sudah ada atau belum
	$query_id = "SELECT a.username, email, password, level_admin FROM admin a join detail_admin d on a.username = d.username WHERE a.username = '$username'";

	$result_id = mysqli_query($dbconn, $query_id);

	// Cek id
	if(mysqli_fetch_assoc($result_id))
	{
		echo "ERROR_USERNAME_EXIST";
		return false;
	}

	// Cek username sudah ada atau belum
	$query_email = "SELECT a.username, email, password, level_admin FROM admin a join detail_admin d on a.username = d.username WHERE email = '$email'";

	$result_email = mysqli_query($dbconn, $query_email);

	// Cek email
	if(mysqli_fetch_assoc($result_email))
	{
		echo "ERROR_EMAIL_EXIST";
		return false;
	}

	// Cek format password
	if(!preg_match('/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])[0-9A-Za-z@#\-_$%^&+=§!\?]{8,}$/',$password))
	{
		echo "ERROR_PASSWORD_FORMAT";
		return false; 
	}

	//cek konfirmasi password
	if($password !== $password2)
	{
		echo "ERROR_PASSWORD_NOT_MATCHING";
		return false;
	}

	// Cek format email
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  		echo "ERROR_EMAIL_FORMAT";
  		return false; 
	}

	if($birthdate > date("Y-m-d"))
	{
		echo "ERROR_DATE_FORMAT";
		return false; 
	}

	$password = password_hash($password, PASSWORD_DEFAULT);

	//set variabel values.
	$id = mysqli_real_escape_string($dbconn, $_SESSION['id']);

	//ambil username berdasarkan id
	$query1 = "SELECT a.username, email, level_admin FROM admin a join detail_admin d on a.username = d.username WHERE id = $id";
	$result = mysqli_query($dbconn, $query1);

	$row = mysqli_fetch_assoc($result);

	$user_create = $row['username'];
	$user_update = $row['username'];


	$query1 = "INSERT INTO admin (username, password, status_id, level_admin, user_create, user_create_date, user_update, user_update_date) VALUES ('$username','$password', '$status_id', '$level_admin', '$user_create', '$user_create_date', '$user_update', '$user_update_date')";

	mysqli_query($dbconn, $query1);

	if (mysqli_affected_rows($dbconn)) 
	{
		$query2 = "INSERT INTO detail_admin VALUES ('', '$username', '$first_name','$last_name', '$gender', '$birthplace', '$birthdate', '$address', '$phone_number', '$email')";
	
		mysqli_query($dbconn, $query2);
		echo "success";
	}
}
else
{
	echo "ERROR_FIELD_NULL";
}
?>