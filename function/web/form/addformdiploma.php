<?php 

require '../../dbc.php';

require '../../query.php';



// Check Voucher

$query_check_voucher = "SELECT voucher_id FROM voucher WHERE ((voucher_active_date <= DATE(NOW()) AND voucher_expire_date >= DATE(NOW())) AND voucher_status = ?) AND voucher_category = ?";



$params = array("ss", '1', 'first member');



$result_check_voucher = queryReadAll($query_check_voucher,$params);



if (
    isset($_POST['nama']) &&
    isset($_POST['alamat']) &&
    isset($_POST['kota']) &&
    isset($_POST['negara']) &&
    isset($_POST['region']) &&
    isset($_POST['kodepos']) &&
    isset($_POST['phone']) &&
    isset($_POST['email']) &&
    isset($_POST['nama_sekolah_musik']) &&
    isset($_POST['status_nama_sekolah_musik']) &&
    isset($_POST['first_time_status']) &&
    isset($_POST['exam_type']) &&
    isset($_POST['exam_location']) &&
    isset($_POST['agreement']) &&
    isset($_POST['kb_first_name']) &&
    isset($_POST['kb_middle_name']) &&
    isset($_POST['kb_last_name']) &&
    isset($_POST['kb_khusus']) &&
    isset($_POST['kb_persyaratan']) &&
    isset($_POST['form_genre']) &&
    isset($_POST['date_form']) &&
    isset($_POST['admin_fee']) &&
    isset($_POST['upload_payment']) &&
    isset($_POST['kd_first_name']) &&
    isset($_POST['kd_middle_name']) &&
    isset($_POST['kd_last_name']) &&
    isset($_POST['birth_date']) &&
    isset($_POST['gender']) &&
    isset($_POST['kd_permit']) &&
    isset($_POST['email_peserta']) &&
    isset($_POST['kd_subject']) &&
    isset($_POST['grade_and_price']) &&
    isset($_POST['grade_and_price_id'])
)


