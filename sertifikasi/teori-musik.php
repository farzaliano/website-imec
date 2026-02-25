</html>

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

	$revenue = 1;

	// Link
	$footer_image_social_link = "../img/footer/social/";
	$footer_image_app_link = "../img/footer/app/";
	// $background_image_link = "../img/revenue/background-lv2/";
	$syllabus_link = "syllabus";
	$loading_link = "../img/loading/";
	$ads_link = "../img/iklan/";
	$registrasi_link = "../pendaftaran";
	$navigasi_logo = "../img/";
	$grade_link = "../img/grade/";
	$logo_link = "../";

	// Program Pelatihan Link
	$revenue1 = 2;

	$query_side_menu_order1 = "SELECT side_menu_url FROM side_menu WHERE revenue_id = ? ORDER BY position";

	$params = array("i" , $revenue1);

	$data_menu_order1 = queryReadAll($query_side_menu_order1,$params);

	$pelatihan_link ="../program-pelatihan/".$data_menu_order1[0]["side_menu_url"];

	// Content
	$side_menu_id = 2;

	$query_content_title = "SELECT content_id, content_name FROM content WHERE side_menu_id = ?";

	$params = array("i" , $side_menu_id);

	$content_title = queryReadAll($query_content_title,$params);

	if (empty($content_title)) {
    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}

	$content_index = 0;

	// Teori musik
	$query_grade_map_image = "SELECT teori_musik_image FROM teori_musik_grade_map";
	$grade_map_image = query($query_grade_map_image);

	$query_grade_map = "SELECT coords, exam_name, exam_name FROM teori_musik_grade_map t join teori_musik_grade_map_detail d on t.teori_musik_id = d.teori_musik_grade_map_id join exam e on e.exam_id = d.exam_id ORDER BY d.exam_id DESC";
	$grade_map = query($query_grade_map);

	$query_exam = "SELECT exam_name FROM exam";
	$exam = query($query_exam);

	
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
	<link rel="stylesheet" href="../css/web/loading.css">
	<link rel="stylesheet" href="../css/web/overlay-image.css">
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

	<div class="content-lv2">

		<?php include '../template_sidebar_sertifikasi.php' ?>
		<div class="bg-aurora"></div>

		<div class="column content">
			<div id="grades" class="grades">
				<label data-aos="fade-down" 
					   data-aos-duration="2500"  
					   class="editableLabel h2 title-content mb-4 " 
					   style="color:<?=$title_color;?>; font-weight: 
					   bold; text-transform: uppercase;" 
					   id="content<?= $content_index ?>" 
					   contentID=<?= $content_title[0]["content_id"] ?> 
					   for="content<?= $content_index ?>_input"><?= $content_title[0]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mb-4" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
				<?php $content_index++; ?>

				<div class="flex-grades">
					<div class="box" id="grade-display-phone">
						<div class="imageBox">
							<a href="#Grade-Exam">
								<img src="../img/grade/grades.jpg">
							</a>
							<div id="Grade-Exam" class="overlay-image">
								<a href="#syllabus-grade" class="btn btn-danger">x close</a>
								<img id="image-target" src="../img/grade/grades.jpg">
							</div>
						</div>

						<div class="syllabus-grade">
							<label class="editableLabel h2 mt-4" 
							   style="color:<?=$title_color;?>; font-weight: 
							   bold; text-transform: uppercase;" 
							   id="content<?= $content_index ?>" 
							   contentID=<?= $content_title[3]["content_id"] ?> 
							   for="content<?= $content_index ?>_input"><?= $content_title[3]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mt-4" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

							<?php $content_index++; ?>

							<form action="<?= $syllabus_link ?>" method="GET">
								<div class="syllabus-grade">
									<select class="form-control" id="name" name="name" >
										<option value="0">Pilih Level</option>
										<?php foreach ($exam as $row): ?>						   
									    <option value="<?=$row["exam_name"] ?>"><?=$row["exam_name"] ?></option>
										<?php endforeach ?>
									</select>
								</div>

								<div class="container-fluid mt-4">
									<div class="row justify-content-center">
									    <?php if (isset($_SESSION["bypass"])): ?>
										    <div class="col-sm-12 col-xs-12 col-md-12 col-lg-4">
												<button type="submit" class="btn btn-primary btn-block mt-3" style="text-transform: capitalize;"><label  
												   class="editableLabel btn-primary"
												   style="margin-bottom: 0"
												   id="content<?= $content_index ?>" 
												   contentID=<?= $content_title[1]["content_id"] ?> 
												   for="content<?= $content_index ?>_input"><?= $content_title[2]["content_name"] ?></label></button>
												   <span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mt-2" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
								   				<?php $content_index++; ?>
										    </div>	
									    <?php else: ?>
									    	<button type="submit" class="btn btn-primary btn-block mt-3" style="text-transform: capitalize;"><?= $content_title[2]["content_name"] ?></button>
									    <?php endif; ?>					
									</div>
								</div>
							</form>
						</div>
					</div>

					<div class="box" id="grade-display-desktop">
						<div class="imageBox">
							<img src="<?= $grade_link . $grade_map_image[0]["teori_musik_image"] ?>" alt="Grades" usemap="#gradesMap">
							<map name="gradesMap">

							  <?php foreach ($grade_map as $row): ?>
							  		<area shape="rect" coords="<?= $row["coords"] ?>" href="<?= $syllabus_link ?>?name=<?= $row["exam_name"] ?>" title="<?= $row["exam_name"] ?>">
							  <?php endforeach ?>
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
    <script src="../js/web/sertifikasi/teori-musik.js"></script>
    <script src="../js/web/close-overlay.js"></script>  
    <script src="../js/web/iklan.js"></script>
    <script src="../js/web/index.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js" integrity="sha256-VazP97ZCwtekAsvgPBSUwPFKdrwD3unUfSGVYrahUqU=" crossorigin="anonymous"></script>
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




