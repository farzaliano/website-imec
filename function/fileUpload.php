<?php  

session_start();
require 'dbc.php';

	if( !isset($_SESSION["bypass"]))
	{
	header("Location: ../i-mec-org/signout-page.php");
	exit;
}

if(!isset($_FILES['arrFiles2']))
{
	echo "null";
	return false;
}


define('KB', 1024);
define('MB', 1048576);
define('GB', 1073741824);
define('TB', 1099511627776);

$nameFileBaru = [];

$count = count($_FILES['arrFiles2']['name']);
for ($i = 0; $i < $count; $i++) {
	$namaFile = $_FILES['arrFiles2']['name'][$i];
	$ukuranFile = $_FILES['arrFiles2']['size'][$i];
	$error = $_FILES['arrFiles2']['error'][$i];
	$tmpName = $_FILES['arrFiles2']['tmp_name'][$i];
	$urlFile = $_POST['arrUrls2'][$i];
	$fieldName = $_POST['arrFields2'][$i];


	$explodeNama = explode('.', $namaFile);

	$ekstensiFile = strtolower(end($explodeNama));


		if($ukuranFile > 5*MB){
			echo "big_size";
			return false;
		}

	$nameFileBaru[$i] = uniqid();
	$nameFileBaru[$i] .= '.';
	$nameFileBaru[$i] .= $ekstensiFile;

	move_uploaded_file($tmpName, $urlFile . '' . $nameFileBaru[$i]);
	$data[$fieldName] = $nameFileBaru[$i];
}

echo json_encode($data); 



?>

