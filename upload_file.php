<?php  

if(isset($_FILES['file']['name']) && isset($_FILES['file1']['name']))
{
	$namaFile = $_FILES['file']['name'];
	$ukuranFile = $_FILES['file']['size'];
	$error = $_FILES['file']['error'];
	$tmpName = $_FILES['file']['tmp_name'];

	$namaFile1 = $_FILES['file1']['name'];
	$ukuranFile1 = $_FILES['file1']['size'];
	$error1 = $_FILES['file1']['error'];
	$tmpName1 = $_FILES['file1']['tmp_name'];

	$tipe_form = $_POST['form'];
	$nama = $_POST['nama'];
	$date = date('d-m-Y');

	$arrayName = explode(' ', $nama);

	$strippedName = $arrayName[0];

	for ($i=1; $i < count($arrayName); $i++) { 
		$cutName = substr($arrayName[$i], 0,1);
		$strippedName .= $cutName;
	}
	
	if($error === 4){
		echo "no_file";
		return false;
	}

	if($error1 === 4){
		echo "no_file1";
		return false;
	}

	$explodeNama = explode('.', $namaFile);
	$ekstensiFile = strtolower(end($explodeNama));

	$explodeNama1 = explode('.', $namaFile1);
	$ekstensiFile1 = strtolower(end($explodeNama1));

	$nameFileBaru = $date;
	$nameFileBaru .= '_';
	$nameFileBaru .= $tipe_form;
	$nameFileBaru .= '_';
	$nameFileBaru .= $strippedName;
	$nameFileBaru .= '_';
	$nameFileBaru .= uniqid();
	$nameFileBaru .= '.';
	$nameFileBaru .= $ekstensiFile;

	$ekstensiGambarValid = ['doc','docx','docm','wps','pdf','jpg','jpeg','png','xls','xlsx'];
	$ekstensiGambarValid1 = ['pdf','jpeg','jpg','png'];

	if(!in_array($ekstensiFile, $ekstensiGambarValid)){
	 	echo "format_failed";
		return false;
	}

	if(!in_array($ekstensiFile1, $ekstensiGambarValid1)){
	 	echo "format_failed1";
		return false;
	}

	$nameFileBaru1 = $date;
	$nameFileBaru1 .= '_';
	$nameFileBaru1 .= $tipe_form;
	$nameFileBaru1 .= '_';
	$nameFileBaru1 .= $strippedName;
	$nameFileBaru1 .= '_';
	$nameFileBaru1 .= uniqid();
	$nameFileBaru1 .= '.';
	$nameFileBaru1 .= $ekstensiFile1;

	move_uploaded_file($tmpName, 'upload_file/registrasi/daftar_kandidat/' . $nameFileBaru);
	move_uploaded_file($tmpName1, 'upload_file/registrasi/proof_payment/' . $nameFileBaru1);
	echo $nameFileBaru."$".$nameFileBaru1;
	return false;
} 
else if(isset($_FILES['file1']['name']))
{
	$namaFile1 = $_FILES['file1']['name'];
	$ukuranFile1 = $_FILES['file1']['size'];
	$error1 = $_FILES['file1']['error'];
	$tmpName1 = $_FILES['file1']['tmp_name'];

	$tipe_form = $_POST['form'];
	$nama = $_POST['nama'];
	$date = date('d-m-Y');

	$arrayName = explode(" ", $nama);

	$strippedName = $arrayName[0];

	for ($i=1; $i < count($arrayName); $i++) { 
		$cutName = substr($arrayName[$i], 0,1);
		$strippedName .= $cutName;
	}

	if($error1 === 4){
		echo "no_file1";
		return false;
	}
	$explodeNama1 = explode('.', $namaFile1);
	$ekstensiFile1 = strtolower(end($explodeNama1));
	$ekstensiGambarValid = ['pdf','jpeg','jpg','png'];

	if(!in_array($ekstensiFile1, $ekstensiGambarValid)){
	 	echo "format_failed";
		return false;
	}

	$nameFileBaru1 = $date;
	$nameFileBaru1 .= '_';
	$nameFileBaru1 .= $tipe_form;
	$nameFileBaru1 .= '_';
	$nameFileBaru1 .= $strippedName;
	$nameFileBaru1 .= '_';
	$nameFileBaru1 .= uniqid();
	$nameFileBaru1 .= '.';
	$nameFileBaru1 .= $ekstensiFile1;

	move_uploaded_file($tmpName1, 'upload_file/registrasi/proof_payment/' . $nameFileBaru1);
	echo $nameFileBaru1;
	return false;
}
else if(!isset($_FILES['file']['name']))
{
	echo "no_file";
	return false;
}
else if(!isset($_FILES['file1']['name']))
{
	echo "no_file1";
	return false;
}
?>

