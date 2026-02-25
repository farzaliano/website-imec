<?php 

	// Maintenance
	$query_data_maintenance = "SELECT status FROM maintenance";
	$data_maintenance = query($query_data_maintenance);

	$title_color = "";
	$paragraph_color = "";
	$button_color = "";
	$font_color = "";
	$main_background = "";
	$sidebar_background = "";

    if($data_maintenance[0]['status'] == '1' && !isset($_SESSION["bypass"]))
    {
        header("Location: maintenance_page");
        exit;
    }
    
	if (isset($menu) && $menu == 'navbar') {

		$status = '1';

		// Footer
		$query_data_feature = "SELECT footer_id, footer_category, footer_url, footer_name, footer_image FROM footer_feature WHERE status = ? ORDER BY position";

		$params = array("s" , $status);

		$data_feature = queryReadAll($query_data_feature, $params);

		// Homepage
		$query_data_homepage = "SELECT navigasi_menu_name, navigasi_menu_title_color, navigasi_menu_paragraph_color, navigasi_menu_background, navigasi_menu_side_background, navigasi_menu_button_background_color, navigasi_menu_button_font_color FROM navigasi_menu WHERE navigasi_menu_id = ?";

		$params = array("s" , $revenue);

		$data_homepage = queryReadAll($query_data_homepage, $params);

		if (empty($data_homepage) || empty($data_feature)) {
	    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
	    	exit;
		}

		$title_color = $data_homepage[0]["navigasi_menu_title_color"];
		$paragraph_color = $data_homepage[0]["navigasi_menu_paragraph_color"];
		$main_background = $data_homepage[0]["navigasi_menu_background"];
		$sidebar_background = $data_homepage[0]["navigasi_menu_side_background"];
		$main_button = $data_homepage[0]["navigasi_menu_button_background_color"];
		$font_button =  $data_homepage[0]["navigasi_menu_button_font_color"];


	}
	elseif (isset($menu) && $menu == 'index') {

		$status = '1';

		// Footer
		$query_data_feature = "SELECT footer_id, footer_category, footer_url, footer_name, footer_image FROM footer_feature WHERE status = ? ORDER BY position";

		$params = array("s" , $status);

		$data_feature = queryReadAll($query_data_feature,$params);

		// Homepage
		$query_data_homepage = "SELECT * FROM revenue WHERE ((active_date <= DATE(NOW()) AND expire_date >= DATE(NOW())) AND status = ?) ORDER BY position";

		$params = array("s" , $status);

		$data_homepage = queryReadAll($query_data_homepage,$params);

		if (empty($data_homepage) || empty($data_feature)) {
	    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
	    	exit;
		}
	}
	else
	{
		$status = '1';

		// Footer
		$query_data_feature = "SELECT footer_id, footer_category, footer_url, footer_name, footer_image FROM footer_feature WHERE status = ? ORDER BY position";

		$params = array("s" , $status);

		$data_feature = queryReadAll($query_data_feature, $params);

		// Homepage
		$query_data_homepage = "SELECT revenue_title_color, revenue_paragraph_color, revenue_button_background_color, revenue_button_font_color, revenue_image_bg_main, revenue_image_bg_side, revenue_name FROM revenue WHERE revenue_id = ?";

		$params = array("s" , $revenue);

		$data_homepage = queryReadAll($query_data_homepage, $params);
		
		if (empty($data_homepage) || empty($data_feature)) {
	    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
	    	exit;
		}

		$title_color = $data_homepage[0]["revenue_title_color"];
		$paragraph_color = $data_homepage[0]["revenue_paragraph_color"];
		$button_color = $data_homepage[0]["revenue_button_background_color"];
		$font_color = $data_homepage[0]["revenue_button_font_color"];
		$main_background = $data_homepage[0]["revenue_image_bg_main"];
		$sidebar_background = $data_homepage[0]["revenue_image_bg_side"];


	}
?>

<!DOCTYPE html>
<html>
<!-- Global site tag (gtag.js) - Google Analytics -->
<!-- <script async src="https://www.googletagmanager.com/gtag/js?id=UA-143276500-1"></script> -->
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-143276500-1');
</script> 

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@8/dist/sweetalert2.all.min.js"></script>

<head>
	<?php if (isset($menu) && $menu == 'index'): ?>
		<title>I-MEC</title>
	<?php elseif(isset($menu) && $menu == 'upload-page'): ?>
		<title>I-MEC - Upload Data</title>
	<?php elseif(isset($menu) && $menu == 'navbar'): ?>
		<title>I-MEC - <?= $data_homepage[0]["navigasi_menu_name"] ?></title>
	<?php elseif(isset($menu) && $menu == 'kontak-kami'): ?>
		<title>I-MEC - Kontak Kami</title>	
	<?php else: ?>
		<title>I-MEC - <?= $data_homepage[0]["revenue_name"] ?></title>
	<?php endif ?>
	
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

	<style>

		.floating_label label {
			color: <?= $paragraph_color ?>;
		}
		
		.floating_label input {
			color: <?= $paragraph_color ?>;
		}

		.floating_label input:valid ~ label,
		.floating_label input:focus ~ label {
			color: <?= $title_color ?>;
			
		}

		.floating_label input:valid,
		.floating_label input:focus {
			border-bottom: 2px solid <?= $title_color ?>;
		}

		.floating_label input:read-only ~ label{
			color: #444444;
		}

		.floating_label input:read-only{
			border-bottom: 2px solid #444444;
		}

		.floating_label textarea {
			color: <?= $paragraph_color ?>;
		}

		.floating_label textarea:valid ~ label,
		.floating_label textarea:focus ~ label {
			color: <?= $title_color ?>;
			
		}

		.floating_label textarea:valid,
		.floating_label textarea:focus {
			border-bottom: 2px solid <?= $title_color ?>;
		}

		.floating_label textarea:read-only ~ label{
			color: #444444;
		}

		.floating_label textarea:read-only{
			border-bottom: 2px solid #444444;
		}

	  @media (max-width: 725px) {

	  	.content-lv2 .sidebar {
	  		background-image: url('<?= $background_image_link.$sidebar_background ?>');
			-webkit-background-size: cover;
			-moz-background-size: cover;
			-o-background-size: cover;
			background-size: cover;
	  		background-repeat: no-repeat;
	  		background-position: center center;
	  	}
	  }

		.content-lv2 .sidebar ul li a {
			color: <?= $paragraph_color ?>;
		}

		.content-lv2 .sidebar ul li a:hover {
			color: <?= $title_color ?>;
		}

		.content-lv2 .sidebar ul li a.active_navbar {
			color: <?=$title_color ?>;
		}
		
	</style>

	<script defer src="https://use.fontawesome.com/releases/v5.0.13/js/solid.js" integrity="sha384-tzzSw1/Vo+0N5UhStP3bvwWPq+uvzCMfrN1fEFe+xBmv1C/AtVX5K0uZtmcHitFZ" crossorigin="anonymous"></script>
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/fontawesome.js" integrity="sha384-6OIrr52G08NpOFSZdxxz1xdNSndlD4vdcf/q2myIUVO0VsqaGHJsB0RaBE01VTOY" crossorigin="anonymous"></script>
	<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
