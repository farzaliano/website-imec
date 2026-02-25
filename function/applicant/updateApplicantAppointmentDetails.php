<?php 

session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

	// Inisialisasi
	$applicant_id = $_POST['applicant_id'];

	$applicant_appointment_detail_id = $_POST['update_detail_applicant_appointment_detail_id'];

	$applicant_appointment_detail_name = $_POST['update_applicant_appointment_detail_name'];

	$applicant_appointment_detail_active_date = $_POST['update_applicant_appointment_detail_active_date'];

	$applicant_appointment_detail_expire_date = $_POST['update_applicant_appointment_detail_expire_date'];


$newFile = true;

	$namaFile = $_FILES['update_applicant_appointment_detail_file']['name'];
	$ukuranFile = $_FILES['update_applicant_appointment_detail_file']['size'];
	$error = $_FILES['update_applicant_appointment_detail_file']['error'];
	$tmpName = $_FILES['update_applicant_appointment_detail_file']['tmp_name'];

	if($error === 4){
		$nameFileBaru = $_POST['current_applicant_appointment_detail_file_2'];
		$newFile = false;
	}
	else
	{

		$explodeNama = explode('.', $namaFile);

		$ekstensiFile = strtolower(end($explodeNama));

	// if($ukuranFile > 1000000){
	// 	echo "big_size";
	// 	return false;
	// }

	$date = date('d-m-Y');
		$namaData = 'appointment-detail';
		$nameFileBaru = $date;
		$nameFileBaru .= '-';
		$nameFileBaru .= $namaData;
		$nameFileBaru .= '-';
		$nameFileBaru .= $applicant_id;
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

$query2 = "UPDATE applicant_appointment_detail SET applicant_appointment_name = ?, applicant_appointment_active_date = ?, applicant_appointment_expire_date = ?, applicant_appointment_file = ?, user_update = ?, user_update_date = ? WHERE applicant_appointment_detail_id = ?";


$params = array("sssssss" , $applicant_appointment_detail_name, $applicant_appointment_detail_active_date, $applicant_appointment_detail_expire_date, $nameFileBaru, $user_update, $user_update_date, $applicant_appointment_detail_id);
$result = queryExecute($query2,$params);


if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'UPDATE';
		$audit_trail_data_name = 'Pendaftar / Penanggung jawab : Appointment Details';
		$audit_trail_status = '0';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
		/*IF NEW FILE UPLOADED*/
		if($newFile)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName, '../../files/membership_only_pages/applicant_appointment_details/' . $nameFileBaru))
			{
				if($_POST['current_applicant_appointment_detail_file_2'] != null)
			{
				/*FILE UNLINK SUCCESS*/
				if(unlink('../../files/membership_only_pages/applicant_appointment_details/'.$_POST['current_applicant_appointment_detail_file_2']))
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
		/*IF NO NEW FILE*/
		else
		{

				$successStatus = true;
			
		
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
	echo("success");
}
	

else{
	echo "update failed";
}

?>