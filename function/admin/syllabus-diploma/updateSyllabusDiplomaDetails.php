<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

	// Inisialisasi
$syllabus_diploma_id = $_POST['update_syllabusDiploma_id'];

$syllabus_diploma_title = $_POST['update_syllabusDiploma_title'];

$syllabus_diploma_subtitle = $_POST['update_syllabusDiploma_sub_title'];

$syllabus_file_1 = null;
$syllabus_file_digital_1 = null;
$syllabus_file_2 = null;
$syllabus_file_3 = null;

//PERFORMANCE
$detail_title_1 = "PERFORMANCE DIPLOMA";

$detail_paragraph_1 = $_POST['update_syllabusDiploma_detail_1_info'];

$syllabus_file_1 = null;
$button_title_1 = null;
$button_color_1 = null;
$font_button_color_1 = null;

$button_1 = $_POST['update_syllabusDiploma_detail_1_button'];

if($button_1 == 1)
{
    if(isset($_POST['update_syllabusDiploma_detail_1_file']))
    {
        $syllabus_file_1 = $_POST['update_syllabusDiploma_detail_1_file'];
    }
    
    
    $button_title_1 = $_POST['update_syllabusDiploma_detail_1_button_title'];
    
    $button_color_1 = $_POST['update_syllabusDiploma_detail_1_button_background_color'];
    
    $font_button_color_1 = $_POST['update_syllabusDiploma_detail_1_button_font_color'];
}

//DIGITAL PERFORMANCE

$syllabus_file_digital_1 = null;
$button_title_digital_1 = null;
$button_color_digital_1 = null;
$font_button_color_digital_1 = null;

$button_digital_1 = $_POST['update_syllabusDiploma_digital_detail_1_button'];


if($button_digital_1 == 1)
{
    if(isset($_POST['update_syllabusDiploma_digital_detail_1_file']))
    {
        $syllabus_file_digital_1 = $_POST['update_syllabusDiploma_digital_detail_1_file'];
    }
    
    $button_title_digital_1 = $_POST['update_syllabusDiploma_digital_detail_1_button_title'];
    
    $button_color_digital_1 = $_POST['update_syllabusDiploma_digital_detail_1_button_background_color'];
    
    $font_button_color_digital_1 = $_POST['update_syllabusDiploma_digital_detail_1_button_font_color'];
}

//TEACHING
$detail_title_2 = "TEACHING DIPLOMA";

$detail_paragraph_2 = $_POST['update_syllabusDiploma_detail_2_info'];

$syllabus_file_2 = null;
$button_title_2 = null;
$button_color_2 = null;
$font_button_color_2 = null;

$button_2 = $_POST['update_syllabusDiploma_detail_2_button'];

if($button_2 == 1)
{
    if(isset($_POST['update_syllabusDiploma_detail_2_file']))
    {
        $syllabus_file_2 = $_POST['update_syllabusDiploma_detail_2_file'];
    }
    
    $button_title_2 = $_POST['update_syllabusDiploma_detail_2_button_title'];
    
    $button_color_2 = $_POST['update_syllabusDiploma_detail_2_button_background_color'];
    
    $font_button_color_2 = $_POST['update_syllabusDiploma_detail_2_button_font_color'];
}

//THEORY
$detail_title_3 = "THEORY AND COMPOSITITION DIPLOMA";

$detail_paragraph_3 = $_POST['update_syllabusDiploma_detail_3_info'];

$syllabus_file_3 = null;
$button_title_3 = null;
$button_color_3 = null;
$font_button_color_3 = null;

$button_3 = $_POST['update_syllabusDiploma_detail_3_button'];

if($button_3 == 1)
{
    if(isset($_POST['update_syllabusDiploma_detail_3_file']))
    {
        $syllabus_file_3 = $_POST['update_syllabusDiploma_detail_3_file'];
    }
    
    $button_title_3 = $_POST['update_syllabusDiploma_detail_3_button_title'];
    
    $button_color_3 = $_POST['update_syllabusDiploma_detail_3_button_background_color'];
    
    $font_button_color_3 = $_POST['update_syllabusDiploma_detail_3_button_font_color'];
}

$date = date('d-m-Y');
$namaData = 'syllabus-diploma';
$namaData1 = 'syllabus-diploma-mark-scheme';

define('KB', 1024);
define('MB', 1048576);

/*MAIN IMAGE*/
$newFile = true;

$namaFile = $_FILES['update_syllabusDiploma_image']['name'];
$ukuranFile = $_FILES['update_syllabusDiploma_image']['size'];
$error = $_FILES['update_syllabusDiploma_image']['error'];
$tmpName = $_FILES['update_syllabusDiploma_image']['tmp_name'];

