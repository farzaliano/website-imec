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
    
	$revenue = "3";

	// Link
	$footer_image_social_link = "img/footer/social/";
	$footer_image_app_link = "img/footer/app/";
	$background_image_link = "img/navigasi_menu/";
	$image_link = "img/berita-baru/";
	$loading_link = "img/loading/";
	$ads_link = "img/iklan/";
	$navigasi_logo = "img/";
	$link_info_lengkap = 'informasi-berita';
	$logo_link = "";
	$menu = "navbar";

	// News
	$status = '1';

	$query_data_news = "SELECT * FROM latest_news WHERE status = ? AND (latest_news_post_date <=  NOW() AND expire_date >=  DATE(NOW())) ORDER BY latest_news_post_date DESC;";

	$params = array("s" , $status);

	$data_news = queryReadAll($query_data_news,$params);

	if (empty($data_news)) {
    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}

	// Content
	$content_category = 'berita_baru';
	$query_content_title = "SELECT content_id, content_name FROM content WHERE category = ?";

	$params = array("s" , $content_category);

	$content_title = queryReadAll($query_content_title,$params);

	if (empty($content_title)) {
    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}

	$content_index = 0;
?>

<?php include 'template_header.php' ?>

	<link rel="stylesheet" href="css/bootstrap/bootstrap.min.css">
	<link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
	<link rel="stylesheet" href="css/web/sidebar.css">
	<link rel="stylesheet" href="css/web/navigation.css">
	<link rel="stylesheet" href="css/web/footer.css">
	<link rel="stylesheet" href="css/web/index.css">
	<link rel="stylesheet" href="css/web/berita-baru.css">
	<link rel="stylesheet" href="css/web/table.css">
	<link rel="stylesheet" href="css/web/loading.css">
	<link rel="stylesheet" href="css/web/iklan.css">
	<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>

<?php include 'template_navbar.php' ?>

	<div class="content-lv2 px-3">
			<div class="container justify-content-center py-5">
				<div class="row ">
					<div class="col mb-5 text-center">
						<label 	   class="editableLabel h1" 
								   style="font-weight:bold; text-transform: uppercase; color: <?= $title_color ?>" 
								   id="content<?= $content_index ?>" 
								   contentID=<?= $content_title[0]["content_id"] ?> 
								   for="content<?= $content_index ?>_input"><?= $content_title[0]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit Heading]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
								<?php $content_index++; ?>
					</div>
				</div>
				<?php if (empty($data_news)): ?>
					<h3 style="text-align: center; color: <?= $paragraph_color ?>">Tidak Ada Berita Baru</h3>
				<?php else: ?>
					<?php foreach ($data_news as $row): ?>
					<div class="row px-4 py-5 mb-5 rounded" style="background-color: <?= $row['latest_news_background_color'] ?>;">
						<div class="col-lg-5 align-center justify-content-center">
							<?php if ($row["latest_news_image"] != ""): ?>
								<img class="img-fluid w-100 img-subtitle" src="<?= $image_link.$row["latest_news_image"] ?>">
							<?php endif ?>
						</div>
						<div class="col-lg-7 subtitle">
							<h2 style="font-weight: bold; color: <?= $title_color ?>"><?= $row["latest_news_title"] ?></h2>
							<!-- <h5 style="color: <?= $title_color ?>"><?= date("l d F Y, H:i", strtotime($row["latest_news_post_date"])) ?></h5> -->
							<div class="pt-3 pb-5 text-center" style="color: <?= $paragraph_color ?>"><?= $row["latest_news_subtitle"] ?></div>
							<a id="sidemenucapt<?= $content_index ?>" contentID=<?= $content_title[1]["content_id"] ?>  for="sidemenucapt<?= $content_index ?>_input" href="<?= $link_info_lengkap ?>?b=<?= $row["latest_news_id"] ?>"class="button btn btn-primary float-right" 
							style="text-transform:capitalize; background-color: <?= $main_button ?>; color: <?= $font_button ?>;"><?= $content_title[1]["content_name"] ?></a>
							<input spanCaptionID="sidemenucapt<?= $content_index ?>" value="" type="text" id="sidemenucapt<?= $content_index ?>_input" name="sidemenucapt<?= $content_index ?>_input" class="blur" maxlength="100" onfocusout="changeLabelCaption($('#sidemenucapt<?= $content_index ?>').attr('contentID'),$('#sidemenucapt<?= $content_index ?>').text())" style="display: none">
							<span class="editableLabel2" forLabel="sidemenucapt<?= $content_index ?>" for="sidemenucapt<?= $content_index ?>_input" style="color: blue; display: none;cursor:  pointer;">
								<u class="ml-2 float-right">[Edit]</u>
							</span>
							<?php $content_index++; ?>
						</div>
					</div>	
					<?php endforeach ?>
				<?php endif ?>
			</div>
	</div>

	<?php include 'template_footer.php'; ?>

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