{



if (
    $_POST['nama'] != "" &&
    $_POST['alamat'] != "" &&
    $_POST['negara'] != "" &&
    $_POST['kota'] != "" &&
    $_POST['region'] != "" &&
    $_POST['kodepos'] != "" &&
    $_POST['phone'] != "" &&
    $_POST['email'] != "" &&
    $_POST['nama_sekolah_musik'] != "" &&
    $_POST['exam_location'] != "" &&
    $_POST['exam_type'] != "" &&
    $_POST['first_time_status'] != "" &&
    $_POST['agreement'] != "" &&
    $_POST['kd_first_name'] != "" &&
    $_POST['birth_date'] != "" &&
    $_POST['gender'] != "" &&
    $_POST['email_peserta'] != "" &&
    $_POST['kd_subject'] != "" &&
    $_POST['grade_and_price'] != "-"
)


	{

	// Inisialisasi

		$nama = mysqli_real_escape_string($dbconn, $_POST['nama']);



		$alamat = mysqli_real_escape_string($dbconn, $_POST['alamat']);



		$kota = mysqli_real_escape_string($dbconn, $_POST['kota']);



		$negara = mysqli_real_escape_string($dbconn, $_POST['negara']);



		$region = mysqli_real_escape_string($dbconn, $_POST['region']);



		$kodepos = mysqli_real_escape_string($dbconn, $_POST['kodepos']);



		$phone = mysqli_real_escape_string($dbconn, $_POST['phone']);



		$email = mysqli_real_escape_string($dbconn, strtolower($_POST['email']));



		$nama_sekolah_musik = mysqli_real_escape_string($dbconn, $_POST['nama_sekolah_musik']);



		$status_nama_sekolah_musik = mysqli_real_escape_string($dbconn, $_POST['status_nama_sekolah_musik']);



		$first_time_status = mysqli_real_escape_string($dbconn, $_POST['first_time_status']);


		$exam_type = mysqli_real_escape_string($dbconn, $_POST['exam_type']);


		$exam_location = mysqli_real_escape_string($dbconn, $_POST['exam_location']);


		$preferred_date = mysqli_real_escape_string($dbconn, $_POST['preferred_date']);

if ($preferred_date == "") {
    echo "ERROR_PREFERRED_DATE";
    return false;
}


		$agreement = mysqli_real_escape_string($dbconn, $_POST['agreement']);



		$kb_first_name = mysqli_real_escape_string($dbconn, $_POST['kb_first_name']);



		$kb_middle_name = mysqli_real_escape_string($dbconn, $_POST['kb_middle_name']);



		$kb_last_name = mysqli_real_escape_string($dbconn, $_POST['kb_last_name']);



		$kb_khusus = mysqli_real_escape_string($dbconn, $_POST['kb_khusus']);



		$kb_persyaratan = mysqli_real_escape_string($dbconn, $_POST['kb_persyaratan']);



		$form_genre = mysqli_real_escape_string($dbconn, $_POST['form_genre']);

		

$date_form = mysqli_real_escape_string($dbconn, date('Y-m-d H:i:s', strtotime($_POST['date_form'] ?? 'now')));



		$admin_fee = mysqli_real_escape_string($dbconn, strtolower($_POST['admin_fee']));



		$upload_payment = mysqli_real_escape_string($dbconn, $_POST['upload_payment']);



		$kd_first_name = mysqli_real_escape_string($dbconn, $_POST['kd_first_name']);



		$kd_middle_name = mysqli_real_escape_string($dbconn, $_POST['kd_middle_name']);



		$kd_last_name = mysqli_real_escape_string($dbconn, $_POST['kd_last_name']);







		$gender = mysqli_real_escape_string($dbconn, $_POST['gender']);


        $kd_permit = mysqli_real_escape_string($dbconn, $_POST['kd_permit']);



		$email_peserta = mysqli_real_escape_string($dbconn, strtolower($_POST['email_peserta']));



		$kd_subject = mysqli_real_escape_string($dbconn, $_POST['kd_subject']);



		$grade_and_price = mysqli_real_escape_string($dbconn, $_POST['grade_and_price']);



		$grade_and_price_id = mysqli_real_escape_string($dbconn, $_POST['grade_and_price_id']);



		$query_admin_fee = "SELECT admin_fee_price FROM admin_fee";

		$data_admin_fee = query($query_admin_fee);



		if ($admin_fee != $data_admin_fee[0]['admin_fee_price']) {

			$admin_fee = $data_admin_fee[0]['admin_fee_price'];

		}





		if ($form_genre == "Diploma") {

			$kode_genre = "DP";

		}



		$new_id = noPendaftaranForm($kode_genre, 'MDP');



$birth_date_raw = $_POST['birth_date'] ?? '';
$birth_date_ts = strtotime($birth_date_raw);

if ($birth_date_ts === false) {
    echo "ERROR_DATE_FORMAT";
    return false;
}

$birth_date = date('Y-m-d', $birth_date_ts); 





// Validasi dan proses file upload
// if (isset($_FILES['file1']) && $_FILES['file1']['error'] == UPLOAD_ERR_OK) {
//     $file = $_FILES['file1'];
//     $allowedExtensions = ['pdf', 'jpeg', 'jpg', 'png'];
//     $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);

//     if (!in_array(strtolower($fileExtension), $allowedExtensions)) {
//         echo "ERROR_INVALID_FILE_FORMAT";
//         return false; // Berhenti jika format file tidak valid
//     }

//     // Tentukan lokasi penyimpanan file
//     $uploadDir = 'uploads/';
//     $uploadPath = $uploadDir . basename($file['name']);
    
//     // Proses upload file
//     if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
//         echo "ERROR_FILE_UPLOAD";
//         return false; // Berhenti jika file gagal diupload
//     }
// } else {
//     echo "ERROR_FILE_NOT_SELECTED";
//     return false; // Berhenti jika file tidak dipilih
// }


	// Cek format email

		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

			echo "ERROR_EMAIL_FORMAT";

			return false; 

		}



	// Cek format email

		if (!filter_var($email_peserta, FILTER_VALIDATE_EMAIL)) {

			echo "ERROR_EMAIL_FORMAT1";

			return false; 

		}








	// Check Price

		$kode_form = 'MDP';



		$query_grade_and_price = "SELECT kategori, grade, price, price_digital FROM grade_and_price  WHERE grade_and_price_id = ? AND kode_genre = ? AND kode_form = ?";



		$params = array("iss" , $grade_and_price_id, $kode_genre, $kode_form);



		$data_grade_and_price = queryReadAll($query_grade_and_price,$params);



		if (!empty($data_grade_and_price)) {

			$kategori_grade_and_price = $data_grade_and_price[0]['kategori'];

			$grade_grade_and_price = $data_grade_and_price[0]['grade'];

			if(strtolower($exam_type) == "digital exam")
			{
				$grade_grade_and_price_price = $data_grade_and_price[0]['price_digital'];
			}
			else
			{
				$grade_grade_and_price_price = $data_grade_and_price[0]['price'];
			}
		}

		else

		{

			echo  "PRICE NOT VALID";

			return false;

		}



		$query_master = "INSERT INTO form_diploma VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

		

		$params = array("ssssssdssssssssssssssssssssdssssssssss",$new_id, $date_form, $exam_type, $form_genre, 'menunggu diproses', $upload_payment, $admin_fee, $nama, $phone, $email, $negara, $kota, $region, $kodepos, $alamat, $nama_sekolah_musik, $status_nama_sekolah_musik, $first_time_status, $kd_first_name, $kd_middle_name, $kd_last_name, $birth_date, $gender, $email_peserta, $kategori_grade_and_price, $grade_grade_and_price, $kd_subject, $grade_grade_and_price_price, $exam_location, "", $agreement, $kb_first_name, $kb_middle_name, $kb_last_name, $kb_khusus, $kb_persyaratan, $preferred_date, $kd_permit);



		$result_query_master = queryExecute($query_master,$params);



		if($result_query_master)

		{

		// Input Applicant

			$query_email = "SELECT email FROM applicant WHERE email = ?";



			$params = array("s" , $email);



			$result_email = queryReadAll($query_email,$params);



		// Cek email

			if(empty($result_email))

			{

				$new_applicant_id = noapplicantbaru();

				$new_alamat_applicant = $alamat.", ".$kodepos .", ".$kota.", ".$region.", ".$negara;





				$query_applicant = "INSERT INTO applicant (applicant_id, nama, email, telepon, alamat, create_date, update_date) VALUES (?, ?, ?, ?, ?, ?, ?)";

				

				$params = array("sssssss", $new_applicant_id, $nama, $email, $phone, $new_alamat_applicant, date('Y-m-d'), date('Y-m-d'));



				if (queryExecute($query_applicant,$params)) {

					if (count($result_check_voucher) > 0) {

						for ($i=0; $i < count($result_check_voucher); $i++) { 

						// Gift Voucher

							$query_insert_voucher = "INSERT INTO applicant_voucher(voucher_id, applicant_id, voucher_receive_date, status) VALUES (?,?,?,?)";

							

							$params = array("ssss", $result_check_voucher[$i]['voucher_id'], $new_applicant_id, date('Y-m-d'), '1');

							

							$result_insert_voucher = queryExecute($query_insert_voucher,$params);

						}

					}

				}



				$applicant_id = $new_applicant_id;

			}

			else

			{

				$query_get_email = "SELECT applicant_id FROM applicant WHERE email = ?";



				$params = array("s" , $email);



				$result_get_email = queryReadAll($query_get_email,$params);



				$applicant_id = $result_get_email[0]['applicant_id'];

			}



		// // Input Member

		// $query_email_member = "SELECT email FROM member WHERE email = ?";



		// $params = array("s" , $email_peserta);



		// $result_email_member = queryReadAll($query_email_member,$params);



		// // Cek email

		// if(empty($result_email_member))

		// {

		// 	$new_member_id = nomemberbaru();

		// 	$nama_lengkap = $kd_first_name ." ". $kd_middle_name ." ". $kd_last_name;



		// 	$query = "INSERT INTO member (applicant_id, member_id, nama, email, create_date, update_date) VALUES (?, ?, ?, ?, ?, ?)";

			

		// 	$params = array("ssssss", $applicant_id, $new_member_id , $nama_lengkap, $email_peserta, date('Y-m-d'), date('Y-m-d'));

			

		// 	if (queryExecute($query,$params)) {

		// 		if (count($result_check_voucher) > 0) {

		// 			for ($i=0; $i < count($result_check_voucher); $i++) { 

		// 				// Gift Voucher

		// 				$query_insert_voucher = "INSERT INTO member_voucher(voucher_id, member_id, voucher_receive_date, status) VALUES (?,?,?,?)";

			

		// 				$params = array("ssss", $result_check_voucher[$i]['voucher_id'], $new_member_id, date('Y-m-d'), '1');

			

		// 				$result_insert_voucher = queryExecute($query_insert_voucher,$params);

		// 			}

		// 		}

		// 	}

		// }

			

			echo $new_id.'-success';

			return false;

		}

		else

		{

			echo "failed";

			return false;

		}



	}

	else

	{

		echo "ERROR_FIELD_NULL";

		return false;

	}

}

else

{

	echo "failed";

	return false;

}

?>