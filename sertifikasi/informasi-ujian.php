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

	if (isset($_POST["id"])) {
		$genre_id = $_POST["id"];

		// Instrument
		$query_data_instrument = "SELECT instrument_id, instrument_name, instrument_image FROM instrument WHERE genre_id = ? AND status = ? ORDER BY position";

		$params = array("is" , $genre_id, $status);

		$data_instrument = queryReadAll($query_data_instrument,$params);

		$image_link = "../img/instrument/";	

		// Grade Map
		$query_data_grade_map = "SELECT exam_name, coords FROM grade_map g join exam e on g.exam_id = e.exam_id WHERE genre_id = ?";

		$params = array("i" , $genre_id);

		$data_grade_map = queryReadAll($query_data_grade_map,$params);
	}
	
	$revenue = 1;

	// Genre
	$query_data_genre = "SELECT genre_image, genre_id, button_name, genre_name, genre_info FROM genre WHERE status = ? ORDER BY position";

	$params = array("s" , $status);

	$data_genre = queryReadAll($query_data_genre,$params);

	if (empty($data_genre)) {
    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}

	// Link
	$footer_image_social_link = "../img/footer/social/";
	$footer_image_app_link = "../img/footer/app/";
	// $background_image_link = "../img/revenue/background-lv2/";
	$syllabus_link = "syllabus";
	$loading_link = "../img/loading/";
	$ads_link = "../img/iklan/";
	$genre_link = "../img/genre/";
	$grade_link = "../img/grade/";
	$navigasi_logo = "../img/";
	$registrasi_link = "../pendaftaran";
	$logo_link = "../";

	// Program Pelatihan Link
	$revenue1 = 2;

	$query_side_menu_order1 = "SELECT side_menu_url FROM side_menu WHERE revenue_id = ? ORDER BY position";

	$params = array("i" , $revenue1);

	$data_menu_order1 = queryReadAll($query_side_menu_order1,$params);

	$pelatihan_link ="../program-pelatihan/".$data_menu_order1[0]["side_menu_url"];

	// Content
	$side_menu_id = 1;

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
?>

