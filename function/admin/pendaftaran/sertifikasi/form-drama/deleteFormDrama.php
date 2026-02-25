<?php 
session_start();
require '../../../../dbc.php';
require '../../../../query.php';

if( !isset($_SESSION["bypass"])) {
    exit;
}

// Perbaikan pengecekan POST
if (isset($_POST['id']) && !empty($_POST['id'])) 
{
    $id_data = $_POST['id']; // Gunakan nama variabel berbeda agar tidak tertimpa session id

    // 1. Hapus data anak (candidate) dulu karena foreign key
    $query_cand = "DELETE FROM form_drama_candidate WHERE form_drama_id = ?";
    queryExecute($query_cand, array("s", $id_data));

    // 2. Hapus data utama
    $query_main = "DELETE FROM form_drama WHERE form_drama_id = ?";
    $result = queryExecute($query_main, array("s", $id_data));

    if($result)
    {
        /* UPDATE AUDIT TRAIL DATA */
        $admin_id = $_SESSION['id'];
        
        $query_admin = "SELECT CONCAT(first_name, ' ', last_name) as full_name FROM admin a JOIN detail_admin d ON a.username = d.username WHERE id = ?";
        $row = queryRead($query_admin, array("i", $admin_id));
        
        $user_name = $row['full_name'] ?? 'Admin';
        $audit_trail_action = 'DELETE ID: ' . $id_data;
        $audit_trail_data_name = 'Pendaftaran : Sertifikasi : Form drama';
        $audit_trail_status = '0';
        
        $query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?)";
        $params_audit = array("sssss", $admin_id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
        
        queryExecute($query_audit, $params_audit);
        echo "success";
    }
    else
    {
        echo "failed to delete";
    }
}
?>