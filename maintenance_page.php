<?php
	session_start();
	require 'function/dbc.php';
	require 'function/query.php';

	// Maintenance
	$query_data_maintenance = "SELECT status FROM maintenance";
	$data_maintenance = query($query_data_maintenance);

    if($data_maintenance[0]['status'] == '0' && !isset($_SESSION["bypass"]))
    {
        header("Location: index");
        exit;
    }
?>

<!DOCTYPE html>
<html>
<head>
	<title>I-MEC</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

	<link rel="stylesheet" href="css/bootstrap/bootstrap.min.css">
    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
    <link rel="stylesheet" href="css/web/index.css">
    <style>
    	.center {
		  position: fixed;
		  top: 50%;
		  left: 50%;
		  transform: translate(-50%, -50%);
		}​
    </style>
</head>
<body style="background: #FF1D71;">
	<div class='fullscreenDiv'>
	    <div class="center h1" style="color: white;">Maintenance. <div>Please wait.</div><div>Please clear cache after the maintenance done.</div></div>
	</div>​
</body>
</html>