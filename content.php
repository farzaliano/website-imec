<?php 
	session_start();
	require 'function/dbc.php';
	require 'function/query.php';
    
	// Maintenance
	$query_data_maintenance = "SELECT status FROM maintenance";
	$data_maintenance = query($query_data_maintenance);

    if($data_maintenance[0]['status'] == '1'  && !isset($_SESSION["bypass"]))
    {
        header("Location: maintenance_page");
        exit;
    }

	if(!isset($_GET['rid']) && !isset($_GET['nid']) && !isset($_GET['fid']))
	{
		header("Location: index");
	   	exit;
	}
    
	if (isset($_GET['rid'])) {
		$query_data_check_id = "SELECT revenue_id FROM revenue";
		$data_check_id = query($query_data_check_id);

		foreach ($data_check_id as $row) {
			if (password_verify($row['revenue_id'], $_GET['rid'])) {
				$rid = $row['revenue_id'];
				$_SESSION['dynamic_content_revenue'] = $rid;
				unset($_SESSION['dynamic_content_navigasi']);
				unset($_SESSION['dynamic_content_footer']);
			}
		}
	}

	if(isset($_GET['nid']))
	{
		$query_data_check_id = "SELECT navigasi_menu_id FROM navigasi_menu";
		$data_check_id = query($query_data_check_id);

		foreach ($data_check_id as $row) {
			if (password_verify($row['navigasi_menu_id'], $_GET['nid'])) {
				$nid = $row['navigasi_menu_id'];
				$_SESSION['dynamic_content_navigasi'] = $nid;
				unset($_SESSION['dynamic_content_revenue']);
				unset($_SESSION['dynamic_content_footer']);
			}
		}
	}

	if(isset($_GET['fid']))
	{
		$query_data_check_id = "SELECT footer_id FROM footer_feature";
		$data_check_id = query($query_data_check_id);

		foreach ($data_check_id as $row) {
			if (password_verify($row['footer_id'], $_GET['fid'])) {
				$fid = $row['footer_id'];
				$_SESSION['dynamic_content_footer'] = $fid;
				unset($_SESSION['dynamic_content_revenue']);
				unset($_SESSION['dynamic_content_navigasi']);
			}
		}
	}

	if (isset($_SESSION['dynamic_content_revenue'])) {
		$revenue = $_SESSION['dynamic_content_revenue'];

		if ($revenue < 6) {
	        header("Location: error");
	        exit;
		}

		// Data Homepage
		$query_data_homepage = "SELECT revenue_title_color, revenue_paragraph_color, revenue_button_background_color, revenue_button_font_color, revenue_image_bg_main, revenue_image_bg_side, revenue_name FROM revenue WHERE revenue_id = ?";

		$params = array("s" , $revenue);

		$data_homepage = queryReadAll($query_data_homepage,$params);

		if (!empty($data_homepage)) {
			$title_color = $data_homepage[0]["revenue_title_color"];
			$paragraph_color = $data_homepage[0]["revenue_paragraph_color"];

			$button_color = $data_homepage[0]["revenue_button_background_color"];
			$font_color = $data_homepage[0]["revenue_button_font_color"];

			$main_background = $data_homepage[0]["revenue_image_bg_main"];
			$sidebar_background = $data_homepage[0]["revenue_image_bg_side"];
		}
		else
		{
	        header("Location: error");
	        exit;
		}

		// Content
		$status = '1';

		$query_data_dynamic_content = "SELECT * FROM dynamic_content_revenue WHERE id = ? AND ((active_date <= DATE(NOW()) AND expire_date >= DATE(NOW())) AND status = ?) ORDER BY position";

		$params = array("ss" , $revenue, $status);

		$data_dynamic_content = queryReadAll($query_data_dynamic_content,$params);

		$background_image_link = "img/revenue/background-lv2/";
	}

	if (isset($_SESSION['dynamic_content_navigasi'])) {

		$revenue = $_SESSION['dynamic_content_navigasi'];

		// Data Homepage
		$query_data_homepage = "SELECT navigasi_menu_name, navigasi_menu_title_color, navigasi_menu_paragraph_color, navigasi_menu_background, navigasi_menu_side_background, navigasi_menu_button_background_color, navigasi_menu_button_font_color FROM navigasi_menu WHERE navigasi_menu_id = ?";

		$params = array("s" , $revenue);

		$data_homepage = queryReadAll($query_data_homepage,$params);

		if (!empty($data_homepage)) {
			$title_color = $data_homepage[0]["navigasi_menu_title_color"];
			$paragraph_color = $data_homepage[0]["navigasi_menu_paragraph_color"];

			$background_button_color = $data_homepage[0]["navigasi_menu_button_background_color"];
			$font_button_color = $data_homepage[0]["navigasi_menu_button_font_color"];

			$main_background = $data_homepage[0]["navigasi_menu_background"];
			$sidebar_background = $data_homepage[0]["navigasi_menu_side_background"];

			// Content
			$status = '1';

			$query_data_dynamic_content = "SELECT * FROM dynamic_content_navigasi WHERE id = ? AND ((active_date <= DATE(NOW()) AND expire_date >= DATE(NOW())) AND status = ?) ORDER BY position";

			$params = array("ss" , $revenue, $status);

			$data_dynamic_content = queryReadAll($query_data_dynamic_content,$params);

			$background_image_link = "img/navigasi_menu/";
		}
		else
		{
	        header("Location: error");
	        exit;
		}
	}

	if (isset($_SESSION['dynamic_content_footer'])) {
		$revenue = $_SESSION['dynamic_content_footer'];
		$random = rand(1,5);

		// Footer
		$query_data_feature1 = "SELECT footer_name FROM footer_feature WHERE footer_id = ?";

		$params = array("s" , $revenue);

		$data_feature1 = queryReadAll($query_data_feature1,$params);

		// Homepage
		$query_data_homepage = "SELECT revenue_title_color, revenue_paragraph_color, revenue_button_background_color, revenue_button_font_color, revenue_image_bg_main, revenue_image_bg_side, revenue_name FROM revenue WHERE revenue_id = ?";

		$params = array("s" , $random);

		$data_homepage = queryReadAll($query_data_homepage,$params);

		
		if (!empty($data_homepage)) {
			$title_color = $data_homepage[0]["revenue_title_color"];
			$paragraph_color = $data_homepage[0]["revenue_paragraph_color"];

			$button_color = $data_homepage[0]["revenue_button_background_color"];
			$font_color = $data_homepage[0]["revenue_button_font_color"];

			$main_background = $data_homepage[0]["revenue_image_bg_main"];
			$sidebar_background = $data_homepage[0]["revenue_image_bg_side"];

			// Content
			$status = '1';

			$query_data_dynamic_content = "SELECT * FROM dynamic_content_footer WHERE id = ? AND ((active_date <= DATE(NOW()) AND expire_date >= DATE(NOW())) AND status = ?) ORDER BY position";

			$params = array("ss" , $revenue, $status);

			$data_dynamic_content = queryReadAll($query_data_dynamic_content,$params);

			$background_image_link = "img/revenue/background-lv2/";
		}
		else
		{
	        header("Location: error");
	        exit;
		}
	}

	// Footer
	$query_data_feature = "SELECT footer_id, footer_category, footer_url, footer_name, footer_image FROM footer_feature WHERE status = '1' ORDER BY position";
	$data_feature = query($query_data_feature);
	
	// Link
	$footer_image_social_link = "img/footer/social/";
	$footer_image_app_link = "img/footer/app/";
	$loading_link = "img/loading/";
	$ads_link = "img/iklan/";
	$navigasi_logo = "img/";
	$logo_link = "";
	$menu = "navbar";
	$content_index = 0;
