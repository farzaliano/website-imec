<?php 

session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['revenue_name'] !="" && $_POST['revenue_info'] != "" && $_POST['revenue_title_color'] != "" && $_POST['revenue_paragraph_color'] != "")  
{
	$revenue_name = $_POST['revenue_name'];

	$revenue_info = $_POST['revenue_info'];

	$revenue_title_color = $_POST['revenue_title_color'];

	$revenue_paragraph_color = $_POST['revenue_paragraph_color'];

	$revenue_button_background_color = $_POST['revenue_button_background_color'];

	$revenue_button = $_POST['revenue_button'];

	$revenue_button_background_color = $_POST['revenue_button_background_color'];

	$revenue_button_font_color = $_POST['revenue_button_font_color'];

	$revenue_status = $_POST['revenue_status'];

	$revenue_active_date = $_POST['revenue_active_date'];

	$revenue_expire_date = $_POST['revenue_expire_date'];

	$revenue_url = $_POST['revenue_url'];


	if((!preg_match('/^#[a-f0-9]{6}$/i', $revenue_title_color)) || (!preg_match('/^#[a-f0-9]{6}$/i', $revenue_paragraph_color)))
	{
		echo "ERROR_COLOR_FORMAT";
		return false; 
	}

	if($revenue_button == '1')
	{
		if((!preg_match('/^#[a-f0-9]{6}$/i', $revenue_button_background_color)) || (!preg_match('/^#[a-f0-9]{6}$/i', $revenue_button_font_color)))
		{
			echo "ERROR_COLOR_FORMAT";
			return false; 
		}	
	}

	if($revenue_active_date > $revenue_expire_date)
	{
		echo "ERROR_EXPIRE_DATE";
		return false; 
	}
	
	$date = date('d-m-Y');
	$namaData = 'revenue';

	define('KB', 1024);
	define('MB', 1048576);
	define('GB', 1073741824);
	define('TB', 1099511627776);	

	/*MAIN IMAGE*/
	$newFile = true;

	$namaFile = $_FILES['revenue_image']['name'];
	$ukuranFile = $_FILES['revenue_image']['size'];
	$error = $_FILES['revenue_image']['error'];
	$tmpName = $_FILES['revenue_image']['tmp_name'];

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
		$nameFileBaru = $date;
		$nameFileBaru .= '-';
		$nameFileBaru .= $namaData;
		$nameFileBaru .= '-';
		$nameFileBaru .= uniqid();
		$nameFileBaru .= '.';
		$nameFileBaru .= $ekstensiFile;
	}

	/*THUMBNAIL 1*/
	$newFile1 = true;

	$namaFile1 = $_FILES['revenue_background_image']['name'];
	$ukuranFile1 = $_FILES['revenue_background_image']['size'];
	$error1 = $_FILES['revenue_background_image']['error'];
	$tmpName1 = $_FILES['revenue_background_image']['tmp_name'];

	if($error1 === 4){
		echo "ERROR_IMAGE_NULL";
		return false;
	}
	else if($ukuranFile1 > 500*KB){
		echo "ERROR_IMAGE_SIZE";
		return false;
	}
	else
	{
		$explodeNama1 = explode('.', $namaFile1);
		$ekstensiFile1 = strtolower(end($explodeNama1));
		$nameFileBaru1 = $date;
		$nameFileBaru1 .= '-';
		$nameFileBaru1 .= $namaData;
		$nameFileBaru1 .= '-';
		$nameFileBaru1 .= uniqid();
		$nameFileBaru1 .= '.';
		$nameFileBaru1 .= $ekstensiFile1;
	}

	/*THUMBNAIL 2*/
	$newFile2 = true;

	$namaFile2 = $_FILES['revenue_image_bg_main']['name'];
	$ukuranFile2 = $_FILES['revenue_image_bg_main']['size'];
	$error2 = $_FILES['revenue_image_bg_main']['error'];
	$tmpName2 = $_FILES['revenue_image_bg_main']['tmp_name'];

	if($error2 === 4){
		echo "ERROR_IMAGE_NULL";
		return false;
	}
	else if($ukuranFile2 > 500*KB){
		echo "ERROR_IMAGE_SIZE";
		return false;
	}
	else
	{
		$explodeNama2 = explode('.', $namaFile2);
		$ekstensiFile2 = strtolower(end($explodeNama2));
		$nameFileBaru2 = $date;
		$nameFileBaru2 .= '-';
		$nameFileBaru2 .= $namaData;
		$nameFileBaru2 .= '-';
		$nameFileBaru2 .= uniqid();
		$nameFileBaru2 .= '.';
		$nameFileBaru2 .= $ekstensiFile2;	
	}

	/*THUMBNAIL 3*/
	$newFile3 = true;

	$namaFile3 = $_FILES['revenue_image_bg_side']['name'];
	$ukuranFile3 = $_FILES['revenue_image_bg_side']['size'];
	$error3 = $_FILES['revenue_image_bg_side']['error'];
	$tmpName3 = $_FILES['revenue_image_bg_side']['tmp_name'];

	if($error3 === 4){
		echo "ERROR_IMAGE_NULL";
		return false;
	}
	else if($ukuranFile3 > 500*KB){
		echo "ERROR_IMAGE_SIZE";
		return false;
	}
	else
	{
		$explodeNama3 = explode('.', $namaFile3);
		$ekstensiFile3 = strtolower(end($explodeNama3));
		$nameFileBaru3 = $date;
		$nameFileBaru3 .= '-';
		$nameFileBaru3 .= $namaData;
		$nameFileBaru3 .= '-';
		$nameFileBaru3 .= uniqid();
		$nameFileBaru3 .= '.';
		$nameFileBaru3 .= $ekstensiFile3;	
	}


	$id = $_SESSION['id'];
	$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
	$params = array("i" , $id);
	$row = queryRead($query,$params);
	$user_create = $row['username'];
	$user_update = $row['username'];
	$revenue_user_create_date = date("Y-m-d");
	$revenue_user_update_date = date("Y-m-d");
	$user_name = $row['full_name'];
	$audit_trail_action = 'ADD';

	//Get last position
	$result = mysqli_query($dbconn, "SELECT max(position) as lastPos FROM revenue");
	$row = mysqli_fetch_array($result);
	$position = $row['lastPos'] + 1;

	$query = "INSERT INTO revenue (revenue_name,revenue_url, revenue_image, revenue_info, revenue_background_image, revenue_image_bg_side, revenue_image_bg_main, revenue_title_color, revenue_paragraph_color, revenue_button, revenue_button_background_color, revenue_button_font_color, status, active_date, expire_date, position, user_create, user_create_date, user_update, user_update_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?);";
	$params = array("ssssssssssssssssssss" , $revenue_name, $revenue_url, $nameFileBaru, $revenue_info, $nameFileBaru1, $nameFileBaru3, $nameFileBaru2, $revenue_title_color, $revenue_paragraph_color, $revenue_button, $revenue_button_background_color, $revenue_button_font_color, $revenue_status,$revenue_active_date,$revenue_expire_date,$position,$user_create,$revenue_user_create_date,$user_update,$revenue_user_update_date);

	$successStatus = true;

	$queryResult = queryExecute($query,$params);
	
	if($queryResult)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'ADD';
		$audit_trail_data_name = 'Revenue';
		$audit_trail_status = '1';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);

		/*IF NEW FILE UPLOADED*/
		if($newFile)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName, '../../img/revenue/' . $nameFileBaru))
			{
				$successStatus = true;
			}
			/*FILE UPLOAD FAILED*/
			else
			{
				echo "upload failed 1";
				return false;
			}
		}

		/*IF THUMBNAIL 1 UPLOADED*/
		if($newFile1)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName1, '../../img/revenue/background/' . $nameFileBaru1))
			{
				$successStatus = true;

			}
			/*FILE UPLOAD FAILED*/
			else
			{
				echo "upload failed 1";
				return false;
			}
		}

		/*IF THUMBNAIL 2 UPLOADED*/
		if($newFile2)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName2, '../../img/revenue/background-lv2/' . $nameFileBaru2))
			{
				$successStatus = true;
			}
			/*FILE UPLOAD FAILED*/
			else
			{
				echo "upload failed 2";
				return false;
			}
		}

		/*IF THUMBNAIL 3 UPLOADED*/
		if($newFile3)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName3, '../../img/revenue/background-lv2/' . $nameFileBaru3))
			{
				$successStatus = true;
			}
			/*FILE UPLOAD FAILED*/
			else
			{
				echo "upload failed 3";
				return false;

			}
		}

		if($successStatus)
		{
			echo "success";

		}

	}
	else
	{
		echo "error 1";
	}
}
else
{
	echo "ERROR_FIELD_NULL";
}
?>