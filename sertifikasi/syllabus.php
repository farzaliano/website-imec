<?php  

session_start();

require '../function/dbc.php';

require '../function/query.php';



	// Maintenance

	$query_data_maintenance = "SELECT status FROM maintenance";

	$data_maintenance = query($query_data_maintenance);



    if($data_maintenance[0]['status'] == '1'  && !isset($_SESSION["bypass"]))

    {

        header("Location: ../maintenance_page");

        exit;

    }

    

	// Tipe Sertifikasi

	if (isset($_SESSION['genre_id']) && isset($_SESSION['instrument_id']) && isset($_SESSION['grade_id'])) {



		$genre_id = $_SESSION['genre_id'];

		$instrument_id = $_SESSION['instrument_id'];

		$grade_id = $_SESSION['grade_id'];



		// Genre

		$query_data_genre = "SELECT * FROM genre WHERE genre_id = ?";



		$params = array("i" , $genre_id);



		$data_genre_selected = queryReadAll($query_data_genre,$params);



		// Genre All

		$query_data_genre_all = "SELECT * FROM genre";



		// Instrument

		$query_data_instrument = "SELECT * FROM instrument WHERE instrument_id = ?";



		$params = array("i" , $instrument_id);



		$data_instrument_selected = queryReadAll($query_data_instrument,$params);



		// Category Level

		$query_data_category_level = "SELECT * FROM exam WHERE exam_name = ?";



		$params = array("s" , $grade_id);



		$data_category_level = queryReadAll($query_data_category_level,$params);



		// Grade 1-8

		if(!empty($data_category_level) && $grade_id != "ATCL" && $data_category_level[0]["exam_category"] != "diploma" && $data_category_level[0]["exam_category"] != "certificate")

		{

			$grade_name1 = "Grade 1-8";



			// Syllabus

			$query_data_syllabus = "SELECT * FROM syllabus WHERE genre_id = ? AND instrument_id = ? AND exam_id = ?";



			$params = array("iii" , $genre_id, $instrument_id, 1);



			$data_syllabus = queryReadAll($query_data_syllabus,$params);



			// File

			$exam_id = 1;



			$query_data_file = "SELECT * FROM syllabus s join exam l on s.exam_id = l.exam_id join file f on s.file_id = f.file_id WHERE genre_id = ? AND instrument_id = ? AND l.exam_id = ?";



			$params = array("iii" , $genre_id, $instrument_id, $exam_id);



			$data_file = queryReadAll($query_data_file,$params);



			// Digital

			$query_data_file_digital = "SELECT file_id_digital, file_url FROM syllabus s join exam l on s.exam_id = l.exam_id join file f on s.file_id_digital = f.file_id WHERE genre_id = ? AND instrument_id = ? AND l.exam_id = ?";



			$params_digital = array("iii" , $genre_id, $instrument_id, $exam_id);



			$data_file_digital = queryReadAll($query_data_file_digital,$params_digital);

		}

		// Diploma

		else if($data_category_level[0]["exam_category"] == "diploma")

		{

			$grade_name1 = $grade_id;



			// Syllabus

			$query_data_syllabus = "SELECT * FROM syllabus_diploma s join exam e on s.exam_id = e.exam_id where genre_id = ? AND exam_name = ? AND instrument_id = ?";



			$params = array("isi" , $genre_id, $grade_id, $instrument_id);



			$data_syllabus = queryReadAll($query_data_syllabus,$params);



			// Syllabus Header

			$query_data_syllabus_header = "SELECT DISTINCT detail_title, detail_paragraph FROM syllabus_diploma s join exam e on s.exam_id = e.exam_id join syllabus_diploma_detail d on s.syllabus_diploma_id = d.syllabus_diploma_id where genre_id = ? AND exam_name = ? AND instrument_id = ?";



			$params = array("isi" , $genre_id, $grade_id, $instrument_id);



			$data_syllabus_header = queryReadAll($query_data_syllabus_header,$params);



			// Syllabus List

			$query_data_syllabus_list = "SELECT detail_title, detail_paragraph, button, button_title, button_color, font_button_color, f.file_url as file_url_live, t.file_url as file_url_digital, button_digital, button_title_digital, button_color_digital, font_button_color_digital FROM syllabus_diploma s join exam e on s.exam_id = e.exam_id join syllabus_diploma_detail d on s.syllabus_diploma_id = d.syllabus_diploma_id join file f on d.file_id = f.file_id left join file t on d.file_id_digital = t.file_id where genre_id = ? AND exam_name = ? AND instrument_id = ?";



			$params = array("isi" , $genre_id, $grade_id, $instrument_id);



			$data_syllabus_list = queryReadAll($query_data_syllabus_list,$params);
		}

		else

		{



			// Certificate

			$grade_name1 = $grade_id;



			// Syllabus

			$query_data_syllabus = "SELECT * FROM syllabus s join exam l on s.exam_id = l.exam_id WHERE genre_id = ? AND instrument_id = ? AND l.exam_name = ?";



			$params = array("iis" , $genre_id, $instrument_id, $grade_id);



			$data_syllabus = queryReadAll($query_data_syllabus,$params);



			$query_data_file = "SELECT * FROM syllabus s join exam l on s.exam_id = l.exam_id join file f on s.file_id = f.file_id WHERE genre_id = ? AND instrument_id = ? AND l.exam_name = ?";



			$params = array("iis" , $genre_id, $instrument_id, $grade_id);



			$data_file = queryReadAll($query_data_file,$params);



			// Digital

			$query_data_file_digital = "SELECT file_id_digital, file_url FROM syllabus s join exam l on s.exam_id = l.exam_id join file f on s.file_id = f.file_id WHERE genre_id = ? AND instrument_id = ? AND l.exam_name = ?";



			$params_digital = array("iis" , $genre_id, $instrument_id, $grade_id);



			$data_file_digital = queryReadAll($query_data_file_digital,$params_digital);

		}



		$data_genre = query($query_data_genre_all);

	}

	else 

	{

		$genre_id = '0';

		$instrument_id = '0';

		$grade_id = 'nothing';

		$data_category_level = 0;

	}



	// Teori Musik

	if (isset($_GET["name"])) {

		$grade_name = $_GET["name"];



		// Teori

		$query_data_teori = "SELECT * FROM teori_musik s join exam l on s.id_level = l.exam_id WHERE l.exam_name = ?";



		$params = array("s" , $grade_name);



		$data_teori = queryReadAll($query_data_teori,$params);



		// File

		$query_data_file = "SELECT * FROM teori_musik s join exam l on s.id_level = l.exam_id join file f on f.file_id = s.file_id WHERE l.exam_name = ?";



		$params = array("s" , $grade_name);



		$data_file = queryReadAll($query_data_file,$params);

	}

	else 

	{

		$grade_name = "nothing";

	}



	$revenue = 1;



	// Link

	$footer_image_social_link = "../img/footer/social/";

	$footer_image_app_link = "../img/footer/app/";

	// $background_image_link = "../img/revenue/background-lv2/";

	$syllabus_link	= "../img/syllabus/";

	$loading_link = "../img/loading/";

	$ads_link = "../img/iklan/";

	$registrasi_link = "../pendaftaran";

	$navigasi_logo = "../img/";

	$logo_link = "../";



	// Program Pelatihan Link

	$revenue1 = 2;

	$query_side_menu_order1 = "SELECT side_menu_url FROM side_menu WHERE revenue_id = $revenue1  ORDER BY position";

	$data_menu_order1 = query($query_side_menu_order1);

	$pelatihan_link ="../program-pelatihan/".$data_menu_order1[0]["side_menu_url"];



	// Content

	$side_menu_id = 1;

	$query_content_title = "SELECT content_id, content_name FROM content WHERE side_menu_id = $side_menu_id";

	$content_title = query($query_content_title);



	$side_menu_category1 = 'syllabus';

	$query_content_title = "SELECT content_id, content_name FROM content WHERE category = '$side_menu_category1'";

	$content_title = query($query_content_title);



	$content_index = 0;



	// Side menu order Judul + position

	$side_menu_order = -1;

