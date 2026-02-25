<?php 
session_start();
require '../../../query.php';
require '../../../dbc.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../i-mec-org/signout-page.php");
	exit;
}




	$query_data_genre = "Select genre_id, genre_name from genre order by position";
	$data_genre = query($query_data_genre);

	echo "<option value='' hidden>-- pilih genre --</option>";
	foreach ($data_genre as $row): ?>
		<option value="<?php echo $row["genre_id"]; ?>"><?php echo $row["genre_name"]; ?> </option>
	<?php endforeach;  
	?>