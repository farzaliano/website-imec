<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}


if($_POST['syllabusTheory_level_theory'] != "")
{
	$level_id = $_POST['syllabusTheory_level_theory'];

	$url = $_POST['syllabusTheory_file'];

	if($url == '')
	{
		$url = null;
	}

	$query = "SELECT id FROM teori_musik WHERE id_level = '$level_id'";

	$result = mysqli_query($dbconn, $query);

	if(mysqli_fetch_assoc($result))
	{
		echo "ERROR_SYLLABUS_EXIST";
		return false;
	}

$date = date('d-m-Y');
	$namaData = 'syllabus-theory';
	$namaData1 = 'syllabus-theory-mark-scheme';

	define('KB', 1024);
	define('MB', 1048576);

	$newFile = true;

	$namaFile = $_FILES['syllabusTheory_image']['name'];
	$ukuranFile = $_FILES['syllabusTheory_image']['size'];
	$error = $_FILES['syllabusTheory_image']['error'];
	$tmpName = $_FILES['syllabusTheory_image']['tmp_name'];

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

	$namaFile1 = $_FILES['syllabusTheory_theory_exam_image']['name'];
	$ukuranFile1 = $_FILES['syllabusTheory_theory_exam_image']['size'];
	$error1 = $_FILES['syllabusTheory_theory_exam_image']['error'];
	$tmpName1 = $_FILES['syllabusTheory_theory_exam_image']['tmp_name'];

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
	
	//set variabel values.
	$id = $_SESSION['id'];
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
	$params = array("i" , $id);
	$row = queryRead($query,$params);

	$user_create = $row['username'];
	$user_update = $row['username'];
	$user_name = $row['full_name'];
	$user_create_date = date("Y-m-d");
	$user_update_date = date("Y-m-d");
	$exam_id = '1';

	$query = "INSERT INTO teori_musik (id_level, syllabus_image, teori_img, file_id, user_create, user_create_date, user_update, user_update_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?);";
	$params = array("ssssssss" , $level_id, $nameFileBaru, $nameFileBaru1, $url, $user_create, $user_create_date, $user_update, $user_update_date);
	$result = queryExecute($query,$params);


	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'ADD';
		$audit_trail_data_name = 'Silabus Teori Musik';
		$audit_trail_status = '1';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);

			/*IF NEW FILE UPLOADED*/
		if($newFile)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName, '../../../img/syllabus/' . $nameFileBaru))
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
			if(move_uploaded_file($tmpName1, '../../../img/syllabus/' . $nameFileBaru1))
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