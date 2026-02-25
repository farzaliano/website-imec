<?php  
	session_start();

	require '../../../function/dbc.php';
	require '../../../function/query.php';
	
	$genre_id = $_POST["id_g"];
	$instrument_id = $_POST["id_i"];

    $_SESSION['genre_id'] = "";
	$_SESSION['instrument_id'] = "";
	$_SESSION['genre_id'] = $genre_id;
	$_SESSION['instrument_id'] = $instrument_id;

	$query_data_genre = "SELECT genre_grade_image FROM genre WHERE genre_id = ?";

	$params = array("i" , $genre_id);

	$data_genre = queryReadAll($query_data_genre,$params);

	$syllabus_link = "../syllabus";
	$grade_link = "../img/grade/";
?>

	<img src="<?=$grade_link.$data_genre[0]["genre_grade_image"] ?>" alt="Grades" usemap="#gradesMap">
	