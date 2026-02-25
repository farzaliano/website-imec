<?php 

// delete?
return false;

// include '../query.php';
include '../dbc.php';

if(isset($_GET["columnId"]) && isset($_GET["columnName"]) && isset($_GET["tableName"]))
{
	$columnId = $_SESSION["columnId"];
	$columnName = $_SESSION["columnName"];
	$tableName = $_SESSION["tableName"];
}
	
	$query = "select $columnId, $columnName from $tableName";

	$result = mysqli_query($dbconn, $query);
	$rows = [];

	if (!$result) {
	   printf("Errormessage: %s\n", mysqli_error($dbconn));
	}
	else
	{
		while($row = mysqli_fetch_assoc($result))
		{
			$rows[] = $row;
		}

		echo $rows;	
	}


?>