?>



<?php include '../template_header.php' ?>



	<link rel="stylesheet" href="../css/bootstrap/bootstrap.min.css">

    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">

	<link rel="stylesheet" href="../css/web/sidebar.css">

	<link rel="stylesheet" href="../css/web/navigation.css">

	<link rel="stylesheet" href="../css/web/syllabus.css">

	<link rel="stylesheet" href="../css/web/footer.css">

	<link rel="stylesheet" href="../css/web/index.css">

	<link rel="stylesheet" href="../css/web/loading.css">

	<link rel="stylesheet" href="../css/web/iklan.css">

	<link rel="stylesheet" href="../css/web/overlay-image.css">

	<link rel="stylesheet" href="../css/animate.min.css">

	<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
	<style>
		body {
    margin: 0;
    /* Background dasar yang sangat gelap */
    background-color: #0d001a; 
}
	</style>

</head>



<?php include '../template_navbar.php' ?>



	<div class="content-lv2">



		<?php include '../template_sidebar_sertifikasi.php' ?>



			<div class="column content">



				<?php if (!empty($data_syllabus) && $grade_name == "nothing" && $data_category_level[0]["exam_category"] != "diploma"): ?>

					<!-- Grade Exam + Certificate -->

					<div id="syllabus" class="syllabus">

						<div class="container-fluid">

							<div class="row">

								<div data-aos="fade-right" 

								data-aos-duration="2000"

								class="col-sm-3 col-md-3 col-lg-3 text-left">

								<?php if ($data_syllabus[0]["syllabus_image"] != ""): ?>

									<img class="mt-3 mb-3 cover_syllabus" src="<?= $syllabus_link ."". $data_syllabus[0]["syllabus_image"]?>">

								<?php endif; ?>

							</div>



							<div class="col-sm-9 col-md-9 col-lg-9 mt-3 mb-3">

								<label data-aos="fade-left" 

								data-aos-duration="1500"

								class="editableLabel h4"

								style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"

								id="content<?= $content_index ?>" 

								contentID=<?= $content_title[0]["content_id"] ?> 

								for="content<?= $content_index ?>_input"><?= $content_title[0]["content_name"] ?></label>

								<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: <?=$paragraph_color;?>; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">



								<?php $content_index++; ?>



						 		<div class="mt-3"

						 		data-aos="fade-left" 

						 		data-aos-duration="2000">

						 		<label class="editableLabel h5 d-inline"

						 		style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"

						 		id="content<?= $content_index ?>" 

						 		contentID=<?= $content_title[1]["content_id"] ?> 

						 		for="content<?= $content_index ?>_input"><?= $content_title[1]["content_name"] ?></label>

						 		<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: <?=$paragraph_color;?>; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

						 		<?php $content_index++; ?>



						 		<span class="h5" style="color:<?=$paragraph_color;?>; font-weight: bold; text-transform: uppercase;"><?= $data_genre_selected[0]["genre_name"] ?></span>

						 	</div>



				<div class="mt-2"

				data-aos="fade-left" 

				data-aos-duration="2500">

				<label class="editableLabel h5 d-inline"

				style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"

				id="content<?= $content_index ?>" 

				contentID=<?= $content_title[2]["content_id"] ?> 

				for="content<?= $content_index ?>_input"><?= $content_title[2]["content_name"] ?></label>

				<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: <?=$paragraph_color;?>; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

				<?php $content_index++; ?>



				<span class="h5" style="color:<?=$paragraph_color;?>; font-weight: bold; text-transform: uppercase;"><?= $data_instrument_selected[0]["instrument_name"] ?></span>

			</div>



	<div class="mt-2"

	data-aos="fade-left" 

	data-aos-duration="2500">

	<label class="editableLabel h5 d-inline"

	style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"

	id="content<?= $content_index ?>" 

	contentID=<?= $content_title[3]["content_id"] ?> 

	for="content<?= $content_index ?>_input"><?= $content_title[3]["content_name"] ?></label>

	<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: <?=$paragraph_color;?>; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

	<?php $content_index++; ?>



	<span class="h5" style="color:<?=$paragraph_color;?>; font-weight: bold; text-transform: uppercase;"><?= $grade_name1 ?></span>



