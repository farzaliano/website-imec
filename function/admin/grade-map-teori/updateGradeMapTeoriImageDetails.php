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
$update_grade_map_teori_id = $_POST['update_teori_musik_id'];

$date = date('d-m-Y');
$namaData = 'grade-map-teori-musik';

define('KB', 1024);
define('MB', 1048576);

/*MAIN IMAGE*/
$newFile = true;

$namaFile = $_FILES['update_grade_map_teori_image_2']['name'];
$ukuranFile = $_FILES['update_grade_map_teori_image_2']['size'];
$error = $_FILES['update_grade_map_teori_image_2']['error'];
$tmpName = $_FILES['update_grade_map_teori_image_2']['tmp_name'];

if($error === 4){
	$nameFileBaru = $_POST['current_grade_map_teori_image_2'];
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

$successStatus = true;

	//set variabel values.
$id = $_SESSION['id'];
	//ambil username berdasarkan id
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";

$params = array("i" , $id);
$row = queryRead($query,$params);

$user_update = $row['username'];
$user_name = $row['full_name'];
$user_update_date = date("Y-m-d");

$query = "UPDATE teori_musik_grade_map SET teori_musik_image = ? WHERE teori_musik_id = ? ";
$params = array("ss" , $nameFileBaru, $update_grade_map_teori_id);

$result = queryExecute($query,$params);


if($result!=0)
{
	/*IF NEW FILE UPLOADED*/
	if($newFile)
	{
		if ($namaFile != $_POST['current_grade_map_teori_image_2']) 
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName, '../../../img/grade/' . $nameFileBaru))
			{
				if($_POST['current_grade_map_teori_image_2'] != null)
				{	
					/*FILE UNLINK SUCCESS*/
					if(unlink('../../../img/grade/'.$_POST['current_grade_map_teori_image_2']))
					{
						$successStatus = true;
					}
					/*FILE UNLINK FAILED*/
					else
					{
						echo "unlink failed";
						$successStatus = false;
						return false;
					}
				}
			}
			/*FILE UPLOAD FAILED*/
			else
			{
				echo "upload failed";
				$successStatus = false;
				return false;

			}
		}
		else
		{
			echo "same name";
			$successStatus = false;
			return false;
		}
	}



}
/* UPDATE EXCECUTE FAILED */
else
{
	echo "update failed";
	return false;
}


if($successStatus)
{
	/*UPDATE AUDIT TRAIL DATA*/
	$audit_trail_action = 'UPDATE';
	$audit_trail_data_name = 'Grade Map Teori Musik';
	$audit_trail_status = '1';
	$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
	$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
	queryExecute($query_audit,$params);
	echo("success");
}


?>