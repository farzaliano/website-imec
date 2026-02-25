<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}


if ($_POST['update_navigasi_logo_title'] !="" && $_POST['update_navigasi_logo_url'] !="" && $_POST['update_navigasi_logo_site_url'] !="" ) 
{



	// Inisialisasi
	$update_navigasi_logo_id = $_POST['update_navigasi_logo_id'];

	$update_navigasi_logo_title = $_POST['update_navigasi_logo_title'];

	$update_navigasi_logo_url = $_POST['update_navigasi_logo_url'];

	$update_navigasi_logo_site_url = $_POST['update_navigasi_logo_site_url'];

	$update_navigasi_logo_status = $_POST['update_navigasi_logo_status'];



	$date = date('d-m-Y');
	$namaData = 'navigasi-logo';

	define('KB', 1024);
	define('MB', 1048576);

	$newFile = true;

	$namaFile = $_FILES['update_navigasi_logo_image']['name'];
	$ukuranFile = $_FILES['update_navigasi_logo_image']['size'];
	$error = $_FILES['update_navigasi_logo_image']['error'];
	$tmpName = $_FILES['update_navigasi_logo_image']['tmp_name'];

	if($error === 4){
		$nameFileBaru = $_POST['current_navigasi_logo_image'];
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


	$query = "UPDATE navigasi_logo SET navigasi_logo_title = ?,  navigasi_logo_image = ?, navigasi_logo_url = ?, navigasi_site_url = ?, status = ? WHERE navigasi_logo_id = ?";
	$params = array("ssssss" , $update_navigasi_logo_title, $nameFileBaru, $update_navigasi_logo_url, $update_navigasi_logo_site_url, $update_navigasi_logo_status, $update_navigasi_logo_id);

	$result = queryExecute($query,$params);

	$successStatus = true;

	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$id = $_SESSION['id'];
		$query = "SELECT CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
		$params = array("i" , $id);
		$row = queryRead($query,$params);
		$user_name = $row['full_name'];
		$audit_trail_action = 'UPDATE';
		$audit_trail_data_name = 'Logo Navigasi';
		$audit_trail_status = '1';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);

		/*IF NEW FILE UPLOADED*/
		if($newFile)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName, '../../../img/' . $nameFileBaru))
			{
				if($_POST['current_navigasi_logo_image2'] != null)
				{
					/*FILE UNLINK SUCCESS*/
					if(unlink('../../../img/'.$_POST['current_navigasi_logo_image2']))
					{

						echo("success");
						return false;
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
		if($_POST['current_navigasi_logo_image'] == null && $_POST['current_navigasi_logo_image2'] != null)
		{

			/*FILE UNLINK SUCCESS*/
			if(!unlink('../../../img/'.$_POST['current_navigasi_logo_image2']))
			{
				echo "unlink failed";
				return false;
			}

		}

		echo("success");

	}




	/* UPDATE EXCECUTE FAILED */
	else
	{
		echo "update failed";
		return false;
	}
}






else
{
	echo "ERROR_FIELD_NULL";
}

?>