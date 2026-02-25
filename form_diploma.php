<?php  
session_start();
require 'function/dbc.php';
require 'function/query.php';
	
	$revenue = 1;

	// Homepage
	$query_data_homepage = "SELECT revenue_title_color, revenue_paragraph_color, revenue_button_background_color, revenue_button_font_color, revenue_image_bg_main, revenue_image_bg_side, revenue_name FROM revenue WHERE revenue_id = ?";

	$params = array("s" , $revenue);

	$data_homepage = queryReadAll($query_data_homepage,$params);

	$title_color = $data_homepage[0]["revenue_title_color"];
	$paragraph_color = $data_homepage[0]["revenue_paragraph_color"];
	$button_color = $data_homepage[0]["revenue_button_background_color"];
	$font_color = $data_homepage[0]["revenue_button_font_color"];
	$main_background = $data_homepage[0]["revenue_image_bg_main"];
	$sidebar_background = $data_homepage[0]["revenue_image_bg_side"];
	$background_image_link = "img/revenue/background-lv2/";

	if (isset($_POST['genre'])) {

		$kode_form = 'MDP';
		$kode_genre = $_POST['genre'];

		$query_grade_and_price_title = "SELECT DISTINCT(kategori) FROM grade_and_price  WHERE kode_form = ? AND kode_genre = ?";

		$params = array("ss" , $kode_form, $kode_genre);

		$grade_and_price_title = queryReadAll($query_grade_and_price_title,$params);


		$query_grade_and_price = "SELECT grade_and_price_id, kategori, grade, price, price_digital FROM grade_and_price  WHERE kode_form = ? AND kode_genre = ?";

		$params = array("ss" , $kode_form, $kode_genre);

		$grade_and_price = queryReadAll($query_grade_and_price,$params);

		if ($kode_genre == 'DP') {
			$nama_genre = 'Diploma';
		}
	}

	if (isset($_POST['genre'])) {

		$kode_genre = $_POST['genre'];

		if ($kode_genre == 'DP') {

			$genre_session = 'Diploma Exam';

		}

	if ($genre_session != "") {

		$query_data_jadwal = "SELECT MONTHNAME(CURRENT_DATE()) as cur_month, session, title, event_info,
							  start_event, end_event
							  FROM event_calendar 
							  WHERE NOW() BETWEEN start_event AND end_event AND title like ?
							  ORDER BY title,start_event";
		
		$params_sesi = array("s" , $genre_session);

		$data_jadwal = queryReadAll($query_data_jadwal,$params_sesi);

		$check_rows = count($data_jadwal);

		if ($check_rows === 0) {

            echo "no_sessions";
			
			exit;
        }
	
	}

	}

	// Get Instrument List
	$query_instrument = "SELECT instrument_id, instrument_name FROM instrument WHERE status = '1' ORDER BY instrument_name ASC";
	$instrument = query($query_instrument);
	$list_instrument = $instrument;
	

	// Content
	$content_category = 'form';
	$content_category1 = 'form_diploma';

	$query_content = "SELECT content_id, content_name FROM content WHERE category = ?";

	$params = array("s" , $content_category);

	$content_title1 = queryReadAll($query_content,$params);


	$query_content_title = "SELECT content_id, content_name FROM content WHERE category = ?";

	$params = array("s" , $content_category1);

	$content_title = queryReadAll($query_content_title,$params);

	if (empty($content_title1)) {
    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}

	if (empty($content_title)) {
    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}
	
	$content_index = 1000;	

	// Content Session

    $side_menu_id = 7;

    $query_content_title_session = "SELECT content_id, content_name FROM content WHERE side_menu_id = ?";

    $params_session = array("i" , $side_menu_id);

    $content_title_session = queryReadAll($query_content_title_session,$params_session);

    $content_index_session = 100;

	if (empty($content_title_session)) {
        header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
        exit;
    }

	// Tata tertib
	$query_data_tata_tertib = "SELECT tata_tertib_title, tata_tertib_info FROM tata_tertib ORDER BY position";
	$data_tata_tertib = query($query_data_tata_tertib);

	$query_admin_fee = "SELECT admin_fee_price FROM admin_fee";
	$admin_fee = query($query_admin_fee);

	$country_array = array("Afghanistan", "Aland Islands", "Albania", "Algeria", "American Samoa", "Andorra", "Angola", "Anguilla", "Antarctica", "Antigua", "Argentina", "Armenia", "Aruba", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Barbuda", "Belarus", "Belgium", "Belize", "Benin", "Bermuda", "Bhutan", "Bolivia", "Bosnia", "Botswana", "Bouvet Island", "Brazil", "British Indian Ocean Trty.", "Brunei Darussalam", "Bulgaria", "Burkina Faso", "Burundi", "Caicos Islands", "Cambodia", "Cameroon", "Canada", "Cape Verde", "Cayman Islands", "Central African Republic", "Chad", "Chile", "China", "Christmas Island", "Cocos (Keeling) Islands", "Colombia", "Comoros", "Congo", "Congo, Democratic Republic of the", "Cook Islands", "Costa Rica", "Cote d'Ivoire", "Croatia", "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Ethiopia", "Falkland Islands (Malvinas)", "Faroe Islands", "Fiji", "Finland", "France", "French Guiana", "French Polynesia", "French Southern Territories", "Futuna Islands", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Gibraltar", "Greece", "Greenland", "Grenada", "Guadeloupe", "Guam", "Guatemala", "Guernsey", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Heard", "Herzegovina", "Holy See", "Honduras", "Hong Kong", "Hungary", "Iceland", "India", "Indonesia", "Iran (Islamic Republic of)", "Iraq", "Ireland", "Isle of Man", "Israel", "Italy", "Jamaica", "Jan Mayen Islands", "Japan", "Jersey", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea", "Korea (Democratic)", "Kuwait", "Kyrgyzstan", "Lao", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libyan Arab Jamahiriya", "Liechtenstein", "Lithuania", "Luxembourg", "Macao", "Macedonia", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Martinique", "Mauritania", "Mauritius", "Mayotte", "McDonald Islands", "Mexico", "Micronesia", "Miquelon", "Moldova", "Monaco", "Mongolia", "Montenegro", "Montserrat", "Morocco", "Mozambique", "Myanmar", "Namibia", "Nauru", "Nepal", "Netherlands", "Netherlands Antilles", "Nevis", "New Caledonia", "New Zealand", "Nicaragua", "Niger", "Nigeria", "Niue", "Norfolk Island", "Northern Mariana Islands", "Norway", "Oman", "Pakistan", "Palau", "Palestinian Territory, Occupied", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Pitcairn", "Poland", "Portugal", "Principe", "Puerto Rico", "Qatar", "Reunion", "Romania", "Russian Federation", "Rwanda", "Saint Barthelemy", "Saint Helena", "Saint Kitts", "Saint Lucia", "Saint Martin (French part)", "Saint Pierre", "Saint Vincent", "Samoa", "San Marino", "Sao Tome", "Saudi Arabia", "Senegal", "Serbia", "Seychelles", "Sierra Leone", "Singapore", "Slovakia", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "South Georgia", "South Sandwich Islands", "Spain", "Sri Lanka", "Sudan", "Suriname", "Svalbard", "Swaziland", "Sweden", "Switzerland", "Syrian Arab Republic", "Taiwan", "Tajikistan", "Tanzania", "Thailand", "The Grenadines", "Timor-Leste", "Tobago", "Togo", "Tokelau", "Tonga", "Trinidad", "Tunisia", "Turkey", "Turkmenistan", "Turks Islands", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "Uruguay", "US Minor Outlying Islands", "Uzbekistan", "Vanuatu", "Vatican City State", "Venezuela", "Vietnam", "Virgin Islands (British)", "Virgin Islands (US)", "Wallis", "Western Sahara", "Yemen", "Zambia", "Zimbabwe");
	$sessiontime_array = array("Session A, February 15 (Closing Registration) - March 15 (Starting Upload Video)","Session B, April 15 (Closing Registration) - May 15 (Starting Upload Video)","Session C, June 15 (Closing Registration) - July 15 (Starting Upload Video)","Session D, August 15 (Closing Registration) - September 15 (Starting Upload Video)","Session E, October 15 (Closing Registration) - November 15 (Starting Upload Video)");

	// Button digital exam
	$digital_exam_status = true;
	$live_exam_status = true;
?>

<style>
	.agreement_link:hover, .note_link:hover
	{
		border-bottom: 2px solid <?= $paragraph_color ?>;
	}

	/*File Input*/
	.upload_file {
		width: 0.1px;
		height: 0.1px;
		opacity: 0;
		overflow: hidden;
		position: absolute;
		z-index: -1;
	}

	.upload_file:focus + label,
	.upload_file + label:hover {
	    background-color: white;
	    color: #007BFF;
	}

	.upload_file + label {

		cursor: pointer; 

	}

	/* Stepper Styles */
    .stepper-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 2rem;
        position: relative;
    }
    
    .stepper-header::before {
        content: '';
        position: absolute;
        top: 20px;
        left: 0;
        right: 0;
        height: 2px;
        background-color: #e0e0e0;
        z-index: 1;
    }
    
    .step-indicator {
		display: flex;
		flex-direction: column;
		align-items: center;
		position: relative;
		z-index: 2;
		flex: 1;
		cursor: pointer;
	}

    
    .step-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: #e0e0e0;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-bottom: 0.5rem;
        transition: all 0.3s ease;
    }
    
    .step-indicator.active .step-circle {
        background-color: #007bff;
    }
    
    .step-indicator.completed .step-circle {
        background-color: #28a745;
    }
    
    .step-title {
        font-size: 0.875rem;
        text-align: center;
        color: #666;
    }
    
	.step-indicator:hover .step-circle {
    	background-color: #0056b3;
    	transform: scale(1.1);
	}

    .step-indicator.active .step-title {
        color: #007bff;
        font-weight: bold;
    }
    
    .form-step {
        display: none;
    }
    
    .form-step.active {
        display: block;
    }
    
    .form-navigation {
        display: flex;
        justify-content: space-between;
        margin-top: 2rem;
        padding-top: 1rem;
        border-top: 1px solid #e0e0e0;
    }

	/* Validation Styles */
	.is-invalid {
		border-color: #dc3545 !important;
		box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
	}

	.invalid-feedback {
		display: block;
		width: 100%;
		margin-top: 0.25rem;
		font-size: 0.875em;
		color: #dc3545;
	}

	/* Untuk floating labels */
	.floating_label .is-invalid + label {
		color: #dc3545 !important;
	}

	.errorValidation {
		border-color: #dc3545 !important;
	}

	.invalid_active_float {
		border-color: #dc3545 !important;
		box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25) !important;
	}
	/* === Perapian Detail Peserta === */

