<?php 
	require '../../dbc.php';
	require '../../query.php';

	$revenue = 2;
	$query_data_homepage = "SELECT revenue_title_color, revenue_paragraph_color FROM revenue WHERE revenue_id = ?";

	$params = array("i" , $revenue);

	$data_homepage = queryReadAll($query_data_homepage,$params);

	$title_color = $data_homepage[0]["revenue_title_color"];
	$paragraph_color = $data_homepage[0]["revenue_paragraph_color"];

	// Content
	$side_menu_id = 31;
	$query_content_title = "SELECT content_id, content_name FROM content WHERE side_menu_id =  ?";

	$params = array("i" , $side_menu_id);

	$content_title = queryReadAll($query_content_title,$params);

	if (empty($content_title)) {
    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}

	$content_index = 100;

	$layanan_id = $_POST["id"];

	$query_data_layanan = "SELECT nama_layanan, info_layanan, harga_layanan FROM layanan_tambahan WHERE nama_layanan = ? ORDER BY position";

	$params = array("s" , $layanan_id);

	$data_layanan = queryReadAll($query_data_layanan,$params);
?>

<?php foreach ($data_layanan as $row): ?>
		<h2 class="my-4" style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"><?= $row["nama_layanan"] ?></h2>
		<div style="color:<?=$paragraph_color;?>;"><?= $row["info_layanan"] ?></div>
		<h3 class="my-4" style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"><?= "Rp ".$row["harga_layanan"].",-" ?></h3>
<?php endforeach ?>




