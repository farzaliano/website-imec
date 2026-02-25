<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['update_instrument_name'] !="") 
{
	// Inisialisasi
	$genre_id = $_POST['update_instrument_genre'];

	$instrument_id = $_POST['update_instrument_id'];

	$instrument_name = $_POST['update_instrument_name'];


	$instrument_image = $_POST['update_instrument_image'];

	$instrument_info = $_POST['update_instrument_info'];

	$instrument_status = $_POST['update_instrument_status'];

	$date = date('d-m-Y');
	$namaData = 'instrumen';

	define('KB', 1024);
	define('MB', 1048576);

	$newFile = true;

	$namaFile = $_FILES['update_instrument_image']['name'];
	$ukuranFile = $_FILES['update_instrument_image']['size'];
	$error = $_FILES['update_instrument_image']['error'];
	$tmpName = $_FILES['update_instrument_image']['tmp_name'];

	if($error === 4){
		$nameFileBaru = $_POST['current_instrument_image'];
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
	
	$instrument_user_update = $row['username'];
	$instrument_user_update_date = date("Y-m-d");
	$user_name = $row['full_name'];

	$query2 = "UPDATE instrument SET genre_id = ?, instrument_name = ?, instrument_image = ?, instrument_info = ?, status = ?, user_update = ?, user_update_date = ? WHERE instrument_id = ?";
	
	
	$params = array("ssssssss" , $genre_id, $instrument_name, $nameFileBaru, $instrument_info, $instrument_status,$instrument_user_update,$instrument_user_update_date,$instrument_id);
	$result = queryExecute($query2,$params);



	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'UPDATE';
		$audit_trail_data_name = 'Tipe Sertifikasi : Instrumen';
		$audit_trail_status = '1';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);

		/*IF NEW FILE UPLOADED*/
		if($newFile)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName, '../../../img/instrument/' . $nameFileBaru))
			{
				if($_POST['current_instrument_image2'] != null)
			{
				/*FILE UNLINK SUCCESS*/
				if(unlink('../../../img/instrumen/'.$_POST['current_instrument_image']))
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
	else{
		echo "update failed";
	}

}

else
{
	unlink("../../../img/instrument/" . $_POST['update_instrument_image']);
	echo "ERROR_FIELD_NULL";
}

?>