<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

// if ($_POST['genre_name'] !="" && $_POST['genre_info'] != "" && $_POST['genre_button_name'] != "")
// {
	// Inisialisasi
$genre_name = $_POST['genre_name'];

$genre_button_name = $_POST['genre_button_name'];

$genre_info = $_POST['genre_info'];

$genre_status = $_POST['genre_status'];

$date = date('d-m-Y');
$namaData = 'genre';
$namaData1 = 'genre-grade';

define('KB', 1024);
define('MB', 1048576);

$newFile = true;

$namaFile = $_FILES['genre_image']['name'];
$ukuranFile = $_FILES['genre_image']['size'];
$error = $_FILES['genre_image']['error'];
$tmpName = $_FILES['genre_image']['tmp_name'];

if($error === 4){
	$nameFileBaru = null;
	$newFile = false;
}
else if($ukuranFile > 500*KB){
	echo "ERROR_IMAGE_SIZE";
	return false;
}
else
{

	$explodeNama = explode('.', $namaFile);
	$ekstensiFile = strtolower(end($explodeNama));
	$nameFileBaru = $date;
	$nameFileBaru .= '-';
	$nameFileBaru .= $namaData;
	$nameFileBaru .= '-';
	$nameFileBaru .= uniqid();
	$nameFileBaru .= '.';
	$nameFileBaru .= $ekstensiFile;
}

$newFile1 = true;

$namaFile1 = $_FILES['genre_grade_image']['name'];
$ukuranFile1 = $_FILES['genre_grade_image']['size'];
$error1 = $_FILES['genre_grade_image']['error'];
$tmpName1 = $_FILES['genre_grade_image']['tmp_name'];

if($error1 === 4){
	echo "ERROR_IMAGE_NULL";
	return false;
}
else if($ukuranFile1 > 500*KB){
	echo "ERROR_IMAGE_SIZE";
	return false;
}
else
{
	$explodeNama1 = explode('.', $namaFile1);
	$ekstensiFile1 = strtolower(end($explodeNama1));
	$nameFileBaru1 = $date;
	$nameFileBaru1 .= '-';
	$nameFileBaru1 .= $namaData1;
	$nameFileBaru1 .= '-';
	$nameFileBaru1 .= uniqid();
	$nameFileBaru1 .= '.';
	$nameFileBaru1 .= $ekstensiFile1;
}

$id = $_SESSION['id'];
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
$params = array("i" , $id);
$row = queryRead($query,$params);
$user_create = $row['username'];
$user_update = $row['username'];
$genre_user_create_date = date("Y-m-d");
$genre_user_update_date = date("Y-m-d");
$user_name = $row['full_name'];

//get last position
$result = mysqli_query($dbconn, "SELECT max(position) as lastPos FROM genre");
$row = mysqli_fetch_array($result);
$position = $row['lastPos'] + 1;

$query = "INSERT INTO genre (genre_name, button_name, genre_info, genre_image, genre_grade_image, status, position, user_create, user_create_date, user_update, user_update_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?);";
$params = array("sssssssssss" , $genre_name, $genre_button_name, $genre_info, $nameFileBaru, $nameFileBaru1, $genre_status,$position,$user_create,$genre_user_create_date,$user_update,$genre_user_update_date);
$result = queryExecute($query,$params);



if($result!=0)
{
	/*UPDATE AUDIT TRAIL DATA*/
	$audit_trail_action = 'ADD';
	$audit_trail_data_name = 'Tipe Sertifikasi : Genre';
	$audit_trail_status = '1';
	$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
	$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
	queryExecute($query_audit,$params);

	/*IF NEW FILE UPLOADED*/
	if($newFile)
	{
		/*FILE UPLOAD SUCCESS*/
		if(move_uploaded_file($tmpName, '../../../img/genre/' . $nameFileBaru))
		{
		}
		/*FILE UPLOAD FAILED*/
		else
		{
			echo "upload failed 1";
			return false;
		}
	}

	/*IF GRADE IMAGE UPLOADED*/
	if($newFile1)
	{
		/*FILE UPLOAD SUCCESS*/
		if(move_uploaded_file($tmpName1, '../../../img/grade/' . $nameFileBaru1))
		{
		}
		/*FILE UPLOAD FAILED*/
		else
		{
			echo "upload failed 1";
			return false;
		}
	}

	echo "success";
}
// }
// else
// {
// 	echo "ERROR_FIELD_NULL";
// }
?>