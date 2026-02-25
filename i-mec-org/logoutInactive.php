
<?php 

	session_start();
	require '../function/dbc.php';
	require '../function/query.php';

	//karena ada beberapa kasus yang sessionnya tidak hilang, makanny digunakan 2 metode ini.
	$_SESSION = [];
	session_unset();

	session_destroy();

	//dokumentasi php.net rekomendasi -3600
	// setcookie("id", "", time() - 3600, '/');
	setcookie("key", "", time() - 3600, '/');


	header("Location: logout-inactive.php");
	exit;

?>