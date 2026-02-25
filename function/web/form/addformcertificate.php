<?php

require '../../dbc.php';

require '../../query.php';



$jumlah_calon = mysqli_real_escape_string($dbconn, $_POST['jumlah_calon']);



// Check Voucher

$query_check_voucher = "SELECT voucher_id FROM voucher WHERE ((voucher_active_date <= DATE(NOW()) AND voucher_expire_date >= DATE(NOW())) AND voucher_status = ?) AND voucher_category = ?";



$params = array("ss", '1', 'first member');



$result_check_voucher = queryReadAll($query_check_voucher, $params);



if ($jumlah_calon == '1') {

    if (isset($_POST['nama']) && isset($_POST['alamat'])  && isset($_POST['kota']) && isset($_POST['negara']) && isset($_POST['region']) && isset($_POST['kodepos']) && isset($_POST['phone']) && isset($_POST['email']) && isset($_POST['nama_sekolah_musik']) && isset($_POST['status_nama_sekolah_musik']) && isset($_POST['first_time_status']) && isset($_POST['exam_type'])  && isset($_POST['exam_location']) && isset($_POST['preferred_date']) && isset($_POST['agreement']) && isset($_POST['kb_first_name']) && isset($_POST['kb_middle_name']) && isset($_POST['kb_last_name']) && isset($_POST['kb_khusus']) && isset($_POST['kb_persyaratan']) && isset($_POST['form_genre']) && isset($_POST['date_form']) && isset($_POST['admin_fee']) && isset($_POST['upload_file']) && isset($_POST['upload_payment'])) {



        if ($_POST['nama'] != "" && $_POST['alamat'] != "" && $_POST['negara'] != "" && $_POST['kota'] != "" && $_POST['region'] != "" && $_POST['kodepos'] != "" && $_POST['negara'] != "" && $_POST['phone'] != "" && $_POST['email'] != "" && $_POST['nama_sekolah_musik'] != "" && $_POST['exam_location'] != "" && $_POST['preferred_date'] != "") {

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


            $agreement = mysqli_real_escape_string($dbconn, $_POST['agreement']);



            $kb_first_name = mysqli_real_escape_string($dbconn, $_POST['kb_first_name']);



            $kb_middle_name = mysqli_real_escape_string($dbconn, $_POST['kb_middle_name']);



            $kb_last_name = mysqli_real_escape_string($dbconn, $_POST['kb_last_name']);



            $kb_khusus = mysqli_real_escape_string($dbconn, $_POST['kb_khusus']);



            $kb_persyaratan = mysqli_real_escape_string($dbconn, $_POST['kb_persyaratan']);



            $form_genre = mysqli_real_escape_string($dbconn, $_POST['form_genre']);



            $date_form = mysqli_real_escape_string($dbconn, stripslashes(date('Y-m-d H:i:s', strtotime($_POST['date_form']))));



            $admin_fee = mysqli_real_escape_string($dbconn, strtolower($_POST['admin_fee']));



            $upload_file = mysqli_real_escape_string($dbconn, $_POST['upload_file']);



            $upload_payment = mysqli_real_escape_string($dbconn, $_POST['upload_payment']);



            if ($form_genre == "Classical") {

                $kode_genre = "CL";
            } else {

                $kode_genre = "RP";
            }



            $query_admin_fee = "SELECT admin_fee_price FROM admin_fee";

            $data_admin_fee = query($query_admin_fee);



            if ($admin_fee != $data_admin_fee[0]['admin_fee_price']) {

                $admin_fee = $data_admin_fee[0]['admin_fee_price'];
            }



            $new_id = noPendaftaranForm($kode_genre, 'SPC');



            // Cek format email

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

                echo "ERROR_EMAIL_FORMAT";

                return false;
            }





            $query_master = "INSERT INTO form_certificate VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";



            $params = array("sssssssdssssssssssssssssssss", $new_id, $date_form, $exam_type, $form_genre, 'menunggu diproses', $upload_file, $upload_payment, $admin_fee, $nama, $phone, $email, $negara, $kota, $region, $kodepos, $alamat, $nama_sekolah_musik, $status_nama_sekolah_musik, $first_time_status, $exam_location, "", $agreement, $kb_first_name, $kb_middle_name, $kb_last_name, $kb_khusus, $kb_persyaratan, $preferred_date);



            if (queryExecute($query_master, $params)) {

                // Input Applicant

                $query_email = "SELECT email FROM applicant WHERE email = ?";



                $params = array("s", $email);



                $result_email = queryReadAll($query_email, $params);



                // Cek email

                if (empty($result_email)) {

                    $new_applicant_id = noapplicantbaru();

                    $new_alamat_applicant = $alamat . ", " . $kodepos . ", " . $kota . ", " . $region . ", " . $negara;





                    $query_applicant = "INSERT INTO applicant (applicant_id, nama, email, telepon, alamat, create_date, update_date) VALUES (?, ?, ?, ?, ?, ?, ?)";



                    $params = array("sssssss", $new_applicant_id, $nama, $email, $phone, $new_alamat_applicant, date('Y-m-d'), date('Y-m-d'));



                    if (queryExecute($query_applicant, $params)) {

                        if (count($result_check_voucher) > 0) {

                            for ($i = 0; $i < count($result_check_voucher); $i++) {

                                // Gift Voucher

                                $query_insert_voucher = "INSERT INTO applicant_voucher(voucher_id, applicant_id, voucher_receive_date, status) VALUES (?,?,?,?)";



                                $params = array("ssss", $result_check_voucher[$i]['voucher_id'], $new_applicant_id, date('Y-m-d'), '1');



                                $result_insert_voucher = queryExecute($query_insert_voucher, $params);
                            }
                        }
                    }
                }

                echo $new_id . '-success';

                return false;
            } else {

                echo "failed";

                return false;
            }
        } else {

            echo "ERROR_FIELD_NULL";

            return false;
        }
    } else {

        echo "failed";

        return false;
    }
} else {

    if (isset($_POST['nama']) && isset($_POST['alamat'])  && isset($_POST['kota']) && isset($_POST['negara']) && isset($_POST['region']) && isset($_POST['kodepos']) && isset($_POST['phone']) && isset($_POST['email']) && isset($_POST['nama_sekolah_musik']) && isset($_POST['status_nama_sekolah_musik']) && isset($_POST['first_time_status']) && isset($_POST['exam_type']) && isset($_POST['exam_location']) && isset($_POST['preferred_date']) && isset($_POST['agreement']) && isset($_POST['kb_first_name']) && isset($_POST['kb_middle_name']) && isset($_POST['kb_last_name']) && isset($_POST['kb_khusus']) && isset($_POST['kb_persyaratan']) && isset($_POST['form_genre']) && isset($_POST['date_form']) && isset($_POST['admin_fee']) && isset($_POST['file_name'])  && isset($_POST['kd_first_name'])  && isset($_POST['kd_middle_name'])  && isset($_POST['kd_subject'])  && isset($_POST['kd_last_name']) && isset($_POST['birth_date'])  && isset($_POST['kd_grade']) && isset($_POST['gender']) && isset($_POST['email_peserta']) && isset($_POST['grade_and_price']) && isset($_POST['kd_permit']) && isset($_POST['button_nums'])) {



        if ($_POST['nama'] != "" && $_POST['alamat'] != "" && $_POST['kota'] != "" && $_POST['region'] != "" && $_POST['kodepos'] != "" && $_POST['negara'] != "" && $_POST['phone'] != "" && $_POST['email'] != "" && $_POST['nama_sekolah_musik'] != "" && $_POST['exam_location'] != "" && $_POST['kd_first_name'] != "" && $_POST['email_peserta'] != "" && $_POST['kd_subject'] != "" && $_POST['grade_and_price'] != "0" && $_POST['kd_grade'] != "" && $_POST['preferred_date'] != "") {

            // Inisialisasi

            $nama = mysqli_real_escape_string($dbconn, $_POST['nama']);



            $alamat = mysqli_real_escape_string($dbconn, $_POST['alamat']);



            $kota = mysqli_real_escape_string($dbconn, $_POST['kota']);



            $region = mysqli_real_escape_string($dbconn, $_POST['region']);



            $kodepos = mysqli_real_escape_string($dbconn, $_POST['kodepos']);



            $negara = mysqli_real_escape_string($dbconn, $_POST['negara']);



            $phone = mysqli_real_escape_string($dbconn, $_POST['phone']);



            $email = mysqli_real_escape_string($dbconn, strtolower($_POST['email']));



            $nama_sekolah_musik = mysqli_real_escape_string($dbconn, $_POST['nama_sekolah_musik']);



            $status_nama_sekolah_musik = mysqli_real_escape_string($dbconn, $_POST['status_nama_sekolah_musik']);



            $first_time_status = mysqli_real_escape_string($dbconn, $_POST['first_time_status']);


            $exam_type = mysqli_real_escape_string($dbconn, $_POST['exam_type']);


            $exam_location = mysqli_real_escape_string($dbconn, $_POST['exam_location']);


            $preferred_date = mysqli_real_escape_string($dbconn, $_POST['preferred_date']);


            $agreement = mysqli_real_escape_string($dbconn, $_POST['agreement']);



            $kb_first_name = mysqli_real_escape_string($dbconn, $_POST['kb_first_name']);



            $kb_middle_name = mysqli_real_escape_string($dbconn, $_POST['kb_middle_name']);



            $kb_last_name = mysqli_real_escape_string($dbconn, $_POST['kb_last_name']);



            $kb_khusus = mysqli_real_escape_string($dbconn, ($_POST['kb_khusus']));



            $kb_persyaratan = mysqli_real_escape_string($dbconn, $_POST['kb_persyaratan']);



            $kd_first_name = mysqli_real_escape_string($dbconn, $_POST['kd_first_name']);



            $kd_middle_name = mysqli_real_escape_string($dbconn, $_POST['kd_middle_name']);



            $kd_subject = mysqli_real_escape_string($dbconn, $_POST['kd_subject']);



            $kd_last_name = mysqli_real_escape_string($dbconn, $_POST['kd_last_name']);



            $birth_date = mysqli_real_escape_string($dbconn, stripslashes(date('Y-m-d', strtotime($_POST['birth_date']))));



            $gender = mysqli_real_escape_string($dbconn, $_POST['gender']);



            $email_peserta = mysqli_real_escape_string($dbconn, strtolower($_POST['email_peserta']));



            $kd_grade = mysqli_real_escape_string($dbconn, strtolower($_POST['kd_grade']));



            $grade_and_price = mysqli_real_escape_string($dbconn, $_POST['grade_and_price']);


            $kd_permit = mysqli_real_escape_string($dbconn, $_POST['kd_permit']);



            $admin_fee = mysqli_real_escape_string($dbconn, strtolower($_POST['admin_fee']));



            $file_name = mysqli_real_escape_string($dbconn, $_POST['file_name']);



            $form_genre = mysqli_real_escape_string($dbconn, $_POST['form_genre']);



            $date_form = mysqli_real_escape_string($dbconn, stripslashes(date('Y-m-d H:i:s', strtotime($_POST['date_form']))));



            $count = $_POST['button_nums'];



            if ($form_genre == "Classical") {

                $kode_genre = "CL";
            } else {

                $kode_genre = "RP";
            }



            $query_admin_fee = "SELECT admin_fee_price FROM admin_fee";

            $data_admin_fee = query($query_admin_fee);



            if ($admin_fee != $data_admin_fee[0]['admin_fee_price']) {

                $admin_fee = $data_admin_fee[0]['admin_fee_price'];
            }



            $new_id = noPendaftaranForm($kode_genre, 'SPC');





            if (isset($_POST['arrfirst_name'])) {

                $arrfirst_name = $_POST['arrfirst_name'];



                for ($i = 0; $i < $_POST['button_nums']; $i++) {

                    if ($arrfirst_name[$i] == "") {

                        echo "ERROR_FIELD_NULL";

                        return false;
                    }
                }
            } else {

                $arrfirst_name = null;
            }



            if (isset($_POST['arrmiddle_name'])) {

                $arrmiddle_name = $_POST['arrmiddle_name'];
            } else {

                $arrmiddle_name = null;
            }



            if (isset($_POST['arrlast_name'])) {

                $arrlast_name = $_POST['arrlast_name'];
            } else {

                $arrlast_name = null;
            }



            if (isset($_POST['arrbirth_date'])) {

                $arrbirth_date = $_POST['arrbirth_date'];



                for ($i = 0; $i < $_POST['button_nums']; $i++) {

                    if ($arrbirth_date[$i] == "") {

                        echo "ERROR_FIELD_NULL";

                        return false;
                    }



                    if ($arrbirth_date[$i] >= date("Y-m-d")) {

                        echo "ERROR_DATE_FORMAT" . ($i + 3);

                        return false;
                    }
                }
            } else {

                $arrbirth_date = null;
            }



            if (isset($_POST['arrgender'])) {

                $arrgender = $_POST['arrgender'];



                for ($i = 0; $i < $_POST['button_nums']; $i++) {

                    if ($arrgender[$i] == "") {

                        echo "ERROR_FIELD_NULL";

                        return false;
                    }
                }
            } else {

                $arrgender = null;
            }



            if (isset($_POST['arremail_peserta'])) {

                $arremail_peserta = $_POST['arremail_peserta'];



                for ($i = 0; $i < $_POST['button_nums']; $i++) {

                    if ($arremail_peserta[$i] == "") {

                        echo "ERROR_FIELD_NULL";

                        return false;
                    }

                    // Cek format email

                    if (!filter_var($arremail_peserta[$i], FILTER_VALIDATE_EMAIL)) {

                        echo "ERROR_EMAIL_FORMAT" . ($i + 3);

                        return false;
                    }
                }
            } else {

                $arremail_peserta = null;
            }



            if (isset($_POST['arrkd_subject'])) {

                $arrkd_subject = $_POST['arrkd_subject'];



                for ($i = 0; $i < $_POST['button_nums']; $i++) {

                    if ($arrkd_subject[$i] == "") {

                        echo "ERROR_FIELD_NULL";

                        return false;
                    }
                }
            } else {

                $arrkd_subject = null;
            }



            if (isset($_POST['arrgrade'])) {

                $arrgrade = $_POST['arrgrade'];



                for ($i = 0; $i < $_POST['button_nums']; $i++) {

                    if ($arrgrade[$i] == "") {

                        echo "ERROR_FIELD_NULL";

                        return false;
                    }
                }
            } else {

                $arrgrade = null;
            }



            if (isset($_POST['arrgrade_and_price'])) {

                $arrgrade_and_price = $_POST['arrgrade_and_price'];



                for ($i = 0; $i < $_POST['button_nums']; $i++) {

                    if ($arrgrade_and_price[$i] == "0") {

                        echo "ERROR_FIELD_NULL";

                        return false;
                    }
                }
            } else {

                $arrgrade_and_price = null;
            }



             if (isset($_POST['arr_permit'])) {

                $arr_permit = $_POST['arr_permit'];



                for ($i = 0; $i < $_POST['button_nums']; $i++) {

                    if ($arr_permit[$i] == "") {

                        echo "ERROR_FIELD_NULL";

                        return false;
                    }
                }
            } else {

                $arr_permit = null;
            }

            // Cek format email

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

                echo "ERROR_EMAIL_FORMAT";

                return false;
            }



            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

                echo "ERROR_EMAIL_FORMAT";

                return false;
            }



            if (!filter_var($email_peserta, FILTER_VALIDATE_EMAIL)) {

                echo "ERROR_EMAIL_FORMAT1";

                return false;
            }



            // Cek format date

            if ($birth_date >= date("Y-m-d")) {

                echo "ERROR_DATE_FORMAT";

                return false;
            }



            // Check Price

            $kode_form = 'SPC';



            $query_get_price = "SELECT grade, price, price_digital FROM grade_and_price WHERE grade_and_price_id = ? AND kode_genre = ? AND kode_form = ?";



            $params = array("iss", $grade_and_price, $kode_genre, $kode_form);



            $get_price = queryReadAll($query_get_price, $params);



            if (!empty($get_price)) {

                $grade = $get_price[0]['grade'];

                if (strtolower($exam_type) == "digital exam") {
                    $price = $get_price[0]['price_digital'];
                } else {
                    $price = $get_price[0]['price'];
                }
            } else {

                echo  "PRICE NOT VALID";

                return false;
            }



            if ($count > 0) {



                for ($i = 0; $i < $count; $i++) {



                    $grade_and_price_id = $arrgrade_and_price[$i];

                    $kode_form = 'SPC';



                    $query_get_price = "SELECT grade, price, price_digital FROM grade_and_price WHERE grade_and_price_id = ? AND kode_genre = ? AND kode_form = ?";



                    $params = array("iss", $grade_and_price_id, $kode_genre, $kode_form);



                    $get_price = queryReadAll($query_get_price, $params);



                    if (empty($get_price)) {

                        echo  "PRICE NOT VALID";

                        return false;
                    }
                }
            }



            $query_master = "INSERT INTO form_certificate VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";



            $params = array("sssssssdssssssssssssssssssss", $new_id, $date_form, $exam_type, $form_genre, 'menunggu diproses', '', $file_name, $admin_fee, $nama, $phone, $email, $negara, $kota, $region, $kodepos, $alamat, $nama_sekolah_musik, $status_nama_sekolah_musik, $first_time_status, $exam_location, "", $agreement, $kb_first_name, $kb_middle_name, $kb_last_name, $kb_khusus, $kb_persyaratan, $preferred_date);



            if (queryExecute($query_master, $params)) {

                // Input Applicant

                $query_email = "SELECT email FROM applicant WHERE email = ?";



                $params = array("s", $email);



                $result_email = queryReadAll($query_email, $params);



                // Cek email

                if (empty($result_email)) {

                    $new_applicant_id = noapplicantbaru();

                    $new_alamat_applicant = $alamat . ", " . $kodepos . ", " . $kota . ", " . $region . ", " . $negara;





                    $query_applicant = "INSERT INTO applicant (applicant_id, nama, email, telepon, alamat, create_date, update_date) VALUES (?, ?, ?, ?, ?, ?, ?)";



                    $params = array("sssssss", $new_applicant_id, $nama, $email, $phone, $new_alamat_applicant, date('Y-m-d'), date('Y-m-d'));



                    if (queryExecute($query_applicant, $params)) {

                        if (count($result_check_voucher) > 0) {

                            for ($i = 0; $i < count($result_check_voucher); $i++) {

                                // Gift Voucher

                                $query_insert_voucher = "INSERT INTO applicant_voucher(voucher_id, applicant_id, voucher_receive_date, status) VALUES (?,?,?,?)";



                                $params = array("ssss", $result_check_voucher[$i]['voucher_id'], $new_applicant_id, date('Y-m-d'), '1');



                                $result_insert_voucher = queryExecute($query_insert_voucher, $params);
                            }
                        }
                    }



                    $applicant_id = $new_applicant_id;
                } else {

                    $query_get_email = "SELECT applicant_id FROM applicant WHERE email = ?";



                    $params = array("s", $email);



                    $result_get_email = queryReadAll($query_get_email, $params);



                    $applicant_id = $result_get_email[0]['applicant_id'];
                }



                if ($count == 0) {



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



                    // Input Form Detail

                    $query = "INSERT INTO form_certificate_candidate VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";



                    $params = array("issssssssssds", '',  $new_id, $kd_first_name, $kd_middle_name, $kd_last_name, $birth_date, $gender, $email_peserta, $kd_subject, $kd_grade, $grade, $price, $kd_permit);



                    if (queryExecute($query, $params)) {

                        echo $new_id . '-success';

                        return false;
                    } else {

                        echo "failed";

                        return false;
                    }
                } else {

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



                    // Input Form Detail

                    $query_detail = "INSERT INTO form_certificate_candidate VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";



                    $params = array("issssssssssds", '',  $new_id, $kd_first_name, $kd_middle_name, $kd_last_name, $birth_date, $gender, $email_peserta, $kd_subject, $kd_grade, $grade, $price, $kd_permit);



                    $result_query_detail = queryExecute($query_detail, $params);



                    for ($i = 0; $i < $count; $i++) {



                        $grade_and_price_id = $arrgrade_and_price[$i];

                        $kode_form = 'SPC';



                        $query_get_price = "SELECT grade, price, price_digital FROM grade_and_price WHERE grade_and_price_id = ? AND kode_genre = ? AND kode_form = ?";



                        $params = array("iss", $grade_and_price_id, $kode_genre, $kode_form);



                        $get_price = queryReadAll($query_get_price, $params);



                        if (!empty($get_price)) {

                            $grade = $get_price[0]['grade'];

                            if (strtolower($exam_type) == "digital exam") {
                                $price = $get_price[0]['price_digital'];
                            } else {
                                $price = $get_price[0]['price'];
                            }
                        } else {

                            echo  "PRICE NOT VALID";

                            return false;
                        }



                        $query_detail1 = "INSERT INTO form_certificate_candidate VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";



                        $params = array("issssssssssds", '', $new_id, mysqli_real_escape_string($dbconn, $arrfirst_name[$i]), mysqli_real_escape_string($dbconn, $arrmiddle_name[$i]), mysqli_real_escape_string($dbconn, $arrlast_name[$i]), $arrbirth_date[$i], mysqli_real_escape_string($dbconn, $arrgender[$i]), mysqli_real_escape_string($dbconn, strtolower($arremail_peserta[$i])), mysqli_real_escape_string($dbconn, $arrkd_subject[$i]), mysqli_real_escape_string($dbconn, $arrgrade[$i]), mysqli_real_escape_string($dbconn, $grade), mysqli_real_escape_string($dbconn, $price), mysqli_real_escape_string($dbconn, $arr_permit[$i]));



                        $result_query_detail1 = queryExecute($query_detail1, $params);



                        // if ($result_query_detail1) {



                        // 	// Input Member

                        // 	$query_email_member = "SELECT email FROM member WHERE email = ?";



                        // 	$params = array("s" , $arremail_peserta[$i]);



                        // 	$result_email_member = queryReadAll($query_email_member,$params);



                        // 	// Cek email

                        // 	if(empty($result_email_member))

                        // 	{

                        // 		$new_member_id = nomemberbaru();

                        // 		$nama_lengkap = mysqli_real_escape_string($dbconn, $arrfirst_name[$i]) ." ". mysqli_real_escape_string($dbconn, $arrmiddle_name[$i]) ." ". mysqli_real_escape_string($dbconn, $arrlast_name[$i]);



                        // 		$query_member = "INSERT INTO member (applicant_id, member_id, nama, email, create_date, update_date) VALUES (?, ?, ?, ?, ?, ?)";



                        // 		$params = array("ssssss", $applicant_id, $new_member_id , $nama_lengkap, mysqli_real_escape_string($dbconn, strtolower($arremail_peserta[$i])), date('Y-m-d'), date('Y-m-d'));



                        // 		if (queryExecute($query_member,$params)) {

                        // 			if (count($result_check_voucher) > 0) {

                        // 				for ($j=0; $j < count($result_check_voucher); $j++) { 

                        // 					// Gift Voucher

                        // 					$query_insert_voucher = "INSERT INTO member_voucher(voucher_id, member_id, voucher_receive_date, status) VALUES (?,?,?,?)";



                        // 					$params = array("ssss", $result_check_voucher[$j]['voucher_id'], $new_member_id, date('Y-m-d'), '1');



                        // 					$result_insert_voucher = queryExecute($query_insert_voucher,$params);

                        // 				}

                        // 			}

                        // 		}

                        // 	}

                        // }

                    }

                    if ($result_query_detail && $result_query_detail1) {

                        echo $new_id . '-success';

                        return false;
                    } else {

                        echo "failed";

                        return false;
                    }
                }
            }
        } else {

            echo "ERROR_FIELD_NULL";

            return false;
        }
    } else {

        echo "failed";

        return false;
    }
}
