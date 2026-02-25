<?php 
	session_start();
	require '../../dbc.php';
	require '../../query.php';

	$id = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['id'])));
	$qty = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['qty'])));
	$potongan = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['potongan'])));
	$price = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['price'])));

	if ($qty > 0) {
		if (isset($_SESSION['cart_id'])) { 
			$max = $_SESSION['cart_id'];

			$query_data_max = "SELECT cart_id FROM cart WHERE cart_id = ?";

			$params = array("i" , $max);

			$data_max = queryReadAll($query_data_max,$params);

			if (!empty($data_max)) {

				$query_detail = "INSERT INTO cart_detail VALUES (?, ?, ?, ?, ?, ?)";

				$params = array("iiiidd" , '', $max, $id, $qty, $potongan, $price);

				$result_data_detail = queryExecute($query_detail,$params);

				if($result_data_detail)
				{
					echo "success";
					return false;
				}
				else
				{
					echo "failed1";
					return false;
				}
			}
			else
			{
				$query_data_max = "SELECT MAX(cart_id) FROM cart";
				$data_max = query($query_data_max);
				$max = $data_max[0]["MAX(cart_id)"]+1;
				$_SESSION['cart_id'] = $max;

				$query_master = "INSERT INTO cart VALUES (?,?,?,?,?,?,?,?);";

				$params = array("issssiss" , $max, '', '', '', '', '', '', '');

				$result_data_master = queryExecute($query_master,$params);

				if ($result_data_master) 
				{
					$query_detail = "INSERT INTO cart_detail VALUES (?, ?, ?, ?, ?, ?)";

					$params = array("iiiidd" , '', $max, $id, $qty, $potongan, $price);

					$result_data_detail = queryExecute($query_detail,$params);

					if ($result_data_detail) 
					{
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
			$query_data_max = "SELECT MAX(cart_id) FROM cart";
			$data_max = query($query_data_max);
			$max = $data_max[0]["MAX(cart_id)"]+1;
			$_SESSION['cart_id'] = $max;

			$query_master = "INSERT INTO cart VALUES (?,?,?,?,?,?,?,?);";

			$params = array("issssiss" , $max, '', '', '', '', '', '', '');

			$result_data_master = queryExecute($query_master,$params);

			if ($result_data_master) 
			{
				$query_detail = "INSERT INTO cart_detail VALUES (?, ?, ?, ?, ?, ?)";

				$params = array("iiiidd" , '', $max, $id, $qty, $potongan, $price);

				$result_data_detail = queryExecute($query_detail,$params);

				if ($result_data_detail) 
				{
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
		echo "wrong input";
	}
?>