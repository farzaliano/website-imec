<?php
	session_start();
	require '../function/dbc.php';
	require '../function/query.php';

	if (isset($_GET["id"])) {
		$value = $_GET["id"];
	}
	else
	{
		$value = "0-0-0";
	}

	list($e_id, $id, $valid) = explode('-', $value);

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

	// Get applicant details
	$query_applicant = "SELECT applicant_id FROM applicant";
	$data_applicant = query($query_applicant);

	foreach ($data_applicant as $row2) {
		if (password_verify($row2["applicant_id"], $e_id)) {
			$applicant_id = $row2["applicant_id"];
			break;
		}
	}


	$query = "SELECT nama, member_status, applicant_id from member WHERE member_id ='$member_id'";
	$result = mysqli_query($dbconn, $query);
	$row = mysqli_fetch_assoc($result);
	$check_member = check_rows($query);

	if ($check_member > 0) {

		$applicant_member_id = $row["applicant_id"];

		$query1 = "SELECT nama from applicant WHERE applicant_id ='$applicant_member_id'";
		$result1 = mysqli_query($dbconn, $query1);
		$row_applicant = mysqli_fetch_assoc($result1);

		$query2 = "SELECT nama from applicant WHERE applicant_id ='$applicant_id'";
		$result2 = mysqli_query($dbconn, $query2);
		$row_applicant2 = mysqli_fetch_assoc($result2);

		$now = date('Y-m-d H:i:s');
		$end = date('Y-m-d H:i:s', strtotime('+1 years'));

		if($valid_encode > date('Y-m-d') && $id != "")
		{
		  if($applicant_member_id == "")
		  {
		      $query = "UPDATE member SET applicant_id = '$applicant_id' WHERE member_id ='$member_id'";
		      mysqli_query($dbconn, $query);
		  }
		}
	}
?>

<!DOCTYPE html>
<html>
<head>
	  <title>Verifikasi Request Exam Centre/School</title>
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
  	<?php if ($applicant_member_id == ""): ?>
        <?php if ($valid_encode > date('Y-m-d')): ?>
            <h1 style="color: white; text-transform: capitalize;">Halo <?= $row['nama']?></h1>
            <p style="color: white;">Anda telah setuju untuk menjadi salah satu kandidat dari Exam centre/School yang bernama <h3 style="display: inline-block; color: white;"><?= $row_applicant2["nama"] ?></h3></p>
            <p style="color: white;">Jika kamu ingin membatalkannya, login ke akun kamu dan klik pada icon tempat sampah.</p>
            <a href='../membership/account.php'><h3 style="color: white; text-transform: uppercase;">login</h3></a>
        <?php else: ?>
            <h2 style="color: white;">Link kamu sudah tidak dapat digunakan lagi. Karena sudah lebih dari 24 jam.</h2>
        <?php endif ?>
      <?php else: ?>
      	    <h1 style="color: white; text-transform: capitalize;">Halo <?= $row['nama']?></h1>
            <p style="color: white;">Anda telah telah terdaftar di Exam Centre/School <h3 style="display: inline-block; color: white;"><?= $row_applicant["nama"] ?></h3>.</p>
	<?php endif ?>
<?php else: ?>
        <h1 style="color: white;">Maaf,  Akun tidak terdaftar.</h1>
<?php endif ?>
</body>
</html>