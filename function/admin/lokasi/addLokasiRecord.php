<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['lokasi_owner'] !="" && $_POST['lokasi_name'] !="" && $_POST['lokasi_city'] != "" && $_POST['lokasi_address'] != "" && $_POST['lokasi_phone'] != "") 
{
	// Inisialisasi

	$owner = $_POST['lokasi_owner'];

	$school_name = $_POST['lokasi_name'];

	$lokasi_image = $_POST['lokasi_image'];

	$province = $_POST['lokasi_province'];

	$city = $_POST['lokasi_city'];

	$address = $_POST['lokasi_address'];

	$phone = $_POST['lokasi_phone'];

	$member_since = $_POST['member_since'];

	$status = $_POST['lokasi_status'];

	$active_date = $_POST['lokasi_active_date'];

	$expire_date = $_POST['lokasi_expire_date'];


	if($active_date > $expire_date)
	{
		echo "ERROR_EXPIRE_DATE";
		return false; 
	}

	$date = date('d-m-Y');
	$namaData = 'lokasi';

	define('KB', 1024);
	define('MB', 1048576);
	
	$newFile = true;

	$namaFile = $_FILES['lokasi_image']['name'];
	$ukuranFile = $_FILES['lokasi_image']['size'];
	$error = $_FILES['lokasi_image']['error'];
	$tmpName = $_FILES['lokasi_image']['tmp_name'];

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

	$query = "INSERT INTO lokasi (owner, school_name, lokasi_image, province, city, address, phone, member_since, status, active_date, expire_date, user_create, user_create_date, user_update, user_update_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?);";
	$params = array("sssssssssssssss" , $owner, $school_name, $nameFileBaru, $province, $city, $address, $phone, $member_since, $status, $active_date, $expire_date, $user_create, $user_create_date, $user_update, $user_update_date);
	$result = queryExecute($query,$params);


	// mysqli_query($dbconn, $query);

	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'ADD';
		$audit_trail_data_name = 'Sertifikasi : Lokasi';
		$audit_trail_status = '1';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);

		/*IF NEW FILE UPLOADED*/
		if($newFile)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName, '../../../img/lokasi/' . $nameFileBaru))
			{

				echo "success";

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
			echo "success";
		}

		// echo "success";
	}
}
else
{
	echo "ERROR_FIELD_NULL";
}
?>