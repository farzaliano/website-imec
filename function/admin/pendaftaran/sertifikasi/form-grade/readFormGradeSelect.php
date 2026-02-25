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




	$query_data_grade_pendaftaran = "Select grade_code, grade_name from grade_pendaftaran order by position";
	$data_grade_pendaftaran = query($query_data_grade_pendaftaran);

	echo "<option value='' hidden>-- pilih grade --</option>";
	foreach ($data_grade_pendaftaran as $row): ?>
		<option value="<?php echo $row["grade_code"]; ?>"><?php echo $row["grade_name"]; ?> </option>
	<?php endforeach;  
	?>