<?php
	session_start();
	require '../function/dbc.php';
	require '../function/query.php';

	if (isset($_GET["id"])) {
		$value = $_GET["id"];
	}
	else
	{
		$value = "0-0";
	}

	list($id, $valid) = explode('-', $value);

	// Compare date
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
	$query_member = "SELECT member_id FROM member";
	$data_member = query($query_member);

	$member_id = -1;

	foreach ($data_member as $row1) {
		if (password_verify($row1["member_id"], $id)) {
			$member_id = $row1["member_id"];
			break;
		}
	}

	$query = "SELECT member_status, nama from member WHERE member_id ='$member_id'";

	$result = mysqli_query($dbconn, $query);
	$check_member = check_rows($query);

	$row = mysqli_fetch_assoc($result);

	$status_id = $row["member_status"];

	$now = date('Y-m-d H:i:s');
	$end = date('Y-m-d H:i:s', strtotime('+1 years'));

	if($valid_encode > date('Y-m-d') && $id != "")
	{
	  if($status_id == 0)
	  {
	      $query = "UPDATE member SET member_status = 1, active_date = '$now', expire_date = '$end' WHERE member_id ='$member_id'";
	      mysqli_query($dbconn, $query);
	  }
	}

	// Applicant
	if($check_member < 1)
	{
		$query_member = "SELECT applicant_id FROM applicant";
		$data_member = query($query_member);

		$member_id = -1;

		foreach ($data_member as $row1) {
			if (password_verify($row1["applicant_id"], $id)) {
				$member_id = $row1["applicant_id"];
				break;
			}
		}

	  $query = "SELECT applicant_status, nama from applicant WHERE applicant_id ='$member_id'";

	  $result = mysqli_query($dbconn, $query);
	  $check_member = check_rows($query);

	  $row = mysqli_fetch_assoc($result);

	  $status_id = $row["applicant_status"];

	  $now = date('Y-m-d H:i:s');
	  $end = date('Y-m-d H:i:s', strtotime('+1 years'));

		if($valid_encode > date('Y-m-d') && $id != "")
		{
		  if($status_id == 0)
		  {
		      $query = "UPDATE applicant SET applicant_status = 1, active_date = '$now', expire_date = '$end' WHERE applicant_id ='$member_id'";
		      mysqli_query($dbconn, $query);
		  }
		}
	}
?>

<!DOCTYPE html>
<html>
<head>
	<title>Verifikasi ID</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../css/bootstrap/bootstrap.min.css">
  <link rel="stylesheet" href="../css/admin/index.css">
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
<?php if ($check_member > 0): ?>
  	<?php if ($status_id == 0): ?>
        <?php if ($valid_encode > date('Y-m-d')): ?>
            <h1 style="color: white; text-transform: capitalize;">Halo <?= $row['nama']?></h1>
            <p style="color: white;">ID anda telah diaktifkan, klik link dibawah untuk ke halaman login</p>
            <a href="<?="masuk"?>"><h3 style="color: white; text-transform: uppercase;">login</h3></a>
        <?php else: ?>
            <h2 style="color: white;">Link anda sudah tidak dapat digunakan lagi. Karena sudah lebih dari 24 jam.</h2>
        <?php endif ?>
	<?php else: ?>
			<h1 style="color: white; text-transform: capitalize;">Halo <?= $row['nama']?></h1>
   			<p style="color: white;">ID anda sudah aktif, klik link dibawah untuk ke halaman login</p>
  			<a href="<?="masuk"?>"><h3 style="color: white; text-transform: uppercase;">login</h3></a>
	<?php endif ?>
<?php else: ?>
        <h1 style="color: white;">Maaf,  Akun tidak terdaftar.</h1>
<?php endif ?>
</body>
</html>