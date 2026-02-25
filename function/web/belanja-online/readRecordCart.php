<?php 
	session_start();
	require '../../dbc.php';
	require '../../query.php';

	$revenue = 4;

	$query_data_homepage = "SELECT revenue_title_color, revenue_paragraph_color, revenue_button_background_color, revenue_button_font_color FROM revenue WHERE revenue_id = ?";

	$params = array("i" , $revenue);

	$data_homepage = queryReadAll($query_data_homepage,$params);

	$title_color = $data_homepage[0]["revenue_title_color"];
	$paragraph_color = $data_homepage[0]["revenue_paragraph_color"];
	$button_color = $data_homepage[0]["revenue_button_background_color"];
	$font_color = $data_homepage[0]["revenue_button_font_color"];

	$subtotal = 0;

	if (isset($_SESSION['cart_id'])) {
		$max = $_SESSION['cart_id'];

		$query_data_max = "SELECT cart_id FROM cart WHERE cart_id = ?";

		$params = array("i" , $max);

		$data_max = queryReadAll($query_data_max,$params);

		if (!empty($data_max)) {

			$query_data_cart = "SELECT * FROM cart c join cart_detail d on c.cart_id = d.cart_id join item i on d.item_id = i.item_id WHERE c.cart_id = ?";

			$params = array("i" , $max);

			$data_cart = queryReadAll($query_data_cart,$params);

			foreach ($data_cart as $row) {

				$potongan = (($row['item_discount'] / 100) * $row['item_price']) * $row["quantity"];
				$total = ($row['item_price'] * $row["quantity"]) - $potongan ;

				$subtotal += $total;
			}
		}
	}

	$link_belanja_online = "../img/belanja-online/";

?>

<div class="col">
	<div class="table-responsive-sm table-responsive-md table-responsive-lg table-responsive-xl">
		<table class="table table-sm text-center my-5" style="border: none;">
		  <thead>
		    <tr>
		      <th scope="col">No.</th>
		      <th scope="col">Gambar Item</th>
		      <th scope="col">Item</th>
		      <th style="width: 25%" scope="col">Quantity</th>
		      <th scope="col">Harga - Per Item</th>
		      <th scope="col">Potongan</th>
		      <th scope="col">Total</th>
		      <th scope="col">Edit</th>
		    </tr>
		  </thead>
		  <tbody>
		<?php if (isset($_SESSION['cart_id'])): ?>
			<input type="hidden" id="cart_id" name="cart_id" value="<?= $_SESSION['cart_id'] ?>" class="form-control">
			 <?php if (!empty($data_max)): ?>
				  <?php if (!empty($data_cart)): ?>
					  <?php $i = 1 ?>
				  	  <?php foreach ($data_cart as $row): ?>
					    <tr>
					      <th scope="row" class="p-3"><?= $i ?>
					      	<input type="hidden" id="id<?= $i ?>" name="id<?= $i ?>" value="<?= $row["cart_detail_id"] ?>">
					      </th>
					      <td class="p-3"><img class="w-100" src="<?= $link_belanja_online.$row['item_image'] ?>"></td>
					      <td class="p-3"><?= $row["item_name"] ?></td>
					      <td class="py-3">
				            <div class="row">
				                <div class="col text-center">
			                        <div class="form-group">
										<input type="number" name="qty<?= $i ?>" id="qty<?= $i ?>" placeholder="0" min="0" class="form-control text-center" onkeypress="return isNumberKey(event);" value="<?= $row["quantity"] ?>" required>
			                        </div>
				                </div>
				            </div>
					      </td>
					    <?php 
							$potongan = (($row['item_discount'] / 100) * $row['item_price']) * $row["quantity"];
							$total = ($row['item_price'] * $row["quantity"]) - $potongan ;
						?>
					      <td class="p-3"><?= rupiah($row["harga"]) ?></td>
					      <td class="p-3"><?= rupiah((($row['potongan'] / 100) * $row['item_price']) * $row["quantity"]) ?></td>
					      <td class="p-3"><?= rupiah(($row["harga"] * $row["quantity"]) - ((($row['potongan'] / 100) * $row['item_price']) * $row["quantity"])) ?></td>
						  <td bgcolor="#f4f8ff" style="position: sticky; right: -1px;" align="center">
						  	<button title="Save" onclick="updateCart(<?= $row["cart_detail_id"] ?>, $('#qty<?= $i ?>').val()); return false;" class="btn btn-danger action m-2" onclick=""><i class="fa fa-check"></i></button>
							<button title="Delete" onclick="deleteCart(<?= $row["cart_detail_id"] ?>); return false;" class="btn btn-danger action m-2" onclick=""><i class="fa fa-trash"></i></button>
						  </td> 
					    </tr>
					  <?php $i++; ?>
				  	  <?php endforeach ?>
				      <tr>
				    	<td colspan="6" align="left">
				    		<h3>Total Payment</h3>
				    	</td>
				    	<td colspan="2" align="right">
				    		<h4><?= rupiah($subtotal) ?></h4>
				    	</td>
				      </tr>
				  <?php else: ?>
				  	<tr>
				  		<td colspan="10" class="p-3 text-center"><h2 class="d-inline" style="color: <?= $title_color ?>; text-transform: capitalize;">Keranjang Belanja Kosong.</h2></td>
				  	</tr>
				  <?php endif ?>
			 <?php else: ?>
			  	<tr>
			  		<td colspan="10" class="p-3 text-center"><h2 class="d-inline" style="color: <?= $title_color ?>; text-transform: capitalize;">Keranjang Belanja Kosong.</h2></td>
			  	</tr>
			 <?php endif ?> 

		<?php else: ?>
		  	<tr>
		  		<td colspan="10" class="p-3 text-center"><h2 class="d-inline" style="color: <?= $title_color ?>; text-transform: capitalize;">Keranjang Belanja Kosong.</h2></td>
		  	</tr>
		<?php endif ?>	
		  </tbody>
		</table>
	</div>
</div>