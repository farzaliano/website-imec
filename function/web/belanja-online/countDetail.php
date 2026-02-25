<?php 
	session_start();
	require '../../dbc.php';
	require '../../query.php';

	if (isset($_SESSION['cart_id'])) {

		$max = $_SESSION['cart_id'];

		$query_data_max = "SELECT * FROM cart_detail WHERE cart_id = ?";

		$params = array("i" , $max);

		$data_max = queryReadAll($query_data_max,$params);

		echo count($data_max);
	}
	else
	{
		echo 0;
	}
?>