</div>

</div>			

</div>

<div class="row">

	<label data-aos="fade-up" 

		data-aos-duration="1500"

		class="editableLabel h3 mt-5 mb-4"

		style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"

		id="content<?= $content_index ?>" 

		contentID=<?= $content_title[5]["content_id"] ?> 

		for="content<?= $content_index ?>_input"><?= $content_title[5]["content_name"] ?></label>

		<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: <?=$paragraph_color;?>; display: none"><u class="float-right mt-5" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

</div>

<div class="row">

	<div class="box text-center">

		<div class="imageBox">

			<a href="#Grade-Exam">

				<?php if ($data_syllabus[0]["grade_exam_image"] != ""): ?>

					<img src="<?= $syllabus_link ."". $data_syllabus[0]["grade_exam_image"]?>">

				<?php endif ?>

			</a>

			<div id="Grade-Exam" class="overlay-image">

				<a href="#" class="btn btn-danger">x close</a>

				<img id="image-target" src="<?= $syllabus_link ."". $data_syllabus[0]["grade_exam_image"]?>">

			</div>

		</div>

	</div>

</div>



<div class="container">

	<div class="row justify-content-center">

		<div data-aos="zoom-out" 

		data-aos-offset="-200" 

		data-aos-duration="2000" 

		class="col-sm-12 col-xs-12 col-md-12 col-lg-4">

		<?php foreach ($data_file as $file): ?>

			<?php if ($file['file_id'] == $data_syllabus[0]['file_id'] ): ?>

                <?php if ($data_syllabus[0]['file_id'] != null ): ?>

				<a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/".$file['file_url'] ?>" download class="btn btn-primary btn-block mt-3" style="text-transform: uppercase;">Download Syllabus!</a>

                <?php endif ?>

            <?php endif ?>

		<?php endforeach ?>

		</div>

		<!-- Digital Syllabus - Grade Exam -->

		<div data-aos="zoom-out" 

		data-aos-offset="-200" 

		data-aos-duration="2000" 

		class="col-sm-12 col-xs-12 col-md-12 col-lg-4">

		<?php foreach ($data_file_digital as $file): ?>

			<?php if ($file['file_id_digital'] == $data_syllabus[0]['file_id_digital'] ): ?>

                <?php if ($data_syllabus[0]['file_id_digital'] != null ): ?>

				<a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/".$file['file_url'] ?>" download class="btn btn-primary btn-block mt-3" style="text-transform: uppercase;">Download Digital Syllabus!</a>

                <?php endif ?>

            <?php endif ?>

		<?php endforeach ?>

		</div>

		<!-- Daftar Syllabus - Grade Exam -->

		<div data-aos="zoom-out" 

		data-aos-offset="-200" 

		data-aos-duration="2000" 

		class="col-sm-12 col-xs-12 col-md-12 col-lg-4">

			<a href="daftar-silabus" class="btn btn-warning btn-block mt-3" style="text-transform: uppercase;">Daftar List Silabus</a>

		</div>

	</div>

