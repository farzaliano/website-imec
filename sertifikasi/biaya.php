<?php 
	session_start();
	require '../function/dbc.php';
	require '../function/query.php';

	// Maintenance
	$query_data_maintenance = "SELECT status FROM maintenance";
	$data_maintenance = query($query_data_maintenance);

    if($data_maintenance[0]['status'] == '1' && !isset($_SESSION["bypass"]))
    {
        header("Location: ../maintenance_page");
        exit;
    }

    $status = '1';

	$revenue = 1;

	// Link
	$footer_image_social_link = "../img/footer/social/";
	$footer_image_app_link = "../img/footer/app/";
	// $background_image_link = "../img/revenue/background-lv2/";
	$biaya_link = "../img/pricing/";
	$loading_link = "../img/loading/";
	$ads_link = "../img/iklan/";
	$registrasi_link = "../pendaftaran";
	$navigasi_logo = "../img/";
	$logo_link = "../";

	// Program Pelatihan Link
	$revenue1 = 2;

	$query_side_menu_order1 = "SELECT side_menu_url FROM side_menu WHERE revenue_id = ? ORDER BY position";

	$params = array("i" , $revenue1);

	$data_menu_order1 = queryReadAll($query_side_menu_order1,$params);

	$pelatihan_link ="../program-pelatihan/".$data_menu_order1[0]["side_menu_url"];
	
	// Content
	$side_menu_id = 8;

	$query_content_title = "SELECT content_id, content_name FROM content WHERE side_menu_id = ?";

	$params = array("i" , $side_menu_id);

	$content_title = queryReadAll($query_content_title,$params);

	if (empty($content_title)) {
    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}

	$content_index = 0;

	// Side menu order Judul + position
	$query_side_menu_order = "SELECT side_menu_name, position FROM side_menu WHERE revenue_id = ? AND side_menu_id = ?  ORDER BY position";

	$params = array("ii" ,$revenue ,$side_menu_id);

	$data_menu_order = queryReadAll($query_side_menu_order,$params);

	if (empty($data_menu_order)) {
    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}

	$side_menu_order = $data_menu_order[0]["position"];

	// Biaya 
	$query_data_biaya = "SELECT file_id, biaya_id, biaya_category, biaya_cover, biaya_id, biaya_category, biaya_image FROM biaya WHERE (active_date <= DATE(NOW()) AND expire_date >= DATE(NOW())) AND status = ? ORDER BY position";

	$params = array("s" , $status);

	$data_biaya = queryReadAll($query_data_biaya,$params);

	// File 
	$query_data_file = "SELECT l.file_id, file_url FROM biaya t join file l on t.file_id = l.file_id";
	$data_file = query($query_data_file);
?>

<?php include '../template_header.php' ?>

	<link rel="stylesheet" href="../css/bootstrap/bootstrap.min.css">
	<link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
	<link rel="stylesheet" href="../css/web/sidebar.css">
	<link rel="stylesheet" href="../css/web/navigation.css">
	<link rel="stylesheet" href="../css/web/footer.css">
	<link rel="stylesheet" href="../css/web/index.css">
	<link rel="stylesheet" href="../css/web/biaya.css">
	<link rel="stylesheet" href="../css/web/overlay-image.css">
	<link rel="stylesheet" href="../css/web/loading.css">
	<link rel="stylesheet" href="../css/web/iklan.css">
	<link rel="stylesheet" href="../css/animate.min.css">
	<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

	<style>
body {
    margin: 0;
    background: black;
}

.bg-aurora {
    position: fixed;
    inset: 0;
    z-index: -1;

    background:
        /* Glow kiri memanjang */
        radial-gradient(
            1000px 400px at 20% 10%,
            rgba(61, 0, 104, 0.9),
            rgba(60, 0, 80, 0.1) 70%,
            transparent 100%
        ),

        /* Glow kanan memanjang */
        radial-gradient(
            900px 450px at 85% 10%,
           rgba(61, 0, 104, 0.9),
            rgba(60, 0, 80, 0.1) 70%,
            transparent 100%
        ),

        /* Garis diagonal tajam */
        linear-gradient(
            155deg,
           rgba(61, 0, 104, 0.9),
            rgba(200, 0, 255, 0.35) 5%,
            rgba(0, 0, 0, 0) 15%
        ),

        /* Fade hitam bawah */
        linear-gradient(
            180deg,
            transparent 40%,
            black 90%
        );

    filter: blur(35px);
    animation: auroraMove 12s ease-in-out infinite alternate;
}
	</style>
