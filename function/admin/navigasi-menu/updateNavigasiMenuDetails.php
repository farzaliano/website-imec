<?php 

session_start();
require '../../dbc.php';
require '../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}


if ($_POST['update_navigasi_menu_name'] !="" && $_POST['update_navigasi_menu_title_color'] !="" && $_POST['update_navigasi_menu_paragraph_color'] !="" && $_POST['update_navigasi_menu_button_font_color'] !="" && $_POST['update_navigasi_menu_button_background_color'] !="") 
{



	// Inisialisasi
	$navigasi_menu_id = $_POST['update_navigasi_menu_id'];

	$navigasi_menu_name = $_POST['update_navigasi_menu_name'];

	$navigasi_menu_url = $_POST['update_navigasi_menu_url'];

	$navigasi_menu_title_color = $_POST['update_navigasi_menu_title_color'];

	$navigasi_menu_paragraph_color = $_POST['update_navigasi_menu_paragraph_color'];

	$navigasi_menu_button_font_color = $_POST['update_navigasi_menu_button_font_color'];

	$navigasi_menu_button_background_color = $_POST['update_navigasi_menu_button_background_color'];


	if((!preg_match('/^#[a-f0-9]{6}$/i', $navigasi_menu_title_color)) || (!preg_match('/^#[a-f0-9]{6}$/i', $navigasi_menu_paragraph_color)) || (!preg_match('/^#[a-f0-9]{6}$/i', $navigasi_menu_button_font_color)) || (!preg_match('/^#[a-f0-9]{6}$/i', $navigasi_menu_button_background_color)))
	{
		echo "ERROR_COLOR_FORMAT";
		return false; 
	}


	$newFile = true;

	$namaFile = $_FILES['update_navigasi_menu_background']['name'];
	$ukuranFile = $_FILES['update_navigasi_menu_background']['size'];
	$error = $_FILES['update_navigasi_menu_background']['error'];
	$tmpName = $_FILES['update_navigasi_menu_background']['tmp_name'];

	if($error === 4){
		$nameFileBaru = $_POST['current_navigasi_menu_background'];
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

		$nameFileBaru = uniqid();
		$nameFileBaru .= '.';
		$nameFileBaru .= $ekstensiFile;	
	}

	// $newFile2 = true;

	// $namaFile2 = $_FILES['update_navigasi_menu_side_background']['name'];
	// $ukuranFile2 = $_FILES['update_navigasi_menu_side_background']['size'];
	// $error2 = $_FILES['update_navigasi_menu_side_background']['error'];
	// $tmpName2 = $_FILES['update_navigasi_menu_side_background']['tmp_name'];

	// if($error2 === 4){
	// 	$nameFileBaru2 = $_POST['current_navigasi_menu_side_background'];
	// 	$newFile2 = false;
	// }
	// else
	// {

	// 	$explodeNama2= explode('.', $namaFile2);

	// 	$ekstensiFile2 = strtolower(end($explodeNama2));

	// // if($ukuranFile > 1000000){
	// // 	echo "big_size";
	// // 	return false;
	// // }

	// 	$nameFileBaru2 = uniqid();
	// 	$nameFileBaru2 .= '.';
	// 	$nameFileBaru2 .= $ekstensiFile2;	
	// }


	// //set variabel values.
	// $id = $_SESSION['id'];
	// //ambil username berdasarkan id
	// $query = "SELECT a.username FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";

	// $params = array("i" , $id);
	// $row = queryRead($query,$params);
	

	// $user_update = $row['username'];
	// $user_update_date = date("Y-m-d");


	$query = "UPDATE navigasi_menu SET url = ?, navigasi_menu_name = ?,  navigasi_menu_background = ?, navigasi_menu_title_color = ?, navigasi_menu_paragraph_color = ?, navigasi_menu_button_font_color = ?, navigasi_menu_button_background_color = ? WHERE navigasi_menu_id = ?";
	$params = array("ssssssss" , $navigasi_menu_url, $navigasi_menu_name, $nameFileBaru, $navigasi_menu_title_color, $navigasi_menu_paragraph_color, $navigasi_menu_button_font_color, $navigasi_menu_button_background_color, $navigasi_menu_id);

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
		$audit_trail_data_name = 'Menu Navigasi';
		$audit_trail_status = '1';
		$query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?);";
		$params = array("sssss", $id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
		queryExecute($query_audit,$params);

		/*IF NEW FILE UPLOADED*/
		if($newFile)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName, '../../../img/navigasi_menu/' . $nameFileBaru))
			{
				if($_POST['current_navigasi_menu_background2'] != null)
				{
					/*FILE UNLINK SUCCESS*/
					if(unlink('../../../img/navigasi_menu/'.$_POST['current_navigasi_menu_background']))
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
			if($_POST['current_navigasi_menu_background'] == null && $_POST['current_navigasi_menu_background2'] != null)
			{
				/*FILE UNLINK SUCCESS*/
				if(unlink('../../../img/navigasi_menu/'.$_POST['current_navigasi_menu_background2']))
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

		/*IMG NO. 2*/
		/*IF NEW FILE UPLOADED*/
		// if($newFile2)
		// {
		// 	/*FILE UPLOAD SUCCESS*/
		// 	if(move_uploaded_file($tmpName2, '../../../img/navigasi_menu/' . $nameFileBaru2))
		// 	{
		// 		if($_POST['current_navigasi_menu_side_background2'] != null)
		// 		{
		// 			/*FILE UNLINK SUCCESS*/
		// 			if(unlink('../../../img/navigasi_menu/'.$_POST['current_navigasi_menu_side_background']))
		// 			{
		// 				$successStatus = true;
		// 			}
		// 			/*FILE UNLINK FAILED*/
		// 			else
		// 			{
		// 				echo "unlink failed";
		// 				return false;
		// 			}
		// 		}
		// 	}
		// 	/*FILE UPLOAD FAILED*/
		// 	else
		// 	{
		// 		echo "upload failed";
		// 		return false;

		// 	}
		// }
		// /*IF NO NEW FILE*/
		// else
		// {
		// 	/*IF IMAGE DELETED*/
		// 	if($_POST['current_navigasi_menu_side_background'] == null && $_POST['current_navigasi_menu_side_background2'] != null)
		// 	{
		// 		/*FILE UNLINK SUCCESS*/
		// 		if(unlink('../../../img/navigasi_menu/'.$_POST['current_navigasi_menu_side_background2']))
		// 		{
		// 			$successStatus = true;
		// 		}
		// 		/*FILE UNLINK FAILED*/
		// 		else
		// 		{
		// 			echo "unlink failed";
		// 			return false;
		// 		}
				
		// 	}
		// 	else
		// 	{
		// 		$successStatus = true;
		// 	}
			
		// }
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