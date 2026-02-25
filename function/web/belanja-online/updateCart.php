<?php 
	session_start();
	require '../../dbc.php';
	require '../../query.php';

	$id = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['id'])));
	$val = mysqli_real_escape_string($dbconn, stripslashes(htmlspecialchars($_POST['val'])));

	if (isset($_SESSION['cart_id'])) {
		if ($val > 0) {

			$query_detail = "UPDATE cart_detail SET quantity = '$val' WHERE cart_detail_id = ?";

			$params = array("i" , $id);

			$result = queryExecute($query_detail,$params);

			if($result)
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

			$params = array("i" , $id);

			$result = queryExecute($query_detail,$params);

			if($result)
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
	}
	else
	{
		echo "failed";
		return false;
	}
?>