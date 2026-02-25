<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

// if($_POST['update_syllabusTheory_file'] != "")
// {
	// Inisialisasi
	$syllabus_id = $_POST['update_syllabusTheory_id'];

	$level_id = $_POST['update_syllabusTheory_level_theory'];

	$url = $_POST['update_syllabusTheory_file'];

	if($url == '')
	{
		$url = null;
	}

	$date = date('d-m-Y');
	$namaData = 'syllabus-theory';
	$namaData1 = 'syllabus-theory-mark-scheme';

	define('KB', 1024);
	define('MB', 1048576);

	/*MAIN IMAGE*/
	$newFile = true;

	$namaFile = $_FILES['update_syllabusTheory_image']['name'];
	$ukuranFile = $_FILES['update_syllabusTheory_image']['size'];
	$error = $_FILES['update_syllabusTheory_image']['error'];
	$tmpName = $_FILES['update_syllabusTheory_image']['tmp_name'];

	if($error === 4){
		$nameFileBaru = $_POST['current_syllabusTheory_image'];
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

	$namaFile1 = $_FILES['update_syllabusTheory_theory_exam_image']['name'];
	$ukuranFile1 = $_FILES['update_syllabusTheory_theory_exam_image']['size'];
	$error1 = $_FILES['update_syllabusTheory_theory_exam_image']['error'];
	$tmpName1 = $_FILES['update_syllabusTheory_theory_exam_image']['tmp_name'];

	if($error1 === 4){
		$nameFileBaru1 = $_POST['current_syllabusTheory_theory_exam_image'];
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
	//ambil username berdasarkan id
	$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";

	$params = array("i" , $id);
	$row = queryRead($query,$params);
	
	
	

	$user_update = $row['username'];
	$user_name = $row['full_name'];
	$user_update_date = date("Y-m-d");

	$query2 = "UPDATE teori_musik SET syllabus_image = ?, teori_img = ?, file_id = ?, user_update = ?, user_update_date = ? WHERE id = ?";
	
	
	$params = array("ssssss" , $nameFileBaru, $nameFileBaru1, $url, $user_update, $user_update_date, $syllabus_id);
	$result = queryExecute($query2,$params);



	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'UPDATE';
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
				if($_POST['current_syllabusTheory_image'] != null)
				{
					/*FILE UNLINK SUCCESS*/
					if(unlink('../../../img/syllabus/'.$_POST['current_syllabusTheory_image']))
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

				/*FILE UNLINK SUCCESS*/
				if(unlink('../../../img/syllabus/'.$_POST['current_syllabusTheory_theory_exam_image']))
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
		if($_POST['current_syllabusTheory_image'] == null && $_POST['current_syllabusTheory_image2'] != null)
		{

			/*FILE UNLINK SUCCESS*/
			if(unlink('../../../img/syllabus/'.$_POST['current_syllabusTheory_image2']))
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
	else{
		echo "update failed";
	}

// else
// {
// 	echo "ERROR_FIELD_NULL";
// }


?>