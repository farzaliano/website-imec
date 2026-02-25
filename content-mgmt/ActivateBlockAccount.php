<?php
//MOVE THIS
session_start();
require '../function/dbc.php';
require '../function/query.php';

$value = $_GET["id"];

list($id, $valid) = explode('-', $value);

$str = "";
$characters = array_merge(range('A','Z'), range('a','z'), range('0','9'));
$max = count($characters) - 1;
for ($i = 0; $i < 10; $i++) {
	$rand = mt_rand(0, $max);
	$str .= $characters[$rand];
}
$new_pwd = $str;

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

$query = "SELECT * from detail_admin WHERE id = '$admin_id'";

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
  $password = password_hash($new_pwd, PASSWORD_DEFAULT);

  $query = "UPDATE admin SET password = '$password' WHERE username = '$username'";
  mysqli_query($dbconn, $query);

  if($status_id == -1)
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
		background-color: #ed5262;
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
  	div
  	{
      background-color: white;
      width: 50%;
      margin: auto;
    }

  	.username
  	{
      color: #ed5262;
      font-weight: bold; 
      /*border: 2px solid white; */
      /*padding: 5px 0; */
 	}
</style>
<body>
  
  <?php if ($valid_encode > date('Y-m-d')): ?>
	<h1>Hello, <?= $row['first_name'] .' '. $row['last_name']?></h1>
	<p>Your account has been reactivated and your password has been reset, your password is</p>
    <div>
      <p class="username"><?= $new_pwd ?></p>
    </div>
	<p>Please always remember and change your password after logged in, click link below to login</p>
	<a href='../i-mec-org/signout.php'>login</a>
  <?php else: ?>
      <h1>Your recovery link has been expired, please contact administrator</h1>
  <?php endif ?>
</body>
</html>