?>

<!DOCTYPE html>
<html>
<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-143276500-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-143276500-1');
</script>  
<head>
	<?php if (isset($_SESSION['dynamic_content_revenue'])): ?>
		<title>I-MEC - <?= $data_homepage[0]["revenue_name"] ?></title>
	<?php endif ?>

	<?php if (isset($_SESSION['dynamic_content_navigasi'])): ?>
		<title>I-MEC - <?= $data_homepage[0]["navigasi_menu_name"] ?></title>
	<?php endif ?>

	<?php if (isset($_SESSION['dynamic_content_footer'])): ?>
		<title>I-MEC - <?= $data_feature1[0]["footer_name"] ?></title>
	<?php endif ?>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

	<link rel="stylesheet" href="css/bootstrap/bootstrap.min.css">
    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
	<link rel="stylesheet" href="css/web/navigation.css">
	<link rel="stylesheet" href="css/web/footer.css">
	<link rel="stylesheet" href="css/web/sidebar.css">
	<link rel="stylesheet" href="css/web/index.css">
	<link rel="stylesheet" href="css/web/table.css">
	<link rel="stylesheet" href="css/web/loading.css">
	<link rel="stylesheet" href="css/web/iklan.css">
	<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>

<?php include 'template_navbar.php' ?>

	<div class="content-lv2 px-3">
		<div class="container justify-content-center my-3 py-3 px-0">
		<?php foreach ($data_dynamic_content as $row): ?>
			<div class="pt-3 px-3 mb-5">
				<div class="row">
					<div class="col mb-2 text-left">
						<h1 style="font-weight: bold; color: <?= $title_color ?>"><?= $row["dynamic_content_title"] ?></h1>
					</div>
				</div>
				<div class="pt-4 pb-1 rounded">
					<div class="row text-center">
						<div class="col">
							<div style="color: <?= $paragraph_color ?>"><?= $row["dynamic_content_content"] ?></div>
						</div>
					</div>
				</div>
			</div>
		<?php endforeach ?>
		</div>
	</div>

	<?php include 'template_footer.php' ?>

    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap/bootstrap.min.js"></script>
    <script src="js/web/navigation.js"></script>
    <script src="js/web/close-overlay.js"></script>
    <script src="js/web/iklan.js"></script>
    <script src="js/web/index.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
	  AOS.init({ once: true, disable: 'mobile' });

      $( document ).ready(function() {
          $.getScript('js/web/ckeditor-settings.js');
      });
	</script>

	<?php if( isset($_SESSION["bypass"]))
{ ?>
	<script type="text/javascript">
		$('.editableLabel2').show();

		$('.editableLabel').click(function () {
			"use strict";
			$(this).hide();
			$('#' + $(this).attr('for'))
			.val($(this).text())
			.toggleClass("form-control")
			.show()
			.focus();
		});

		$('.blur').on('keyup blur', function(e) {
			if (e.keyCode != 13 && e.keyCode != null) 
			{
				return;
			}
			"use strict";
			$(this)
			.hide()
			.toggleClass("form-control");
			var myid = (this).id;
			$('#' + $(this).attr('spanCaptionID'))
			.text($(this).val())
			.show();
			$('span[for=' + myid + ']')
			.show();
		});

		$('.blur2').on('blur keyup ', function(e) {
			if (e.keyCode != 13 && e.keyCode != null) 
			{
				return;
			}
			"use strict";
			$(this)
			.hide()
			.toggleClass("form-control");
			var myid = (this).id;
			$('label[for=' + myid + ']')
			.text($(this).val())
			.show();
		});

		$('.editableLabel2').click(function () {
			$('#' + $(this).attr('forLabel')).hide();
			$('#' + $(this).attr('for'))
			.val($('#' + $(this).attr('forLabel')).text())
			.toggleClass("form-control")
			.show()
			.focus();
		});

		function changeSideMenuCaption(id, value)
		{
			$body = $("body");
			$body.addClass("loading");

			var side_menu_id = id;
			var side_menu_name = value;

			$.post("function/side_menu/updateSideMenuDetails.php", 
			{
				side_menu_id: side_menu_id,
				side_menu_name: side_menu_name,

			},
			function (data, status) {

				if (data == "success")
				{	

					alert("Success ubah data " + side_menu_name);
				
				}
				else if(data =="failed")
				{
					alert("Gagal ubah data " + side_menu_name);
				}
				$body.removeClass("loading");
			
			});
		}

		function changeLabelCaption(id, value)
		{
			$body = $("body");
			$body.addClass("loading");

			var content_id = id;
			var content_name = value;

			$.post("function/content/updateContentDetails.php", 
			{
				content_id: content_id,
				content_name: content_name,

			},
			function (data, status) {

				if (data == "success")
				{	
					alert("Success ubah data " + content_name);

				}
				else if(data =="failed")
				{
					alert("Gagal ubah data " + content_name);
				}
				$body.removeClass("loading");
			
			});
		}
		</script>
	<?php } ?>
</body>
</html>