</div>

</div>

</div>

<?php elseif(empty($data_syllabus) && ($genre_id != '0' || $instrument_id != '0' || $grade_id != 'nothing') && $grade_name == ""): ?>

	<div id="syllabus" class="syllabus">

		<div class="flex-syllabus">

			<div class="syllabus-box">

				<div class="box-info">

					<label data-aos="fade-up" 

					data-aos-duration="1500"

					class="editableLabel h4"

					style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"

					id="content<?= $content_index ?>" 

					contentID=<?= $content_title[4]["content_id"] ?> 

					for="content<?= $content_index ?>_input"><?= $content_title[4]["content_name"] ?></label>

					<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: <?=$paragraph_color;?>; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">



					<?php $content_index++; ?>

					 		</div>

					 	</div>

					 </div>

					</div>



					<!-- Diploma -->

					<?php elseif($data_category_level[0]["exam_category"] == "diploma" && $grade_name == "nothing"): ?>

						<?php if (!empty($data_syllabus)): ?>

							<?php if ($data_syllabus[0]["syllabus_image"] != "" && $data_syllabus[0]["grade_exam_image"] != ""): ?>

								<div id="syllabus" class="syllabus">

									<div class="container-fluid">

										<div class="row">

											<div data-aos="fade-right" 

											data-aos-duration="2000"

											class="col-sm-3 col-md-3 col-lg-3 text-left">

											<?php if ($data_syllabus[0]["syllabus_image"] != ""): ?>

												<img class="mt-3 mb-3 cover_syllabus" src="<?= $syllabus_link ."". $data_syllabus[0]["syllabus_image"]?>">

											<?php endif; ?>

										</div>



										<div class="col-sm-9 col-md-9 col-lg-9 mt-3 mb-3">

											<label data-aos="fade-left" 

											data-aos-duration="1500"

											class="editableLabel h4"

											style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"

											id="content<?= $content_index ?>" 

											contentID=<?= $content_title[0]["content_id"] ?> 

											for="content<?= $content_index ?>_input"><?= $content_title[0]["content_name"] ?></label>

											<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: <?=$paragraph_color;?>; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">



											<?php $content_index++; ?>



											<div class="mt-3"

											data-aos="fade-left" 

											data-aos-duration="2000">

											<label class="editableLabel h5 d-inline"

											style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"

											id="content<?= $content_index ?>" 

											contentID=<?= $content_title[1]["content_id"] ?> 

											for="content<?= $content_index ?>_input"><?= $content_title[1]["content_name"] ?></label>

											<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: <?=$paragraph_color;?>; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

											<?php $content_index++; ?>



											<span class="h5" style="color:<?=$paragraph_color;?>; font-weight: bold; text-transform: uppercase;"><?= $data_genre_selected[0]["genre_name"] ?></span>

										</div>

										<div class="mt-2"

										data-aos="fade-left" 

										data-aos-duration="2500">

										<label class="editableLabel h5 d-inline"

										style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"

										id="content<?= $content_index ?>" 

										contentID=<?= $content_title[2]["content_id"] ?> 

										for="content<?= $content_index ?>_input"><?= $content_title[2]["content_name"] ?></label>

										<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: <?=$paragraph_color;?>; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

										<?php $content_index++; ?>



										<span class="h5" style="color:<?=$paragraph_color;?>; font-weight: bold; text-transform: uppercase;"><?= $data_instrument_selected[0]["instrument_name"] ?></span>

									</div>

									<div class="mt-2"

									data-aos="fade-left" 

									data-aos-duration="2500">

									<label class="editableLabel h5 d-inline"

									style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"

									id="content<?= $content_index ?>" 

									contentID=<?= $content_title[3]["content_id"] ?> 

									for="content<?= $content_index ?>_input"><?= $content_title[3]["content_name"] ?></label>

									<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: <?=$paragraph_color;?>; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

									<?php $content_index++; ?>



									<span class="h5" style="color:<?=$paragraph_color;?>; font-weight: bold; text-transform: uppercase;"><?= $grade_name1 ?></span>

								</div>

								</div>			

							</div>

							<div class="row">

                            	<label data-aos="fade-up" 

                            		data-aos-duration="1500"

                            		class="editableLabel h3 mt-5 mb-4"

                            		style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"

                            		id="content<?= $content_index ?>" 

                            		contentID=<?= $content_title[5]["content_id"] ?> 

                            		for="content<?= $content_index ?>_input"><?= $content_title[5]["content_name"] ?></label>

                            		<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: <?=$paragraph_color;?>; display: none"><u class="float-right mt-5" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

                            </div>

							<div class="row">

								<div class="box text-center">

									<div class="imageBox">

										<a href="#Grade-Exam">

											<?php if ($data_syllabus[0]["grade_exam_image"] != ""): ?>

												<img src="<?= $syllabus_link ."". $data_syllabus[0]["grade_exam_image"]?>">

											<?php endif ?>

										</a>

										<div id="Grade-Exam" class="overlay-image">

											<a href="#" class="btn btn-danger">x close</a>

											<img id="image-target" src="<?= $syllabus_link ."". $data_syllabus[0]["grade_exam_image"]?>">

										</div>

									</div>

								</div>

							</div>

							<div class="container">

								<div class="row justify-content-left">

									<?php foreach ($data_syllabus_header  as $header): ?>

										<?php if ($header["detail_paragraph"] != ''): ?>

											<?php foreach ($data_syllabus_list as $list): ?>

												<?php if ($header["detail_title"] == $list["detail_title"]): ?>

													<?php if ($list["button"] != "0" && $list["button"] != ""): ?>

														<div data-aos="zoom-out" 

														data-aos-duration="3000"

														data-aos-offset="-200"  

														class="col-sm-12 col-xs-12 col-md-12 col-lg-4">

														<a href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/".$list["file_url_live"] ?>" target="_blank" download class="btn btn-primary btn-block mt-5" style="text-transform: uppercase;"><?= $list["button_title"] ?></a>

													</div>

													<?php endif ?>

													<?php if ($list["button_digital"] != "0" && $list["button_digital"] != ""): ?>

														<div data-aos="zoom-out" 

														data-aos-duration="3000"

														data-aos-offset="-200"  

														class="col-sm-12 col-xs-12 col-md-12 col-lg-4">

														<a href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/".$list["file_url_digital"] ?>" target="_blank" download class="btn btn-primary btn-block mt-5" style="text-transform: uppercase;"><?= $list["button_title_digital"] ?></a>

													</div>

													<?php endif ?>

											<?php endif ?>

										<?php endforeach ?>

									<?php endif ?>

								<?php endforeach ?>

								<div class="col-sm-12 col-xs-12 col-md-12 col-lg-4 pull-right">

									<a href="daftar-silabus" class="btn btn-warning btn-block mt-3 " style="text-transform: uppercase;">Daftar List Silabus</a>

								</div>
							</div>

						</div>

					</div>

				</div>



				<!-- Diploma -->

				<?php else: ?>

					<div class="diploma">

						<?php foreach ($data_syllabus as $row): ?>

							<h2 style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"><?= $row["syllabus_diploma_title"] ?></h2>

							<h3 style="color:<?=$paragraph_color;?>; font-weight: bold; text-transform: uppercase;"><?= $row["syllabus_diploma_subtitle"] ?></h3>

						<?php endforeach ?>

						<ul>

							<?php foreach ($data_syllabus_header  as $header): ?>

								<?php if ($header["detail_paragraph"] != ''): ?>

									<li>

										<h2 style="color:<?=$paragraph_color;?>; font-weight: bold; text-transform: uppercase;"><?= $header["detail_title"] ?></h2>

										<?php foreach ($data_syllabus_list as $list): ?>

											<?php if ($header["detail_title"] == $list["detail_title"]): ?>

												<p style="color:<?=$paragraph_color;?>;"><?= nl2br($list["detail_paragraph"]) ?></p>

												<!-- <h1 style="color: <?= $paragraph_color ?>"><?= $list["file_url"] ?></h1> -->

												<?php if ($list["button"] != "0" && $list["button"] != ""): ?>

													<a href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/".$list["file_url_live"] ?>" target="_blank" download class="btn btn-primary mt-5" style="text-transform: uppercase; color: <?= $list["font_button_color"] ?>; background-color: <?= $list["button_color"] ?>; "><?= $list["button_title"] ?></a>

												<?php endif ?>

												<?php if ($list["button_digital"] != "0" && $list["button_digital"] != ""): ?>

													<a href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/".$list["file_url_digital"] ?>" target="_blank" download class="btn btn-primary mt-5" style="text-transform: uppercase; color: <?= $list["font_button_color_digital"] ?>; background-color: <?= $list["button_color"] ?>; "><?= $list["button_title_digital"] ?></a>

												<?php endif ?>

											<?php endif ?>

										<?php endforeach ?>

									</li>

								<?php endif ?>

							<?php endforeach ?>

						</ul>

					</div>
					<div class="col-sm-12 col-xs-12 col-md-12 col-lg-4 pull-right">

						<a href="daftar-silabus" class="btn btn-warning btn-block mt-3 " style="text-transform: uppercase;">Daftar List Silabus</a>

					</div>

				<?php endif ?>

				<?php else: ?>

					<div id="syllabus" class="syllabus">

						<div class="flex-syllabus">

							<div class="syllabus-box">

								<div class="box-info">

									<label data-aos="fade-up" 

									data-aos-duration="1500"

									class="editableLabel h4"

									style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"

									id="content<?= $content_index ?>" 

									contentID=<?= $content_title[4]["content_id"] ?> 

									for="content<?= $content_index ?>_input"><?= $content_title[4]["content_name"] ?></label>

									<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: <?=$paragraph_color;?>; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">



									<?php $content_index++; ?>

								</div>

							</div>

						</div>

					</div>

				<?php endif ?>



				<!-- Teori Musik -->

				<?php elseif($grade_name != "nothing" && !empty($data_teori)): ?>

					<div id="syllabus" class="syllabus teori_musik">

						<div class="container-fluid">

							<div class="row">

								<div data-aos="fade-right" 

								data-aos-duration="2000" class="col-sm-3 col-md-3 col-lg-3 text-left">

								<?php if ($data_teori[0]["syllabus_image"] != ""): ?>

									<img class="mt-3 mb-3 cover_syllabus" src="<?= $syllabus_link ."". $data_teori[0]["syllabus_image"]?>">

								<?php endif; ?>

							</div>

							<div class="col-sm-9 col-md-9 col-lg-9 mt-3 mb-3">

									<label data-aos="fade-left" 

									data-aos-duration="1500"

									class="editableLabel h4"

									style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"

									id="content<?= $content_index ?>" 

									contentID=<?= $content_title[0]["content_id"] ?> 

									for="content<?= $content_index ?>_input"><?= $content_title[0]["content_name"] ?></label>

									<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: <?=$paragraph_color;?>; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">



									<?php $content_index++; ?>



									<div class="mt-2"

									data-aos="fade-left" 

									data-aos-duration="2500">

									<label class="editableLabel h5 d-inline"

									style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"

									id="content<?= $content_index ?>" 

									contentID=<?= $content_title[3]["content_id"] ?> 

									for="content<?= $content_index ?>_input"><?= $content_title[3]["content_name"] ?></label>

									<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: <?=$paragraph_color;?>; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

									<?php $content_index++; ?>



									<span class="h5" style="color:<?=$paragraph_color;?>; font-weight: bold; text-transform: uppercase;"><?= $grade_name ?></span>

								</div>

							</div>			

						</div>

						<div class="row">

							<div class="box text-center">

								<div class="imageBox">

									<a href="#Grade-Exam">

										<?php if ($data_teori[0]["teori_img"] != ""): ?>

											<img src="<?= $syllabus_link ."". $data_teori[0]["teori_img"]?>">

										<?php endif ?>

									</a>

									<div id="Grade-Exam" class="overlay-image">

										<a href="#" class="btn btn-danger">x close</a>

										<img src="<?= $syllabus_link ."". $data_teori[0]["teori_img"]?>">

									</div>

								</div>

							</div>

						</div>

						<div class="container">

							<div class="row justify-content-left">

								<div data-aos="zoom-out" 

								data-aos-duration="3000" data-aos-offset="-200"  class="col-sm-12 col-xs-12 col-md-12 col-lg-4">

                                    <?php if ($data_teori[0]['file_id'] != null ): ?>

								        <a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/".$data_file[0]['file_url'] ?>" download class="btn btn-primary btn-block mt-3" style="text-transform: uppercase;">Download Syllabus</a>

                                    <?php endif ?>

							</div>

						</div>

					</div>

				</div>

			</div>

			<?php else: ?>

				<div id="syllabus" class="syllabus">

					<div class="flex-syllabus">

						<div class="syllabus-box">

							<div class="box-info">

								<label data-aos="fade-up" 

								data-aos-duration="1500"

								class="editableLabel h4"

								style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"

								id="content<?= $content_index ?>" 

								contentID=<?= $content_title[4]["content_id"] ?> 

								for="content<?= $content_index ?>_input"><?= $content_title[4]["content_name"] ?></label>

								<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: <?=$paragraph_color;?>; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">



								<?php $content_index++; ?>

							</div>

						</div>

					</div>

				</div>

			<?php endif; ?>

		</div>

	</div>



	<?php include '../template_footer.php'; ?>



