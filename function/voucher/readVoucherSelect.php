<?php 
session_start();
require '../query.php';
require '../dbc.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../i-mec-org/signout-page.php");
	exit;
}

if (isset($_POST["id"])) {
	$genre_id = $_POST["id"];

	$query_data_voucher = "Select voucher_id, voucher_name from voucher order by voucher_name";
	$data_voucher = query($query_data_voucher);
}
else
{
	$query_data_voucher = "Select voucher_id, voucher_name from voucher order by voucher_name";
	$data_voucher = query($query_data_voucher);
}

	foreach ($data_voucher as $row): ?>
		<option value="<?php echo $row["voucher_id"]; ?>"><?php echo $row["voucher_name"]; ?> </option>
	<?php endforeach;  
	?>