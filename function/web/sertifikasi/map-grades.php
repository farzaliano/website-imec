<?php  
	session_start();

	require '../../../function/dbc.php';
	require '../../../function/query.php';
	
	$genre_id = $_POST["id_g"];
	$instrument_id = $_POST["id_i"];

	$_SESSION['genre_id'] = $genre_id;
	$_SESSION['instrument_id'] = $instrument_id;

	$query_data_genre = "SELECT * FROM genre WHERE genre_id = ?";

	$params = array("i" , 1);

	$data_genre = queryReadAll($query_data_genre,$params);

	$syllabus_link = "../syllabus";
	$grade_link = "../img/grade/";
?>

	  <area href="<?= $syllabus_link ?>" shape="rect" id="FTCL" coords="1100,265,1550,375" href="#syllabus" title="FTCL" onclick="readRecordSyllabus('FTCL');">
	  <area shape="rect" id="LTCL" coords="1000,385,1460,495" href="#syllabus" title="LTCL" onclick="readRecordSyllabus('LTCL');">
	  <area shape="rect" id="ATCL" coords="925,500,1380,610" href="#syllabus" title="ATCL" onclick="readRecordSyllabus('ATCL');">
	 