<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

// if ($_POST['update_genre_name'] !="" && $_POST['update_genre_info'] != "" && $_POST['update_genre_button_name'] != "") 
// {
$genre_id = $_POST['update_genre_id'];

$genre_name = $_POST['update_genre_name'];

$genre_button_name = $_POST['update_genre_button_name'];

$genre_info = $_POST['update_genre_info'];

$genre_status = $_POST['update_genre_status'];

$date = date('d-m-Y');
$namaData = 'genre';
$namaData1 = 'genre-grade';

define('KB', 1024);
define('MB', 1048576);
define('GB', 1073741824);
define('TB', 1099511627776);	

/*MAIN IMAGE*/
$newFile = true;

$namaFile = $_FILES['update_genre_image']['name'];
$ukuranFile = $_FILES['update_genre_image']['size'];
$error = $_FILES['update_genre_image']['error'];
$tmpName = $_FILES['update_genre_image']['tmp_name'];

if($error === 4){
	$nameFileBaru = $_POST['current_genre_image'];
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

/*THUMBNAIL 1*/
$newFile1 = true;

$namaFile1 = $_FILES['update_genre_grade_image']['name'];
$ukuranFile1 = $_FILES['update_genre_grade_image']['size'];
$error1 = $_FILES['update_genre_grade_image']['error'];
$tmpName1 = $_FILES['update_genre_grade_image']['tmp_name'];

if($error1 === 4){
	$nameFileBaru1 = $_POST['current_genre_grade_image'];
	$newFile1 = false;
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
$genre_user_update = $row['username'];
$genre_user_update_date = date("Y-m-d");
$user_name = $row['full_name'];

$query2 = "UPDATE genre SET genre_name = ?, button_name = ?, genre_info = ?, genre_image = ?, genre_grade_image = ?, status = ?, user_update = ?, user_update_date = ? WHERE genre_id = ?";
$params = array("sssssssss" , $genre_name, $genre_button_name, $genre_info, $nameFileBaru, $nameFileBaru1, $genre_status,$genre_user_update,$genre_user_update_date,$genre_id);
$result = queryExecute($query2,$params);

if($result!=0)
{
	/*UPDATE AUDIT TRAIL DATA*/
	$audit_trail_action = 'UPDATE';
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
			if($_POST['current_genre_image'] != null)
			{

				/*FILE UNLINK SUCCESS*/
				if(unlink('../../../img/genre/'.$_POST['current_genre_image']))
				{
					$successStatus = true;
				}
				/*FILE UNLINK FAILED*/
				else
				{
					echo "unlink failed";
					return false;
				}
			}

		}
		/*FILE UPLOAD FAILED*/
		else
		{
			echo "upload failed";
			return false;
		}
	}

	/*THUMBNAIL 1*/
	if($newFile1)
	{
		/*FILE UPLOAD SUCCESS*/
		if(move_uploaded_file($tmpName1, '../../../img/grade/' . $nameFileBaru1))
		{

			/*FILE UNLINK SUCCESS*/
			if(unlink('../../../img/grade/'.$_POST['current_genre_grade_image']))
			{
				$successStatus = true;
			}
			/*FILE UNLINK FAILED*/
			else
			{
				echo "unlink failed";
				return false;
			}
		}
		/*FILE UPLOAD FAILED*/
		else
		{
			echo "upload failed";
			return false;
		}
	}

	/*IF IMAGE DELETED*/
	if($_POST['current_genre_image'] == null && $_POST['current_genre_image2'] != null)
	{
		/*FILE UNLINK SUCCESS*/
		if(unlink('../../../img/genre/'.$_POST['current_genre_image2']))
		{
			$successStatus = true;
		}
		/*FILE UNLINK FAILED*/
		else
		{
			echo "unlink failed";
			return false;
		}
		
	}
	echo "success";
}
else
{
	echo "update failed";
}

// }

// else
// {
// 	echo "ERROR_FIELD_NULL";
// }

?>