if($error === 4){
	$nameFileBaru = $_POST['current_syllabusDiploma_image'];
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

	// if($ukuranFile > 1000000){
	// 	echo "big_size";
	// 	return false;
	// }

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

$namaFile1 = $_FILES['update_syllabusDiploma_grade_exam_image']['name'];
$ukuranFile1 = $_FILES['update_syllabusDiploma_grade_exam_image']['size'];
$error1 = $_FILES['update_syllabusDiploma_grade_exam_image']['error'];
$tmpName1 = $_FILES['update_syllabusDiploma_grade_exam_image']['tmp_name'];

if($error1 === 4){
	$nameFileBaru1 = $_POST['current_syllabusDiploma_grade_exam_image'];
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

	// if($ukuranFile > 1000000){
	// 	echo "big_size";
	// 	return false;
	// }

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
	//ambil username berdasarkan id
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
$params = array("i" , $id);
$row = queryRead($query,$params);
$user_update = $row['username'];
$user_update_date = date("Y-m-d");
$user_name = $row['full_name'];


$result_status = 'success';

	// MAIN QUERY
$query = "UPDATE syllabus_diploma SET syllabus_diploma_title = ?, syllabus_diploma_subtitle = ?, syllabus_image = ?, grade_exam_image = ?, user_update = ?, user_update_date = ? WHERE syllabus_diploma_id = ?";


$params = array("sssssss" , $syllabus_diploma_title, $syllabus_diploma_subtitle, $nameFileBaru, $nameFileBaru1,$user_update,$user_update_date,$syllabus_diploma_id);
$result = queryExecute($query,$params);


if($result=0)
{
	$result_status = 'update failed';
}




	// DETAIL SYLLABUS 1
$query = "UPDATE syllabus_diploma_detail SET detail_paragraph = ?, button = ?, button_digital = ?, button_title = ?, button_title_digital = ?, button_color = ?, button_color_digital = ?, font_button_color = ?, font_button_color_digital = ?, file_id = ?, file_id_digital = ? WHERE syllabus_diploma_id = ? AND detail_title = ?";


//$params = array("sssssssssiiss" , $detail_paragraph_1, $button_1, $button_digital_1, $button_title_1, $button_title_digital_1, $button_color_1, $button_color_digital_1, $font_button_color_1, $font_button_color_digital_1, $syllabus_file_1, $syllabus_file_digital_1, $syllabus_diploma_id,$detail_title_1);

//$query = "UPDATE syllabus_diploma_detail SET detail_paragraph = ?, button = ?, button_digital = ?, button_title = ?, button_title_digital = ?, button_color = ?, button_color_digital = ?, font_button_color = ?, font_button_color_digital = ?, file_id = ? WHERE syllabus_diploma_id = ? AND detail_title = ?";

//UPDATE `syllabus_diploma_detail` SET `detail_paragraph`=[value-3],`button`=[value-4],`button_digital`=[value-5],`button_title`=[value-6],`button_title_digital`=[value-7],`button_color`=[value-8],`button_color_digital`=[value-9],`font_button_color`=[value-10],`font_button_color_digital`=[value-11],`file_id`=[value-12],`file_id_digital`=[value-13] WHERE 1

$params = array("sssssssssiiss" , $detail_paragraph_1, $button_1, $button_digital_1, $button_title_1, $button_title_digital_1, $button_color_1, $button_color_digital_1, $font_button_color_1, $font_button_color_digital_1, $syllabus_file_1, $syllabus_file_digital_1, $syllabus_diploma_id,$detail_title_1);


$result = queryExecute($query,$params);


if($result=0)
{
	$result_status = 'update failed';
}

	// DETAIL SYLLABUS 2
$query = "UPDATE syllabus_diploma_detail SET detail_paragraph = ?, button = ?, button_title = ?, button_color = ?, font_button_color = ?, file_id = ? WHERE syllabus_diploma_id = ? AND detail_title = ?";


$params = array("sssssiss" , $detail_paragraph_2, $button_2, $button_title_2, $button_color_2, $font_button_color_2, $syllabus_file_2,$syllabus_diploma_id,$detail_title_2);
$result = queryExecute($query,$params);



if($result=0)
{
	$result_status = 'update failed';
}



	// DETAIL SYLLABUS 3
$query = "UPDATE syllabus_diploma_detail SET detail_paragraph = ?, button = ?, button_title = ?, button_color = ?, font_button_color = ?, file_id = ? WHERE syllabus_diploma_id = ? AND detail_title = ?";


$params = array("sssssiss" , $detail_paragraph_3, $button_3, $button_title_3, $button_color_3, $font_button_color_3, $syllabus_file_3,$syllabus_diploma_id,$detail_title_3);
$result = queryExecute($query,$params);

if($result=0)
{
	$result_status = 'update failed';
}

if($result_status == 'success')
{
	/*UPDATE AUDIT TRAIL DATA*/
	$audit_trail_action = 'UPDATE';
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
			if($_POST['current_syllabusDiploma_image'] != null)
			{
				/*FILE UNLINK SUCCESS*/
				if(unlink('../../../img/syllabus/'.$_POST['current_syllabusDiploma_image2']))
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
		if(move_uploaded_file($tmpName1, '../../../img/syllabus/' . $nameFileBaru1))
		{
			if($_POST['current_syllabusDiploma_grade_exam_image'] != null)
			{
			/*FILE UNLINK SUCCESS*/
			if(unlink('../../../img/syllabus/'.$_POST['current_syllabusDiploma_grade_exam_image2']))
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

	/*IF IMAGE DELETED*/
	if($_POST['current_syllabusDiploma_image'] == null && $_POST['current_syllabusDiploma_image2'] != null)
	{

		/*FILE UNLINK SUCCESS*/
		if(unlink('../../../img/syllabus/'.$_POST['current_syllabusDiploma_image2']))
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

	/*IF IMAGE 2 DELETED*/
	if($_POST['current_syllabusDiploma_grade_exam_image'] == null && $_POST['current_syllabusDiploma_grade_exam_image2'] != null)
	{

		/*FILE UNLINK SUCCESS*/
		if(unlink('../../../img/syllabus/'.$_POST['current_syllabusDiploma_grade_exam_image2']))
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

echo $result_status;

?>