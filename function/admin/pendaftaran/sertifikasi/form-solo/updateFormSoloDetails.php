<?php 

session_start();
require '../../../../dbc.php';
require '../../../../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../../i-mec-org/signout-page.php");
	exit;
}


// if ($_POST['update_form_solo_name'] !="" && $_POST['update_form_solo_info'] != "" && $_POST['update_form_solo_button_name'] != "") 
// {

if ($_POST['update_formSolo_applicant_name'] !="" && $_POST['update_formSolo_applicant_address'] !="" && $_POST['update_formSolo_applicant_postcode'] !="" && $_POST['update_formSolo_applicant_phone_day'] !="" && $_POST['update_formSolo_applicant_phone_evening'] !="" && $_POST['update_formSolo_applicant_email'] !="" && $_POST['update_formSolo_centre_name'] !="" && $_POST['update_formSolo_unavailable_date'] !=""  && $_POST['update_formSolo_total_fees'] !="")  
{


	if ((!filter_var($_POST['update_formSolo_applicant_email'], FILTER_VALIDATE_EMAIL))) {
		echo "ERROR_EMAIL_FORMAT";
		return false; 
	}

	if(isset($_POST['update_formSolo_candidate_id']))
	{
		if(!(!in_array("", (array)$_POST['update_formSolo_candidate_first_name'])) && (!in_array("", (array)$_POST['update_formSolo_candidate_applicant_name'])) && (!in_array("", (array)$_POST['update_formSolo_candidate_applicant_email'])))
		{
			echo "ERROR_FIELD_NULL";
			return false;
		}
		$count = count((array)$_POST['update_formSolo_candidate_id']);
		for ($i = 0; $i < $count; $i++) 
		{
			if($_POST['update_formSolo_candidate_date_of_birth'][$i] >= date("Y-m-d"))
			{
				
				echo "ERROR_DATE_FORMAT";
				return false; 
			}
			if ((!filter_var($_POST['update_formSolo_candidate_applicant_email'][$i], FILTER_VALIDATE_EMAIL))) {
				echo "ERROR_EMAIL_FORMAT";
				return false; 
			}
		}

	}



	$newFile = true;

	$namaFile = $_FILES['update_formSolo_uploaded_form_file']['name'];
	$ukuranFile = $_FILES['update_formSolo_uploaded_form_file']['size'];
	$error = $_FILES['update_formSolo_uploaded_form_file']['error'];
	$tmpName = $_FILES['update_formSolo_uploaded_form_file']['tmp_name'];

	if($error === 4){
		$nameFileBaru = $_POST['update_formSolo_uploaded_form'];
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




	/*QUERY UPDATE MASTER*/
	$query2 = "UPDATE form_solo SET genre_name = ?, payment_status = ?, uploaded_form = ?, applicant_name = ?, applicant_address = ?, applicant_postcode = ?, applicant_phone_day = ?, applicant_phone_evening = ?, applicant_email = ?, first_time_status = ?, centre_name = ?, exam_date = ?, exam_type = ?, unavailable_date = ?, teacher_name = ?, teacher_qualification = ?, school_name = ?, total_fees = ?, agreement_date = ?, special_need_candidate_name = ?, special_need_info = ?, special_need_requirement = ?, braille_certificate = ? WHERE form_solo_id = ?";


	$params = array("ssssssssssssssssssssssss", $_POST['update_formSolo_genre_form'], $_POST['update_formSolo_payment_status'], $nameFileBaru, $_POST['update_formSolo_applicant_name'], $_POST['update_formSolo_applicant_address'], $_POST['update_formSolo_applicant_postcode'], $_POST['update_formSolo_applicant_phone_day'], $_POST['update_formSolo_applicant_phone_evening'], $_POST['update_formSolo_applicant_email'], $_POST['update_formSolo_first_time_status'], $_POST['update_formSolo_centre_name'], $_POST['update_formSolo_exam_date'], $_POST['update_formSolo_exam_type'], $_POST['update_formSolo_unavailable_date'], $_POST['update_formSolo_teacher_name'], $_POST['update_formSolo_teacher_qualification'], $_POST['update_formSolo_school_name'], $_POST['update_formSolo_total_fees'], $_POST['update_formSolo_agreement_date'], $_POST['update_formSolo_special_need_candidate_name'], $_POST['update_formSolo_special_need_info'], $_POST['update_formSolo_special_need_requirement'], $_POST['update_formSolo_braille_certificate'], $_POST['update_formSolo_id']);

	$result = queryExecute($query2,$params);

	$successStatus = true;

	if($result!=0)
	{
		/*IF NEW FILE UPLOADED*/
		if($newFile)
		{
			/*FILE UPLOAD SUCCESS*/
			if(move_uploaded_file($tmpName, '../../../../../upload_file/registrasi/' . $nameFileBaru))
			{
				/*FILE UNLINK SUCCESS*/
				if(unlink('../../../../../upload_file/registrasi/'.$_POST['update_formSolo_uploaded_form']))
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


		if(!isset($_POST['update_formSolo_candidate_id']))
		{

			$query2 = "DELETE FROM form_solo_candidate WHERE form_solo_id = ?";


			$params = array("s", $_POST['update_formSolo_id']);

			$result = queryExecute($query2,$params);
			echo "success";
			exit();
		}
		else
		{
			$str = "";

			foreach ($_POST['update_formSolo_candidate_id'] as $item)
			{
				$str .= $item . ",";
			}
			$str = rtrim($str, ",");

			$query2 = "DELETE FROM form_solo_candidate WHERE form_solo_id = ? AND form_solo_candidate_id NOT IN ('" . implode( "', '" , $_POST['update_formSolo_candidate_id'] ) . "')";

			// echo "DELETE FROM form_solo_candidate WHERE form_solo_id = ".$_POST['update_formSolo_id']." AND form_solo_candidate_id NOT IN ('" . implode( "', '" , $_POST['update_formSolo_candidate_id'] ) . "')";
			$params = array("s", $_POST['update_formSolo_id']);

			$result = queryExecute($query2,$params);

			$count = count((array)$_POST['update_formSolo_candidate_id']);
			$successStatus_2 = true;
			for ($i = 0; $i < $count; $i++) 
			{
				if(!$_POST['update_formSolo_candidate_id'][$i])
				{
					/*ADD NEW CANDIDATE QUERY*/
					$query = "INSERT INTO form_solo_candidate(form_solo_id, candidate_first_name, candidate_middle_name, candidate_last_name, candidate_date_of_birth, candidate_gender, exam_location, examination, price, administration_fee, teacher_name, show_teacher_name_status, school_name, show_school_name_status, applicant_name, applicant_email) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?);";
					$params = array("ssssssssssssssss" , $_POST['update_formSolo_id'], $_POST['update_formSolo_candidate_first_name'][$i], $_POST['update_formSolo_candidate_middle_name'][$i], $_POST['update_formSolo_candidate_last_name'][$i], $_POST['update_formSolo_candidate_date_of_birth'][$i], $_POST['update_formSolo_candidate_gender'][$i], $_POST['update_formSolo_candidate_exam_location'][$i], $_POST['update_formSolo_candidate_examination'][$i], $_POST['update_formSolo_candidate_price'][$i], $_POST['update_formSolo_candidate_administration_fee'][$i], $_POST['update_formSolo_candidate_teacher_name'][$i], $_POST['update_formSolo_candidate_show_teacher_name_status'][$i], $_POST['update_formSolo_candidate_school_name'][$i], $_POST['update_formSolo_candidate_show_school_name_status'][$i], $_POST['update_formSolo_candidate_applicant_name'][$i], $_POST['update_formSolo_candidate_applicant_email'][$i]);
					if(!queryExecute($query,$params))
					{

						echo "insert new failed";
						exit();
					}
					else
					{
					// echo "success";
					// exit();
					}

				}
				else
				{
					/*UPDATE EXISTING CANDIDATE*/
					$query2 = "UPDATE form_solo_candidate SET candidate_first_name = ?, candidate_middle_name = ?, candidate_last_name = ?, candidate_date_of_birth = ?, candidate_gender = ?, exam_location = ?, examination = ?, price = ?, administration_fee = ?, teacher_name = ?, show_teacher_name_status = ?, school_name = ?, show_school_name_status = ?, applicant_name = ?, applicant_email = ? WHERE form_solo_candidate_id = ?";


					$params = array("ssssssssssssssss", $_POST['update_formSolo_candidate_first_name'][$i], $_POST['update_formSolo_candidate_middle_name'][$i], $_POST['update_formSolo_candidate_last_name'][$i], $_POST['update_formSolo_candidate_date_of_birth'][$i], $_POST['update_formSolo_candidate_gender'][$i], $_POST['update_formSolo_candidate_exam_location'][$i], $_POST['update_formSolo_candidate_examination'][$i], $_POST['update_formSolo_candidate_price'][$i], $_POST['update_formSolo_candidate_administration_fee'][$i], $_POST['update_formSolo_candidate_teacher_name'][$i], $_POST['update_formSolo_candidate_show_teacher_name_status'][$i], $_POST['update_formSolo_candidate_school_name'][$i], $_POST['update_formSolo_candidate_show_school_name_status'][$i], $_POST['update_formSolo_candidate_applicant_name'][$i], $_POST['update_formSolo_candidate_applicant_email'][$i],  $_POST['update_formSolo_candidate_id'][$i]);

					$result = queryExecute($query2,$params);

					if($result!=0)
					{
					// echo "success";
					// exit();
					}
					else
					{
						echo "update detail failed";

						return false;
					}
				}

			}
			if($successStatus_2)
			{
				echo "success";
				exit();
			}

		}
	}
	else
	{
		echo "update detail failed";
		return false;
	}



}

else
{
	echo "ERROR_FIELD_NULL";
}

?>