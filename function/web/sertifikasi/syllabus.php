<?php  
	session_start();
	require '../../../function/dbc.php';
	require '../../../function/query.php';
	

	$grade_id = $_POST["id_gr"];

	$genre_id = $_SESSION['genre_id'];
	$instrument_id = $_SESSION['instrument_id'];
	$_SESSION['grade_id'] = $grade_id;
	$grade_id = $_SESSION['grade_id'];
?>