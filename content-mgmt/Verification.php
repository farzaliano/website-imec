<?php
// MOVE THIS
session_start();
require '../function/dbc.php';
require '../function/query.php';

$value = $_GET["id"];

list($id, $valid) = explode('-', $value);

//Kalau di password-hash tapi jadinya lama.
//$i=0;
//$status = false;
//do {
	//if (password_verify($i, $id)) {
		//$id_encode = $i;
		//$status = true;
		//break;
	//}
	//else
	//{
		//$id_encode = $i;
	//}
	//$i++;
//} while (!$status);

if (password_verify(date('Y-m-d', time() + 60 * 60 * 24), $valid)) {
	$valid_encode = date('Y-m-d', time() + 60 * 60 * 24);
}
else
{
	if (password_verify(date('Y-m-d'), $valid)) {
		$valid_encode = date('Y-m-d');
	}
		else
	{
		$valid_encode = "0";
	}
}

	// Get user details
	$query_admin = "SELECT * FROM detail_admin";
	$data_admin = query($query_admin);

	$admin_id = -1;

	foreach ($data_admin as $row1) {
		if (password_verify($row1["id"], $id)) {
			$admin_id = $row1["id"];
			break;
		}
	}

  $query = "SELECT * from detail_admin WHERE id ='$admin_id'";

  $result = mysqli_query($dbconn, $query);
  $row = mysqli_fetch_assoc($result);

  $username = $row["username"];

 // Get status details
  $search_status = "SELECT * from admin WHERE username ='$username'";

  $result_status = mysqli_query($dbconn, $search_status);
  $row_status = mysqli_fetch_assoc($result_status);

  $status_id = $row_status["status_id"];


if($valid_encode > date('Y-m-d') && $id != "")
{
  if($status_id == 0)
  {
      $query = "UPDATE admin SET status_id = 1 WHERE username = '$username'";
      mysqli_query($dbconn, $query);
  }
}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Content Management System</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../css/bootstrap/bootstrap.min.css">
  <link rel="stylesheet" href="../css/admin/index.css">

  <!-- Link Online -->
<!--    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
   <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
   <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script> -->

</head>
<style type='text/css'>
	*
	{
		font-family: arial;
		color: white;
	}
	body
	{
		text-align: center;
		background-color: #3161da;
      	margin-top: 55px;
	}
	h1
	{
		color:white;
	}
	a
	{
		transition: 0.5s;
		text-decoration: none;
		color: white;
	}
	a:hover
	{
		color: red;
		font-size: 1.5em;
		transition: 0.5s;
	}
	a:activated
	{
		text-decoration: none;
		color: white;
	}
	a:visited
	{
		text-decoration: none;
		color: white;
	}
</style>
<body>
  
  	<?php if ($status_id == 0): ?>
        <?php if ($valid_encode > date('Y-m-d')): ?>
            <h1>Hello, <?= $row['first_name'] .' '. $row['last_name']?></h1>
            <p>Your ID has been activated, click link below to login</p>
            <a href='../i-mec-org/signout.php'>login</a>
        <?php else: ?>
            <h1>Your activated link has been expired, please contact administrator</h1>
        <?php endif ?>
	<?php else: ?>
   			<h1>Your ID already activated, click link below to login</h1>
  			<a href='../i-mec-org/signout.php'>login</a>
	<?php endif ?>
  
</body>
</html>