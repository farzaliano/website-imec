<?php  

session_start();
require 'dbc.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../i-mec-org/signout-page.php");
	exit;
}

if(!isset($_FILES['arrFiles']))
{
	echo "null";
	return false;
}

define('KB', 1024);
define('MB', 1048576);
define('GB', 1073741824);
define('TB', 1099511627776);

$nameFileBaru = [];


$count = count($_FILES['arrFiles']['name']);
for ($i = 0; $i < $count; $i++) {
	$namaFile = $_FILES['arrFiles']['name'][$i];
	$ukuranFile = $_FILES['arrFiles']['size'][$i];
	$error = $_FILES['arrFiles']['error'][$i];
	$tmpName = $_FILES['arrFiles']['tmp_name'][$i];
	$urlImg = $_POST['arrUrls'][$i];
	$fieldName = $_POST['arrFields'][$i];

	if($error === 4){
		echo "no_image";
		return false;
	}

	$ekstensiGambarValid = ['jpg','jpeg','png','gif','bmp','bitmap'];

	$explodeNama = explode('.', $namaFile);

	$ekstensiGambar = strtolower(end($explodeNama));


	if(!in_array($ekstensiGambar, $ekstensiGambarValid)){
		echo "format_failed";
		return false;
	}
		if($ukuranFile > 500*KB){
			echo "big_size";
			return false;
		}

	$nameFileBaru[$i] = uniqid();
	$nameFileBaru[$i] .= '.';
	$nameFileBaru[$i] .= $ekstensiGambar;

	move_uploaded_file($tmpName, $urlImg . '' . $nameFileBaru[$i]);
	$data[$fieldName] = $nameFileBaru[$i];
}

echo json_encode($data); 



?>

