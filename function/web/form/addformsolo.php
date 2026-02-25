<?php 
ob_start(); 
require '../../dbc.php';
require '../../query.php';

$base_path = realpath(__DIR__ . '/../../../');
$file_excel_name = $_POST['upload_file'] ?? ($_POST['file_name'] ?? '');
$jumlah_calon = mysqli_real_escape_string($dbconn, $_POST['jumlah_calon'] ?? '0');

// GENERATE ID UNIK
$tanggal = date('Ymd'); 
$detik_unix = time(); 
$mikro = substr(str_replace(' ', '', microtime()), 2, 6);
$acak = rand(1000, 9999); 
$new_id = "SLO-" . $tanggal . "-" . $detik_unix . $mikro . $acak;

$nama = mysqli_real_escape_string($dbconn, $_POST['nama'] ?? '');
$email = mysqli_real_escape_string($dbconn, strtolower($_POST['email'] ?? ''));

if ($nama != "" && $email != "") {
    $date_form = date('Y-m-d H:i:s', strtotime($_POST['date_form'] ?? date('Y-m-d H:i:s')));
    $admin_fee = $_POST['admin_fee'] ?? '0';

    $file_registrasi = ($jumlah_calon == '1') ? ($_POST['upload_file'] ?? '') : '';
    $file_pembayaran = ($jumlah_calon == '1') ? ($_POST['upload_payment'] ?? '') : $file_excel_name;

    // INSERT MASTER SOLO
    $query_master = "INSERT INTO form_solo VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $params_master = array(
        "sssssssdssssssssssssssssssss",
        $new_id, $date_form, $_POST['exam_type'] ?? '', $_POST['form_genre'] ?? '', 'menunggu diproses', 
        $file_registrasi, $file_pembayaran, $admin_fee, $nama, $_POST['phone'] ?? '', $email, 
        $_POST['negara'] ?? '', $_POST['kota'] ?? '', $_POST['region'] ?? '', $_POST['kodepos'] ?? '', 
        $_POST['alamat'] ?? '', $_POST['nama_sekolah_musik'] ?? '', $_POST['status_nama_sekolah_musik'] ?? '', 
        $_POST['first_time_status'] ?? '', $_POST['exam_location'] ?? '', "", $_POST['agreement'] ?? '', 
        $_POST['kb_first_name'] ?? '', $_POST['kb_middle_name'] ?? '', $_POST['kb_last_name'] ?? '', 
        $_POST['kb_khusus'] ?? '', $_POST['kb_persyaratan'] ?? '', $_POST['preferred_date'] ?? ''
    );

    if(queryExecute($query_master, $params_master)) {
        
        // --- LOGIKA 1: IMPORT EXCEL SOLO (> 5 Orang) ---
        if (!empty($file_excel_name) && strpos($file_excel_name, '.xlsx') !== false) {
            $path_excel = $base_path . "/upload_file/registrasi/daftar_kandidat/" . $file_excel_name;
            $lib_path = $base_path . "/libs/SimpleXLSX.php";

            if (file_exists($path_excel) && file_exists($lib_path)) {
                require_once $lib_path;
                if ($xlsx = \Shuchkin\SimpleXLSX::parse($path_excel)) {
                    $rows = $xlsx->rows();
                    for ($i = 36; $i < count($rows); $i++) {
                        $f_name = trim($rows[$i][1] ?? '');
                        if ($f_name == "") continue; 
                        $query_ex = "INSERT INTO form_solo_candidate (form_solo_id, candidate_first_name, candidate_middle_name, candidate_last_name, candidate_birthdate, candidate_gender, candidate_email, candidate_subject, candidate_grade, candidate_price, candidate_permit, exam_techniques) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"; 
                        $ex_params = array(
                            "sssssssssdss", $new_id, $f_name, trim($rows[$i][2] ?? ''), trim($rows[$i][3] ?? ''),
                            date('Y-m-d', strtotime(str_replace('/', '-', trim($rows[$i][4] ?? '0000-00-00')))),
                            trim($rows[$i][5] ?? 'Pria'), trim($rows[$i][6] ?? ''), trim($rows[$i][7] ?? ''),
                            trim($rows[$i][8] ?? ''), (float)trim($rows[$i][9] ?? 0), trim($rows[$i][10] ?? 'Tidak'), trim($rows[$i][11] ?? '')
                        );
                        queryExecute($query_ex, $ex_params);
                    }
                }
            }
        } 

        // --- LOGIKA 2: INPUT MANUAL (MENGGUNAKAN ARRAY DARI PAYLOAD) ---
        
        // 1. Masukkan Peserta Pertama (Data Utama / Tunggal)
        $kd_first_name = $_POST['kd_first_name'] ?? '';
        if (!empty(trim($kd_first_name))) {
            $exam_type = $_POST['exam_type'] ?? '';
            $gp_data = ($exam_type == 'Digital Exam') ? ($_POST['grade_and_price_digital'] ?? ($_POST['grade_and_price'] ?? '0-0')) : ($_POST['grade_and_price'] ?? '0-0');
            $gp_array = explode('-', $gp_data);
            
            // Memanggil fungsi helper
            insertDataKandidat(
                $new_id, $kd_first_name, $_POST['kd_middle_name'] ?? '', $_POST['kd_last_name'] ?? '',
                $_POST['birth_date'] ?? '', $_POST['gender'] ?? 'Pria', $_POST['email_peserta'] ?? '',
                $_POST['kd_subject'] ?? '', $gp_array[0] ?? '', (float)($gp_array[1] ?? 0),
                $_POST['kd_permit'] ?? 'Tidak', $_POST['exam_techniques'] ?? ''
            );
        }

        // 2. Masukkan Peserta Tambahan (Dari Looping Array `arr...`)
        $arr_names = $_POST['arrfirst_name'] ?? [];
        if (is_array($arr_names)) {
            foreach ($arr_names as $key => $val) {
                if (empty(trim($val))) continue;

                $b_date = $_POST['arrbirth_date'][$key] ?? '';
                $gp_extra = $_POST['arrgrade_and_price'][$key] ?? '0-0';
                $gp_extra_arr = explode('-', $gp_extra);

                insertDataKandidat(
                    $new_id, $val, $_POST['arrmiddle_name'][$key] ?? '', $_POST['arrlast_name'][$key] ?? '',
                    $b_date, $_POST['arrgender'][$key] ?? 'Pria', $_POST['arremail_peserta'][$key] ?? '',
                    $_POST['arrkd_subject'][$key] ?? '', $gp_extra_arr[0] ?? '', (float)($gp_extra_arr[1] ?? 0),
                    $_POST['arr_permit'][$key] ?? 'Tidak', $_POST['arrexam_techniques'][$key] ?? ''
                );
            }
        }

	ob_clean();
	echo $new_id . "|success"; 
	exit();

    } else { 
        echo "failed_master"; 
    }
} else {
    echo "ERROR_FIELD_NULL";
}

// --- FUNGSI HELPER (Nama disamakan: insertDataKandidat) ---
function insertDataKandidat($m_id, $f, $m, $l, $bd, $gen, $em, $sub, $grd, $prc, $prm, $tech) {
    global $dbconn;
    
    $clean_date = str_replace('/', '-', $bd);
    $formatted_date = (!empty($clean_date)) ? date('Y-m-d', strtotime($clean_date)) : '0000-00-00';

    $query = "INSERT INTO form_solo_candidate (
                form_solo_id, candidate_first_name, candidate_middle_name, candidate_last_name, 
                candidate_birthdate, candidate_gender, candidate_email, candidate_subject, 
                candidate_grade, candidate_price, candidate_permit, exam_techniques
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $params = array(
        "sssssssssdss",
        $m_id, $f, $m, $l, $formatted_date, $gen, $em, $sub, $grd, $prc, $prm, $tech
    );
    
    return queryExecute($query, $params);
}
?>