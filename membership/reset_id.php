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

	// Random password
	$str = "";
	$characters = array_merge(range('A','Z'), range('a','z'), range('0','9'));
	$max = count($characters) - 1;
	for ($i = 0; $i < 5; $i++) {
		$rand = mt_rand(0, $max);
		$str .= $characters[$rand];
	}
	$new_pwd = $str;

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

	$query = "SELECT nama, email from member WHERE member_id = '$member_id'";

	$result = mysqli_query($dbconn, $query);
	$check_member = check_rows($query);

	$row = mysqli_fetch_assoc($result);

	$email = $row["email"];

	if($valid_encode > date('Y-m-d') && $id != "")
	{
	  $password = password_hash($new_pwd, PASSWORD_DEFAULT);

	  $query = "UPDATE member SET password = '$password' WHERE member_id = '$member_id'";
	  //$query = "UPDATE member SET password = '$new_pwd' WHERE member_id = '$member_id'";

	  mysqli_query($dbconn, $query);
	}


	// Applicant
	if($check_member < 1)
	{
		// Get user details
		$query_member = "SELECT applicant_id FROM applicant";
		$data_member = query($query_member);

		$member_id = -1;

		foreach ($data_member as $row1) {
			if (password_verify($row1["applicant_id"], $id)) {
				$member_id = $row1["applicant_id"];
				break;
			}
		}

		$query = "SELECT nama, email from applicant WHERE applicant_id = '$member_id'";

		$result = mysqli_query($dbconn, $query);
		$check_member = check_rows($query);

		$row = mysqli_fetch_assoc($result);

		$email = $row["email"];

		if($valid_encode > date('Y-m-d') && $id != "")
		{
		  $password = password_hash($new_pwd, PASSWORD_DEFAULT);

		  $query = "UPDATE applicant SET password = '$password' WHERE applicant_id = '$member_id'";
		  //$query = "UPDATE applicant SET password = '$new_pwd' WHERE applicant_id = '$member_id'";

		  mysqli_query($dbconn, $query);
		}
	}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Reset ID</title>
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
      border: 2px solid white; 
      padding: 5px; 
 	}
</style>
<body>
<?php if ($check_member > 0): ?>
        <?php if ($valid_encode > date('Y-m-d')): ?>
            <h1 style="color: white; text-transform: capitalize;">Halo <?= $row['nama']?></h1>
            <p style="color: white;">Di bawah ini merupakan password baru anda. Harap segera ganti setelah anda berhasil login</p>
            <h3 style="color: white;"><?= $new_pwd ?></h3>
            <p style="color: white;">Password ID anda telah diatur ulang, klik link dibawah untuk ke halaman login</p>
            <a href="<?="masuk"?>"><h3 style="text-transform:uppercase; color: white;">login</h3></a>
        <?php else: ?>
            <h2 style="color: white;">Link anda sudah tidak dapat digunakan lagi. Karena sudah lebih dari 24 jam.</h2>
        <?php endif ?>
<?php else: ?>
       <h1 style="color: white;">Maaf,  Akun tidak terdaftar.</h1>
<?php endif ?>
  
</body>
</html>