<?php  

	session_start();
	require '../dbc.php';
	require '../query.php';

	if (isset($_POST["kategori_member"])) {

		$kategori = $_POST["kategori_member"];

		if ($kategori == 'centre') {

			$result_noapplicant = noapplicantbaru();

			echo $result_noapplicant;
			
		}
		elseif ($kategori == 'studio') {
			$result_noapplicant = noapplicantbaru();

			echo $result_noapplicant;
		}
		elseif ($kategori == 'individual') {
			$result_nomember = nomemberbaru();

			echo $result_nomember;
		}
	}
	else
	{
		echo "error";
	}
?>