.detail-section {
    margin-top: 40px;
}

.detail-section .floating_label {
    margin-bottom: 30px;
}

.detail-section input,
.detail-section textarea,
.detail-section select {
    width: 100%;
    padding: 12px 10px;
    border-radius: 8px;
    background: transparent;
    color: white;
    border: 1px solid #666;
}

.detail-section textarea {
    min-height: 100px;
    resize: none;
}

.detail-title {
    font-size: 22px;
    margin-bottom: 20px;
    font-weight: 600;
    border-bottom: 2px solid #444;
    padding-bottom: 10px;
}

.khusus-box {
    background: rgba(255,255,255,0.03);
    padding: 20px;
    border-radius: 12px;
    margin-top: 30px;
}

.form-row-gap {
    row-gap: 20px;
}

/* === OVERRIDE KHUSUS SECTION KEBUTUHAN KHUSUS === */
.kb-section input,
.kb-section textarea {
    background: #fff !important;
    color: #000 !important;
    border: 1px solid #ccc !important;
    border-radius: 8px !important;
    padding: 10px 12px !important;
    width: 100% !important;
    min-height: auto !important;
}

.kb-section textarea {
    min-height: 120px;
    resize: none;
}

.kb-section label {
    margin-bottom: 6px;
    font-weight: 500;
    color: #fff;
}

/* Modal Background */
	.modal-content {
		background: rgba(0, 0, 0, 0.7);
		backdrop-filter: blur(10px);
		color: white;
	}

	.modal-body {
		background: transparent !important;
	}

	.floating_label {
    position: relative;
    width: 100%;
}

.floating_label input {
    width: 100%;
    padding: 16px 15px 12px 15px;
    font-size: 15px;
    border-radius: 10px;
    border: 1.5px solid rgba(255,255,255,0.4);
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(8px);
    color: white;
    outline: none;
    transition: all .3s ease;
}

.floating_label input::placeholder {
    color: transparent; 
}

.floating_label label {
    position: absolute;
    top: 50%;
    left: 15px;
    transform: translateY(-50%);
    color: rgba(255,255,255,0.7);
    font-size: 14px;
    pointer-events: none;
    transition: 0.25s ease;
    background: transparent;
    padding: 0 4px;
}

.floating_label input:focus + label,
.floating_label input:not(:placeholder-shown) + label {
    top: -10px;
    left: 10px;
    font-size: 12px;
    color: #fff;
}

    #area-jadwal, 
    #area-jadwal .list-group-item, 
    #area-jadwal label, 
    #area-jadwal p, 
    #area-jadwal span {
        color: black !important;
    }

    #area-jadwal .list-group-item {
        background-color: white;
        border-color: #ddd;
    }



</style>

