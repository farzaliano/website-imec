<?php 

session_start();
require '../dbc.php';
require '../query.php';

	// Inisialisasi
	$nama = mysqli_real_escape_string($dbconn, stripslashes(strip_tags(htmlspecialchars($_POST['nama']))));
	$oldemail = mysqli_real_escape_string($dbconn, strtolower(strip_tags(stripslashes(htmlspecialchars($_POST['oldemail'])))));
	$email = mysqli_real_escape_string($dbconn, strtolower(strip_tags(stripslashes(htmlspecialchars($_POST['email'])))));
	$address = mysqli_real_escape_string($dbconn, strtolower(strip_tags(stripslashes(htmlspecialchars($_POST['address'])))));
	$telp = mysqli_real_escape_string($dbconn, strtolower(strip_tags(stripslashes(htmlspecialchars($_POST['telp'])))));
	$kode = mysqli_real_escape_string($dbconn, strtolower(strip_tags(stripslashes(htmlspecialchars($_POST['kode'])))));
	$hiddenoldpassword = mysqli_real_escape_string($dbconn, strip_tags(htmlspecialchars($_POST['hiddenoldpassword'])));
	$oldpassword = mysqli_real_escape_string($dbconn, strip_tags(htmlspecialchars($_POST['oldpassword'])));
	$password = mysqli_real_escape_string($dbconn, strip_tags(htmlspecialchars($_POST['password'])));
	$password2 = mysqli_real_escape_string($dbconn, strip_tags(htmlspecialchars($_POST['password2'])));

if ($_POST['password'] != "") {

	if ($nama != "" && $oldpassword != "" && $email != "") {

		// Cek format password
	    if(!preg_match('/^(?=.*\d)[0-9A-Za-z@#\-_$%^&+=§!\?]{8,}$/',$password))
		{
			echo "ERROR_PASSWORD_FORMAT";
			return false; 
		}

		// Cek format email
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
	  		echo "ERROR_EMAIL_FORMAT";
	  		return false; 
		}

		if ($email != $oldemail) {
			if ($kode == '01') 
			{
				$query_email = "SELECT email FROM applicant WHERE email = ?";

				$params = array("s" , $email);

				$result_email = queryReadAll($query_email,$params);

				// Cek email
				if(!empty($result_email))
				{
					echo "ERROR_EMAIL_EXIST";
					return false;
				}
			}
			else
			{
				$query_email = "SELECT email FROM member WHERE email = ?";

				$params = array("s" , $email);

				$result_email = queryReadAll($query_email,$params);

				// Cek email
				if(!empty($result_email))
				{
					echo "ERROR_EMAIL_EXIST";
					return false;
				}
			}
		}

		//cek konfirmasi password
		if($password !== $password2)
		{
			echo "ERROR_PASSWORD_NOT_MATCHING";
			return false;
		}

		if (!password_verify($oldpassword, $hiddenoldpassword)) {
			echo "WRONG_PASSWORD";
			return false;
		}

		$password = password_hash($password, PASSWORD_DEFAULT);
		
		if ($kode == "02") 
		{
			$query1 = "UPDATE member SET nama=?, telepon=?, email=?, alamat=?, password=?, update_date=? WHERE email = ?";
			
			$params = array("sssssss", $nama, $telp, $email, $address, $password, date('Y-m-d'), $oldemail);
	
			queryExecute($query1,$params);
		}
		else
		{
			$query1 = "UPDATE applicant SET nama=?, telepon=?, email=?, alamat=?, password=?, update_date=? WHERE email = ?";
			
			$params = array("sssssss", $nama, $telp, $email, $address, $password, date('Y-m-d'), $oldemail);
	
			queryExecute($query1,$params);
		}

		echo "success";
	}
	else
	{
		echo "ERROR_FIELD_NULL";
	}

}
else
{
	if ($nama != "" && $email != "" && $oldpassword != "") {

		if (!password_verify($oldpassword, $hiddenoldpassword)) {
			echo "WRONG_PASSWORD";
			return false;
		}

		// Cek format email
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
	  		echo "ERROR_EMAIL_FORMAT";
	  		return false; 
		}

		if ($email != $oldemail) {
			if ($kode == '01') 
			{
				$query_email = "SELECT email FROM applicant WHERE email = ?";

				$params = array("s" , $email);

				$result_email = queryReadAll($query_email,$params);

				// Cek email
				if(!empty($result_email))
				{
					echo "ERROR_EMAIL_EXIST";
					return false;
				}
			}
			else
			{
				$query_email = "SELECT email FROM member WHERE email = ?";

				$params = array("s" , $email);

				$result_email = queryReadAll($query_email,$params);

				// Cek email
				if(!empty($result_email))
				{
					echo "ERROR_EMAIL_EXIST";
					return false;
				}
			}
		}

		if ($kode == "02") 
		{
			$query1 = "UPDATE member SET nama= ?, email= ?, alamat= ?, telepon= ?, update_date=? WHERE email = ?";
			
			$params = array("ssssss", $nama, $email, $address, $telp, date('Y-m-d'), $oldemail);
	
			queryExecute($query1,$params);
		}
		else
		{
			$query1 = "UPDATE applicant SET nama= ?, email= ?, alamat= ?, telepon= ?, update_date=? WHERE email = ?";
			
			$params = array("ssssss", $nama, $email, $address, $telp, date('Y-m-d'), $oldemail);
	
			queryExecute($query1,$params);
		}

		echo "success";
	}
	else
	{
		echo "ERROR_FIELD_NULL";
	}

}

?>