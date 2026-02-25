<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

$exam_id = $_POST['syllabusDiploma_level_diploma'];

$genre_id = $_POST['syllabusDiploma_genre_name'];

$instrument_id = $_POST['syllabusDiploma_instrument_name'];

$syllabus_diploma_title = $_POST['syllabusDiploma_title'];

$syllabus_diploma_subtitle = $_POST['syllabusDiploma_sub_title'];

// $detail_title_1 = $_POST['detail_title_1'];
$detail_title_1 = "PERFORMANCE DIPLOMA";

$detail_paragraph_1 = $_POST['syllabusDiploma_detail_1_info'];

$syllabus_file_1 = null;
$button_title_1 = null;
$button_color_1 = null;
$font_button_color_1 = null;

$button_1 = $_POST['syllabusDiploma_detail_1_button'];


if($button_1 == 1)
{
    $syllabus_file_1 = (int) $_POST['syllabusDiploma_detail_1_file'];
    
    $button_title_1 = $_POST['syllabusDiploma_detail_1_button_title'];
    
    $button_color_1 = $_POST['syllabusDiploma_detail_1_button_background_color'];
    
    $font_button_color_1 = $_POST['syllabusDiploma_detail_1_button_font_color'];
}

//DIGITAL

$syllabus_file_digital_1 = null;
$button_title_digital_1 = null;
$button_color_digital_1 = null;
$font_button_color_digital_1 = null;

$button_digital_1 = $_POST['syllabusDiploma_digital_detail_1_button'];

if($button_digital_1 == 1)
{
    $syllabus_file_digital_1 = (int) $_POST['syllabusDiploma_digital_detail_1_file'];
    
    $button_title_digital_1 = $_POST['syllabusDiploma_digital_detail_1_button_title'];
    
    $button_color_digital_1 = $_POST['syllabusDiploma_digital_detail_1_button_background_color'];
    
    $font_button_color_digital_1 = $_POST['syllabusDiploma_digital_detail_1_button_font_color'];
}

// $detail_title_2 = $_POST['detail_title_2'];
$detail_title_2 = "TEACHING DIPLOMA";

$detail_paragraph_2 = $_POST['syllabusDiploma_detail_2_info'];

$syllabus_file_2 = null;
$button_title_2 = null;
$button_color_2 = null;
$font_button_color_2 = null;

$button_2 = $_POST['syllabusDiploma_detail_2_button'];

if($button_2 == 1)
{
    $syllabus_file_2 = (int) $_POST['syllabusDiploma_detail_2_file'];
    
    $button_title_2 = $_POST['syllabusDiploma_detail_2_button_title'];
    
    $button_color_2 = $_POST['syllabusDiploma_detail_2_button_background_color'];
    
    $font_button_color_2 = $_POST['syllabusDiploma_detail_2_button_font_color'];
}

// $detail_title_3 = $_POST['detail_title_3'];

$detail_title_3 = "THEORY AND COMPOSITITION DIPLOMA";

$detail_paragraph_3 = $_POST['syllabusDiploma_detail_3_info'];

$syllabus_file_3 = null;
$button_title_3 = null;
$button_color_3 = null;
$font_button_color_3 = null;

$button_3 = $_POST['syllabusDiploma_detail_3_button'];

if($button_3 == 1)
{
    $syllabus_file_3 = (int) $_POST['syllabusDiploma_detail_3_file'];
    
    $button_title_3 = $_POST['syllabusDiploma_detail_3_button_title'];
    
    $button_color_3 = $_POST['syllabusDiploma_detail_3_button_background_color'];
    
    $font_button_color_3 = $_POST['syllabusDiploma_detail_3_button_font_color'];
}

// $base_url_syllabus_img = "../".$_POST['base_url_syllabus_img'];


$query = "SELECT syllabus_diploma_id FROM syllabus_diploma WHERE exam_id = '$exam_id' AND genre_id = '$genre_id' AND instrument_id= '$instrument_id'";

$result = mysqli_query($dbconn, $query);

if(mysqli_fetch_assoc($result))
{
	echo "ERROR_SYLLABUS_EXIST";

	return false;
}

$date = date('d-m-Y');
$namaData = 'syllabus-diploma';
$namaData1 = 'syllabus-diploma-mark-scheme';

