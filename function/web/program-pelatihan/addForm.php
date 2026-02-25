<?php  
session_start();
require '../../dbc.php';
require '../../query.php';


 if($_POST['id'] != "" && $_POST['nama'] != "" && $_POST['email'] != "" && $_POST['telp'] != "" && isset($_POST['genre']) && isset($_POST['instrument']) && isset($_POST['grade']))
{	
		$genre = mysqli_real_escape_string($dbconn, stripslashes(strip_tags(htmlspecialchars($_POST['genre']))));
		$instrument = mysqli_real_escape_string($dbconn, stripslashes(strip_tags(htmlspecialchars($_POST['instrument'])))); 
		$grade = mysqli_real_escape_string($dbconn, stripslashes(strip_tags(htmlspecialchars($_POST['grade'])))); 
		$id = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['id'])))));
		$nama = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['nama'])))));
		$email = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['email'])))));
		$telp = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['telp'])))));
		$date = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['date'])))));

		// Cek format email
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
	  		echo "ERROR_EMAIL_FORMAT";
	  		return false; 
		}

		// Genre
		$query_data_genre = "SELECT genre_id FROM genre WHERE genre_name = ?";

		$params = array("s" , $genre);

		$data_genre = queryReadAll($query_data_genre,$params);

		// Instrument
		$query_data_instrument = "SELECT instrument_id FROM instrument WHERE instrument_name = ?";

		$params = array("s" , $instrument);

		$data_instrument = queryReadAll($query_data_instrument,$params);


		// Grade
		$query_data_grade = "SELECT x.exam_id FROM grade_map e join exam x on e.exam_id = x.exam_id WHERE exam_name = ?";

		$params = array("s" , $grade);

		$data_grade = queryReadAll($query_data_grade,$params);


		// Insert
		$query = "INSERT INTO form_pelatihan VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
		
		$params = array("iiiiiisssss", '', $id, null, $data_genre[0]['genre_id'], $data_instrument[0]['instrument_id'], $data_grade[0]['exam_id'], $nama, $email, $telp, $date, 'Menunggu Diproses');
		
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

else if($_POST['id'] != "" && $_POST['nama'] != "" && $_POST['email'] != "" && $_POST['telp'] != "" && isset($_POST['layanan']))
{	
		$layanan = mysqli_real_escape_string($dbconn, stripslashes(strip_tags(htmlspecialchars($_POST['layanan']))));
		$id = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['id'])))));
		$nama = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['nama'])))));
		$email = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['email'])))));
		$telp = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['telp'])))));
		$date = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['date'])))));

		// Cek format email
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
	  		echo "ERROR_EMAIL_FORMAT";
	  		return false; 
		}

		// Layanan
		$query_data_layanan = "SELECT layanan_id FROM layanan_tambahan WHERE nama_layanan = ?";

		$params = array("s" , $layanan);

		$data_layanan = queryReadAll($query_data_layanan,$params);

		// Insert
		$query = "INSERT INTO form_pelatihan VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
		
		$params = array("iiiiiisssss", '', $id, $data_layanan[0]['layanan_id'], null, null, null, $nama, $email, $telp, $date, 'Menunggu Diproses');
		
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
else if ($_POST['id'] != "" && $_POST['nama'] != "" && $_POST['email'] != "" && $_POST['telp'] != "") 
{
	$id = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['id'])))));
	$nama = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['nama'])))));
	$email = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['email'])))));
	$telp = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['telp'])))));
	$date = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['date'])))));
	
	// Cek format email
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  		echo "ERROR_EMAIL_FORMAT";
  		return false; 
	}


	// Insert
	$query = "INSERT INTO form_pelatihan VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
	
	$params = array("iiiiiisssss", '', $id, null, null, null, null, $nama, $email, $telp, $date, 'Menunggu Diproses');
	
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
	return false;
}


?>