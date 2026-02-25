<?php 
session_start();
require '../dbc.php';
require '../query.php';

// Hapus kalau pakai verifikasi
$now = date('Y-m-d H:i:s');
$end = date('Y-m-d H:i:s', strtotime('+1 years'));

$date_now = date('Y-m-d');

$query_check_voucher = "SELECT voucher_id FROM voucher WHERE ((voucher_active_date <= DATE(NOW()) AND voucher_expire_date >= DATE(NOW())) AND voucher_status = ?) AND voucher_category = ?";
$params = array("ss", '1', 'first member');
$result_check_voucher = queryReadAll($query_check_voucher,$params);

if ($_POST['nama'] !="" && $_POST['password'] != "" && $_POST['email'] != "" && $_POST['telepon'] != "")  
{
	// Inisialisasi
	$kode = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['kode'])))));
	$nama = mysqli_real_escape_string($dbconn, stripslashes(strip_tags(htmlspecialchars($_POST['nama']))));
	$telepon = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['telepon'])))));
	$kategori_member = mysqli_real_escape_string($dbconn, stripslashes(strip_tags(htmlspecialchars($_POST['kategori_member']))));
	$password = mysqli_real_escape_string($dbconn, strip_tags(htmlspecialchars($_POST['password'])));
	$password2 = mysqli_real_escape_string($dbconn, strip_tags(htmlspecialchars($_POST['password2'])));
	$email = mysqli_real_escape_string($dbconn, strtolower(stripslashes(strip_tags(htmlspecialchars($_POST['email'])))));

	// Cek apakah baru pertama kali daftar atau tidak (Sudah lewat form tapi belum daftar)
	if($kategori_member == "centre" || $kategori_member == "studio")
	{
		$query_email = "SELECT email FROM applicant WHERE email = '$email' AND (password != '' AND password is not null)";
		$query_check_email_applicant = "SELECT email, applicant_id FROM applicant WHERE email = '$email' AND (password = '' OR password is null)";
		$result_check_email_applicant = query($query_check_email_applicant);
		$result_email = mysqli_query($dbconn, $query_email);

		// Cek email
		if(mysqli_fetch_assoc($result_email))
		{
			echo "ERROR_EMAIL_EXIST";
			return false;
		}
	}
	else
	{
		$query_email = "SELECT email FROM member WHERE email = '$email' AND (password != '' AND password is not null)";
		$query_check_email_member = "SELECT email, member_id FROM member WHERE email = '$email' AND (password = '' OR password is null)";
		$result_check_email_member = query($query_check_email_member);
		$result_email = mysqli_query($dbconn, $query_email);
		
		// Cek email
		if(mysqli_fetch_assoc($result_email))
		{
			echo "ERROR_EMAIL_EXIST";
			return false;
		}
	}
	// Cek format password
	// if(!preg_match('/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z])[0-9A-Za-z@#\-_$%^&+=§!\?]{8,}$/',$password))
	// {
	// 	echo "ERROR_PASSWORD_FORMAT";
	// 	return false; 
	// }

	if(!preg_match('/^(?=.*\d)[0-9A-Za-z@#\-_$%^&+=§!\?]{8,}$/',$password))
	{
		echo "ERROR_PASSWORD_FORMAT";
		return false; 
	}
	
	//cek konfirmasi password
	if($password !== $password2)
	{
		echo "ERROR_PASSWORD_NOT_MATCHING";
		return false;
	}

	// Cek format email
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  		echo "ERROR_EMAIL_FORMAT";
  		return false; 
	}

	$password = password_hash($password, PASSWORD_DEFAULT);

	// Jika sudah pernah registrasi FORM dan registrasi member menjadi pemohon.
	if (!empty($result_check_email_applicant) && check_rows($query_check_email_applicant) > 0) {

		if ($kategori_member == "centre") {
			$kategori = "Exam Centre/Sekolah Musik";
		}
		elseif ($kategori_member == "studio") {
			$kategori = "Private Studio/Guru Musik";
		}

		// Verifikasi By Email
		// $query = "UPDATE applicant SET nama= ?, telepon= ?, password= ?, kategori_applicant = ?, applicant_status= ?, applicant_membership= ? WHERE email = ?";
		// $params = array("sssssss", $nama, $telepon, $password, $kategori, '0', '1', $email);
		// $result = queryExecute($query,$params);


		// Hapus ini kalau pakai verifikasi
		$query = "UPDATE applicant SET nama= ?, telepon= ?, password= ?, kategori_applicant = ?, applicant_status= ?, applicant_membership = ?, active_date = ?, expire_date = ?, update_date = ? WHERE email = ?";
		$params = array("ssssssssss", $nama, $telepon, $password, $kategori, '1', '1', $now, $end, $date_now, $email);
		$result = queryExecute($query,$params);

		if ($result) {

			if (count($result_check_voucher) > 0) {

				for ($i=0; $i < count($result_check_voucher); $i++) { 

					// Check Voucher
					$query_check_voucher_member = "SELECT voucher_id FROM applicant_voucher WHERE voucher_id = ? AND applicant_id = ? AND status = ?";
					$params = array("iss", $result_check_voucher[$i]['voucher_id'], $result_check_email_applicant[0]['applicant_id'], '1');
					$result_check_voucher_member = queryReadAll($query_check_voucher_member,$params);

					if (empty($result_check_voucher_member)) {

						// Gift Voucher
						$query_insert_voucher = "INSERT INTO applicant_voucher(voucher_id, applicant_id, voucher_receive_date, status) VALUES (?,?,?,?)";
						$params = array("ssss", $result_check_voucher[$i]['voucher_id'], $result_check_email_applicant[0]['applicant_id'], date('Y-m-d'), '1');
						$result_insert_voucher = queryExecute($query_insert_voucher,$params);
					}
				}
			}
			echo "success";
			return false; 
		}
		else
		{
			echo "failed";
			return false; 
		}
	}

	// Jika sudah pernah registrasi FORM dan registrasi member menjadi kandidat.
	elseif(!empty($result_check_email_member) && check_rows($query_check_email_member) > 0) {

		$check_child = "SELECT applicant_id FROM member WHERE email = ?";
		$params = array("s", $email);
		$query_check_child = queryReadAll($check_child,$params);

		if ($query_check_child[0]['applicant_id'] == null || $query_check_child[0]['applicant_id'] == "") {

			$kategori = "Kandidat Peserta Individual";

			// Verifikasi By Email
			// $query1 = "UPDATE member SET nama = ?, telepon = ?, password = ?, kategori_member = ?, member_status = ?, member_membership = ? WHERE email = ?";
			// $params = array("sssssss", $nama, $telepon, $password, $kategori, '0', '1', $email);
			// $result_query1 = queryExecute($query1,$params);


			// Hapus ini kalau pakai verifikasi
			$query1 = "UPDATE member SET nama = ?, telepon = ?, password = ?, kategori_member = ?, member_status = ?, member_membership = ?, active_date = ?, expire_date = ?, update_date = ? WHERE email = ?";
			$params = array("ssssssssss", $nama, $telepon, $password, $kategori, '1', '1', $now, $end, $date_now, $email);
			$result_query1 = queryExecute($query1,$params);

			if ($result_query1) {

				if (count($result_check_voucher) > 0) {

					for ($i=0; $i < count($result_check_voucher); $i++) { 

						// Check Voucher
						$query_check_voucher_member = "SELECT voucher_id FROM member_voucher WHERE voucher_id = ? AND member_id = ? AND status = ?";
						$params = array("iss", $result_check_voucher[$i]['voucher_id'], $result_check_email_member[0]['member_id'], '1');
						$result_check_voucher_member = queryReadAll($query_check_voucher_member,$params);

						if (empty($result_check_voucher_member)) {

							// Gift Voucher
							$query_insert_voucher = "INSERT INTO member_voucher(voucher_id, member_id, voucher_receive_date, status) VALUES (?,?,?,?)";
							$params = array("ssss", $result_check_voucher[$i]['voucher_id'], $result_check_email_member[0]['member_id'], date('Y-m-d'), '1');
							$result_insert_voucher = queryExecute($query_insert_voucher,$params);
						}
					}
				}
				echo "success";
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
			$temp_applicant_id = $query_check_child[0]['applicant_id'];
			
			// Get applicant kategori
			$kategori = "Kandidat Peserta Individual";

			// Verifikasi By Email
			// $query_update_member = "UPDATE member SET nama = ?, telepon = ?, password = ?, kategori_member = ?, member_status = ?, member_membership = ? WHERE email = ? AND applicant_id = ?";
			// $params = array("ssssssss", $nama, $telepon, $password, $kategori, '0', '1', $email, $temp_applicant_id);
			// $update_member = queryExecute($query_update_member,$params);

			// Hapus ini kalau pakai verifikasi
			$query_update_member = "UPDATE member SET nama = ?, telepon = ?, password = ?, kategori_member = ?, member_status = ?, member_membership = ?, active_date = ?, expire_date = ?, update_date = ? WHERE email = ? AND applicant_id = ?";
			$params = array("sssssssssss", $nama, $telepon, $password, $kategori, '1', '1', $now, $end, $date_now, $email, $temp_applicant_id);
			$update_member = queryExecute($query_update_member,$params);


			if ($update_member) {

				if (count($result_check_voucher) > 0) {

					for ($i=0; $i < count($result_check_voucher); $i++) { 

						// Check Voucher
						$query_check_voucher_member = "SELECT voucher_id FROM member_voucher WHERE voucher_id = ? AND member_id = ? AND status = ?";
						$params = array("iss", $result_check_voucher[$i]['voucher_id'], $result_check_email_member[0]['member_id'], '1');
						$result_check_voucher_member = queryReadAll($query_check_voucher_member,$params);
						
						if (empty($result_check_voucher_member)) {

							// Gift Voucher
							$query_insert_voucher = "INSERT INTO member_voucher(voucher_id, member_id, voucher_receive_date, status) VALUES (?,?,?,?)";
							$params = array("ssss", $result_check_voucher[$i]['voucher_id'], $result_check_email_member[0]['member_id'], date('Y-m-d'), '1');
							$result_insert_voucher = queryExecute($query_insert_voucher,$params);

						}
					}
				}
				echo "success";
				return false; 
			}
			else 
			{
				echo "failed";
				return false; 
			}
		}
	}

	// Jika tidak terdaftar di form pendaftaran
	else
	{
		if($kategori_member == "centre") {

			$kategori = "Exam Centre/Sekolah Musik";

			// Verifikasi By Email
			// $query1 = "INSERT INTO applicant(applicant_id, nama, email, telepon, password, applicant_status, applicant_membership, kategori_applicant) VALUES (?,?,?,?,?,?,?,?)";
			// $params = array("ssssssss", $kode, $nama, $email, $telepon, $password, '0', '1', $kategori);
			// $result_query1 = queryExecute($query1,$params);

			// Hapus ini kalau pakai verifikasi
			$query1 = "INSERT INTO applicant(applicant_id, nama, email, telepon, password, applicant_status, applicant_membership, kategori_applicant, active_date, expire_date, create_date, update_date) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";
			$params = array("ssssssssssss", $kode, $nama, $email, $telepon, $password, '1', '1', $kategori, $now, $end, $date_now, $date_now);
			$result_query1 = queryExecute($query1,$params);


			if ($result_query1) {

				if (count($result_check_voucher) > 0) {

					for ($i=0; $i < count($result_check_voucher); $i++) { 

						// Gift Voucher
						$query_insert_voucher = "INSERT INTO applicant_voucher(voucher_id, applicant_id, voucher_receive_date, status) VALUES (?,?,?,?)";
						$params = array("ssss", $result_check_voucher[$i]['voucher_id'], $kode, date('Y-m-d'), '1');
						$result_insert_voucher = queryExecute($query_insert_voucher,$params);
					}
				}
				echo "success";
				return false; 
			}
			else 
			{
				echo "failed";
				return false; 
			}
		}

		elseif ($kategori_member == "studio") {
		    
			$kategori = "Private Studio/Guru Musik";
			
			// Verifikasi By Email
			// $query1 = "INSERT INTO applicant(applicant_id, nama, email, telepon, password, applicant_status, applicant_membership, kategori_applicant) VALUES (?,?,?,?,?,?,?,?)";
			// $params = array("ssssssss", $kode, $nama, $email, $telepon, $password, '0', '1', $kategori);
			// $result_query1 = queryExecute($query1,$params);

			// Hapus ini kalau pakai verifikasi
			$query1 = "INSERT INTO applicant(applicant_id, nama, email, telepon, password, applicant_status, applicant_membership, kategori_applicant, active_date, expire_date, create_date, update_date) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";
			$params = array("ssssssssssss", $kode, $nama, $email, $telepon, $password, '1', '1', $kategori, $now, $end, $date_now, $date_now);
			$result_query1 = queryExecute($query1,$params);


			if ($result_query1) {
			    
				if (count($result_check_voucher) > 0) {

					for ($i=0; $i < count($result_check_voucher); $i++) { 

						// Gift Voucher
						$query_insert_voucher = "INSERT INTO applicant_voucher(voucher_id, applicant_id, voucher_receive_date, status) VALUES (?,?,?,?)";
						$params = array("ssss", $result_check_voucher[$i]['voucher_id'], $kode, date('Y-m-d'), '1');
						$result_insert_voucher = queryExecute($query_insert_voucher,$params);
					}
				}
				echo "success";
				return false; 
			}
			else 
			{
				echo "failed";
				return false; 
			}
		}
		else {
			$kategori = "Kandidat Peserta Individual";

			// Verifikasi By Email
			// $query1 = "INSERT INTO member(member_id, nama, email, telepon, password, member_status, member_membership, kategori_member) VALUES (?,?,?,?,?,?,?,?)";
			// $params = array("ssssssss", $kode, $nama, $email, $telepon, $password, '0', '1', $kategori);
			// $result_query1 = queryExecute($query1,$params);

			// Hapus ini kalau pakai verifikasi
			$query1 = "INSERT INTO member(member_id, nama, email, telepon, password, member_status, member_membership, kategori_member, active_date, expire_date, create_date, update_date) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)";
			$params = array("ssssssssssss", $kode, $nama, $email, $telepon, $password, '1', '1', $kategori, $now, $end, $date_now, $date_now);
			$result_query1 = queryExecute($query1,$params);

			if ($result_query1) {

				if (count($result_check_voucher) > 0) {

					for ($i=0; $i < count($result_check_voucher); $i++) { 

						// Gift Voucher
						$query_insert_voucher = "INSERT INTO member_voucher(voucher_id, member_id, voucher_receive_date, status) VALUES (?,?,?,?)";
						$params = array("ssss", $result_check_voucher[$i]['voucher_id'], $kode, date('Y-m-d'), '1');
						$result_insert_voucher = queryExecute($query_insert_voucher,$params);

					}
				}

				echo "success";
				return false; 
			}

			else 

			{

				echo "failed";
				return false; 

			}
		}
	}
}

else

{
	echo "ERROR_FIELD_NULL";
}

?>