define('KB', 1024);
define('MB', 1048576);

$newFile = true;

$namaFile = $_FILES['syllabusDiploma_image']['name'];
$ukuranFile = $_FILES['syllabusDiploma_image']['size'];
$error = $_FILES['syllabusDiploma_image']['error'];
$tmpName = $_FILES['syllabusDiploma_image']['tmp_name'];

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

$namaFile1 = $_FILES['syllabusDiploma_grade_exam_image']['name'];
$ukuranFile1 = $_FILES['syllabusDiploma_grade_exam_image']['size'];
$error1 = $_FILES['syllabusDiploma_grade_exam_image']['error'];
$tmpName1 = $_FILES['syllabusDiploma_grade_exam_image']['tmp_name'];

if($error1 === 4){
	$nameFileBaru1 = null;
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


	//set variabel values.
$id = $_SESSION['id'];
	// $id = '1';
	//ambil username berdasarkan id
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
$params = array("i" , $id);
$row = queryRead($query,$params);

$user_create = $row['username'];
$user_update = $row['username'];
$user_create_date = date("Y-m-d");
$user_update_date = date("Y-m-d");
$user_name = $row['full_name'];
	// $exam_id = '1';

$result_status = 'success';

	// MAIN QUERY
$query = "INSERT INTO syllabus_diploma (genre_id, instrument_id, exam_id, syllabus_diploma_title, syllabus_diploma_subtitle, syllabus_image, grade_exam_image, user_create, user_create_date, user_update, user_update_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?);";
$params = array("sssssssssss" , $genre_id, $instrument_id, $exam_id, $syllabus_diploma_title, $syllabus_diploma_subtitle, $nameFileBaru, $nameFileBaru1, $user_create,$user_create_date,$user_update,$user_update_date);
$result = queryExecute($query,$params);

if($result=0)
{
	$result_status = 'update failed';
}
else
{


	$last_id = mysqli_insert_id($dbconn);

	// DETAIL SYLLABUS 1
	$query = "INSERT INTO syllabus_diploma_detail (syllabus_diploma_id, detail_title, detail_paragraph, button, button_title, button_color, font_button_color, file_id, button_digital, button_title_digital, button_color_digital, font_button_color_digital, file_id_digital) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?);";


	$params = array("sssssssssssss" , $last_id, $detail_title_1, $detail_paragraph_1, $button_1, $button_title_1, $button_color_1,$font_button_color_1,$syllabus_file_1, $button_digital_1, $button_title_digital_1, $button_color_digital_1,$font_button_color_digital_1,$syllabus_file_digital_1);
	$result = queryExecute($query,$params);


	if($result=0)
	{
		$result_status = 'update failed';
	}

	// DETAIL SYLLABUS 2
	$query = "INSERT INTO syllabus_diploma_detail (syllabus_diploma_id, detail_title, detail_paragraph, button, button_title, button_color, font_button_color, file_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?);";


	$params = array("ssssssss" , $last_id, $detail_title_2, $detail_paragraph_2, $button_2, $button_title_2, $button_color_2,$font_button_color_2,$syllabus_file_2);
	$result = queryExecute($query,$params);


	if($result=0)
	{
		$result_status = 'update failed';
	}
	// DETAIL SYLLABUS 3
	$query = "INSERT INTO syllabus_diploma_detail (syllabus_diploma_id, detail_title, detail_paragraph, button, button_title, button_color, font_button_color, file_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?);";


	$params = array("ssssssss" , $last_id, $detail_title_3, $detail_paragraph_3, $button_3, $button_title_3, $button_color_3,$font_button_color_3,$syllabus_file_3);
	$result = queryExecute($query,$params);
}




if($result=0)
{
	$result_status = 'update failed';
}



if($result_status == 'success')
{
	/*UPDATE AUDIT TRAIL DATA*/
	$audit_trail_action = 'ADD';
	$audit_trail_data_name = 'Silabus Diploma';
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

				// echo "success";
				// return false;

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

				// echo "success";
				// return false;

		}
		/*FILE UPLOAD FAILED*/
		else
		{
			echo "upload failed 1";
			return false;

		}
	}
	
}



echo $result_status;





?>