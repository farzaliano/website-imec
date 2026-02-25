<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['update_footer_name'] !="" && $_POST['update_footer_url'] != "" ) 
{
	// Inisialisasi
	$footer_id = $_POST['update_footer_id'];

	$footer_name = $_POST['update_footer_name'];

	$footer_category = $_POST['update_footer_category'];

	$footer_url = $_POST['update_footer_url'];

	$footer_status = $_POST['update_footer_status'];

	$nameFileBaru = null;

	$newFile = false;

	$date = date('d-m-Y');
	$namaData = 'footer';

	define('KB', 1024);
	define('MB', 1048576);
	
	if($footer_category != "support")
	{
		$newFile = true;

		$namaFile = $_FILES['update_footer_image']['name'];
		$ukuranFile = $_FILES['update_footer_image']['size'];
		$error = $_FILES['update_footer_image']['error'];
		$tmpName = $_FILES['update_footer_image']['tmp_name'];

		if($error === 4){
			$nameFileBaru = $_POST['current_footer_image'];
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
	}

	//set variabel values.
	$id = $_SESSION['id'];
	//ambil username berdasarkan id
	$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";

	$params = array("i" , $id);
	$row = queryRead($query,$params);
	
	

	$footer_user_update = $row['username'];
	$user_name = $row['full_name'];
	$footer_user_update_date = date("Y-m-d");

	$query2 = "UPDATE footer_feature SET footer_name = ?, footer_image = ?, footer_url = ?, status = ?, user_update = ?, user_update_date = ? WHERE footer_id = ?";
	
	
	$params = array("sssssss" , $footer_name, $nameFileBaru, $footer_url, $footer_status, $footer_user_update,$footer_user_update_date,$footer_id);
	$result = queryExecute($query2,$params);



	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'UPDATE';
		$audit_trail_data_name = 'Footer';
		$audit_trail_status = '1';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);

		/*IF NEW FILE UPLOADED*/
		if($newFile)
		{
			if($footer_category	== "app")
			{
				$img_url = "../../../img/footer/app/";
			}
			else if($footer_category == "social")
			{
				$img_url = "../../../img/footer/social/";
			}
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName, $img_url . $nameFileBaru))
			{

				/*FILE UNLINK SUCCESS*/
				if(unlink($img_url . $_POST['current_footer_image']))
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