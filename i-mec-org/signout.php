
<?php 

	session_start();
	require '../function/dbc.php';
	require '../function/query.php';
    
    if(isset($_SESSION['cart_id']))
    {
        $query = "DELETE FROM cart WHERE cart_id = '".$_SESSION['cart_id']."'";
        mysqli_query($dbconn, $query);

        $query_select = "SELECT COUNT(*) FROM cart_detail WHERE cart_id = '".$_SESSION['cart_id']."'";
        $result = query($query_select);
        if($result > 0)
        {
            $query_detail = "DELETE FROM cart_detail WHERE cart_id = '".$_SESSION['cart_id']."'";
            mysqli_query($dbconn, $query_detail);
        }
    }

	//karena ada beberapa kasus yang sessionnya tidak hilang, makanny digunakan 2 metode ini.
	$_SESSION = [];
	session_unset();

	session_destroy();

	//dokumentasi php.net rekomendasi -3600
	// setcookie("id", "", time() - 3600, '/');
	setcookie("key", "", time() - 3600, '/');


	header("Location: ../i-mec-org/signin.php");
	exit;

?>