<div class="col-sm-10 col-md-10 col-lg-10">
	<input type="hidden" name="genre_id" id="genre_id" value="<?= $nama_genre ?>">
	<label 	class="editableLabel h2 mb-4 " 
			style="color: <?= $title_color ?>; text-transform: uppercase; text-align: left;"
			id="content<?= $content_index ?>" 
			contentID=<?= $content_title1[3]["content_id"] ?> 
			   for="content<?= $content_index ?>_input"><?= $content_title1[3]["content_name"] ?></label><span class="h2" style="color: <?= $title_color ?>; text-transform: uppercase;"><?= " Music Diploma"  ?></span><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit Heading]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="200" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
			<?php $content_index++; ?>

		<!-- Stepper Header -->
			<div class="stepper-header">
				<div class="step-indicator active" data-step="1">
					<div class="step-circle">1</div>
					<div class="step-title">Pendaftar</div>
				</div>
				<div class="step-indicator" data-step="2">
					<div class="step-circle">2</div>
					<div class="step-title">Detail Peserta</div>
				</div>
				<div class="step-indicator" data-step="3">
					<div class="step-circle">3</div>
					<div class="step-title">Jenis Ujian</div>
				</div>
				<div class="step-indicator" data-step="4">
					<div class="step-circle">4</div>
					<div class="step-title">Tentang Ujian</div>
				</div>
					<div class="step-indicator" data-step="5">
					<div class="step-circle">5</div>
					<div class="step-title">Pembayaran</div>
				</div>
			</div>

	<form action="" method="POST" id="soloForm" enctype="multipart/form-data">


		<!-- A. Rincian Pendaftar/Penanggung Jawab -->

	<div class="form-step active" data-step="1">
		<div class="container my-5">
			<div style="margin-bottom: 50px;">
				<label class="editableLabel h3 mt-5 pb-2 text-left" 
					  style="color: <?= $title_color ?>; text-transform: capitalize;" 
					   id="content<?= $content_index ?>" 
					   contentID=<?= $content_title[1]["content_id"] ?> 
					   for="content<?= $content_index ?>_input"><?= $content_title[1]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mt-5" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
					<?php $content_index++; ?>
			</div>

			<div class="form-group mt-3">
				<input type="hidden" name="date_form" id="date_form" class="form-control" value="<?= date("Y-m-d H:i:s"); ?>">
			</div>

			<div class="container">
				<!-- Nama -->
				<div class="row floating_label my-5">
				    <input type="text" name="nama" id="nama" maxlength="150" required placeholder="">
				<?php if (isset($_SESSION["bypass"])): ?>
					<label class="editableLabel" 
						   style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
						   id="content<?= $content_index ?>" 
						   contentID=<?= $content_title[2]["content_id"] ?> 
						   for="content<?= $content_index ?>_input"><?= $content_title[2]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
				<?php else: ?>
					<label for="nama" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[2]["content_name"] ?></label>
				<?php endif; ?>
				<?php $content_index++; ?>
				</div>	

				<!-- Alamat -->
				<div class="row floating_label my-5">
					<input name="alamat" id="alamat" maxlength="500" required placeholder=""></input>
				<?php if (isset($_SESSION["bypass"])): ?>
					<label class="editableLabel" 
						   style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
						   id="content<?= $content_index ?>" 
						   contentID=<?= $content_title[3]["content_id"] ?> 
						   for="content<?= $content_index ?>_input"><?= $content_title[3]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
				<?php else: ?>
					<label for="alamat" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[3]["content_name"] ?></label>
				<?php endif; ?>
				<?php $content_index++; ?>
				</div>	
				<div class="row justify-content-center">
					<div class="col-sm-12 col-md-6 col-lg-6 mx-0 px-0 mt-5 pr-md-5 pr-lg-5">
						<div class="floating_label">
					    <input type="text" name="kota" id="kota" maxlength="255" required placeholder="">
					<?php if (isset($_SESSION["bypass"])): ?>
						<label class="editableLabel" 
							   style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
							   id="content<?= $content_index ?>" 
							   contentID=<?= $content_title[4]["content_id"] ?> 
							   for="content<?= $content_index ?>_input"><?= $content_title[4]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
					<?php else: ?>
						<label for="kota" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[4]["content_name"] ?></label>
					<?php endif; ?>
					<?php $content_index++; ?>
					</div>
					</div>

					<div class="col-sm-12 col-md-6 col-lg-6 mx-0 px-0 my-5">
						<div class="floating_label">
					    <input type="text" name="region" id="region" maxlength="200" required placeholder="">
					<?php if (isset($_SESSION["bypass"])): ?>
						<label class="editableLabel" 
							   style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
							   id="content<?= $content_index ?>" 
							   contentID=<?= $content_title[5]["content_id"] ?> 
							   for="content<?= $content_index ?>_input"><?= $content_title[5]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
					<?php else: ?>
						<label for="region" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[5]["content_name"] ?></label>
					<?php endif; ?>
					<?php $content_index++; ?>
						</div>
					</div>
				</div>	
				<div class="row justify-content-center">
					<div class="col-sm-12 col-md-6 col-lg-6 mx-0 px-0 pb-5 pr-md-5 pr-lg-5">
					<?php if (isset($_SESSION["bypass"])): ?>
						<label class="editableLabel" 
							   style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
							   id="content<?= $content_index ?>" 
							   contentID=<?= $content_title[7]["content_id"] ?> 
							   for="content<?= $content_index ?>_input"><?= $content_title[7]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
					<?php else: ?>
						<label for="negara" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[7]["content_name"] ?></label>
					<?php endif; ?>
					<?php $content_index++; ?>
						<select class="form-control" name="negara" id="negara" required>
							<option value="">Pilih Negara</option>

							<?php foreach ($country_array as $row): ?>
								<option value="<?= $row ?>" <?= ($row == 'Indonesia') ? 'selected' : '' ?>>
									<?= $row ?>
								</option>
							<?php endforeach ?>
						</select>

					</div>

					<div class="floating_label col-sm-12 col-md-6 col-lg-6 mx-0 px-0 mb-5 mt-md-4 mt-lg-4">
					    <input type="text" name="kodepos" id="kodepos" maxlength="25" required placeholder="">
					<?php if (isset($_SESSION["bypass"])): ?>
						<label class="editableLabel" 
							   style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
							   id="content<?= $content_index ?>" 
							   contentID=<?= $content_title[6]["content_id"] ?> 
							   for="content<?= $content_index ?>_input"><?= $content_title[6]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
					<?php else: ?>
						<label for="kodepos" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[6]["content_name"] ?></label>
					<?php endif; ?>
					<?php $content_index++; ?>
					</div>
				</div>

				<!-- Kontak -->
				<div class="row justify-content-center mb-5">
					<div class="col-sm-12 col-md-6 col-lg-6 mx-0 px-0 pr-md-5 pr-lg-5">
						<div class="floating_label">
					    <input type="text" name="phone" id="phone" maxlength="25" onkeypress="return isNumberKey(event)" required placeholder="">
					<?php if (isset($_SESSION["bypass"])): ?>
						<label class="editableLabel" 
							   style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
							   id="content<?= $content_index ?>" 
							   contentID=<?= $content_title[8]["content_id"] ?> 
							   for="content<?= $content_index ?>_input"><?= $content_title[8]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
					<?php else: ?>
						<label for="phone" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[8]["content_name"] ?></label>
					<?php endif; ?>
					<?php $content_index++; ?>
					</div>
					</div>

					<div class="col-sm-12 col-md-6 col-lg-6 mx-0 px-0 mt-5 mt-md-0 mt-lg-0">
						<div class="floating_label">
					    <input type="text" name="email" id="email" maxlength="150" required placeholder="">
					<?php if (isset($_SESSION["bypass"])): ?>
						<label class="editableLabel" 
							   style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
							   id="content<?= $content_index ?>" 
							   contentID=<?= $content_title[9]["content_id"] ?> 
							   for="content<?= $content_index ?>_input"><?= $content_title[9]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
					<?php else: ?>
						<label for="email" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[9]["content_name"] ?></label>
					<?php endif; ?>
					<?php $content_index++; ?>
					</div>
					</div>
				</div>

				<!-- Sekolah Musik -->
				<div class="row justify-content-center my-5">
					<div class="col-sm-12 col-md-6 col-lg-6 mx-0 px-0 my-md-4 my-lg-4 pr-md-5 pr-lg-5">
						<div class="floating_label">
					    <input type="text" name="nama_sekolah_musik" id="nama_sekolah_musik" maxlength="255" required placeholder="">
					<?php if (isset($_SESSION["bypass"])): ?>
						<label class="editableLabel" 
							   style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
							   id="content<?= $content_index ?>" 
							   contentID=<?= $content_title[10]["content_id"] ?> 
							   for="content<?= $content_index ?>_input"><?= $content_title[10]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
					<?php else: ?>
						<label for="nama_sekolah_musik" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[10]["content_name"] ?></label>
					<?php endif; ?>
					<?php $content_index++; ?>
						</div>
					</div>

					<div class="col-sm-12 col-md-6 col-lg-6 mx-0 px-0 mt-4 mt-md-0 mt-lg-0">
					<?php if (isset($_SESSION["bypass"])): ?>
						<label class="editableLabel mt-4 mt-md-0 mt-lg-0" 
							   style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
							   id="content<?= $content_index ?>" 
							   contentID=<?= $content_title[11]["content_id"] ?> 
							   for="content<?= $content_index ?>_input"><?= $content_title[11]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
					<?php else: ?>
						<label class="mt-4 mt-md-0 mt-lg-0" for="status_nama_sekolah_musik" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[11]["content_name"] ?></label>
					<?php endif; ?>
					<?php $content_index++; ?>
						<div>
							<div class="form-check-inline" style="color: <?= $paragraph_color ?>;">
							  <label class="form-check-label mr-5">
							    <input type="radio" style="width: 20px; height: 20px;" class="status_nama_sekolah_musik mr-3" name="status_nama_sekolah_musik" value="Iya">Iya
							  </label>
							</div>
							<div class="form-check-inline" style="color: <?= $paragraph_color ?>;">
							  <label class="form-check-label mr-5">
							    <input type="radio" style="width: 20px; height: 20px;" class="status_nama_sekolah_musik mr-3" name="status_nama_sekolah_musik" value="Tidak" checked>Tidak
							  </label>
							</div>
						</div>
					</div>
				</div>	

				<!-- Pertama kali -->
				<div class="row my-5">
				<?php if (isset($_SESSION["bypass"])): ?>
					<label class="editableLabel" 
						   style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
						   id="content<?= $content_index ?>" 
						   contentID=<?= $content_title[12]["content_id"] ?> 
						   for="content<?= $content_index ?>_input"><?= $content_title[12]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
				<?php else: ?>
					<label for="first_time_status" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[12]["content_name"] ?></label>
				<?php endif; ?>
				<?php $content_index++; ?>
					<div class="row col-12">
						<div class="form-check-inline" style="color: <?= $paragraph_color ?>;">
						  <label class="form-check-label mr-5">
						    <input type="radio" style="width: 20px; height: 20px;" class="first_time_status mr-3" name="first_time_status" value="Iya">Iya
						  </label>
						</div>
						<div class="form-check-inline" style="color: <?= $paragraph_color ?>;">
						  <label class="form-check-label mr-5">
						    <input type="radio" style="width: 20px; height: 20px;" class="first_time_status mr-3" name="first_time_status" value="Tidak" checked>Tidak
						  </label>
						</div>
					</div>
				</div>

			<div class="form-navigation">
					<button type="button" class="btn btn-secondary" disabled
							style="background: transparent; border: none; color: transparent; pointer-events: none;">
					</button>
                    <button type="button" class="btn btn-primary next-step" data-next="2">Selanjutnya</button>
            </div>

			</div>
		</div>
	</div>
		<!-- B. Detail Peserta -->
	<div class="form-step" data-step="2">
		<div class="container my-5">
			<div class="row">
				<div class="row mt-5">
				<?php if (isset($_SESSION["bypass"])): ?>
					<label class="editableLabel h3" 
						   style="color: <?= $title_color ?>; cursor: pointer; text-transform: capitalize;" 
						   id="content<?= $content_index ?>" 
						   contentID=<?= $content_title[32]["content_id"] ?> 
						   for="content<?= $content_index ?>_input"><?= $content_title[32]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
				<?php else: ?>
					<h3 style="color: <?= $title_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[32]["content_name"] ?></h3>
				<?php endif; ?>
				<?php $content_index++; ?>
				</div>

				<div class="container">
					<div class="row justify-content-center">
						<div class="col-sm-12 col-md-4 col-lg-4 mx-0 px-0 mt-5 pr-md-5 pr-lg-5">
							<div class="floating_label">
						    <input type="text" name="kd_first_name" id="kd_first_name" maxlength="150" required placeholder="">
						<?php if (isset($_SESSION["bypass"])): ?>
							<label class="editableLabel" 
								   style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
								   id="content<?= $content_index ?>" 
								   contentID=<?= $content_title[24]["content_id"] ?> 
								   for="content<?= $content_index ?>_input"><?= $content_title[24]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
						<?php else: ?>
							<label for="kd_first_name" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[24]["content_name"] ?></label>
						<?php endif; ?>
						<?php $content_index++; ?>
						</div>
						</div>

						<div class="col-sm-12 col-md-4 col-lg-4 mx-0 px-0 mt-5 pr-md-5 pr-lg-5">
							<div class="floating_label">
						    <input type="text" name="kd_middle_name" id="kd_middle_name" maxlength="150" placeholder="">
						<?php if (isset($_SESSION["bypass"])): ?>
							<label class="editableLabel" 
								   style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
								   id="content<?= $content_index ?>" 
								   contentID=<?= $content_title[25]["content_id"] ?> 
								   for="content<?= $content_index ?>_input"><?= $content_title[25]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
						<?php else: ?>
							<label for="kd_middle_name" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[25]["content_name"] ?></label>
						<?php endif; ?>
						<?php $content_index++; ?>
							</div>
						</div>

						<div class="col-sm-12 col-md-4 col-lg-4 mx-0 px-0 my-5">
							<div class="floating_label">
						  <input type="text" name="kd_last_name" id="kd_last_name" maxlength="150" placeholder="">
						<?php if (isset($_SESSION["bypass"])): ?>
							<label class="editableLabel" 
								   style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
								   id="content<?= $content_index ?>" 
								   contentID=<?= $content_title[26]["content_id"] ?> 
								   for="content<?= $content_index ?>_input"><?= $content_title[26]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
						<?php else: ?>
							<label for="kd_last_name" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[26]["content_name"] ?></label>
						<?php endif; ?>
						<?php $content_index++; ?>
							</div>
						</div>
					</div>

					<div class="row">
						<div class="col-sm-12 col-md-4 col-lg-4 mx-0 px-0 mt-5 pr-md-4 pr-lg-4">
						<?php if (isset($_SESSION["bypass"])): ?>
							<label class="editableLabel" 
								   style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
								   id="content<?= $content_index ?>" 
								   contentID=<?= $content_title[27]["content_id"] ?> 
								   for="content<?= $content_index ?>_input"><?= $content_title[27]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
						<?php else: ?>
							<label for="birth_date" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[27]["content_name"] ?></label>
						<?php endif; ?>
						<?php $content_index++; ?>
							<input type="date" name="birth_date" id="birth_date" class="form-control" value="<?= date("Y-m-d"); ?>">
						</div>
						<div class="col-sm-12 col-md-4 col-lg-4 mx-0 px-0 mt-5">
						<?php if (isset($_SESSION["bypass"])): ?>
							<label class="editableLabel" 
								   style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
								   id="content<?= $content_index ?>" 
								   contentID=<?= $content_title[28]["content_id"] ?> 
								   for="content<?= $content_index ?>_input"><?= $content_title[28]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
						<?php else: ?>
							<label for="gender" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[28]["content_name"] ?></label>
						<?php endif; ?>
						<?php $content_index++; ?>
							<div>
								<label class="radio-inline mr-5" style="color: <?= $paragraph_color ?>; text-transform: capitalize;"><input class="mr-3" type="radio" name="gender" value="Pria" style="width: 20px; height: 20px;" checked="checked">Pria</label>
								<label class="radio-inline mr-5" style="color: <?= $paragraph_color ?>; text-transform: capitalize;"><input class="mr-3" type="radio" name="gender" value="Wanita" style="width: 20px; height: 20px;">Wanita</label>
							</div>
						</div>
						<div class="col-sm-12 col-md-4 col-lg-4 mx-0 px-0 mt-5 floating_label">
							<div class="floating_label">
						  <input type="text" name="email_peserta" id="email_peserta" maxlength="150" required placeholder="">
						<?php if (isset($_SESSION["bypass"])): ?>
							<label class="editableLabel" 
								   style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
								   id="content<?= $content_index ?>" 
								   contentID=<?= $content_title[29]["content_id"] ?> 
								   for="content<?= $content_index ?>_input"><?= $content_title[29]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
						<?php else: ?>
							<label for="email_peserta" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[29]["content_name"] ?></label>
						<?php endif; ?>
						<?php $content_index++; ?>
							</div>
						</div>

						<div class="row mt-5">
							<h3 style="color: <?= $title_color ?>;">Peserta Dengan Kebutuhan Khusus</h3>
						</div>
						<div class="alert alert-info mt-3">
					<i class="fas fa-info-circle"></i>
					<strong>Informasi:</strong> Section ini bersifat <strong>opsional</strong>.
					Isi hanya jika peserta memiliki kebutuhan khusus yang perlu diketahui.
				</div>

