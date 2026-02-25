<?php  
require 'function/dbc.php';
require 'function/query.php';

if(isset($_FILES['file']['name'])){

$namaFile = $_FILES['file']['name'];
$ukuranFile = $_FILES['file']['size'];
$error = $_FILES['file']['error'];
$tmpName = $_FILES['file']['tmp_name'];

$tipe = $_POST['tipe'];
$nama = $_POST['nama'];
$date = date('d-m-Y');

// Tipe Upload
$query = "SELECT tipe_upload_name FROM tipe_upload WHERE tipe_upload_id = ?";

$params = array("i", $tipe);
$data_query = queryReadAll($query,$params);

if (empty($data_query)) {
	echo "failed";
	return false;
}
else
{
	$tipe = $data_query[0]['tipe_upload_name'];
}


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

$ekstensiGambarValid = ['pdf','docx','doc','jpeg','jpg','png','xlsx', 'xls' ,'gif'];

$explodeNama = explode('.', $namaFile);

$ekstensiFile = strtolower(end($explodeNama));

if(!in_array($ekstensiFile, $ekstensiGambarValid)){
 	echo "format_failed";
	return false;
}

$nameFileBaru = $date;
$nameFileBaru .= '_';
$nameFileBaru .= $tipe;
$nameFileBaru .= '_';
$nameFileBaru .= $strippedName;
$nameFileBaru .= '_';
$nameFileBaru .= uniqid();
$nameFileBaru .= '.';
$nameFileBaru .= $ekstensiFile;

move_uploaded_file($tmpName, 'upload_file/upload_page/' . $nameFileBaru);
echo $nameFileBaru;
return false;

} 
else
{
echo "no_file";
return false;
}
?>