</head>

<?php include '../template_navbar.php' ?>
<div class="bg-aurora"></div>
	<div class="content-lv2">
		
		<?php include '../template_sidebar_sertifikasi.php' ?>

		<div class="column content">
				 <div>
				 	<label data-aos="fade-down" 
					   data-aos-duration="2500" 
					   class="editableLabel h2 mb-5" 
					   style="color:<?=$title_color;?>; font-weight: 
					   bold; text-transform: uppercase;" 
					   id="content<?= $content_index ?>" 
					   contentID=<?= $content_title[0]["content_id"] ?> 
					   for="content<?= $content_index ?>_input"><?= $content_title[0]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
					<?php $content_index++; ?>
				 </div>
				 <div>
				 	<label data-aos="fade-right" 
					   data-aos-duration="3000" 
					   class="editableLabel h3 mb-3" 
					   style="color:<?=$title_color;?>; font-weight: 
					   bold; text-transform: uppercase;" 
					   id="content<?= $content_index ?>" 
					   contentID=<?= $content_title[1]["content_id"] ?> 
					   for="content<?= $content_index ?>_input"><?= $content_title[1]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
					<?php $content_index++; ?>
				 </div>
			<?php $delay = 1000; ?>
			<div class="grid-layout">
			<?php foreach ($data_biaya as $row): ?>
    			<div class="box mx-3 grid-item">
    				<a href="#<?=$row["biaya_id"] ?>">
    					<div class="overlay-image-box text-center pt-2">
    						<h3 class="text-center" style="color: <?= $title_color ?>; font-weight: bold; text-transform: uppercase;"><?=$row["biaya_category"] ?></h3>
    						<!--<div class="border-animation" style=" border-bottom: 2px solid <?= $title_color ?>;"></div>-->
    					</div>
    
    					<div class="image-box">	
    						<img data-aos="fade-down" 
    							 data-aos-duration="<?= $delay ?>"src="<?= $biaya_link.$row["biaya_cover"]?>" class="img-fluid">
    					</div>
    				</a>
    				<div id="<?=$row["biaya_id"] ?>" class="overlay-image">
    					
    					<a href="#" class="btn btn-danger">x close</a>
    					<img id="image-target" alt="price for <?= $row["biaya_category"] ?>" src="<?= $biaya_link.$row["biaya_image"]?>">
    
    		    	<?php foreach ($data_file as $file): ?>
    			    	<?php if ($file['file_id'] == $row['file_id'] ): ?>
    			    		<?php if ($file['file_url'] != ""): ?>
    			    			<a class="btn btn-primary mt-5 mr-4 float-right" target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/".$file['file_url'] ?>" download style="text-transform: capitalize;">Download <?= $row["biaya_category"] ?></a>	
    			    		<?php endif ?>
    			    	<?php endif ?>
    		    	<?php endforeach ?>
    				</div>
    			</div>  
			<?php $delay += 500; ?>
			<?php endforeach ?>
			</div>
		</div>
	</div>
</div>

	<?php include '../template_footer.php'; ?>

    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/bootstrap/bootstrap.min.js"></script>
    <script src="../js/web/navigation.js"></script>
    <script src="../js/web/sidebar.js"></script>
    <script src="../js/web/sertifikasi/biaya.js"></script>
    <script src="../js/web/close-overlay.js"></script>
    <script src="../js/web/iklan.js"></script>
    <script src="../js/web/index.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js" integrity="sha256-VazP97ZCwtekAsvgPBSUwPFKdrwD3unUfSGVYrahUqU=" crossorigin="anonymous"></script>
    <script>
	  AOS.init({ once: true, disable: 'mobile' });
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
			// $('span[class=span-caption]')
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
			"use strict";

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

			$.post("../function/side_menu/updateSideMenuDetails.php", 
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

			$.post("../function/content/updateContentDetails.php", 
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

		$('#btn_side_menu_order').show();

		function GetSideMenuOrder(id)
		{

			var revenue_id = id;
			$.post("../function/side_menu/readSideMenuOrder.php", 
			{
				revenue_id: revenue_id,
			},function(data){
				$("#buttonSideMenuOrder").html(data);
				$("#sort_modal_sideMenu	").modal("show");
			});
		}	
		</script>
	<?php } ?>
</body>
</html>