<!-- ========== KEBUTUHAN KHUSUS ========== -->

<div class="container">
	<div class="row justify-content-center">
		<div class="col-sm-12 col-md-4 col-lg-4 mx-0 px-0 mt-5 pr-md-5 pr-lg-5">
			<div class="floating_label ">
			<input type="text" name="kb_first_name" id="kb_first_name" maxlength="150"  placeholder="">
			<label for="kb_first_name" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[19]["content_name"] ?></label>
		</div>
	</div>

	<div class="col-sm-12 col-md-4 col-lg-4 mx-0 px-0 mt-5 pr-md-5 pr-lg-5">
		<div class="floating_label ">
			<input type="text" name="kb_middle_name" id="kb_middle_name" maxlength="150"  placeholder="">
			<label for="kb_middle_name" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[20]["content_name"] ?></label>
		</div>
	</div>

	<div class="col-sm-12 col-md-4 col-lg-4 mx-0 px-0 my-5">
		<div class="floating_label ">
			<input type="text" name="kb_last_name" id="kb_last_name" maxlength="150"  placeholder="">
			<label for="kb_last_name" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[40]["content_name"] ?></label>
		</div>
	</div>
</div>

  <div class="row floating_label">
		<div class="col-sm-12 col-md-6 col-lg-6 mx-0 px-0 my-5 mb-sm-5 pr-md-4 pr-lg-4">
			<input name="kb_khusus" id="kb_khusus" maxlength="500" placeholder=""></input>
			<label for="kb_khusus" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[21]["content_name"] ?></label>
		</div>
	
		<div class="col-sm-12 col-md-6 col-lg-6 mx-0 px-0 mt-5">
			<div class="floating_label ">
				<input name="kb_persyaratan" id="kb_persyaratan" maxlength="500" placeholder=""></input>
				<label for="kb_persyaratan" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[22]["content_name"] ?></label>
			</div>
		</div>
  </div>
