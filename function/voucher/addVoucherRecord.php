<?php 

session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

$voucher_category = $_POST['voucher_category'];

$voucher_name = $_POST['voucher_name'];

$voucher_info = $_POST['voucher_info'];

$voucher_active_date = $_POST['voucher_active_date'];

$voucher_expire_date = $_POST['voucher_expire_date'];

$voucher_status = $_POST['voucher_status'];

define('KB', 1024);
define('MB', 1048576);
define('GB', 1073741824);
define('TB', 1099511627776);	

$newFile = true;

$namaFile = $_FILES['voucher_image']['name'];
$ukuranFile = $_FILES['voucher_image']['size'];
$error = $_FILES['voucher_image']['error'];
$tmpName = $_FILES['voucher_image']['tmp_name'];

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

$query = "INSERT INTO voucher (voucher_name, voucher_info, voucher_image, voucher_active_date, voucher_expire_date, voucher_status, voucher_category) VALUES (?, ?, ?, ?, ?, ?, ?);";
$params = array("sssssss" , $voucher_name, $voucher_info, $nameFileBaru, $voucher_active_date, $voucher_expire_date, $voucher_status, $voucher_category);
$result = queryExecute($query,$params);

if($result!=0)
{
	/*UPDATE AUDIT TRAIL DATA*/
	$id = $_SESSION['id'];
	$query = "SELECT CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
	$params = array("i" , $id);
	$row = queryRead($query,$params);
	$user_name = $row['full_name'];
	$audit_trail_action = 'ADD';
	$audit_trail_data_name = 'Daftar Voucher';
	$audit_trail_status = '0';
	$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
	$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
	queryExecute($query_audit,$params);

	/*IF NEW FILE UPLOADED*/
	if($newFile)
	{
		/*FILE UPLOAD*/
		if(!move_uploaded_file($tmpName, '../../img/membership/voucher/' . $nameFileBaru))
		{
			echo "upload failed";
			return false;
		}
	}

	echo "success";
}
?>