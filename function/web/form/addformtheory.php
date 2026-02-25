<?php 
require '../../dbc.php';
require '../../query.php';

$jumlah_calon = mysqli_real_escape_string($dbconn, $_POST['jumlah_calon'] ?? '0');

// 1. Check Voucher (First Member)
$query_check_voucher = "SELECT voucher_id FROM voucher WHERE ((voucher_active_date <= DATE(NOW()) AND voucher_expire_date >= DATE(NOW())) AND voucher_status = ?) AND voucher_category = ?";
$params_v = array("ss", '1', 'first member');
$result_check_voucher = queryReadAll($query_check_voucher, $params_v);

// --- LOGIKA A: UNTUK JUMLAH CALON > 5 (UPLOAD EXCEL) ---
if ($jumlah_calon == '1') 
{
    if (isset($_POST['nama'], $_POST['email'], $_POST['form_genre'], $_POST['upload_file'])) 
    {
        if ($_POST['nama'] != "" && $_POST['email'] != "" && $_POST['preferred_date'] != "")  
        {
            // Inisialisasi Data Master
            $nama = mysqli_real_escape_string($dbconn, $_POST['nama']);
            $email = mysqli_real_escape_string($dbconn, strtolower($_POST['email']));
            $upload_file = mysqli_real_escape_string($dbconn, $_POST['upload_file']);
            
            $kode_genre = "TH";
            $new_id = noPendaftaranForm($kode_genre, 'TGE');

            // Insert Master Theory
            $query_master = "INSERT INTO form_theory VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $params_m = array("ssssssdssssssssssssssssssss", 
                $new_id, date('Y-m-d H:i:s', strtotime($_POST['date_form'])), $_POST['form_genre'], 'menunggu diproses', 
                $upload_file, $_POST['upload_payment'], $_POST['admin_fee'], 
                $nama, $_POST['phone'], $email, $_POST['negara'], $_POST['kota'], $_POST['region'], $_POST['kodepos'], $_POST['alamat'], 
                $_POST['nama_sekolah_musik'], $_POST['status_nama_sekolah_musik'], $_POST['first_time_status'], $_POST['exam_location'], "", 
                $_POST['agreement'], $_POST['kb_first_name'], $_POST['kb_middle_name'], $_POST['kb_last_name'], $_POST['kb_khusus'], $_POST['kb_persyaratan'], $_POST['preferred_date']
            );

            if(queryExecute($query_master, $params_m)) {
                processApplicant($dbconn, $email, $nama, $_POST['phone'], $_POST['alamat'], $_POST['kodepos'], $_POST['kota'], $_POST['region'], $_POST['negara'], $result_check_voucher);

                // --- PROSES PEMBACAAN EXCEL ---
                $base_path = realpath(__DIR__ . '/../../../'); 
                $path_excel = $base_path . "/upload_file/registrasi/daftar_kandidat/" . $upload_file;
                $lib_path = $base_path . "/libs/SimpleXLSX.php";

                if (!empty($upload_file) && file_exists($path_excel) && file_exists($lib_path)) {
                    require_once $lib_path;
                    if ($xlsx = \Shuchkin\SimpleXLSX::parse($path_excel)) {
                        $rows = $xlsx->rows();
                        // Looping mulai baris 36 (sesuaikan dengan template)
                        for ($i = 36; $i < count($rows); $i++) {
                            $f_name = trim($rows[$i][1] ?? '');
                            if ($f_name == "") continue; 

                            $query_ex = "INSERT INTO form_theory_candidate VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"; 
                            $ex_params = array("issssssssds", 
                                '', $new_id, $f_name, 
                                trim($rows[$i][2] ?? ''), // Middle
                                trim($rows[$i][3] ?? ''), // Last
                                date('Y-m-d', strtotime(str_replace('/', '-', trim($rows[$i][4] ?? '0000-00-00')))), // Birthdate
                                trim($rows[$i][5] ?? 'Pria'), // Gender
                                trim($rows[$i][6] ?? ''), // Email
                                trim($rows[$i][8] ?? ''), // Grade
                                (float)trim($rows[$i][9] ?? 0), // Price
                                trim($rows[$i][10] ?? 'Tidak') // Permit
                            );
                            queryExecute($query_ex, $ex_params);
                        }
                    }
                }
                echo $new_id.'-success';
                exit();
            } else {
                echo "failed";
            }
        }
    }
} 
// --- LOGIKA B: UNTUK PENDAFTARAN MANUAL (1-5 CALON) ---
else 
{
    if (isset($_POST['kd_first_name'], $_POST['grade_and_price'], $_POST['button_nums'])) 
    {
        if ($_POST['nama'] != "" && $_POST['kd_first_name'] != "" && $_POST['preferred_date'] != "") 
        {
            $nama = mysqli_real_escape_string($dbconn, $_POST['nama']);
            $email = mysqli_real_escape_string($dbconn, strtolower($_POST['email']));
            $kode_genre = "TH";
            $new_id = noPendaftaranForm($kode_genre, 'TGE');

            // 1. Simpan Ke Tabel Master
            $query_master = "INSERT INTO form_theory VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $params_m = array("ssssssdssssssssssssssssssss", 
                $new_id, date('Y-m-d H:i:s', strtotime($_POST['date_form'])), 'Theory', 'menunggu diproses', 
                '', $_POST['file_name'], $_POST['admin_fee'], 
                $nama, $_POST['phone'], $email, $_POST['negara'], $_POST['kota'], $_POST['region'], $_POST['kodepos'], $_POST['alamat'], 
                $_POST['nama_sekolah_musik'], $_POST['status_nama_sekolah_musik'], $_POST['first_time_status'], $_POST['exam_location'], "", 
                $_POST['agreement'], $_POST['kb_first_name'], $_POST['kb_middle_name'], $_POST['kb_last_name'], $_POST['kb_khusus'], $_POST['kb_persyaratan'], $_POST['preferred_date']
            );

            if(queryExecute($query_master, $params_m)) 
            {
                processApplicant($dbconn, $email, $nama, $_POST['phone'], $_POST['alamat'], $_POST['kodepos'], $_POST['kota'], $_POST['region'], $_POST['negara'], $result_check_voucher);

                // 2. Simpan Kandidat Pertama
                $price_data = getPriceTheory($dbconn, $_POST['grade_and_price'], $kode_genre);
                $query_cand = "INSERT INTO form_theory_candidate VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $params_c1 = array("issssssssds", '', $new_id, $_POST['kd_first_name'], $_POST['kd_middle_name'], $_POST['kd_last_name'], date('Y-m-d', strtotime($_POST['birth_date'])), $_POST['gender'], strtolower($_POST['email_peserta']), $price_data['grade'], $price_data['price'], $_POST['kd_permit']);
                queryExecute($query_cand, $params_c1);

                // 3. Simpan Kandidat Tambahan (Looping)
                $count = (int)$_POST['button_nums'];
                if ($count > 0) {
                    for ($i = 0; $i < $count; $i++) {
                        $p_extra = getPriceTheory($dbconn, $_POST['arrgrade_and_price'][$i], $kode_genre);
                        $params_extra = array("issssssssds", 
                            '', $new_id, 
                            $_POST['arrfirst_name'][$i], $_POST['arrmiddle_name'][$i], $_POST['arrlast_name'][$i], 
                            $_POST['arrbirth_date'][$i], $_POST['arrgender'][$i], strtolower($_POST['arremail_peserta'][$i]), 
                            $p_extra['grade'], $p_extra['price'], $_POST['arr_permit'][$i]
                        );
                        queryExecute($query_cand, $params_extra);
                    }
                }
                echo $new_id.'-success';
                exit();
            }
        }
    }
}

