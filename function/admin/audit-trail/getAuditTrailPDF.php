<?php

session_start();
require '../../dbc.php';
require '../../query.php';
require('../../../fpdf/fpdf.php');

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

class PDF extends FPDF
{	
	// Page header
	function Header()
	{
	// Logo
		$this->Image("../../../img/admin/i-mec.jpg", "5", "5", "30");
		$this->Image("../../../img/admin/trinity.jpeg", "35", "4", "40");
		$this->Ln(10);
	}

	// Page footer
	function Footer()
	{
		// Position at 1.5 cm from bottom
		$this->SetY(-15);
		// Arial italic 8
		$this->SetFont('Arial','I',8);
		// Page number
		$this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
	}
}

$tanggal = date('jS \of F Y h:i:s A');
$tanggal2 = date("Y-m-d H-i-s");  

$pdf = new PDF('l','mm','A4');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','B',12);
$pdf->Cell(275,7,'ADMIN LOG BACKUP',0,1,'C');
$pdf->SetFont('Arial','B',12);
$pdf->Cell(275,7,"Backup Time : ".$tanggal,0,1,'C');
$pdf->Cell(10,7,'',0,1);
$pdf->SetFont('Arial','B',10);
$pdf->Cell(25,6,'No',1,0,'C');
$pdf->Cell(35,6,'Waktu',1,0);
$pdf->Cell(80,6,'User',1,0,'C');
$pdf->Cell(120,6,'Nama Data',1,0,'C');
$pdf->Cell(18,6,'Aksi',1,1,'C');
$pdf->SetFont('Arial','',10);

$result = mysqli_query($dbconn, "SELECT audit_trail_id, audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, username FROM audit_trail a LEFT JOIN detail_admin d ON(a.audit_trail_user = d.id) ORDER BY audit_trail_time ASC");
while ($row = mysqli_fetch_array($result)){
	$pdf->Cell(25,6,$row['audit_trail_id'],1,0,'C');
	$pdf->Cell(35,6,$row['audit_trail_time'],1,0);
	$pdf->Cell(80,6,$row['audit_trail_username'].' ['.($row['username']? $row['username'] : 'User telah dihapus').']',1,0,'C');

	$pdf->Cell(120,6,$row['audit_trail_data_name'],1,0,'C'); 
	$pdf->Cell(18,6,$row['audit_trail_action'],1,1,'C'); 
}

$pdf->Output('D',$tanggal2.' I-MEC Admin-Log.pdf');

?>