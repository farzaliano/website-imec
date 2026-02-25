<?php 

session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['add_applicant_appointment_detail_name'] !="") 
{

	// Inisialisasi
	$applicant_id = $_POST['add_applicant_appointment_detail_id'];

	$applicant_appointment_detail_name = $_POST['add_applicant_appointment_detail_name'];

	$applicant_appointment_detail_active_date = $_POST['add_applicant_appointment_detail_active_date'];

	$applicant_appointment_detail_expire_date = $_POST['add_applicant_appointment_detail_expire_date'];


	
	$newFile = true;

	$namaFile = $_FILES['add_applicant_appointment_detail_file']['name'];
	$ukuranFile = $_FILES['add_applicant_appointment_detail_file']['size'];
	$error = $_FILES['add_applicant_appointment_detail_file']['error'];
	$tmpName = $_FILES['add_applicant_appointment_detail_file']['tmp_name'];

	if($error === 4){
		$nameFileBaru = null;
		$newFile = false;
		echo "ERROR_FILE_NULL";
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

	//get last position
	// $result = mysqli_query($dbconn, "SELECT max(position) as lastPos FROM latest_news WHERE latest_news_category = '$latest_news_background_color'");
	// $row = mysqli_fetch_array($result);
	// $position = $row['lastPos'] + 1;

	$query = "INSERT INTO applicant_appointment_detail(applicant_id, applicant_appointment_name, applicant_appointment_active_date,applicant_appointment_expire_date, applicant_appointment_file, user_create, user_create_date, user_update, user_update_date) VALUES (?, ?, ?, ?, ? ,?, ?, ?,?);";
	
	$params = array("sssssssss", $applicant_id, $applicant_appointment_detail_name, $applicant_appointment_detail_active_date, $applicant_appointment_detail_expire_date, $nameFileBaru, $user_create, $user_create_date, $user_update, $user_update_date);
	
	if(queryExecute($query,$params))
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'ADD';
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

	}
	else
	{
		echo "error 1";
		// exit();
	}

	// echo "success";
}
else
{
	echo "ERROR_FIELD_NULL";
}

?>