<?php 

session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

$voucher_id = $_POST['update_voucher_id'];

$voucher_category = $_POST['update_voucher_category'];

$voucher_name = $_POST['update_voucher_name'];

$voucher_info = $_POST['update_voucher_info'];

$voucher_active_date = $_POST['update_voucher_active_date'];

$voucher_expire_date = $_POST['update_voucher_expire_date'];

$voucher_status = $_POST['update_voucher_status'];

define('KB', 1024);
define('MB', 1048576);
define('GB', 1073741824);
define('TB', 1099511627776);	

$newFile = true;

$namaFile = $_FILES['update_voucher_image']['name'];
$ukuranFile = $_FILES['update_voucher_image']['size'];
$error = $_FILES['update_voucher_image']['error'];
$tmpName = $_FILES['update_voucher_image']['tmp_name'];

if($error === 4){
	$nameFileBaru = $_POST['current_voucher_image2'];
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
	$date = date('d-m-Y');
	$namaData = 'voucher';
	$nameFileBaru = $date;
	$nameFileBaru .= '-';
	$nameFileBaru .= $namaData;
	$nameFileBaru .= '-';
	$nameFileBaru .= uniqid();
	$nameFileBaru .= '.';
	$nameFileBaru .= $ekstensiFile;	
}

$query2 = "UPDATE voucher SET voucher_name = ?, voucher_info = ?, voucher_image = ?, voucher_active_date = ?, voucher_expire_date = ?, voucher_status = ?, voucher_category = ? WHERE voucher_id = ?";
$params = array("ssssssss" , $voucher_name, $voucher_info, $nameFileBaru, $voucher_active_date, $voucher_expire_date, $voucher_status, $voucher_category, $voucher_id);
$result = queryExecute($query2,$params);

if($result!=0)
{
	/*UPDATE AUDIT TRAIL DATA*/
	$id = $_SESSION['id'];
	$query = "SELECT CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
	$params = array("i" , $id);
	$row = queryRead($query,$params);
	$user_name = $row['full_name'];
	$audit_trail_action = 'UPDATE';
	$audit_trail_data_name = 'Daftar Voucher';
	$audit_trail_status = '0';
	$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
	$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
	queryExecute($query_audit,$params);

	/*IF NEW FILE UPLOADED*/
	if($newFile)
	{
		/*FILE UPLOAD SUCCESS*/
		if(move_uploaded_file($tmpName, '../../img/membership/voucher/' . $nameFileBaru))
		{
			/*FILE UNLINK SUCCESS*/
			if(unlink('../../img/membership/voucher/'.$_POST['current_voucher_image2']))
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

?>