<?php 
	session_start();
	require '../function/dbc.php';
	require '../function/query.php';

    // Cek session cart_id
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

    // unset/delete session
    unset($_SESSION["bypassm"]);
    unset($_SESSION["idm"]);

	header("Location: ../index.php");
	exit;

?>