<?php 
	session_start();
	require '../../dbc.php';
	require '../../query.php';


 if($_POST['name'] != "" && $_POST['email'] != "" && $_POST['phone_number'] != "" && $_POST['address'] != "" && $_POST['postcode'] != "")
{	
	$name = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['name'])));
	$email = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['email'])));
	$phone_number = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['phone_number'])));
	$address = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['address'])));
	$postcode = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['postcode'])));
	$date = mysqli_real_escape_string($dbconn, strtolower(stripslashes(htmlspecialchars($_POST['date']))));
	$count = $_POST['count'];

	if ($count == 0) {
		echo "EMPTY_CART";
		return false;
	}
	
	if (isset($_POST['arrid_detail'])) {
		$arrid_detail = $_POST['arrid_detail'];

		for ($i = 0; $i < $_POST['count']; $i++) {
			if ($arrid_detail[$i] == "") {
				echo "ERROR_FIELD_NULL";
				return false; 
			}
		}
	}
	else
	{
		$arrid_detail = null;
	}

	if (isset($_POST['arrqty_detail'])) {
		$arrqty_detail = $_POST['arrqty_detail'];

		for ($i = 0; $i < $_POST['count']; $i++) {
			if ($arrqty_detail[$i] == "") {
				echo "ERROR_FIELD_NULL";
				return false; 
			}
		}
	}
	else
	{
		$arrqty_detail = null;
	}

	// Cek format email
	if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  		echo "ERROR_EMAIL_FORMAT";
  		return false; 
	}


	if (isset($_SESSION['cart_id'])) {
		
		$max = $_SESSION['cart_id'];

		$query_data_max = "SELECT * FROM cart WHERE cart_id = ?";

		$params = array("i" , $max);

		$data_max = queryReadAll($query_data_max,$params);


		if (!empty($data_max)) {

			$query_master = "UPDATE cart SET nama_pemesan=?, email=?, no_telp=?, alamat=?, kodepos=?, status=?, tanggal_pesanan=? WHERE cart_id = ?";
			
			$params = array("ssssssss", $name, $email, $phone_number, $address, $postcode, 'menunggu diproses', $date, $max);
			
			if(queryExecute($query_master,$params)){

				for ($i = 0; $i < $count; $i++) {

					if ($arrqty_detail[$i] == 0) {

						$query_detail = "DELETE FROM cart_detail WHERE cart_detail_id = '$arrid_detail[$i]'";
						
						$params = array("i", $arrid_detail[$i]);
						
						queryExecute($query_detail, $params);
					}
					else
					{

						$query_detail = "UPDATE cart_detail SET quantity= ? WHERE cart_detail_id = ?";
						
						$params = array("ii", $arrqty_detail[$i], $arrid_detail[$i],);
						
						queryExecute($query_detail, $params);

					}


				}
				unset($_SESSION["cart_id"]);
				echo "success";
				return false;
			}
			else
			{
				echo "failed";
				return false;
			}
		}
		else
		{
				echo "failed";
				return false;
		}

	}
}
else
{
	echo "ERROR_FIELD_NULL";
	return false;
}
?>