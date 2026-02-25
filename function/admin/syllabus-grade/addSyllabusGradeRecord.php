<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if($_POST['syllabusGrade_genre_name'] != "" && $_POST['syllabusGrade_instrument_name'] != "")
{
	// Inisialisasi
	$exam_id = '1';
	
	$genre_id = $_POST['syllabusGrade_genre_name'];

	$instrument_id = $_POST['syllabusGrade_instrument_name'];

	$syllabus_file = $_POST['syllabusGrade_file'];

	if($syllabus_file == '')
	{
		$syllabus_file = null;
	}
	
	$syllabus_file_digital = $_POST['syllabusGradeDigital_file'];

	if($syllabus_file_digital == '')
	{
		$syllabus_file_digital = null;
	}

	$query = "SELECT * FROM syllabus WHERE exam_id = '$exam_id' AND genre_id = '$genre_id' AND instrument_id= '$instrument_id'";

	$result = query($query);
	if($result)
	{
		echo "ERROR_SYLLABUS_EXIST";

		unlink('../../../img/syllabus/'.$syllabus_image);
		unlink('../../../img/syllabus/'.$grade_exam_image);
		return false;
	}

	$date = date('d-m-Y');
	$namaData = 'syllabus-grade';
	$namaData1 = 'syllabus-grade-mark-scheme';

	define('KB', 1024);
	define('MB', 1048576);

	$newFile = true;

	$namaFile = $_FILES['syllabusGrade_image']['name'];
	$ukuranFile = $_FILES['syllabusGrade_image']['size'];
	$error = $_FILES['syllabusGrade_image']['error'];
	$tmpName = $_FILES['syllabusGrade_image']['tmp_name'];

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

	$namaFile1 = $_FILES['syllabusGrade_grade_exam_image']['name'];
	$ukuranFile1 = $_FILES['syllabusGrade_grade_exam_image']['size'];
	$error1 = $_FILES['syllabusGrade_grade_exam_image']['error'];
	$tmpName1 = $_FILES['syllabusGrade_grade_exam_image']['tmp_name'];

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
	$user_create_date = date("Y-m-d");
	$user_update_date = date("Y-m-d");
	$user_name = $row['full_name'];

	$query = "INSERT INTO syllabus (genre_id, instrument_id, exam_id, syllabus_image, grade_exam_image, file_id, file_id_digital, user_create, user_create_date, user_update, user_update_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?);";
	$params = array("sssssssssss" , $genre_id, $instrument_id, $exam_id, $nameFileBaru, $nameFileBaru1, $syllabus_file, $syllabus_file_digital, $user_create,$user_create_date,$user_update,$user_update_date);
	$result = queryExecute($query,$params);

	// mysqli_query($dbconn, $query);

	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'ADD';
		$audit_trail_data_name = 'Silabus Grade';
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

}
else
{
	echo "ERROR_FIELD_NULL";
}

?>