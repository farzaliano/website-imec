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
    
    // 1. Ambil Data Master (Theory)
    // Menggunakan fungsi query() yang sudah terbukti jalan di Drama/Solo
    $query1 = "SELECT * FROM form_theory WHERE form_theory_id = '$id'";
    $result1 = query($query1, $conn);
    $master = !empty($result1) ? $result1[0] : null;

    if (!$master) {
        echo json_encode(["status" => "failed", "message" => "Master data not found"]);
        exit;
    }

    // 2. Ambil Data Kandidat (Theory)
    $query3 = "SELECT *, round(candidate_price,0) as price_value_round 
               FROM form_theory_candidate WHERE form_theory_id = '$id'";
    $candidates = query($query3, $conn) ?: [];

    // 3. Hitung Subtotal secara manual di PHP (Lebih aman dari error SQL)
    $subtotal = 0;
    $admin_fee = (isset($master['administration_fee'])) ? (float)$master['administration_fee'] : 0;
    
    foreach ($candidates as $cand) {
        // Hitung: (Harga per kandidat) + (Admin Fee pendaftaran)
        $subtotal += (float)$cand['candidate_price'] + $admin_fee;
    }

    // --- STRUKTUR JSON GABUNGAN (Untuk Detail & Struk) ---
    $response = [
        "status" => "success",
        "candidate_count" => count($candidates),
        "subtotal" => $subtotal,      // Dibaca oleh JS Payment Summary
        "master" => $master,          // Dibaca oleh JS Entry Detail
        "candidates" => $candidates,  // Dibaca oleh JS Entry Detail
        0 => $master                  // Index 0 untuk legacy support
    ];

    // Masukkan data kandidat ke index angka (1, 2, 3...) untuk looping Receipt
    foreach ($candidates as $index => $cand) {
        $cand['price_value_round'] = $cand['candidate_price'];
        $response[$index + 1] = $cand;
    }

    // Pastikan output bersih dari karakter sampah/spasi
    ob_clean(); 
    echo json_encode($response);
    exit;
    
} else {
    echo json_encode(["status" => 400, "message" => "Invalid Request!"]);
}
?>