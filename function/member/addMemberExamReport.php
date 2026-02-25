<?php 

session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

// if ($_POST['member_exam_report_file'] !="") 
// {

	// Inisialisasi
	$member_id = $_POST['add_member_exam_report_id'];

	$member_exam_report_date = $_POST['member_exam_report_date'];

	$member_exam_report_file_name = $_POST['member_exam_report_file_name'];

	$member_exam_report_info = $_POST['member_exam_report_info'];


	
	$newFile = true;

	$namaFile = $_FILES['member_exam_report_file']['name'];
	$ukuranFile = $_FILES['member_exam_report_file']['size'];
	$error = $_FILES['member_exam_report_file']['error'];
	$tmpName = $_FILES['member_exam_report_file']['tmp_name'];

	if($error === 4){
		$nameFileBaru = null;
		$newFile = false;
		echo "ERROR_FIELD_NULL";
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
		$namaData = 'examiner-materials';
		$nameFileBaru = $date;
		$nameFileBaru .= '-';
		$nameFileBaru .= $namaData;
		$nameFileBaru .= '-';
		$nameFileBaru .= $member_id;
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

	$query = "INSERT INTO member_exam_report(member_id, member_exam_report_name, member_exam_report_date, member_exam_report_info, member_exam_report_file, user_create, user_create_date, user_update, user_update_date) VALUES (?, ?, ?, ?, ?, ? ,?, ?, ?);";
	
	$params = array("sssssssss", $member_id, $member_exam_report_file_name, $member_exam_report_date, $member_exam_report_info, $nameFileBaru, $user_create, $user_create_date, $user_update, $user_update_date);
	
	if(queryExecute($query,$params))
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'ADD';
		$audit_trail_data_name = 'Kandidat Peserta : Examiner Materials';
		$audit_trail_status = '0';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
			/*IF NEW FILE UPLOADED*/
			if($newFile)
			{
				/*FILE UPLOAD SUCCESS*/
				if(move_uploaded_file($tmpName, '../../files/membership_only_pages/' . $nameFileBaru))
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
// }
// else
// {
// 	echo "ERROR_FIELD_NULL";
// }

?>