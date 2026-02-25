<?php 
session_start();
require '../../query.php';
require '../../dbc.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}


if (isset($_POST["file_category"])) {
	$file_category = $_POST["file_category"];

	$query_data_file = "Select file_id, file_name from file where file_category = '$file_category' order by file_name";
	$data_file = query($query_data_file);




	echo "<option value='' hidden>-- pilih file --</option>";
	foreach ($data_file as $row): ?>
		<option value="<?php echo $row["file_id"]; ?>"><?php echo $row["file_name"]; ?> </option>
	<?php endforeach; 
} 
	?>