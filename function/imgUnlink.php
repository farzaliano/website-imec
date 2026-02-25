<?php  
	session_start();
	require 'dbc.php';
	require 'query.php';

	if( !isset($_SESSION["bypass"]))
	{
		header("Location: ../i-mec-org/signout-page.php");
		exit;
	}

	$id = $_POST['id'];
	$base_url_img = $_POST['base_url_img'];
	$column_name = $_POST['column_name'];
	$table_name = $_POST['table_name'];
	$id_name = $_POST['id_name'];

	$query = "SELECT $column_name FROM $table_name WHERE $id_name = '$id'";

	
	$result = mysqli_query($dbconn, $query);
	$row = mysqli_fetch_assoc($result);
	$file_image = $row[$column_name];

	$count_length = strlen($file_image) ;

	if ($count_length > 0) {
		unlink($base_url_img . $file_image);
		echo $base_url_img . $file_image;
		echo "UNLINK SUCCESS";
	}
	else
	{
		echo "ERROR";
	}

?>