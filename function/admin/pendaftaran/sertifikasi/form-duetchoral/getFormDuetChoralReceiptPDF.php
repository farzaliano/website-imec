<?php

session_start();
require '../../../../dbc.php';
require '../../../../query.php';
require('../../../../../fpdf/fpdf.php');

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../../i-mec-org/signout-page.php");
	exit;
}

function rupiahPDF($angka){

	$hasil_rupiah = "IDR " . number_format($angka,2,',','.');
	return $hasil_rupiah;

}

$id_pendaftaran = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_GET['id_pendaftaran'])));



class PDF extends FPDF
{

// Page header
	function Header()
	{
// Logo
		$this->Image("../../../../../img/admin/i-mec.jpg", "2", "2", "25");
		$this->Image("../../../../../img/admin/trinity.jpeg", "27", "1", "35");
// $this->Ln(10);
	}

// Page footer
	function Footer()
	{
	// Position at 1.5 cm from bottom
	// $this->SetY(-15);
	// Arial italic 8
	// $this->SetFont('Arial','I',8);
	// // Page number
	// $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
		// $this->Image("../../../../../img/admin/i-mec.jpg", "91", "2", "25");
		// $this->Image("../../../../../img/admin/trinity.jpeg", "116", "1", "33");
		// $this->SetY(-20);
  //   // Select Arial italic 8
		// $this->SetFont('Arial','I',8);
  //   // Print centered page number
		// $this->Cell(0,10,'Page '.$this->PageNo(),0,0,'C');
	}


}
// $candidateCountQuery = query("SELECT form_duetchoral_candidate_id FROM form_duetchoral_candidate WHERE form_duetchoral_id ='$id_pendaftaran'");
// $candidateCount = count($candidateCountQuery);
$candidateCount = check_rows("SELECT form_duetchoral_candidate_id FROM form_duetchoral_candidate WHERE form_duetchoral_id ='$id_pendaftaran'");
// $candidateCount = count($candidateCountQuery);

if($candidateCount > 0)
{
	$result = mysqli_query($dbconn, "SELECT f.form_duetchoral_id, genre_name, exam_type, form_submitted_time, uploaded_form, uploaded_payment_proof, group_price, group_level, group_subject, group_type, administration_fee, (round(group_price,0) + ($candidateCount * round(administration_fee,0))) AS subtotal FROM form_duetchoral f JOIN form_duetchoral_candidate c ON(f.form_duetchoral_id = c.form_duetchoral_id) WHERE f.form_duetchoral_id = '$id_pendaftaran'");
	$row = mysqli_fetch_assoc($result);
	$rowSubtotal = $row['subtotal'];
}
else
{
	$result = mysqli_query($dbconn, "SELECT form_duetchoral_id, genre_name, exam_type, form_submitted_time, uploaded_form, uploaded_payment_proof, group_price, group_level, group_subject, administration_fee FROM form_duetchoral WHERE form_duetchoral_id = '$id_pendaftaran'");
	$rowSubtotal = 0;
}

// $row = mysqli_fetch_assoc($result);
$tanggal = date('jS \of F Y h:i:s A');
$tanggal2 = date("Y-m-d H-i-s");  
$form_type;
switch (substr($row['form_duetchoral_id'],2,3)) 
{
	case 'DCC':
	$form_type = 'Duet & Choral Certificate';
	break;
	default:
	$form_type = '-';
}

$pdf = new PDF('p','mm','A5');
// $pdf = new FPDF('P','mm',array(100,150));
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetMargins(3,3,3); 

$pdf->SetFont('Arial','B',9);
$pdf->Cell(0,7,'',0,1);

// HEADER
$pdf->Cell(0,7,'',0,1);
$pdf->Cell(0,0,"ID Pendaftaran : ".$row['form_duetchoral_id'],0,1,'L');
$pdf->Cell(0,0,"Tanggal/Waktu Submit : ".$row['form_submitted_time']."",0,1,'R');

// SEPARATOR LINE
$pdf->Line(2, 27, 146, 27);

// PAYMENT SUMMARY
$pdf->Cell(0,7,'',0,1);
$pdf->SetFont('Arial','B',12);
$pdf->SetTextColor(90,90,90);
$pdf->Cell(130,7,"PAYMENT SUMMARY",0,1,'L');
$pdf->SetTextColor(0,0,0);

// DESCRIPTION
$pdf->SetFont('Arial','',9);
$pdf->Cell(130,7,"Description : ".$form_type." >> Genre ".$row['genre_name']." (".$row['exam_type'].")",0,1,'L');

