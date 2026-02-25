<?php 
session_start();
require '../../query.php';
require '../../dbc.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

if (isset($_POST["id"])) {
	if($_POST['id'] == null)
	{
		echo "<option value='' hidden>-- pilih instrument --</option>";
		return false;
	}
	$genre_id = $_POST["id"];

	$query_data_instrument = "Select instrument_id, instrument_name from instrument where genre_id = $genre_id order by position";
	$data_instrument = query($query_data_instrument);
}
else
{
	$query_data_instrument = "Select instrument_id, instrument_name from instrument order by position";
	$data_instrument = query($query_data_instrument);
}

	echo "<option value='' hidden>-- pilih instrument --</option>";
	foreach ($data_instrument as $row): ?>
		<option value="<?php echo $row["instrument_id"]; ?>"><?php echo $row["instrument_name"]; ?> </option>
	<?php endforeach;  
	?>