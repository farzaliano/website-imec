<?php 
	session_start();
	require '../../dbc.php';
	require '../../query.php';

	$id = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['id'])));

	if (isset($_SESSION['cart_id'])) {

		$max = $_SESSION['cart_id'];

		$query_data_max = "SELECT * FROM cart_detail WHERE cart_id = ?";

		$params = array("i" , $max);

		$data_max = queryReadAll($query_data_max,$params);

		if (count($data_max) > 1) {
			$query_detail = "DELETE FROM cart_detail WHERE cart_detail_id = ?";
			
			$params = array("i", $id);
			
			$result_query_detail = queryExecute($query_detail, $params);

			if($result_query_detail)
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
			$query_detail = "DELETE FROM cart_detail WHERE cart_detail_id = ?";
			
			$params = array("i", $id);
			
			$result_query_detail = queryExecute($query_detail, $params);


			if($result_query_detail)
			{
				$query_master = "DELETE FROM cart WHERE cart_id = ?";
				
				$params = array("i", $max);
				
				$result_query_master = queryExecute($query_master, $params);

				if($result_query_master)
				{
					echo "success";
					unset($_SESSION["cart_id"]);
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
		echo "failed";
		return false;
	}
?>