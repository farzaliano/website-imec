<?php 

session_start();
require '../../../../dbc.php';
require '../../../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../../i-mec-org/signout-page.php");
	exit;
}

	// Inisialisasi
$update_formCandidateUpload_id = $_POST['update_formCandidateUpload_id'];

$update_formCandidateUpload_category = $_POST['update_formCandidateUpload_form'];

define('KB', 1024);
define('MB', 1048576);

$imageTypes =array('jpg','png','jpeg','gif','tiff','raw');

$newFile = true;

$namaFile = $_FILES['update_formCandidateUpload_file']['name'];
$ukuranFile = $_FILES['update_formCandidateUpload_file']['size'];
$error = $_FILES['update_formCandidateUpload_file']['error'];
$tmpName = $_FILES['update_formCandidateUpload_file']['tmp_name'];

if($error === 4){
	$nameFileBaru = $_POST['current_formCandidateUpload_file2'];
	$newFile = false;
}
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

	$namaKategori = str_replace(' ', '-', $update_formCandidateUpload_category);
	$date = date('d-m-Y');
	$namaData = 'i-mec';
	// $nameFileBaru = $date;
	// $nameFileBaru .= '-';
	$nameFileBaru = $namaData;
	$nameFileBaru .= '-';
	$nameFileBaru .= $namaKategori;
	$nameFileBaru .= '-';
	$nameFileBaru .= uniqid();
	$nameFileBaru .= '.';
	$nameFileBaru .= $ekstensiFile;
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

$query2 = "UPDATE file SET file_url = ?, user_update = ?, user_update_date = ? WHERE file_id = ?";
$params = array("ssss" , $nameFileBaru, $user_update, $user_update_date, $update_formCandidateUpload_id);
$result = queryExecute($query2,$params);


if($result!=0)
{
	/*UPDATE AUDIT TRAIL DATA*/
	$audit_trail_action = 'UPDATE';
	$audit_trail_data_name = 'Pendaftaran : Sertifikasi : File Form Upload Kandidat';
	$audit_trail_status = '0';
	$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
	$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
	queryExecute($query_audit,$params);

	/*IF NEW FILE UPLOADED*/
	if($newFile)
	{
		/*FILE UPLOAD SUCCESS*/
		if(move_uploaded_file($tmpName, '../../../../../files/uploaded_images_and_files/' . $nameFileBaru))
		{
			if($_POST['current_formCandidateUpload_file2'] != null)
			{
				/*FILE UNLINK SUCCESS*/
				if(unlink('../../../../../files/uploaded_images_and_files/'.$_POST['current_formCandidateUpload_file2']))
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

	echo "success";
}

/* UPDATE EXCECUTE FAILED */
else
{
	echo "update failed";
	return false;
}


// }
// else
// {
// 	echo "ERROR_FIELD_NULL";
// }

?>