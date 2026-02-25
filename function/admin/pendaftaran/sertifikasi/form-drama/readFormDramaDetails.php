<?php 
session_start();
require '../../../../dbc.php'; 
require '../../../../query.php';

global $conn;
if (!isset($conn)) {
    if (isset($db)) { $conn = $db; }
    else if (isset($con)) { $conn = $con; }
}

$id = $_POST['id'] ?? '';

if ($id != "") {
    
    // 1. Ambil data master
    $query_master = "SELECT * FROM form_drama WHERE form_drama_id = '$id'";
    $data_master = query($query_master, $conn); 

    // 2. Ambil data kandidat
    $query_candidate = "SELECT 
        form_drama_candidate_id,
        candidate_first_name, 
        candidate_middle_name,
        candidate_last_name,
        candidate_birthdate,
        candidate_gender,
        candidate_email,
        candidate_area_of_study,
        candidate_grade,
        candidate_price
        FROM form_drama_candidate WHERE form_drama_id = '$id'";

    $data_candidate = query($query_candidate, $conn); 
    
    if (!is_array($data_candidate)) { 
        $data_candidate = []; 
    }

    if (!empty($data_master)) {
        $subtotal = 0;
        $admin_fee = (isset($data_master[0]['administration_fee'])) ? (float)$data_master[0]['administration_fee'] : 0;

        $response = [
            "status" => "success",
            "candidate_count" => count($data_candidate),
            "subtotal" => 0,
            "master" => $data_master[0], 
            "candidates" => $data_candidate, 
            0 => $data_master[0] 
        ];

        foreach ($data_candidate as $key => $val) {
            $val['price_value_round'] = $val['candidate_price'];
            $response[$key + 1] = $val; 
            $subtotal += (float)$val['candidate_price'] + $admin_fee;
        }

        $response["subtotal"] = $subtotal;

        ob_clean(); 
        echo json_encode($response);
        exit;
    } else {
        echo json_encode(["status" => "failed", "message" => "Data tidak ditemukan"]);
        exit;
    }
} else {
    echo json_encode(["status" => "error", "message" => "ID Kosong"]);
    exit;
}
?>