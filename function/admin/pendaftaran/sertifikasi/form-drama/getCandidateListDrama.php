<?php
include '../../../../dbc.php';

if (isset($_POST['id'])) {
    $id = mysqli_real_escape_string($dbconn, $_POST['id']);
    
    // 1. Ambil data pendaftaran untuk cek kolom upload file
    $sql_main = "SELECT uploaded_form FROM form_drama WHERE form_drama_id = '$id'";
    $res_main = mysqli_query($dbconn, $sql_main);
    $data_main = mysqli_fetch_assoc($res_main);

    $file_path = $data_main['uploaded_form'];

    // 2. OTOMATISASI: Cek apakah ada file excel yang diupload
    // Kita cek apakah string mengandung ekstensi excel
    if (!empty($file_path) && (strpos($file_path, '.xls') !== false || strpos($file_path, '.xlsx') !== false)) {
        
        // JIKA OTOMATIS TERDETEKSI EXCEL (>5 ORANG)
        echo json_encode([
            'status' => 'success',
            'type'   => 'excel',
            'file'   => $file_path
        ]);

    } else {
        
        // JIKA OTOMATIS TERDETEKSI MANUAL (1-5 ORANG)
        $sql_can = "SELECT * FROM form_drama_candidate WHERE form_drama_id = '$id'";
        $res_can = mysqli_query($dbconn, $sql_can);
        
        $html = "";
        $no = 1;
        while ($can = mysqli_fetch_assoc($res_can)) {
            $html .= "
            <div class='card mb-3 shadow-sm'>
                <div class='card-header bg-light'><strong>KANDIDAT $no</strong></div>
                <div class='card-body'>
                    <div class='row'>
                        <div class='col-md-4'><small>Nama:</small><br><strong>{$can['candidate_first_name']} {$can['candidate_last_name']}</strong></div>
                        <div class='col-md-4'><small>Email:</small><br>{$can['candidate_email']}</div>
                        <div class='col-md-4'><small>Tgl Lahir:</small><br>{$can['candidate_dob']}</div>
                    </div>
                </div>
            </div>";
            $no++;
        }

        if ($no == 1) {
            $html = "<div class='alert alert-secondary'>Tidak ada data peserta manual.</div>";
        }

        echo json_encode([
            'status' => 'success',
            'type'   => 'manual',
            'html'   => $html
        ]);
    }
}