// PAYMENT PROOF
$pdf->Cell(130,7,"Uploaded Payment Proof :",0,1,'L');
$pdf->SetFillColor(244, 244, 244);
$pdf->Rect(2, 53, 145, 9, 'F');
$pdf->Cell(0,2,'',0,1);
$pdf->SetFont('Arial','U');
$pdf->Cell(0,7,$row['uploaded_payment_proof'],0,1,'C',false, 'https://'.$_SERVER[HTTP_HOST].'/upload_file/registrasi/proof_payment/'.$row['uploaded_payment_proof']);

// TOTAL
$pdf->SetFont('Arial','B',18);
$pdf->SetTextColor(255,255,255);
$pdf->SetFillColor(130, 130, 130);
$pdf->Rect(2, 63, 145, 11, 'F');
$pdf->Cell(0,4,'',0,1);
$pdf->Cell(0,7,$rowSubtotal ? rupiahPDF($rowSubtotal) : '-',0,1,'C');
$pdf->SetFont('Arial','B',12);

// SEPARATOR LINE
$pdf->Cell(0,7,'',0,1);
$pdf->SetTextColor(0,0,0);
$pdf->Line(2, 79, 146, 79);

// TRANSACTION SUMMARY
$pdf->Cell(0,5,'',0,1);
$pdf->SetTextColor(90,90,90);
$pdf->Cell(130,7,"TRANSACTION SUMMARY",0,1,'L');
$pdf->SetTextColor(0,0,0);
$pdf->SetFont('Arial','',9);


if($candidateCount > 0)
{
	// $candidateListQuery = mysqli_query($dbconn, "SELECT form_duetchoral_candidate_id, form_duetchoral_id, candidate_first_name, candidate_middle_name, candidate_last_name, candidate_birthdate, candidate_gender, candidate_email, candidate_subject, candidate_grade, round(candidate_price,0) as price_value_round FROM form_duetchoral_candidate WHERE form_duetchoral_id ='$id_pendaftaran'");
	// $i = 0;
	// while ($rowCandidateList = mysqli_fetch_array($candidateListQuery)){
		// $i++;
	$pdf->Cell(0,2,'',0,1);
	$pdf->SetFont('Arial','B',9);
	$pdf->Cell(0,7,$row['group_type']." - Level ".$row['group_level'],0,1,'L');
	$pdf->SetFont('Arial','',9);
	$pdf->Cell(0,3,'',0,1);
	$pdf->Cell(0,0,"Fee",0,1,'L');
	$pdf->Cell(0,0,rupiahPDF($row['group_price']),0,1,'R');
	$pdf->Cell(0,3,'',0,1);
	$pdf->Cell(0,0,"Total Administration Fee",0,1,'L');
	$pdf->Cell(0,0,rupiahPDF($candidateCount * $row['administration_fee']),0,1,'R');
		// $pdf->Cell(0,3,'',0,1);
		// $pdf->Cell(0,0,"Total Member Fee",0,1,'L');
		// $pdf->Cell(0,0,rupiahPDF($candidateCount * $row['member_fee']),0,1,'R');


	// }
	// SEPARATOR LINE
	$pdf->Cell(0,5,"_______________________________________________________________________________",0,1,'L');

	// SUBTOTAL
	$pdf->Cell(0,1,'',0,1);
	$pdf->Cell(0,3,'',0,1);
	$pdf->Cell(0,0,"Subtotal",0,1,'L');
	$pdf->Cell(0,0,rupiahPDF($rowSubtotal),0,1,'R');

		// SEPARATOR LINE
	$pdf->Cell(0,5,"_______________________________________________________________________________",0,1,'L');

	// ORDER TOTAL
	$pdf->Cell(0,1,'',0,1);
	$pdf->SetFont('Arial','B',14);
	$pdf->SetTextColor(90,90,90);
	$pdf->Cell(0,3,'',0,1);
	$pdf->Cell(0,0,"Order Total",0,1,'L');
	$pdf->Cell(0,0,rupiahPDF($rowSubtotal),0,1,'R');
}
else
{
	// CANDIDATE > 5
	$pdf->Cell(0,3,'',0,1);
	$pdf->SetFont('Arial','B',9);
	$pdf->Cell(0,7,"File Registrasi yang diunggah (jumlah kandidat lebih dari 5 orang) :",0,1,'L');
	$pdf->SetFillColor(244, 244, 244);
	$pdf->Rect(2, 104, 145, 9, 'F');
	$pdf->SetFont('Arial','U');
	$pdf->Cell(0,14,$row['uploaded_form'],0,1,'C',false, 'https://'.$_SERVER[HTTP_HOST].'/upload_file/registrasi/daftar_kandidat/'.$row['uploaded_form']);


}




// $pdf->Output();
$pdf->Output('D','Payment-Summary-Sertifikasi-DuetChoral-Certificate-'.$id_pendaftaran.'.pdf');
?>