<?php  
require 'dbc.php';
require 'query.php';


if(isset($_POST['update'])) {

	foreach ($_POST['positions'] as $position) {
		$index = $position[0];
		$newPosition = $position[1]-1;


		$query = "update ".$_POST['table_name']." set position = '$newPosition' where ".$_POST['column_id']." = '$index'";
		mysqli_query($dbconn, $query);

		
	}
	exit('success');
}

?>