</div>

						<hr class="my-5">

                        <!-- UPDATE - RE-ENTRY PERMIT -->
						<div class="row my-5">
							<div class="col-12">
								<?php if (isset($_SESSION["bypass"])) : ?>
									<label class="editableLabel" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" id="content<?= $content_index ?>" contentID=<?= $content_title[73]["content_id"] ?> for="content<?= $content_index ?>_input"><?= $content_title[73]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
								<?php else : ?>
									<label for="kd_permit" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[73]["content_name"] ?></label>
								<?php endif; ?>
								<?php $content_index++; ?>
								<div>
									<label class="radio-inline mr-5" style="color: <?= $paragraph_color ?>; text-transform: capitalize;"><input class="mr-3" type="radio" name="kd_permit" value="Iya" style="width: 20px; height: 20px;">Iya</label>
									<label class="radio-inline mr-5" style="color: <?= $paragraph_color ?>; text-transform: capitalize;"><input class="mr-3" type="radio" name="kd_permit" value="Tidak" style="width: 20px; height: 20px;" checked="checked">Tidak</label>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
				<div class="form-navigation">
				<button type="button" class="btn btn-secondary prev-step" data-prev="1">Sebelumnya</button>
				<button type="button" class="btn btn-primary next-step" data-next="3">Selanjutnya</button>
			</div>
		</div>
	</div>
		<!-- C. Ujian Diploma -->
