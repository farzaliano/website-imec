<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['update_ads_title'] !="" && $_POST['update_ads_link'] != "" ) 
{
	// Inisialisasi
	$update_ads_id = $_POST['update_ads_id'];

	$update_ads_title = $_POST['update_ads_title'];

	$update_ads_link = $_POST['update_ads_link'];

	define('KB', 1024);
	define('MB', 1048576);

	$newFile = true;

	$namaFile = $_FILES['update_ads_image']['name'];
	$ukuranFile = $_FILES['update_ads_image']['size'];
	$error = $_FILES['update_ads_image']['error'];
	$tmpName = $_FILES['update_ads_image']['tmp_name'];

	if($error === 4){
		$nameFileBaru = $_POST['current_ads_image2'];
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
		$namaData = 'iklan-i-mec';
		$nameFileBaru = $namaData;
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
	
	

	$advertisement_user_update = $row['username'];
	$user_name = $row['full_name'];
	$advertisement_user_update_date = date("Y-m-d");

	$query2 = "UPDATE advertisement SET ads_title = ?, ads_image = ?, link = ?,  user_update = ?, user_update_date = ? WHERE id = ?";
	
	
	$params = array("ssssss" , $update_ads_title, $nameFileBaru, $update_ads_link, $advertisement_user_update,$advertisement_user_update_date,$update_ads_id);
	$result = queryExecute($query2,$params);



	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'UPDATE';
		$audit_trail_data_name = 'Iklan I-MEC';
		$audit_trail_status = '1';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);

		/*IF NEW FILE UPLOADED*/
		if($newFile)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName, '../../../img/iklan/' . $nameFileBaru))
			{

				/*FILE UNLINK SUCCESS*/
				if(unlink('../../../img/iklan/'.$_POST['current_ads_image2']))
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