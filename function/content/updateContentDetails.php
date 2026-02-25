<?php 

session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}


	$content_id = $_POST['content_id'];

	$content_name = $_POST['content_name'];

		

	//set variabel values.
	$id = $_SESSION['id'];
	//ambil username berdasarkan id
	$query = "SELECT a.username FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";

	$params = array("i" , $id);
	$row = queryRead($query,$params);
	

	$revenue_user_update = $row['username'];
	$revenue_user_update_date = date("Y-m-d");

	$query2 = "UPDATE content SET content_name = ?, user_update = ?, user_update_date = ? WHERE content_id = ?";
	
	
	$params = array("ssss" , $content_name,$revenue_user_update,$revenue_user_update_date,$content_id);
	$result = queryExecute($query2,$params);



	if($result!=0)
	{
		echo "success";
	}
	else{
		echo "failed";
	}



?>