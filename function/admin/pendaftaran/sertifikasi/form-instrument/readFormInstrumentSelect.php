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




	$query_data_instrument_pendaftaran = "Select instrument_code, instrument_name from instrument_pendaftaran order by position";
	$data_instrument_pendaftaran = query($query_data_instrument_pendaftaran);

	echo "<option value='' hidden>-- pilih instrument --</option>";
	foreach ($data_instrument_pendaftaran as $row): ?>
		<option value="<?php echo $row["instrument_code"]; ?>"><?php echo $row["instrument_name"]; ?> </option>
	<?php endforeach;  
	?>