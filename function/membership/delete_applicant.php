

<?php 
session_start();
require '../dbc.php';
require '../query.php';


if (isset($_POST['id']) && isset($_POST['id']) != "") 
{

	$id = $_POST['id'];


	$query = "UPDATE member SET applicant_id = null WHERE member_id = ?";
	
	$params = array("s", $id);

	$result = queryExecute($query,$params);

	if($result)
  		echo "success";
  	else
  		echo "failed to delete";
  
}

?>