<?php 
	session_start();
	require '../../dbc.php';
	require '../../query.php';

	$total = 0;

	if (isset($_SESSION['cart_id'])) {
		$max = $_SESSION['cart_id'];

		$query_data_max = "SELECT cart_id FROM cart WHERE cart_id = ?";

		$params = array("i" , $max);

		$data_max = queryReadAll($query_data_max,$params);

		if (!empty($data_max)) {

			$query_data_cart = "SELECT quantity FROM cart c join cart_detail d on c.cart_id = d.cart_id join item i on d.item_id = i.item_id WHERE c.cart_id =  ?";

			$params = array("i" , $max);

			$data_cart = queryReadAll($query_data_cart,$params);

			if (!empty($data_cart)) {
				foreach ($data_cart as $row) {
					$total += $row['quantity'];
				}
			}
			else
			{
				$total = 0;
			}
		}
		else
		{
			$total = 0;
		}

	}
?>

<i class="fa fa-shopping-cart mx-2"></i> Keranjang Belanja ( <?= $total ." item" ?> )