<?php 
session_start();
require '../../../../query.php';
require '../../../../dbc.php';

if( !isset($_SESSION["bypass"]))
{
	echo $_SESSION["bypass"];
	header("Location: ../../../../../i-mec-org/signout-page.php");
	exit;
}




	$query_data_price = "SELECT price_value FROM price";
	$data_price = query($query_data_price);

	echo "<option value='' hidden>-- pilih harga --</option>";
	foreach ($data_price as $row): ?>
		<option value="<?php echo $row["price_value"]; ?>"><?php echo $row["price_value"]; ?> </option>
	<?php endforeach;  
	?>