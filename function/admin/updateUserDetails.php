<?php 

session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['update_username'] !="" && $_POST['update_email'] != "" && $_POST['update_first_name'] != "" && $_POST['update_birthplace'] != "" && $_POST['update_address'] != "" && $_POST['update_phone_number'] != "" ) 
{
	// Inisialisasi

	$adm_id = mysqli_real_escape_string($dbconn, strtolower(stripslashes(htmlspecialchars($_POST['update_adm_id']))));
	$query = "SELECT a.username FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
	$params = array("i" , $adm_id);
	$row = queryRead($query,$params);
	$username = $row['username'];
	
	// $username = mysqli_real_escape_string($dbconn, strtolower(stripslashes(htmlspecialchars($_POST['update_username']))));

	$password = mysqli_real_escape_string($dbconn, htmlspecialchars($_POST['update_password']));
	$password2 = mysqli_real_escape_string($dbconn, htmlspecialchars($_POST['update_password2']));

	$level_admin = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['update_level_admin'])));

	$first_name = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['update_first_name'])));

	$last_name = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['update_last_name'])));

	$gender = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['update_gender'])));

	$birthplace = mysqli_real_escape_string($dbconn, stripslashes(strtolower(htmlspecialchars($_POST['update_birthplace']))));

	$birthdate = mysqli_real_escape_string($dbconn, stripslashes(date('Y-m-d', strtotime($_POST['update_birthdate']))));

	$address = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['update_address'])));

	$phone_number = mysqli_real_escape_string($dbconn, strtolower(stripslashes(htmlspecialchars($_POST['update_phone_number']))));

	$email = mysqli_real_escape_string($dbconn, strtolower(stripslashes(htmlspecialchars($_POST['update_email']))));

	$user_update = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['update_user_update'])));
	$user_update_date = $_POST['update_user_update_date'];

	// Cek username sudah ada atau belum
	$query_email = "SELECT a.username, email, password, level_admin FROM admin a join detail_admin d on a.username = d.username WHERE email = ? and a.username != ?";

	// $result_email = mysqli_query($dbconn, $query_email);

	//create array for prepared statement's param
	$params = array("ss" , $email, $username);
	//call prepared statement function
	$result_email = queryReadAll($query_email,$params);

	// Cek email
	if(count($result_email)>0)
	{
		echo "ERROR_EMAIL_EXIST";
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


	if($password == "" && $password2 =="")
	{
		// $query1 = "UPDATE admin SET level_admin = '$level_admin', user_update = '$user_update', user_update_date = '$user_update_date' WHERE username = '$username'";
		$query1 = "UPDATE admin SET level_admin = ?, user_update = ?, user_update_date = ? WHERE username = ?";

		//create array for prepared statement's param
		$params = array("ssss" ,$level_admin, $user_update, $user_update_date, $username);

		//call prepared statement function
		$result = queryExecute($query1,$params);
	}
	else
	{
		// Cek format password
		if(!preg_match('/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])(?!.*\s).*$/', $password))
		{
			echo "ERROR_PASSWORD_FORMAT";
			return false; 
		}

		if($password !== $password2)
		{
			echo "ERROR_PASSWORD_NOT_MATCHING";
			return false;
		}

		$password = password_hash($password, PASSWORD_DEFAULT);

		// $query1 = "UPDATE admin SET password = '$password', level_admin = '$level_admin', user_update = '$user_update', user_update_date = '$user_update_date' WHERE username = '$username'";
		$query1 = "UPDATE admin SET password = ?, level_admin = ?, user_update = ?, user_update_date = ? WHERE username = ?";

		//create array for prepared statement's param
		$params = array("sssss" , $password, $level_admin, $user_update, $user_update_date, $username);
		//call prepared statement function
		$result = queryExecute($query1,$params);
	}

	if($result!=0){
		$query2 = "UPDATE detail_admin SET first_name=?, last_name=?, gender=?, birthplace=?, birthdate=?, address=?, phone_number=?, email=? WHERE username = ?";

	//create array for prepared statement's param
		$params = array("sssssssss" , $first_name, $last_name, $gender, $birthplace, $birthdate, $address, $phone_number, $email, $username);
	//call prepared statement function
		$result = queryExecute($query2,$params);
	}
	

	// $query2 = "UPDATE detail_admin SET first_name='$first_name', last_name='$last_name', gender='$gender', birthplace='$birthplace', birthdate='$birthdate', address='$address', phone_number='$phone_number', email='$email' WHERE username = '$username'";
	
	// mysqli_query($dbconn, $query2);

	// echo "success";
	if($result!=0)
	{
		echo "success";
	}
	else
	{
		echo "failed";
	}
}
else
{
	echo "ERROR_FIELD_NULL";
}

?>