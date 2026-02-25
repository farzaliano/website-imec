<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['update_lokasi_owner'] !="" && $_POST['update_lokasi_name'] !="" && $_POST['update_lokasi_city'] != "" && $_POST['update_lokasi_address'] != "" && $_POST['update_lokasi_phone'] != "") 
{
	// Inisialisasi
	$lokasi_id = $_POST['update_lokasi_id'];

	$owner = $_POST['update_lokasi_owner'];

	$school_name = $_POST['update_lokasi_name'];

	$province = $_POST['update_lokasi_province'];

	$city = $_POST['update_lokasi_city'];

	$address = $_POST['update_lokasi_address'];

	$phone = $_POST['update_lokasi_phone'];

	$member_since = $_POST['update_member_since'];

	$status = $_POST['update_lokasi_status'];

	$active_date = $_POST['update_lokasi_active_date'];

	$expire_date = $_POST['update_lokasi_expire_date'];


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

	$namaFile = $_FILES['update_lokasi_image']['name'];
	$ukuranFile = $_FILES['update_lokasi_image']['size'];
	$error = $_FILES['update_lokasi_image']['error'];
	$tmpName = $_FILES['update_lokasi_image']['tmp_name'];

	if($error === 4){
		$nameFileBaru = $_POST['current_lokasi_image'];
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
	

	//set variabel values.
	$id = $_SESSION['id'];
	//ambil username berdasarkan id
	$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";

	$params = array("i" , $id);
	$row = queryRead($query,$params);
	
	

	$user_update = $row['username'];
	$user_name = $row['full_name'];
	$user_update_date = date("Y-m-d");

	$query2 = "UPDATE lokasi SET owner = ?, school_name = ?, lokasi_image = ?, province = ?, city = ?, address = ?, phone = ?, member_since = ?, status = ?, active_date = ?, expire_date = ?, user_update = ?, user_update_date = ? WHERE lokasi_id = ?";
	
	
	$params = array("ssssssssssssss" , $owner, $school_name, $nameFileBaru, $province, $city, $address, $phone, $member_since, $status, $active_date, $expire_date, $user_update, $user_update_date, $lokasi_id);
	$result = queryExecute($query2,$params);



	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'UPDATE';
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
				if($_POST['current_lokasi_image'] != null)
				{
					/*FILE UNLINK SUCCESS*/
					if(unlink('../../../img/lokasi/'. $_POST['current_lokasi_image']))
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
		if($_POST['current_lokasi_image'] == null && $_POST['current_lokasi_image2'] != null)
		{

			/*FILE UNLINK SUCCESS*/
			if(unlink('../../../img/lokasi/'.$_POST['current_lokasi_image2']))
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



	
}

else
{
	echo "ERROR_FIELD_NULL";
}

?>