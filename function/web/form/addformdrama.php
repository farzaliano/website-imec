<?php 
require '../../dbc.php';
require '../../query.php';

$base_path = realpath(__DIR__ . '/../../../');
$file_excel_name = $_POST['upload_file'] ?? ($_POST['file_name'] ?? '');

$jumlah_calon = mysqli_real_escape_string($dbconn, $_POST['jumlah_calon'] ?? '0');

$tanggal = date('Ymd'); 
$detik_unix = time(); 
$acak = rand(10, 99); 
$new_id = "DRM-" . $tanggal . "-" . $detik_unix . $acak;

// Ambil data wajib
$nama = mysqli_real_escape_string($dbconn, $_POST['nama'] ?? '');
$email = mysqli_real_escape_string($dbconn, strtolower($_POST['email'] ?? ''));

if ($nama != "" && $email != "") {
    $date_form = date('Y-m-d H:i:s', strtotime($_POST['date_form'] ?? date('Y-m-d H:i:s')));
    $admin_fee = $_POST['admin_fee'] ?? '0';
    $jenis_drama = $_POST['jenis_drama'] ?? ''; 

    $file_registrasi = ($jumlah_calon == '1') ? ($_POST['upload_file'] ?? '') : '';
    $file_pembayaran = ($jumlah_calon == '1') ? ($_POST['upload_payment'] ?? '') : $file_excel_name;

    $query_master = "INSERT INTO form_drama VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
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
        $final_status = "manual_success"; 

        // --- LOGIKA EXCEL ---
        if (!empty($file_excel_name) && strpos($file_excel_name, '.xlsx') !== false) {
            $path_excel = $base_path . "/upload_file/registrasi/daftar_kandidat/" . $file_excel_name;
            $lib_path = $base_path . "/libs/SimpleXLSX.php";

            if (file_exists($path_excel) && file_exists($lib_path)) {
                require_once $lib_path;
if ($xlsx = \Shuchkin\SimpleXLSX::parse($path_excel)) {
                    $rows = $xlsx->rows();
                    $count_inserted = 0;
                    // Mulai dari baris 37 (Index 36)
                    for ($i = 36; $i < count($rows); $i++) {
                        $f_name = trim($rows[$i][1] ?? '');
                        if ($f_name == "") continue; 

                        $query_ex = "INSERT INTO form_drama_candidate (form_drama_id, candidate_first_name, candidate_middle_name, candidate_last_name, candidate_birthdate, candidate_gender, candidate_email, candidate_grade, candidate_price, candidate_permit) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"; 
                        $ex_params = array(
                            "ssssssssss",
                            $new_id, 
                            $f_name, 
                            trim($rows[$i][2] ?? ''), 
                            trim($rows[$i][3] ?? ''), 
                            date('Y-m-d', strtotime(trim($rows[$i][4] ?? '0000-00-00'))), 
                            trim($rows[$i][5] ?? ''), 
                            trim($rows[$i][6] ?? ''), 
                            'Drama', 0, ''
                        );
                        if(queryExecute($query_ex, $ex_params)) $count_inserted++;
                    }
                    $final_status = ($count_inserted > 0) ? "success" : "excel_empty_rows";
                } else {
                    $final_status = "parse_error_" . \SimpleXLSX::parseError();
                }
            } else {
                $final_status = (!file_exists($lib_path)) ? "lib_not_found" : "excel_not_found";
            }
        } 
    // 1. Peserta Utama (Mencari input tanpa angka)
    $f_name_main = $_POST['kd_first_name'] ?? '';
    if (!empty(trim($f_name_main))) {
        insertKandidat($new_id, '');
    }

    // 2. Peserta Tambahan (Looping id_array: 2, 3, 4, dst)
    $id_list = $_POST['id_array'] ?? ''; 
    if (!empty(trim($id_list))) {
        $ids = explode(',', $id_list); 
        foreach ($ids as $sfx) {
            $sfx = trim($sfx);
            if ($sfx === "" || $sfx === "1") continue;
            
            insertKandidat($new_id, $sfx); 
        }
    }
        ob_clean();
        echo trim($new_id) . "|" . $final_status;
        exit();

    } else { 
        echo "failed_master"; 
    }
} else {
    echo "ERROR_FIELD_NULL";
}

function insertKandidat($master_id, $suffix) {
    global $dbconn; 
    
    $f_name = $_POST['kd_first_name' . $suffix] ?? '';
    if (empty(trim($f_name))) return false;

    // Ambil data dari dropdown Area of Study
    
    $area_of_study = $_POST['candidate_area_of_study' . $suffix] ?? '';

    $raw_date = $_POST['birth_date' . $suffix] ?? '';
    $clean_date = str_replace('/', '-', $raw_date);
    $formatted_birthdate = (!empty($clean_date)) ? date('Y-m-d', strtotime($clean_date)) : '0000-00-00';

    $gp_id = $_POST['grade_and_price' . $suffix] ?? '0';
    $q_price = "SELECT grade, price FROM grade_and_price WHERE grade_and_price_id = ?";
    $res_price = queryReadAll($q_price, array("i", $gp_id));
    
    $grade = !empty($res_price) ? $res_price[0]['grade'] : '-';
    $price = !empty($res_price) ? (float)$res_price[0]['price'] : 0;

    $query = "INSERT INTO form_drama_candidate (
                form_drama_id, candidate_first_name, candidate_middle_name, candidate_last_name, 
                candidate_birthdate, candidate_gender, candidate_email, candidate_area_of_study, candidate_grade, 
                candidate_price, candidate_permit
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $params = array(
        "sssssssssds",
        $master_id, 
        $f_name, 
        $_POST['kd_middle_name' . $suffix] ?? '', 
        $_POST['kd_last_name' . $suffix] ?? '', 
        $formatted_birthdate,
        $_POST['gender' . $suffix] ?? 'Pria', 
        $_POST['email_peserta' . $suffix] ?? '', 
        strval($area_of_study), // Paksa jadi string murni
        strval($grade),         // Paksa jadi string murni
        floatval($price),       // Paksa jadi angka decimal/float untuk tipe 'd'
        $_POST['kd_permit' . $suffix] ?? 'Tidak'
    );
    
    return queryExecute($query, $params);
}
?>