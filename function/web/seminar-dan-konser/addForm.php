<?php  
session_start();
require '../../dbc.php';
require '../../query.php';


if($_POST['id'] != "" && $_POST['seminar_id'] != "" && $_POST['nama'] != "" && $_POST['email'] != "" && $_POST['telp'] != "")
{			    	
		$id = mysqli_real_escape_string($dbconn, stripslashes(strip_tags(htmlspecialchars($_POST['id']))));
		$seminar_id = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['seminar_id'])))));
		$nama = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['nama'])))));
		$email = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['email'])))));
		$telp = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['telp'])))));
		$date = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['date'])))));

		// Cek format email
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
	  		echo "ERROR_EMAIL_FORMAT";
	  		return false; 
		}

		$query = "INSERT INTO form_seminar VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
		
		$params = array("iiisssss", '', $id, $seminar_id, $nama, $email, $telp, $date , 'Menunggu Diproses');
		
		if(queryExecute($query,$params))
		{
			echo "success";
			return false;
		}
		else
		{
			echo "failed";
			return false;
		}
}
else
{
	echo "ERROR_FIELD_NULL";
}


?>