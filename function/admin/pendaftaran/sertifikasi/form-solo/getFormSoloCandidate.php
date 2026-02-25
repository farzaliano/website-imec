<?php 
// Load the database configuration file 
include '../../../../query.php';
include '../../../../dbc.php';

// Query Data
$id = base64_decode($_GET['id']);
$query = $dbconn->query("SELECT * FROM form_solo a JOIN form_solo_candidate b ON a.form_solo_id = b.form_solo_id WHERE b.form_solo_id = '$id'");

// Filter the excel data 
function filterData(&$str){ 
    $str = preg_replace("/\t/", "\\t", $str); 
    $str = preg_replace("/\r?\n/", "\\n", $str); 
    if(strstr($str, '"')) $str = '"' . str_replace('"', '""', $str) . '"'; 
} 
 
// Column names 
$fields = array("ID Pendaftaran", "Nama Pendaftar/Institusi", "Alamat Lengkap", "Kode Pos", "Nomor Telp/HP", "Email", "Negara"); 

$fields1 = array("Periode  & Tahun Ujian", "Jenis Ujian", "Nama Exam Centre"); 
// Column names 
$fields2 = array("No", "Nama Awalan", "Nama Tengah", "Nama Akhiran", "Tanggal Lahir", "Jenis Kelamin",  "Email Peserta", "Subjek/Instrumen", "Grade", "Harga Ujian", "Biaya Admin", "Apakah nama sekolah/institusi diperlihatkan di sertifikat?", "Re-entry Permit/Voucher", "Tipe Ujian Yang Diinginkan"); 
 
// Display column names as first row 
$excelDataA1 = "";
$excelDataA2 = implode("\t", array_values($fields)) . "\n" ;

$excelDataB1 = "";
$excelDataB2 = implode("\t", array_values($fields1)) . "\n";

$excelDataC1 = "";
$excelDataC2 = implode("\t", array_values($fields2)) . "\n";

$noUrut=1;

// Fetch records from database 
if(isset($query->num_rows) && $query->num_rows > 0){ 
    // Output each row of the data 
    while($row = $query->fetch_assoc()){
        $lineData = array($row['form_solo_id'], $row['applicant_name'], $row['applicant_address'], $row['applicant_postal_code'], "'" . $row['applicant_phone'] . "'", $row['applicant_email'], $row['applicant_country']);
        $lineData1 = array($row["preferred_date"], $row["genre_name"], $row["exam_centre_name"]);
        $lineData2 = array($noUrut, $row['candidate_first_name'], $row['candidate_middle_name'], $row['candidate_last_name'], $row['candidate_birthdate'], $row['candidate_gender'], $row['candidate_email'], $row['candidate_subject'], $row['candidate_grade'], 'IDR '.number_format($row['candidate_price'],2,',','.'), 'IDR '.number_format($row['administration_fee'],2,',','.'), $row['show_exam_centre_name_status'], $row['candidate_permit'],  $row['exam_techniques']);
        $noUrut++;
        array_walk($lineData, 'filterData');
        array_walk($lineData1, 'filterData'); 
        array_walk($lineData2, 'filterData'); 

        //each data of candidate
        $excelDataC2 .= implode("\t", array_values($lineData2)) . "\n";
        $fileName = $row['form_solo_id']."-".$row['applicant_name']."-".$row['form_submitted_time'].".xls"; 

    } 
}else{ 
    $excelDataA2 .= 'No records found...'. "\n"; 
    $fileName = "no-data.xls"; 
} 

        $excelDataA1 .= "A. DETIL PENDAFTAR" . "\n";
        $excelDataA2 .= implode("\t", array_values($lineData)) . "\n";
        $excelDataA2 .= "\n";

        $excelDataB1 .= "B. PERIHAL UJIAN" . "\n";
        $excelDataB2 .= implode("\t", array_values($lineData1)) . "\n";
        $excelDataB2 .= "\n";

        $excelDataC1 .= "C. DETIL PESERTA UJIAN" . "\n";

// Headers for download 
header("Content-Type: application/vnd.ms-excel"); 
header("Content-Disposition: attachment; filename=\"$fileName\""); 
 
// Render excel data 
echo $excelDataA1;
echo $excelDataA2;
echo $excelDataB1; 
echo $excelDataB2;
echo $excelDataC1; 
echo $excelDataC2; 
exit;