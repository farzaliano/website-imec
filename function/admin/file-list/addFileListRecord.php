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
$file_name = $_POST['fileList_name'];

$file_info = $_POST['fileList_info'];

$file_category = $_POST['fileList_category'];


define('KB', 1024);
define('MB', 1048576);

$imageTypes =array('jpg','png','jpeg','gif','tiff','raw');

$newFile = true;

$namaFile = $_FILES['fileList_file']['name'];
$ukuranFile = $_FILES['fileList_file']['size'];
$error = $_FILES['fileList_file']['error'];
$tmpName = $_FILES['fileList_file']['tmp_name'];

if($error === 4){
	$nameFileBaru = null;
	$newFile = false;
}
// else if($ukuranFile > 500*KB){
// 	echo "ERROR_IMAGE_SIZE";
// 	return false;
// }
else
{

	$explodeNama = explode('.', $namaFile);

	$ekstensiFile = strtolower(end($explodeNama));

	if (in_array($ekstensiFile, $imageTypes, false) == true)
    	{
    		if($ukuranFile > 500*KB)
    		{
    			echo "ERROR_IMAGE_SIZE";
    			return false;
    		}
    	}
    	else
    	{
    		if($ukuranFile > 6*MB)
    		{
    			echo "ERROR_FILE_SIZE";
    			return false;
    		}
    	}

	$namaKategori = str_replace(' ', '-', $file_category);
	$date = date('d-m-Y');
	$namaData = 'file-list';
	$nameFileBaru = $date;
	$nameFileBaru .= '-';
	$nameFileBaru .= $namaData;
	$nameFileBaru .= '-';
	$nameFileBaru .= $namaKategori;
	$nameFileBaru .= '-';
	$nameFileBaru .= uniqid();
	$nameFileBaru .= '.';
	$nameFileBaru .= $ekstensiFile;

}
$result = mysqli_query($dbconn, "SELECT max(file_id) as lastId FROM file");
$row = mysqli_fetch_array($result);
$file_id = $row['lastId'] + 1;


	//set variabel values.
$id = $_SESSION['id'];
	// $id = '1';
	//ambil username berdasarkan id
$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
$params = array("i" , $id);
$row = queryRead($query,$params);

$user_create = $row['username'];
$user_update = $row['username'];
$user_name = $row['full_name'];
$user_create_date = date("Y-m-d");
$user_update_date = date("Y-m-d");
	// $exam_id = '1';

// $query = "INSERT INTO file (file_id, file_name, file_info, file_url, file_category, status, active_date, expire_date, user_create, user_create_date, user_update, user_update_date) VALUES (?,?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?);";
// $params = array("ssssssssssss" , $file_id, $file_name, $file_info, $file_url, $file_category, $status,$active_date,$expire_date,$user_create,$user_create_date,$user_update,$user_update_date);
// $result = queryExecute($query,$params);

$query = "INSERT INTO file (file_id, file_name, file_info, file_url, file_category, user_create, user_create_date, user_update, user_update_date) VALUES (?,?, ?, ?, ?, ?, ?, ?, ?);";
$params = array("sssssssss" , $file_id, $file_name, $file_info, $nameFileBaru, $file_category, $user_create, $user_create_date, $user_update, $user_update_date);
$result = queryExecute($query,$params);


	// mysqli_query($dbconn, $query);

if($result!=0)
{
	/*UPDATE AUDIT TRAIL DATA*/
	$audit_trail_action = 'ADD';
	$audit_trail_data_name = 'Gambar dan File';
	$audit_trail_status = '1';
	$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
	$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
	queryExecute($query_audit,$params);

	/*IF NEW FILE UPLOADED*/
	if($newFile)
	{
		/*FILE UPLOAD SUCCESS*/
		if(move_uploaded_file($tmpName, '../../../files/uploaded_images_and_files/' . $nameFileBaru))
		{

			// echo "success";

		}
		/*FILE UPLOAD FAILED*/
		else
		{
			echo "upload failed";
			return false;

		}
	}
	/*IF NO NEW FILE*/
	else
	{
		// echo "success";
	}
	echo "success";
}




?>