// --- HELPER FUNCTIONS ---

function processApplicant($dbconn, $email, $nama, $phone, $alamat, $kodepos, $kota, $region, $negara, $vouchers) {
    $q = "SELECT applicant_id FROM applicant WHERE email = ?";
    $res = queryReadAll($q, array("s", $email));
    
    if(empty($res)) {
        $new_app_id = noapplicantbaru();
        $full_addr = $alamat.", ".$kodepos.", ".$kota;
        $q_ins = "INSERT INTO applicant (applicant_id, nama, email, telepon, alamat, create_date, update_date) VALUES (?, ?, ?, ?, ?, ?, ?)";
        queryExecute($q_ins, array("sssssss", $new_app_id, $nama, $email, $phone, $full_addr, date('Y-m-d'), date('Y-m-d')));
        
        foreach($vouchers as $v) {
            $q_v = "INSERT INTO applicant_voucher(voucher_id, applicant_id, voucher_receive_date, status) VALUES (?,?,?,?)";
            queryExecute($q_v, array("ssss", $v['voucher_id'], $new_app_id, date('Y-m-d'), '1'));
        }
        return $new_app_id;
    }
    return $res[0]['applicant_id'];
}

function getPriceTheory($dbconn, $id, $genre) {
    $q = "SELECT grade, price FROM grade_and_price WHERE grade_and_price_id = ? AND kode_genre = ? AND kode_form = 'TGE'";
    $res = queryReadAll($q, array("is", $id, $genre));
    return !empty($res) ? $res[0] : ['grade' => '-', 'price' => 0];
}
?>