<script src="../js/jquery-3.3.1.min.js"></script>

<script src="../js/bootstrap/bootstrap.min.js"></script>

<script src="../js/rwdImage/jquery.rwdImageMaps.min.js"></script>

<script src="../js/web/navigation.js"></script>

<script src="../js/web/sidebar.js"></script>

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

			// "use strict";

			$('#' + $(this).attr('forLabel')).hide();

			$('#' + $(this).attr('for'))

			.val($('#' + $(this).attr('forLabel')).text())

			.toggleClass("form-control")

			.show()

			.focus();

		});





		



		function changeSideMenuCaption(id, value)

		{

			// alert("id is : "+ id);





			$body = $("body");

			$body.addClass("loading");



			var side_menu_id = id;

			var side_menu_name = value;



				// Update details by requesting to the server using AJAX

				$.post("../function/side_menu/updateSideMenuDetails.php", 

				{

					side_menu_id: side_menu_id,

					side_menu_name: side_menu_name,



				},

				function (data, status) {

					console.log("hasil: " + data);

					



					if (data == "success")

					{	



						alert("Success ubah data " + side_menu_name);

				// Validation Success

				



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

			// alert("id is : "+ id);





			$body = $("body");

			$body.addClass("loading");



			var content_id = id;

			var content_name = value;



				// Update details by requesting to the server using AJAX

				$.post("../function/content/updateContentDetails.php", 

				{

					content_id: content_id,

					content_name: content_name,



				},

				function (data, status) {

					console.log("hasil: " + data);

					



					if (data == "success")

					{	



						alert("Success ubah data " + content_name);

				// Validation Success

				



			}

			else if(data =="failed")

			{

				alert("Gagal ubah data " + content_name);

			}

			$body.removeClass("loading");

			

		});

			}



            

		/*----------------------*/

		/* EDIT SIDE MENU ORDER */

		/*----------------------*/



		$('#btn_side_menu_order').show();



		function GetSideMenuOrder(id)

		{



			var revenue_id = id;

		// $.POST("../function/side_menu/readSideMenuOrder.php",{

			$.post("../function/side_menu/readSideMenuOrder.php", 

			{

				revenue_id: revenue_id,

			},function(data){

				// console.log(data);



				$("#buttonSideMenuOrder").html(data);

				$("#sort_modal_sideMenu	").modal("show");

			});

		}	

		</script>

	<?php } ?>

	

</body>

</html>