<?php include '../template_header.php' ?>

	<link rel="stylesheet" href="../css/bootstrap/bootstrap.min.css">
    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
	<link rel="stylesheet" href="../css/web/sidebar.css">
	<link rel="stylesheet" href="../css/web/navigation.css">
	<link rel="stylesheet" href="../css/web/tipesertifikasi.css">
	<link rel="stylesheet" href="../css/web/footer.css">
	<link rel="stylesheet" href="../css/web/index.css">
	<link rel="stylesheet" href="../css/web/table.css">
	<link rel="stylesheet" href="../css/web/overlay-image.css">
	<link rel="stylesheet" href="../css/web/loading.css">
	<link rel="stylesheet" href="../css/web/iklan.css">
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
            rgba(200, 0, 255, 0.9) 0%,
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

	<div class="content-lv2" >

		<?php include '../template_sidebar_sertifikasi.php' ?>
		<div class="bg-aurora"></div>

		<div class="column content">
			<div class="genre mb-5">
				<label data-aos="fade-up" 
					   data-aos-duration="2500" 
					   class="editableLabel h2 title-content mb-4 " 
					   style="color:<?=$title_color;?>; font-weight: 
					   bold; text-transform: uppercase;" 
					   id="content<?= $content_index ?>" 
					   contentID=<?= $content_title[0]["content_id"] ?> 
					   for="content<?= $content_index ?>_input"><?= $content_title[0]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
					<?php $content_index++; ?>

				<div class="row mb-5">
					<?php $delay = 1000; ?>
					<?php foreach ($data_genre as $row): ?>
						<?php if ($row["genre_image"] == ""): ?>
				   		<div data-aos="fade-up" 
							 data-aos-duration="<?= $delay ?>" class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
				   				<button id="<?= $row['genre_id'] ?>" type="submit" name="submit" class="btn btn-primary genre-button btn-block mt-3" onclick="readRecordInstrument(<?=$row['genre_id'] ?>); return false;"><?= $row["button_name"] ?></button>
				    	</div>		
				    	<?php else: ?>
				    		<div data-aos="fade-up" 
							 data-aos-duration="<?= $delay ?>" id="<?= $row['genre_id'] ?>" class="genreBox">
								<a href="#instrument" style="color: <?= $paragraph_color ?>" id="<?= $row['genre_id'] ?>" class="btn-block mt-3 button-submit" onclick="readRecordInstrument(<?=$row['genre_id'] ?>); return false;">
									<div class="imageBox">
										<img  src="<?= $genre_link.$row["genre_image"] ?>">
									</div>
									<div class="overlay-genre-box text-center mt-4 active_genre">
										<h5 class="text-center" style="color: <?= $paragraph_color ?>"><?= $row['genre_name'] ?></h5>
										<div class="border"></div>
									</div>
								</a>
							</div>
				    	<?php endif ?>
				    <?php $delay += 500 ?>
					<?php endforeach; ?>
				</div>

				<?php $delay1 = 1000; ?>
				<?php $delay2 = 1500; ?>
				<?php foreach ($data_genre as $row): ?>
					<?php if ($row["genre_info"] != ""): ?>
					<div class="row mt-3">
						<div data-aos="fade-down" 
							  data-aos-duration="<?= $delay1 ?>" class="col-sm-12 col-xs-12 col-md-12 col-lg-12">
							<h3 class="title-content mb-4" style="color:<?=$title_color;?>;; font-weight: bold; text-transform: uppercase;"><?= $row["button_name"] ?></h3>
					    </div>
						<div class="pl-3" data-aos="fade-up" 
							 data-aos-duration="<?= $delay2 ?>" class="col-sm-12 col-xs-12 col-md-12 col-lg-12">
							<div style="color:<?=$paragraph_color;?>;"><?= $row["genre_info"] ?></div>
					    </div>
					</div>
					<?php endif ?>
				<?php $delay1 += 500 ?>
				<?php $delay2 += 500 ?>
			    <?php endforeach; ?>
			</div>

			<div id="instrument" class="intrument mb-5">
				<div id="instrument_text">
					<label data-aos="fade-up" 
					   data-aos-duration="2500" 
					   class="editableLabel h2 title-content mb-4 " 
					   style="color:<?=$title_color;?>; font-weight: 
					   bold; text-transform: uppercase;" 
					   id="content<?= $content_index ?>" 
					   contentID=<?= $content_title[1]["content_id"] ?> 
					   for="content<?= $content_index ?>_input"><?= $content_title[1]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
					<?php $content_index++; ?>
				</div>

				<h3 data-aos="fade-right" 
					data-aos-duration="2500" id="instrument-genre-text" class="mb-3" style="color:<?=$paragraph_color;?>; font-weight: bold; text-transform: uppercase;"></h3>
				<div class="flex-instrument">
					<?php if (isset($_POST["id"])): ?>
					<?php $delay3 = 0; ?>
					<?php $delay4 = 500; ?>
					<?php foreach ($data_instrument as $row): ?>
					<div class="box text-center">
						<a href="#grades" onclick="readRecordGrades(<?= $genre_id ?>, <?= $row['instrument_id'] ?>);">
							<div data-aos="fade-down" 
					 			 data-aos-duration="<?= $delay3 ?>" class="overlay-image-box text-center pt-2">
							</div>
							<div data-aos="fade-up" 
					 			 data-aos-duration="<?= $delay4 ?>" class="overlay-text-box text-center pt-2">
								<h5 class="instrument-txt text-center mx-1" style="font-weight: bold; color: <?= $title_color ?>"><?= $row['instrument_name'] ?></h5>
							</div>
							<div data-aos="fade-down" 
					 			 data-aos-duration="<?= $delay3 ?>" class="imageBox">
								<img id="<?= $row['instrument_id'] ?>" src="<?= $image_link.$row['instrument_image'] ?>">
							</div>
						</a>
					</div>
					<?php $delay3 += 500; ?>
					<?php $delay4 += 500; ?>
					<?php endforeach; ?>
					<?php endif ?>
				</div>
			</div>

			<div id="grades" class="grades mb-5" style="visibility: hidden;">
				<div class="flex-grades">

					<div class="box" id="grade-display-phone">
						<h2 style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;">Grade</h2>
						<div class="imageBox">
							<a href="#Grade-Exam">
								<div>
									<img src="<?=$grade_link?>grades.jpg" alt="Grades" usemap="#gradesMap">
								</div>
							</a>
							<div id="Grade-Exam" class="overlay-image">
								<a href="#grade-display-phone" class="btn btn-danger">x close</a>
								<div>
									<img src="<?=$grade_link?>grades.jpg" alt="Grades" usemap="#gradesMap">
								</div>
							</div>
						</div>

						<div class="syllabus-grade">
							<label  class="editableLabel h2 title-content mb-4 mt-4" 
								  style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;" 
								   id="content<?= $content_index ?>" 
								   contentID=<?= $content_title[5]["content_id"] ?> 
								   for="content<?= $content_index ?>_input"><?= $content_title[5]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mt-4" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
								<?php $content_index++; ?>

							  	<select class="form-control" id="cmbGrade" name="cmbGrade" >
								   <option value="0">Pilih Level</option>
								   <?php if (isset($data_grade_map)): ?>
									   <?php foreach ($data_grade_map as $row): ?>
									   		<option value="<?= $row["exam_name"] ?>"><?= $row["exam_name"] ?></option>
									   <?php endforeach ?>
								   <?php endif ?>
								</select>
						</div>

						<div class="syllabus-grade">
							<div class="container-fluid mt-4">
								<div class="row justify-content-center">
									<div class="col-sm-12 col-xs-12 col-md-12 col-lg-4">
										<a style="color: white" onclick="readRecordSyllabus($('#cmbGrade').val()); return false;" class="btn btn-primary btn-block mt-3">Lihat Syllabus</a>
								    </div>
								</div>
							</div>
					   </div>
					</div>

					<div class="box" id="grade-display-desktop">
						<label data-aos="fade-up" 
					   data-aos-duration="2500" 
					   class="editableLabel h2 title-content mb-4 " 
					   style="color:<?=$title_color;?>; font-weight: 
					   bold; text-transform: uppercase;" 
					   id="content<?= $content_index ?>" 
					   contentID=<?= $content_title[2]["content_id"] ?> 
					   for="content<?= $content_index ?>_input"><?= $content_title[2]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

					   <?php $content_index++; ?>

						<div id="imageBox" class="imageBox">
							<div>
								<img src="<?=$grade_link?>grades.jpg" alt="Grades" usemap="#gradesMap">
							</div>
							<map name="gradesMap">
							 <?php if (isset($data_grade_map)): ?>
								  <?php foreach ($data_grade_map as $row): ?>
								  	<area shape="rect" id="<?= $row["exam_name"] ?>" coords="<?= $row["coords"] ?>" title="<?= $row["exam_name"] ?>" onclick="readRecordSyllabus('<?= $row["exam_name"] ?>');">
								  <?php endforeach ?>
							 <?php endif ?>
							</map>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<?php include '../template_footer.php'; ?>

    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/bootstrap/bootstrap.min.js"></script>
    <script src="../js/rwdImage/jquery.rwdImageMaps.min.js"></script>
    <script src="../js/web/navigation.js"></script>
    <script src="../js/web/sidebar.js"></script>
    <script src="../js/web/sertifikasi/tipesertifikasi.js"></script>
    <script src="../js/web/close-overlay.js"></script>
    <script src="../js/web/iklan.js"></script>
    <script src="../js/web/index.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
	  AOS.init({ once: true, disable: 'mobile' });

      $( document ).ready(function() {
          $.getScript('../js/web/ckeditor-settings.js');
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


