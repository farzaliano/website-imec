<?php 
session_start();
// TAMBAHKAN query.php agar fungsi queryExecute() dikenali
include '../../../../query.php'; 
include '../../../../dbc.php';

if( !isset($_SESSION["bypass"]))
{
    header("Location: ../../../../../i-mec-org/signout-page.php");
    exit;
}

if (isset($_POST['id']) && isset($_POST['status'])) 
{
    $id = $_POST['id'];
    $status = $_POST['status'];

    $query = "UPDATE form_drama SET payment_status = ? WHERE form_drama_id = ?";
    
    $params = array("ss", $status, $id);
    
    // Sekarang queryExecute tidak akan error lagi karena query.php sudah di-include
    $result = queryExecute($query, $params);

    if($result)
    {
        /* UPDATE AUDIT TRAIL DATA */
        $session_id = $_SESSION['id']; 
        
        $query_user = "SELECT CONCAT(first_name, ' ', last_name) as full_name FROM admin a JOIN detail_admin d ON a.username = d.username WHERE id = ?";
        $params_user = array("i", $session_id);
        $row = queryRead($query_user, $params_user);
        
        $user_name = isset($row['full_name']) ? $row['full_name'] : 'Unknown Admin';
        
        $audit_trail_action = 'UPDATE STATUS: ' . $status; 
        $audit_trail_data_name = 'Pendaftaran : Sertifikasi : Form drama'; // Samakan huruf kecil/besar dengan file utama
        $audit_trail_status = '0';
        
        $query_audit = "INSERT INTO audit_trail(audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, audit_trail_status) VALUES (?, ?, NOW(), ?, ?, ?)";
        $params_audit = array("sssss", $session_id, $user_name, $audit_trail_data_name, $audit_trail_action, $audit_trail_status);
        
        queryExecute($query_audit, $params_audit);
        
        echo "success";
    }
    else
    {
        echo "failed to update database";
    }
}
?>