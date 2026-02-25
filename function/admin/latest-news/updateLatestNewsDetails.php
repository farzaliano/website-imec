<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

// $query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail";
// $audit_id_max = query($query_audit);
// $audit_id_current = $audit_id_max[0]['auditIdMax'];
// if($audit_id_current > $_SESSION['audit_id_max'])
// {
// 	echo "CHANGED";
// 	return false;
// }


if ($_POST['update_latest_news_title'] !="" && $_POST['update_latest_news_subtitle'] !="" && $_POST['update_latest_news_content'] !="" && $_POST['update_latest_news_background_color'] !="") 
{


	$audit_trail_action = 'UPDATE';
	$audit_trail_data_name = 'Berita Baru';
	$audit_trail_status = '1';

	$latest_news_id = $_POST['update_latest_news_id'];

	$latest_news_title = $_POST['update_latest_news_title'];

	$latest_news_subtitle = $_POST['update_latest_news_subtitle'];

	$latest_news_content = $_POST['update_latest_news_content'];

	$latest_news_background_color = $_POST['update_latest_news_background_color'];

	$latest_news_post_date = date ("Y-m-d H:i:s", strtotime($_POST['update_latest_news_post_date']));

	$active_date = $_POST['update_latest_news_active_date'];

	$expire_date = $_POST['update_latest_news_expire_date'];

	$status = $_POST['update_latest_news_status'];

	if(!preg_match('/^#[a-f0-9]{6}$/i', $latest_news_background_color)) 
	{
		echo "ERROR_COLOR_FORMAT";
		return false; 
	}

	if($active_date > $expire_date)
	{
		echo "ERROR_EXPIRE_DATE";
		return false; 
	}

	$date = date('d-m-Y');
	$namaData = 'berita-baru';

	define('KB', 1024);
	define('MB', 1048576);

	$newFile = true;

	$namaFile = $_FILES['update_latest_news_image']['name'];
	$ukuranFile = $_FILES['update_latest_news_image']['size'];
	$error = $_FILES['update_latest_news_image']['error'];
	$tmpName = $_FILES['update_latest_news_image']['tmp_name'];

	if($error === 4){
		$nameFileBaru = $_POST['current_latest_news_image'];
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
	$query = "SELECT a.username, CONCAT(first_name, ' ', last_name) as full_name FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
	$params = array("i" , $id);
	$row = queryRead($query,$params);
	$user_update = $row['username'];
	$user_update_date = date("Y-m-d");
	$user_name = $row['full_name'];

	$query = "UPDATE latest_news SET latest_news_title = ?,  latest_news_post_date = ?, latest_news_subtitle = ?, latest_news_content = ?, latest_news_background_color = ?, latest_news_image = ?, active_date = ?, expire_date = ?, user_update = ?, user_update_date = ?, status = ? WHERE latest_news_id = ?";
	$params = array("ssssssssssss" , $latest_news_title, $latest_news_post_date, $latest_news_subtitle, $latest_news_content, $latest_news_background_color, $nameFileBaru, $active_date, $expire_date,  $user_update, $user_update_date, $status, $latest_news_id);

	$result = queryExecute($query,$params);

	$successStatus = true;

	if($result!=0)
	{
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);
		/*IF NEW FILE UPLOADED*/
		if($newFile)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName, '../../../img/berita-baru/' . $nameFileBaru))
			{
				if($_POST['current_latest_news_image2'] != null)
			{
				/*FILE UNLINK SUCCESS*/
				if(unlink('../../../img/berita-baru/'.$_POST['current_latest_news_image']))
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
			/*IF IMAGE DELETED*/
			if($_POST['current_latest_news_image'] == null && $_POST['current_latest_news_image2'] != null)
			{
				/*FILE UNLINK SUCCESS*/
				if(unlink('../../../img/berita-baru/'.$_POST['current_latest_news_image2']))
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
			else
			{
				$successStatus = true;
			}
			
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
	
}


else
{
	echo "ERROR_FIELD_NULL";
}

?>