<div class="form-step" data-step="3">
    <div class="container my-5">
        <div class="row">
            <label class="editableLabel h3 mt-5 pb-2 text-left" 
                   style="color: <?= $title_color ?>; text-transform: capitalize;" 
                   id="content<?= $content_index ?>" 
                   contentID=<?= $content_title[41]["content_id"] ?> 
                   for="content<?= $content_index ?>_input"><?= $content_title[41]["content_name"] ?></label>
            <span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none">
                <u class="float-right mt-5" style="cursor: pointer;">[Edit]</u>
            </span>
            <input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
            <?php $content_index++; ?>
        </div>
        
        <!-- Live Exam Options -->
        <div class="row text-left" id="ujian_diploma_live">
            <?php foreach ($grade_and_price_title as $row): ?>
                <div class="col-sm-12 col-md-6 col-lg-6 mt-4">
                    <h4 style="color: <?= $title_color ?>; cursor: pointer; text-transform: capitalize;"><?= $row['kategori'] ?></h4>			
                    <?php foreach ($grade_and_price as $row1): ?>
                        <?php if ($row['kategori'] == $row1['kategori']): ?>
                            <label class="form-check form-check-inline my-3 mr-5 text-left" style="color: <?= $paragraph_color ?>; text-transform: capitalize;">
                                <input class="mr-3 chk_ujian_diploma" type="checkbox" name="chk_ujian_diploma" value="<?=  $row1['grade_and_price_id']."-".$row1['price'] ?>" style="width: 20px; height: 20px;">
                                <?=  $row1['grade'] ?>
                            </label>	
                        <?php endif ?>
                    <?php endforeach ?>
                </div>
            <?php endforeach ?>
        </div>

        <!-- Digital Exam Options -->
        <div class="row text-left" id="ujian_diploma_digital">
            <?php foreach ($grade_and_price_title as $row): ?>
                <div class="col-sm-12 col-md-6 col-lg-6 mt-4">
                    <?php if (strtolower($row['kategori']) == "performance recital"): ?>
                        <h4 style="color: <?= $title_color ?>; cursor: pointer; text-transform: capitalize;"><?= $row['kategori'] ?></h4>	
                    <?php endif ?>		
                    <?php foreach ($grade_and_price as $row1): ?>
                        <?php if ($row['kategori'] == $row1['kategori'] && strtolower($row['kategori']) == "performance recital" && strtoupper($row1['grade']) != "FTCL"): ?>
                            <label class="form-check form-check-inline my-3 mr-5 text-left" style="color: <?= $paragraph_color ?>; text-transform: capitalize;">
                                <input class="mr-3 chk_ujian_diploma_digital" type="checkbox" name="chk_ujian_diploma_digital" value="<?=  $row1['grade_and_price_id']."-".$row1['price_digital'] ?>" style="width: 20px; height: 20px;">
                                <?=  $row1['grade'] ?>
                            </label>	
                        <?php endif ?>
                    <?php endforeach ?>
                </div>
            <?php endforeach ?>
        </div>

        <!-- Instrument Selection and Price -->
        <div class="row mt-5">
            <!-- Instrument Selection -->
            <div class="col-sm-12 col-md-6 col-lg-6 mx-0 px-0 pr-md-5 pr-lg-5">
                <?php if (isset($_SESSION["bypass"])): ?>
                    <label class="editableLabel" 
                           style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
                           id="content<?= $content_index ?>" 
                           contentID=<?= $content_title[42]["content_id"] ?> 
                           for="content<?= $content_index ?>_input"><?= $content_title[42]["content_name"] ?></label>
                    <span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none">
                        <u class="float-right" style="cursor: pointer;">[Edit]</u>
                    </span>
                    <input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
                <?php else: ?>
                   <label for="kd_subject" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;">Subjek / Instrumen*</label>
                <?php endif; ?>
                <?php $content_index++; ?>
                <select class="form-control" name="kd_subject" id="kd_subject" required>
                    <option value="">Pilih Instrument</option>
                    <?php foreach ($list_instrument as $instrument): ?>
                        <option value="<?= htmlspecialchars($instrument['instrument_id']) ?>">
                            <?= htmlspecialchars($instrument['instrument_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Price Display -->
            <div class="col-sm-12 col-md-6 col-lg-6 mx-0 px-0 pr-md-5 pr-lg-5">
                <div class="row floating_label my-4">
                    <input type="text" name="harga" id="harga" maxlength="150" value="-" readonly required>
                    <?php if (isset($_SESSION["bypass"])): ?>
                        <label class="editableLabel" 
                               style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
                               id="content<?= $content_index ?>" 
                               contentID=<?= $content_title[43]["content_id"] ?> 
                               for="content<?= $content_index ?>_input"><?= $content_title[43]["content_name"] ?></label>
                        <span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none">
                            <u class="float-right" style="cursor: pointer;">[Edit]</u>
                        </span>
                        <input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
                    <?php else: ?>
                        <label for="harga" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[43]["content_name"] ?></label>
                    <?php endif; ?>
                    <?php $content_index++; ?>
                </div>
            </div>
        </div>

        <!-- Navigation Buttons -->
        <div class="form-navigation mt-5">
            <button type="button" class="btn btn-secondary prev-step" data-prev="2">Sebelumnya</button>
            <button type="button" class="btn btn-primary next-step" data-next="4">Selanjutnya</button>
        </div>
    </div>
</div>
				<!-- D. Tentang Ujian -->
	<div class="form-step" data-step="4">
		<div class="container my-5">
			<div>
			   <label  class="editableLabel h3 mt-5 pb-2 text-left" 
					   style="color: <?= $title_color ?>; text-transform: capitalize;" 
					   id="content<?= $content_index ?>" 
					   contentID=<?= $content_title[13]["content_id"] ?> 
					   for="content<?= $content_index ?>_input"><?= $content_title[13]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mt-5" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
					<?php $content_index++; ?>
			</div>

			<div class="container">
				<!-- Tipe Ujian -->
				<div class="row mt-5">
					<div class="col-12">
				<?php if (isset($_SESSION["bypass"])): ?>
					<label class="editableLabel" 
						   style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
						   id="content<?= $content_index ?>" 
						   contentID=<?= $content_title[68]["content_id"] ?> 
						   for="content<?= $content_index ?>_input"><?= $content_title[68]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
				<?php else: ?>
					<label for="exam_type" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[68]["content_name"] ?></label>
				<?php endif; ?>
				<?php $content_index++; ?>
					</div>
					<div class="col-12">
						<?php if ($live_exam_status && $digital_exam_status): ?>
							<div class="form-check-inline" style="color: <?= $paragraph_color ?>;">
							  <label class="form-check-label mr-5">
							    <input type="radio" style="width: 20px; height: 20px;" class="exam_type mr-3" name="exam_type" value="Digital Exam">Digital Exam
							  </label>
							</div>	
							<div class="form-check-inline" style="color: <?= $paragraph_color ?>;">
							  <label class="form-check-label mr-5">
							    <input type="radio" style="width: 20px; height: 20px;" class="exam_type mr-3" name="exam_type" value="Live Exam" checked>Live Exam
							  </label>
							</div>
						<?php elseif($digital_exam_status): ?>
							<div class="form-check-inline" style="color: <?= $paragraph_color ?>;">
							  <label class="form-check-label mr-5">
							    <input type="radio" style="width: 20px; height: 20px;" class="exam_type mr-3" name="exam_type" value="Digital Exam" checked>Digital Exam
							  </label>
							</div>	
						<?php elseif($live_exam_status): ?>
							<div class="form-check-inline" style="color: <?= $paragraph_color ?>;">
							  <label class="form-check-label mr-5">
							    <input type="radio" style="width: 20px; height: 20px;" class="exam_type mr-3" name="exam_type" value="Live Exam" checked>Live Exam
							  </label>
							</div>
						<?php else: ?>
							<div class="form-check-inline" style="color: <?= $paragraph_color ?>;">
							  <label class="form-check-label mr-5">
							    <input type="radio" style="width: 20px; height: 20px;" class="exam_type mr-3" name="exam_type" value="Digital Exam">Digital Exam
							  </label>
							</div>	
							<div class="form-check-inline" style="color: <?= $paragraph_color ?>;">
							  <label class="form-check-label mr-5">
							    <input type="radio" style="width: 20px; height: 20px;" class="exam_type mr-3" name="exam_type" value="Live Exam" checked>Live Exam
							  </label>
							</div>	
						<?php endif ?>
					</div>
				</div>

				<!-- Lokasi Ujian -->
				<div class="row my-5 pb-3">
					<div class="floating_label">
				    <input type="text" name="exam_location" id="exam_location" maxlength="255" required placeholder="">
				<?php if (isset($_SESSION["bypass"])): ?>
					<label class="editableLabel" 
						   style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 
						   id="content<?= $content_index ?>" 
						   contentID=<?= $content_title[14]["content_id"] ?> 
						   for="content<?= $content_index ?>_input"><?= $content_title[14]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
				<?php else: ?>
					<label for="exam_location" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[14]["content_name"] ?></label>
				<?php endif; ?>
				<?php $content_index++; ?>
					</div>
				</div>	

				<!-- Preffered Date -->
				
				<div class="row mt-5">

                    <?php if (isset($_SESSION["bypass"])) : ?>
                            <label class="editableLabel" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" id="content<?= $content_index ?>" contentID=<?= $content_title[70]["content_id"] ?> for="content<?= $content_index ?>_input"><?= $content_title[70]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
                        <?php else : ?>
                            <label for="preferred_date" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[70]["content_name"] ?></label>
                    <?php endif; ?>
				</div>
                <div class="mb-5" id="area-jadwal">
					<?php if ($check_rows > 0): ?>
						<?php foreach ($data_jadwal as $row): ?>
        				<div class="mb-5">
							<ul class="list-group">
									<li class="list-group-item">
												<label class="editableLabel h4 d-block" 
												style="display:block; text-transform: capitalize;" 
												id="content<?= $content_index_session ?>" 
												contentID=<?= $content_title_session[4]["content_id"] ?> 
												for="content<?= $content_index_session ?>_input"><?= $content_title_session[4]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index_session ?>" for="content<?= $content_index_session ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit Header]</u></span><input value="" type="text" id="content<?= $content_index_session ?>_input" name="content<?= $content_index_session ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index_session ?>').attr('contentID'),$('#content<?= $content_index_session ?>').text())" style="display: none">
												<?php $content_index_session++; ?>

												<p id="preferred_date" class="text-left p" style="text-transform: capitalize; overflow-y: auto;"><?= $row["session"] ?></p>   
										</li>
										<li class="list-group-item">
											<label class="editableLabel h4 d-block" 
												style="display:block; text-transform: capitalize;" 
												id="content<?= $content_index_session ?>" 
												contentID=<?= $content_title_session[6]["content_id"] ?> 
												for="content<?= $content_index_session ?>_input"><?= $content_title_session[6]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index_session ?>" for="content<?= $content_index_session ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit Header]</u></span><input value="" type="text" id="content<?= $content_index_session ?>_input" name="content<?= $content_index_session ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index_session ?>').attr('contentID'),$('#content<?= $content_index_session ?>').text())" style="display: none">
												<?php $content_index_session++; ?>

											<label class="editableLabel h6" 
												style="display:inline-block; text-transform: capitalize;" 
												id="content<?= $content_index_session ?>" 
												contentID=<?= $content_title_session[7]["content_id"] ?> 
												for="content<?= $content_index_session ?>_input"><?= $content_title_session[7]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index_session ?>" for="content<?= $content_index_session ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit Date]</u></span><input value="" type="text" id="content<?= $content_index_session ?>_input" name="content<?= $content_index_session ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index_session ?>').attr('contentID'),$('#content<?= $content_index_session ?>').text())" style="display: none">
												<span style="display:inline-block; text-transform: capitalize;"> <?= date("d F Y H:i", strtotime($row["start_event"])) ?></span>
												<?php $content_index_session++; ?>
										</li>									
										<li class="list-group-item">
											<!-- <p class="h4" style="text-transform: capitalize;"><?= $content_title_session[4]["content_name"] ?> :</p> -->
											<label class="editableLabel h4 d-block" 
												style="display:block; text-transform: capitalize;" 
												id="content<?= $content_index_session ?>" 
												contentID=<?= $content_title_session[9]["content_id"] ?> 
												for="content<?= $content_index_session ?>_input"><?= $content_title_session[9]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index_session ?>" for="content<?= $content_index_session ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit Header]</u></span><input value="" type="text" id="content<?= $content_index_session ?>_input" name="content<?= $content_index_session ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index_session ?>').attr('contentID'),$('#content<?= $content_index_session ?>').text())" style="display: none">
												<?php $content_index_session++; ?>

											<label class="editableLabel h6" 
												style="display:inline-block; text-transform: capitalize;" 
												id="content<?= $content_index_session ?>" 
												contentID=<?= $content_title_session[5]["content_id"] ?> 
												for="content<?= $content_index_session ?>_input"><?= $content_title_session[5]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index_session ?>" for="content<?= $content_index_session ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit Date]</u></span><input value="" type="text" id="content<?= $content_index_session ?>_input" name="content<?= $content_index_session ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index_session ?>').attr('contentID'),$('#content<?= $content_index_session ?>').text())" style="display: none">
												<span style="display:inline-block; text-transform: capitalize;"> <?= date("d F Y H:i", strtotime($row["end_event"])) ?></span>
										</li>
										<li class="list-group-item">
											<label class="editableLabel h4 d-block" 
												style="display:block; text-transform: capitalize;" 
												id="content<?= $content_index_session ?>" 
												contentID=<?= $content_title_session[12]["content_id"] ?> 
												for="content<?= $content_index_session ?>_input"><?= $content_title_session[12]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index_session ?>" for="content<?= $content_index_session ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit Header]</u></span><input value="" type="text" id="content<?= $content_index_session ?>_input" name="content<?= $content_index_session ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index_session ?>').attr('contentID'),$('#content<?= $content_index_session ?>').text())" style="display: none">
												<?php $content_index_session++; ?>

											<p class="text-justify p" style="text-transform: capitalize;"><?= $row["event_info"] ?></p>   
										</li>
							</ul>
						</div>
						<?php endforeach ?>
					<?php endif ?>
                </div>	
                     
				<div class="row my-5">

                    <div class="col-12">

                        <?php if (isset($_SESSION["bypass"])): ?>

                            <label class="editableLabel" 

                                style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" 

                                id="content<?= $content_index ?>" 

                                contentID=<?= $content_title[71]["content_id"] ?> 

                                for="content<?= $content_index ?>_input"><?= $content_title[71]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

                            <?php $content_index++; ?>

                            <label class="editableLabel" 

                                style="color: <?= $title_color ?>; cursor: pointer; text-transform: capitalize;" 

                                id="content<?= $content_index ?>" 

                                contentID=<?= $content_title[72]["content_id"] ?> 

                                for="content<?= $content_index ?>_input"><?= $content_title[72]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">	  

                            <?php $content_index++; ?> 

                        <?php else: ?>

                            <label for="note" style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;"><?= $content_title[71]["content_name"]." " ?></label>

                            <a class="note_link" href="sertifikasi/jadwal" target="_blank"><label for="note" style="color: <?= $title_color ?>; cursor: pointer; text-transform: capitalize;"><?= " ".$content_title[72]["content_name"] ?></label></a>

                        <?php endif; ?>

                    </div>
                </div>
				<div class="form-navigation">
				<button type="button" class="btn btn-secondary prev-step" data-prev="3">Sebelumnya</button>
				<button type="button" class="btn btn-primary next-step" data-next="5">Selanjutnya</button>
				</div>
		    </div>
		</div>
	</div>
		
		<!-- F. Payment -->
	<div class="form-step" data-step="5">
		<div class="container my-5">
			<div class="text-left">
				<label class="editableLabel h3 mt-5 pb-2 text-left" 
					   style="color: <?= $title_color ?>; text-transform: capitalize;" 
					   id="content<?= $content_index ?>" 
					   contentID=<?= $content_title[35]["content_id"] ?> 
					   for="content<?= $content_index ?>_input"><?= $content_title[35]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mt-5" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
					<?php $content_index++; ?>
			</div>
			<div class="row my-5 text-center">
				<div class="col-12">
					<label class="editableLabel p text-center"
						   style="color:<?= $paragraph_color ?>"
						   id="content<?= $content_index ?>" 
						   contentID=<?= $content_title[65]["content_id"] ?> 
						   for="content<?= $content_index ?>_input"><?= nl2br($content_title[65]["content_name"]) ?></label>
							<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mb-4" style="cursor: pointer;">[Edit Header 1]</u></span>
							<textarea  value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2 textarea1" maxlength="500" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none" cols="40" rows="10"></textarea>
							<?php $content_index++; ?>
				</div>
				<div class="col-12">
					<label class="editableLabel p text-center"
						   style="color:<?= $paragraph_color ?>; display: inline;"
						   id="content<?= $content_index ?>" 
						   contentID=<?= $content_title[66]["content_id"] ?> 
						   for="content<?= $content_index ?>_input"><?= nl2br($content_title[66]["content_name"]) ?></label>
							<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mb-4" style="cursor: pointer;">[Edit Fee]</u></span>
							<textarea  value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2 textarea1" maxlength="500" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none" cols="40" rows="10"></textarea>
							<?php $content_index++; ?>
					<p class="mt-2" style="color:<?= $paragraph_color ?>; display: inline;"><?= rupiah($admin_fee[0]['admin_fee_price']) ?></p>
					<label class="editableLabel p text-center"
						   style="color:<?= $paragraph_color ?>; display: inline;"
						   id="content<?= $content_index ?>" 
						   contentID=<?= $content_title[67]["content_id"] ?> 
						   for="content<?= $content_index ?>_input"><?= nl2br($content_title[67]["content_name"]) ?></label>
							<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mb-4" style="cursor: pointer;">[Edit Fee 1]</u></span>
							<textarea  value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2 textarea1" maxlength="500" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none" cols="40" rows="10"></textarea>
							<?php $content_index++; ?>
				</div>


				<div class="col-12">
					<label class="editableLabel p text-center"
						   style="color:<?= $paragraph_color ?>"
						   id="content<?= $content_index ?>" 
						   contentID=<?= $content_title[36]["content_id"] ?> 
						   for="content<?= $content_index ?>_input"><?= nl2br($content_title[36]["content_name"]) ?></label>
							<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mb-4" style="cursor: pointer;">[Edit]</u></span>
							<textarea  value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2 textarea1" maxlength="500" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none" cols="40" rows="10"></textarea>
							<?php $content_index++; ?>
				</div>	

			</div>			
			<div class="container">
				<div class="row justify-content-start">
					<div class="col-12">
						<label class="editableLabel mt-3" 
							   style="color: <?= $paragraph_color ?>; " 
							   id="content<?= $content_index ?>" 
							   contentID=<?= $content_title[37]["content_id"] ?> 
							   for="content<?= $content_index ?>_input"><?= $content_title[37]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mt-3" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
						<?php $content_index++; ?>
					</div>
					<div class="col-12">
						<input style="color: <?= $paragraph_color ?>; cursor: pointer; text-transform: capitalize;" class = "upload_file form-control-file" type="file" name="uploaded_payment_proof" id="uploaded_payment_proof" onChange="return validate_file_payment(this)">
						<label class="btn btn-primary px-3" for="uploaded_payment_proof">Upload File<i class="fa fa-upload ml-3"></i></label>	
					</div>
				</div>
				<div class="row justify-content-end mt-5" style="background-color: <?= $button_color ?>;">
					<input type="hidden" name="admin_fee" id="admin_fee" value="<?= $admin_fee[0]['admin_fee_price'] ?>">
					<label class="editableLabel my-3 px-3" 
						   style="color: <?= $font_color ?>;" 
						   id="content<?= $content_index ?>" 
						   contentID=<?= $content_title[38]["content_id"] ?> 
						   for="content<?= $content_index ?>_input"><?= $content_title[38]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mt-3" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
					<?php $content_index++; ?>
					<label class="my-3 pr-3" id="subtotal" style="color: <?= $font_color ?>;">IDR 0,00</label>
					<label class="my-3 pr-3 d-none" id="subtotal_store" style="color: <?= $font_color ?>;">IDR 0,00</label>
				</div>
				<div class="row justify-content-end mt-3">
					<label class="editableLabel my-3 px-3" 
						   style="color: <?= $paragraph_color ?>;" 
						   id="content<?= $content_index ?>" 
						   contentID=<?= $content_title[39]["content_id"] ?> 
						   for="content<?= $content_index ?>_input"><?= $content_title[39]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mt-3" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
					<?php $content_index++; ?>
					<label class="my-3 pr-3 h2" id="amount" style="color: <?= $title_color ?>;">IDR 0,00</label>	
					<label class="my-3 pr-3 d-none" id="amount_store" style="color: <?= $font_color ?>;">IDR 0,00</label>
				</div>
			</div>
			<div class="row my-3 justify-content-start">
			</div>

			<!-- Hidden fields untuk sinkron ke PHP -->
			 
			<input type="hidden" name="form_genre" id="form_genre" value="Diploma">

			<input type="hidden" name="preferred_date" id="preferred_date_input">

			<input type="hidden" name="grade_and_price_id" id="grade_and_price_id">
			<input type="hidden" name="grade_and_price" id="grade_and_price">

			<input type="hidden" name="upload_payment" id="upload_payment">

			<!-- Modal Agreement -->

			<div class="form-navigation">
					<button type="button" class="btn btn-secondary prev-step" data-prev="4">Sebelumnya</button>
					<button type="button" class="btn btn-success" data-toggle="modal" data-target="#tata-tertib">Submit Data Pendaftaran</button>

				<div class="modal fade p-0" id="tata-tertib" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="z-index: 10004;">
						<div class="modal-dialog modal-dialog-centered modal-lg mx-auto p-0" role="document" style="max-width: 85%; height: auto;">
							<div class="modal-content">
								<div class="modal-body" style="background:url(<?= $background_image_link.$sidebar_background ?>) no-repeat center center fixed;
								   background-size: cover;
								   -webkit-background-size: cover;
						  		   -moz-background-size: cover;
						  		   -o-background-size: cover;
						  		    background-size: cover; color: <?= $paragraph_color ?>">
									<div class="container-fluid">
										<div class="row mb-4">
											<div class="col">
												<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;"><i class="fa fa-window-close"></i></span></button>
											</div>
										</div>
										<div class="row">
											<?php foreach ($data_tata_tertib as $row): ?>
											<div class="mb-5">
												<h2 class="mt-4 mb-5" style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"><?= $row["tata_tertib_title"] ?></h2>
												<div class="text-center" style="color:<?=$paragraph_color;?>;"><?= $row["tata_tertib_info"] ?></div>
												<div class="container-fluid mt-4">

													<div class="d-flex justify-content-between">

														<div class="flex-grow-2">
														
															<div class="form-check-inline" style="color: <?= $paragraph_color ?>;">
                            
																<label class="form-check-label">
                               			 							
																	<input id="agreement_true" type="radio" style="width: 20px; height: 20px;" class="agreement mr-2" name="agreement" value="Iya">Setuju
                            									
																</label>

                        									</div>

														</div>

														<div class="flex-grow-2">

                        									<div class="form-check-inline" style="color: <?= $paragraph_color ?>;">

                           								 		<label class="form-check-label">

                                									<input id="agreement_false" type="radio" style="width: 20px; height: 20px;" class="agreement mr-2" name="agreement" value="Tidak">Tidak Setuju
                            
																</label>
                        
															</div>

														</div>
   
													</div>
												</div> 
													
												<div class="container-fluid mt-4">

													<div class="row justify-content-center">
													
														<div class="col-sm-12 col-xs-12 col-md-4 col-lg-3" style="display: none;" id="add_record_button">

														<button class="btn btn-primary btn-block" onclick="AddRecord(); return false;" style="text-transform: uppercase;">
															SUBMIT
														</button>
														</div>

														<div class="col-sm-12 col-xs-12 col-md-4 col-lg-3" style="display: none;" id="back_button">

															<button class="btn btn-primary btn-block mt-3" onclick="BackRecord(); return false;" style="text-transform: uppercase; color: <?= $font_color ?>; background-color: <?= $button_color ?>;">KEMBALI</button>

														</div>
											
													</div>

												</div>  
											</div>
											<?php endforeach ?>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
		</div>
	</form>		
</div>
<script src="js/web/form/form_diploma.js"></script>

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
			if (e.keyCode != null) 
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
			if (e.keyCode != null) 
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