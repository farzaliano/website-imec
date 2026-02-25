<?php 

session_start();
require '../dbc.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}


//set variabel values.
$id = mysqli_real_escape_string($dbconn, $_SESSION['id']);

//ambil username berdasarkan id
$query1 = "SELECT level_admin FROM admin a join detail_admin d on a.username = d.username WHERE id = $id";
$result = mysqli_query($dbconn, $query1);

$row = mysqli_fetch_assoc($result);

$level_admin = $row['level_admin'];

?>

<?php if ($level_admin == 0): ?>
<div>
	<h4>Record Data Admin:</h4>
</div>

<div class="float-right">
		<button class="btn btn-success" data-toggle="modal" data-target="#add_modal">add admin</button>
	</div>
<div>
<?php endif; ?>
