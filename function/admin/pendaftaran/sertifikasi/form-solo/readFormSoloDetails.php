<?php 
session_start();
require '../../../../dbc.php'; 
require '../../../../query.php';

// Pastikan koneksi tersedia
global $conn;
if (!isset($conn)) {
    $conn = $dbconn ?? $db ?? $con;
}

if(isset($_POST['id']) && $_POST['id'] != "") {
    $id = $_POST['id']; 
    
    // 1. Ambil Data Master (Gunakan fungsi query() yang standar di sistem kamu)
    $query1 = "SELECT * FROM form_solo WHERE form_solo_id = '$id'";
    $result1 = query($query1, $conn);
    $master = !empty($result1) ? $result1[0] : null;

    if (!$master) {
        echo json_encode(["status" => "failed", "message" => "Master data not found"]);
        exit;
    }

    // 2. Ambil Data Kandidat
    $query3 = "SELECT *, round(candidate_price,0) as price_value_round 
               FROM form_solo_candidate WHERE form_solo_id = '$id'";
    $candidates = query($query3, $conn) ?: [];

    // 3. Hitung Subtotal secara manual (Lebih aman daripada JOIN yang rumit)
    $subtotal = 0;
    $admin_fee = (float)($master['administration_fee'] ?? 0);
    
    foreach ($candidates as $cand) {
        $subtotal += (float)$cand['candidate_price'] + $admin_fee;
    }

    // --- PENGGABUNGAN STRUKTUR AGAR SINKRON DENGAN JS ---
    $response = [
        "status" => "success",
        "candidate_count" => count($candidates),
        "subtotal" => $subtotal, // Untuk JS Receipt
        "master" => $master,      // Untuk JS Detail
        "candidates" => $candidates, // Untuk JS Detail
        0 => $master             // Untuk JS Receipt (Legacy index)
    ];

    // Masukkan kandidat ke index angka 1, 2, 3... untuk loop Receipt
    foreach ($candidates as $index => $cand) {
        $cand['price_value_round'] = $cand['candidate_price']; // Pastikan key ini ada
        $response[$index + 1] = $cand;
    }

    ob_clean(); // Bersihkan output agar JSON murni
    echo json_encode($response);
    exit;
    
} else {
    echo json_encode(["status" => 400, "message" => "Invalid Request!"]);
}
?>