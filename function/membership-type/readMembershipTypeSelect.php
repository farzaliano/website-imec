<?php 
session_start();
require '../query.php';
require '../dbc.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

$query_data_membership = "Select membership_id, membership_name from membership order by position";
$data_membership = query($query_data_membership);

echo "<option value='' hidden>-- pilih membership --</option>";
foreach ($data_membership as $row): ?>
	<option value="<?php echo $row["membership_id"]; ?>"><?php echo $row["membership_name"]; ?> </option>
<?php endforeach;  
?>