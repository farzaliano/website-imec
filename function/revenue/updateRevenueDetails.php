<?php 

session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

if ($_POST['update_revenue_name'] !="" && $_POST['update_revenue_info'] != "" && $_POST['update_revenue_title_color'] != "" && $_POST['update_revenue_paragraph_color'] != "") 
{
	$revenue_id = $_POST['update_revenue_id'];

	$revenue_name = $_POST['update_revenue_name'];

	$revenue_title_color = $_POST['update_revenue_title_color'];

	$revenue_info = $_POST['update_revenue_info'];

	$revenue_paragraph_color = $_POST['update_revenue_paragraph_color'];

	$revenue_button = $_POST['update_revenue_button'];

	$revenue_url = $_POST['update_revenue_url'];

	$update_revenue_button_background_color = $_POST['update_revenue_button_background_color'];

	$update_revenue_button_font_color = $_POST['update_revenue_button_font_color'];

	$revenue_status = $_POST['update_revenue_status'];

	$revenue_active_date = $_POST['update_revenue_active_date'];

	$revenue_expire_date = $_POST['update_revenue_expire_date'];


	if($revenue_active_date > $revenue_expire_date)
	{
		echo "ERROR_EXPIRE_DATE";
		return false; 
	}

	if(!preg_match('/^#[a-f0-9]{6}$/i', $revenue_title_color))
	{
		echo "ERROR_COLOR_FORMAT";
		return false; 
	}

	if(!preg_match('/^#[a-f0-9]{6}$/i', $revenue_paragraph_color))
	{
		echo "ERROR_COLOR_FORMAT";
		return false; 
	}

	if($revenue_button != 0)
	{
		if(!preg_match('/^#[a-f0-9]{6}$/i', $update_revenue_button_background_color))
		{
			echo "ERROR_COLOR_FORMAT";
			return false; 
		}

		if(!preg_match('/^#[a-f0-9]{6}$/i', $update_revenue_button_font_color))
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

	$namaFile = $_FILES['update_revenue_image']['name'];
	$ukuranFile = $_FILES['update_revenue_image']['size'];
	$error = $_FILES['update_revenue_image']['error'];
	$tmpName = $_FILES['update_revenue_image']['tmp_name'];

	if($error === 4){
		$nameFileBaru = $_POST['current_revenue_image'];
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

	$namaFile1 = $_FILES['update_revenue_background_image']['name'];
	$ukuranFile1 = $_FILES['update_revenue_background_image']['size'];
	$error1 = $_FILES['update_revenue_background_image']['error'];
	$tmpName1 = $_FILES['update_revenue_background_image']['tmp_name'];

	if($error1 === 4){
		$nameFileBaru1 = $_POST['current_revenue_background_image'];
		$newFile1 = false;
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

	$namaFile2 = $_FILES['update_revenue_image_bg_main']['name'];
	$ukuranFile2 = $_FILES['update_revenue_image_bg_main']['size'];
	$error2 = $_FILES['update_revenue_image_bg_main']['error'];
	$tmpName2 = $_FILES['update_revenue_image_bg_main']['tmp_name'];

	if($error2 === 4){
		$nameFileBaru2 = $_POST['current_revenue_image_bg_main'];
		$newFile2 = false;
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

	$namaFile3 = $_FILES['update_revenue_image_bg_side']['name'];
	$ukuranFile3 = $_FILES['update_revenue_image_bg_side']['size'];
	$error3 = $_FILES['update_revenue_image_bg_side']['error'];
	$tmpName3 = $_FILES['update_revenue_image_bg_side']['tmp_name'];

	if($error3 === 4){
		$nameFileBaru3 = $_POST['current_revenue_image_bg_side'];
		$newFile3 = false;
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
	$revenue_user_update = $row['username'];
	$revenue_user_update_date = date("Y-m-d");
	$user_name = $row['full_name'];
	$audit_trail_action = 'UPDATE';

	if($revenue_id > 5)
	{
		$query2 = "UPDATE revenue SET revenue_name = ?, revenue_image = ?, revenue_url = ?, revenue_title_color = ?, revenue_info = ?, revenue_paragraph_color = ?, revenue_button = ?, revenue_background_image = ?, revenue_button_background_color = ?, revenue_button_font_color = ?, revenue_image_bg_side = ?, revenue_image_bg_main = ?, active_date = ?, expire_date = ?, status = ?, user_update = ?, user_update_date = ? WHERE revenue_id = ?";
		$params = array("ssssssssssssssssss" , $revenue_name, $nameFileBaru, $revenue_url, $revenue_title_color, $revenue_info, $revenue_paragraph_color, $revenue_button, $nameFileBaru1, $update_revenue_button_background_color, $update_revenue_button_font_color,$nameFileBaru3,$nameFileBaru2, $revenue_active_date,$revenue_expire_date,$revenue_status,$revenue_user_update,$revenue_user_update_date,$revenue_id);
		$result = queryExecute($query2,$params);
	}
	else
	{
		$query2 = "UPDATE revenue SET revenue_name = ?, revenue_image = ?, revenue_title_color = ?, revenue_info = ?, revenue_paragraph_color = ?, revenue_button = ?, revenue_background_image = ?, revenue_button_background_color = ?, revenue_button_font_color = ?, revenue_image_bg_side = ?, revenue_image_bg_main = ?, active_date = ?, expire_date = ?, status = ?, user_update = ?, user_update_date = ? WHERE revenue_id = ?";
		$params = array("sssssssssssssssss" , $revenue_name, $nameFileBaru, $revenue_title_color, $revenue_info, $revenue_paragraph_color, $revenue_button, $nameFileBaru1, $update_revenue_button_background_color, $update_revenue_button_font_color,$nameFileBaru3,$nameFileBaru2, $revenue_active_date,$revenue_expire_date,$revenue_status,$revenue_user_update,$revenue_user_update_date,$revenue_id);
		$result = queryExecute($query2,$params);
	}

	if($result!=0)
	{
		/*UPDATE AUDIT TRAIL DATA*/
		$audit_trail_action = 'UPDATE';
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
				if($_POST['current_revenue_image'] != null)
				{
					/*FILE UNLINK SUCCESS*/
					if(unlink('../../img/revenue/'.$_POST['current_revenue_image2']))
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

		/*THUMBNAIL 1*/
		if($newFile1)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName1, '../../img/revenue/background/' . $nameFileBaru1))
			{
				/*FILE UNLINK SUCCESS*/
				if(unlink('../../img/revenue/background/'.$_POST['current_revenue_background_image']))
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

		/*THUMBNAIL 2*/
		if($newFile2)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName2, '../../img/revenue/background-lv2/' . $nameFileBaru2))
			{
				/*FILE UNLINK SUCCESS*/
				if(unlink('../../img/revenue/background-lv2/'.$_POST['current_revenue_image_bg_main']))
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

		/*THUMBNAIL 3*/
		if($newFile3)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName3, '../../img/revenue/background-lv2/' . $nameFileBaru3))
			{
				/*FILE UNLINK SUCCESS*/
				if(unlink('../../img/revenue/background-lv2/'.$_POST['current_revenue_image_bg_side']))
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

		/*IF IMAGE DELETED*/
		if($_POST['current_revenue_image'] == null && $_POST['current_revenue_image2'] != null)
		{

			/*FILE UNLINK SUCCESS*/
			if(unlink('../../img/revenue/'.$_POST['current_revenue_image2']))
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

		echo "success";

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