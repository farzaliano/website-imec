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

	// Direct to page account
	if(!isset($_SESSION['bypassm']))
	{
		header("Location: masuk");

		exit;
	}

	// Setting Background, Side Background, dan Font Color
	$revenue = 6;

	// Link
	$loading_link = "../img/loading/";
	$ads_link = "../img/iklan/";
	$voucher_image_link = "../img/membership/voucher/";
	$file_link = "../files/membership_only_pages/";
	$navigasi_logo = "../img/";
	$footer_image_social_link = "../img/footer/social/";
	$footer_image_app_link = "../img/footer/app/";
	// $background_image_link = "../img/navigasi_menu/";
	$logo_link = "../";
	$menu = "navbar";

	// Content
	$side_menu_id = "membership";

	$query_content_title = "SELECT content_id, content_name FROM content WHERE category = ?";

	$params = array("s" , $side_menu_id);

	$content_title  = queryReadAll($query_content_title,$params);

	$content_index = 0;

	// Cek data user
	if (isset($_SESSION['idm'])) {

		$id = $_SESSION['idm'];
		$kode = substr($id, 4, 2);

		if ($kode == '02') {

			// Member
			$query_data_member = "SELECT member_id, nama, kategori_member, member_membership, membership_name, expire_date FROM member m join membership p on m.member_membership = p.membership_id WHERE member_id = ?";

			$params = array("s" , $id);

			$data_member  = queryReadAll($query_data_member,$params);

			// Schedule
			$query_data_schedule = "SELECT exam_schedule_name, exam_schedule_start_date, exam_schedule_end_date FROM member_schedule s join member m on s.member_id = m.member_id join exam_schedule e on e.exam_schedule_id = s.exam_schedule_id WHERE m.member_id = ? AND exam_schedule_end_date >= DATE(NOW())";

			$params = array("s" , $id);

			$data_schedule  = queryReadAll($query_data_schedule,$params);

			// Reward
			$query_data_reward = "SELECT reward_point FROM member_reward WHERE member_id = ? ORDER BY reward_receive_date DESC";

			$params = array("s" , $id);

			$data_reward  = queryReadAll($query_data_reward,$params);

			$total_point = 0;
			for ($i=0; $i < count($data_reward) ; $i++) { 
				$total_point += $data_reward[$i]["reward_point"];
			}

			$membership_id = $data_member[0]['member_membership'];
		}
		else if ($kode == '01')
		{
			// Result
			$query_data_result = "SELECT member_id, nama, email from member WHERE applicant_id = ?";

			$params = array("s" , $id);

			$data_result  = queryReadAll($query_data_result,$params);

			// Member
			$query_data_member = "SELECT applicant_id, nama, kategori_applicant, applicant_membership, membership_name, expire_date FROM applicant a join membership p on a.applicant_membership = p.membership_id WHERE applicant_id = ?";

			$params = array("s" , $id);

			$data_member  = queryReadAll($query_data_member,$params);

			// Reward
			$query_data_reward = "SELECT reward_point FROM applicant_reward WHERE applicant_id = ? ORDER BY reward_receive_date DESC";

			$params = array("s" , $id);

			$data_reward  = queryReadAll($query_data_reward,$params);

			$total_point = 0;
			for ($i=0; $i < count($data_reward) ; $i++) { 
				$total_point += $data_reward[$i]["reward_point"];
			}

			$membership_id = $data_member[0]['applicant_membership'];
		}
		else
		{
			header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    		exit;
		}
	}
	else
	{
		header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}

	// Menu
	$query_data_menu = "SELECT daftar_jadwal_ujian, exam_result, exam_schedule, exam_reports, appointment_detail, ubah_data_akun, reward_points, voucher from account_information_access WHERE membership_id = ?";

	$params = array("s" , $membership_id);

	$data_menu  = queryReadAll($query_data_menu,$params);
?>

<?php include '../template_header.php' ?>

	<link rel="stylesheet" href="../css/bootstrap/bootstrap.min.css">
	<link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
	<link rel="stylesheet" href="../css/web/sidebar.css">
	<link rel="stylesheet" href="../css/web/navigation.css">
	<link rel="stylesheet" href="../css/web/tipesertifikasi.css">
	<link rel="stylesheet" href="../css/web/footer.css">
	<link rel="stylesheet" href="../css/web/index.css">
	<link rel="stylesheet" href="../css/web/overlay-image.css">
	<link rel="stylesheet" href="../css/web/loading.css">
	<link rel="stylesheet" href="../css/web/iklan.css">
	<link rel="stylesheet" href="../css/web/account.css">
	<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
	<link rel="stylesheet" href="../css/DataTables/DataTables-1.10.18/css/dataTables.bootstrap4.min.css"/>
	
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
            rgba(150, 0, 255, 0.9),
            rgba(60, 0, 80, 0.1) 70%,
            transparent 100%
        ),

        /* Glow kanan memanjang */
        radial-gradient(
            900px 450px at 85% 10%,
            rgba(170, 0, 255, 0.9),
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
	.content-lv2 .sidebar {
    background: rgba(255, 255, 255, 0.05); /* Efek kaca transparan */
    backdrop-filter: blur(10px);
    border-right: 1px solid rgba(255, 255, 255, 0.1);
    padding: 20px;
    min-height: 100vh;
}

/* Judul Sidebar (Informasi Akun) */
.title-content {
    font-size: 1.2rem;
    letter-spacing: 1px;
    padding-bottom: 15px;
    border-bottom: 2px solid rgba(150, 0, 255, 0.5);
    margin-bottom: 25px !important;
    display: block;
}

/* Navigasi */
.sidebar ul {
    padding-left: 0;
    list-style: none;
}

.sidebar ul li {
    margin-bottom: 8px;
}

.sidebar ul li a {
    display: flex;
    align-items: center;
    padding: 12px 15px;
    border-radius: 12px;
    transition: all 0.3s ease;
    text-decoration: none !important;
    font-weight: 500;
    font-size: 0.95rem;
    color: rgba(255, 255, 255, 0.7) !important; /* Warna teks standar */
}

/* Efek Hover */
.sidebar ul li a:hover {
    background: rgba(150, 0, 255, 0.2);
    color: #fff !important;
    transform: translateX(5px);
}

/* Link Aktif */
.sidebar ul li a.active_navbar {
    background: linear-gradient(45deg, #9600ff, #ae00ff);
    color: #fff !important;
    box-shadow: 0 4px 15px rgba(150, 0, 255, 0.3);
}

/* Menghilangkan ikon fa-play lama agar lebih modern */
.sidebar ul li i.fa-play {
    display: none; 
}

/* Menambahkan icon dot kecil sebagai pengganti (Opsional) */
.sidebar ul li a::before {
    content: '';
    width: 6px;
    height: 6px;
    background: currentColor;
    border-radius: 50%;
    margin-right: 12px;
    opacity: 0.5;
}
	/* Link Text */
    .nav-item a {
        /* color: #ffffff !important; */
        text-decoration: none !important;
        font-weight: 500;
        font-size: 1rem;
        transition: 0.3s;
    }

    /* Hover & Active States */
    .nav-item:hover {
        background: rgba(163, 51, 255, 0.1);
        transform: translateX(5px);
    }

    /* State Aktif (Berdasarkan side_menu_order) */
    .nav-item.active-item {
        background: rgba(163, 51, 255, 0.15);
    }
    
    .nav-item.active-item a {
        color: #a333ff !important;
        font-weight: 700;
    }

    /* Action Buttons (Primary) */
    .btn-custom-action {
        background-color: #3b82f6 !important; /* Biru cerah sesuai gambar */
        border: none;
        border-radius: 8px;
        padding: 12px;
        font-weight: 600;
        color: white;
        transition: 0.3s;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        width: 100%;
        margin-top: 15px;
    }

    .btn-custom-action:hover {
        background-color: #2563eb !important;
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(59, 130, 246, 0.3);
    }
	.navbar-nav {
        gap: 8px; /* Jarak antar menu */
    }

    .nav-item {
        list-style: none;
        display: flex;
        align-items: center;
        padding: 12px 15px;
        border-radius: 10px;
        transition: all 0.3s ease;
        cursor: pointer;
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

			.content-lv2 .sidebar ul li.active_navbar {
				color: <?=$title_color ?>;
			}

			.valid {
				color: <?= $paragraph_color ?>;
			}

			.invalid {
				color: <?= $paragraph_color ?>;
			}

			.dataTables_wrapper {
				margin-top: 50px;
			}

			.table {
				margin-top: 50px;
			}

			@media (max-width: 767px) {
				div.dataTables_wrapper div.dataTables_length, div.dataTables_wrapper div.dataTables_filter, div.dataTables_wrapper div.dataTables_info, div.dataTables_wrapper div.dataTables_paginate {
					text-align: left;
				}
			}

			.dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter, .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_processing, .dataTables_wrapper .dataTables_paginate {
				color: <?= $title_color ?>;
			}
			/* Card Account Style */
.account-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
    margin-top: 2rem;
    color: white;
}

.user-badge {
    background: linear-gradient(45deg, #9600ff, #ae00ff);
    padding: 5px 15px;
    border-radius: 50px;
    font-size: 0.8rem;
    font-weight: bold;
    text-transform: uppercase;
    display: inline-block;
    margin-bottom: 10px;
}

.info-group {
    margin-bottom: 20px;
    border-left: 3px solid rgba(150, 0, 255, 0.5);
    padding-left: 15px;
}

.info-label {
    font-size: 0.85rem;
    color: rgba(255, 255, 255, 0.6);
    margin-bottom: 0;
    display: block;
}

.info-value {
    font-size: 1.2rem;
    font-weight: 600;
    color: #fff;
}

.icon-box {
    width: 50px;
    height: 50px;
    background: rgba(150, 0, 255, 0.2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 15px;
    color: #ae00ff;
    font-size: 1.5rem;
}
	</style>
</head>

<?php include '../template_navbar.php' ?>
<div class="bg-aurora"></div>

	<div class="content-lv2" >
		<div class="column show-sidebar">
			<button class="navbar-toggler" id="toggle" style="background-color: <?= $font_button ?>; border-radius: 0px;"><i class="fa fa-th-list" style="z-index: 10001; color: <?= $main_button ?>;"></i></button>
		</div>
		<div class="column sidebar">
			<label class="editableLabel h3 title-content mt-3" 
				   style="color: <?=$title_color;?>; font-weight: bold; text-transform: capitalize;" 
				   id="content<?= $content_index ?>" 
				   contentID=<?= $content_title[0]["content_id"] ?> 
				   for="content<?= $content_index ?>_input"><?= $content_title[0]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mt-3" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
				<?php $content_index++; ?>
			<ul class="navbar-nav ml-auto mt-3">
				<?php if ($kode == '01'): ?>
				<li class="nav-item">
					<!-- <i class="fa fa-play" aria-hidden="true"></i> -->
					<a class="menu <?php if ($kode == '02')
					{
						echo " active_navbar";
					}?>" id="sidemenucapt<?= $content_index ?>" contentID=<?= $content_title[49]["content_id"] ?>  for="sidemenucapt<?= $content_index ?>_input" onclick="show_lihat_kandidat(); return false;" style="text-transform: capitalize;"><?= $content_title[49]["content_name"] ?></a>
					<input spanCaptionID="sidemenucapt<?= $content_index ?>" value="" type="text" id="sidemenucapt<?= $content_index ?>_input" name="sidemenucapt<?= $content_index ?>_input" class="blur" maxlength="100" onfocusout="changeLabelCaption($('#sidemenucapt<?= $content_index ?>').attr('contentID'),$('#sidemenucapt<?= $content_index ?>').text())" style="display: none">
					<span class="editableLabel2" forLabel="sidemenucapt<?= $content_index ?>" for="sidemenucapt<?= $content_index ?>_input" style="color: blue; display: none;cursor:  pointer;">
						<u class="ml-2 float-right">[Edit]</u>
					</span>
					<?php $content_index++; ?>
				</li>
				<?php endif ?>
				
			</ul>
		</div>

		<div class="column content container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-11 col-lg-10 mt-5">
            
            <div class="account-card" data-aos="fade-down" data-aos-duration="1500" 
                 style="background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(15px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 20px; padding: 40px; box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2); color: white;">
                
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="mb-2">
                            <label class="editableLabel h5" 
                                   style="text-transform: capitalize; color: <?= $title_color ?>; opacity: 0.8;" 
                                   id="content<?= $content_index ?>" 
                                   contentID="<?= $content_title[8]["content_id"] ?>" 
                                   for="content<?= $content_index ?>_input">
                                   <?= $content_title[8]["content_name"] ?>
                            </label>
                            <span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: #3b82f6; display: none"><u style="cursor: pointer;">[Edit]</u></span>
                            <input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
                        </div>

                        <h1 class="display-4 font-weight-bold mb-4" style="color: white; text-transform: capitalize;">
                            <?= $data_member[0]["nama"] ?>
                        </h1>

                        <div class="row mt-4">
                            <div class="col-sm-6 mb-3" data-aos="fade-up" data-aos-duration="1500">
                                <div style="border-left: 3px solid <?= $title_color ?>; padding-left: 15px;">
                                    <small style="color: rgba(255,255,255,0.5); display: block; text-transform: uppercase; letter-spacing: 1px;">Status Keanggotaan</small>
                                    <h5 style="color: <?= $paragraph_color ?>; margin: 0;">
                                        <span style="color: <?= $title_color ?>"><?= ($kode == '02' ? $data_member[0]["kategori_member"] : $data_member[0]["kategori_applicant"]) ?> - </span> 
                                        <?= $data_member[0]["membership_name"] ?>
                                    </h5>
                                </div>
                            </div>

                            <div class="col-sm-6 mb-3" data-aos="fade-up" data-aos-duration="2000">
                                <div style="border-left: 3px solid <?= $title_color ?>; padding-left: 15px;">
                                    <small style="color: rgba(255,255,255,0.5); display: block; text-transform: uppercase; letter-spacing: 1px;">ID Identitas</small>
                                    <h5 style="color: <?= $paragraph_color ?>; margin: 0;">
                                        Member ID : <?= ($kode == '02' ? $data_member[0]["member_id"] : $data_member[0]["applicant_id"]) ?>
                                    </h5>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4" data-aos="fade-up" data-aos-duration="2500">
                            <div class="p-3 rounded-lg" style="background: rgba(255,255,255,0.05); display: inline-block;">
                                <label class="editableLabel mb-0" 
                                       style="color: <?= $title_color ?>; font-weight: bold;" 
                                       id="content<?= $content_index+1 ?>" 
                                       contentID="<?= $content_title[22]["content_id"] ?>" 
                                       for="content<?= $content_index+1 ?>_input">
                                       <?= $content_title[22]["content_name"] ?>
                                </label>
                                <span class="editableLabel2" forLabel="content<?= $content_index+1 ?>" for="content<?= $content_index+1 ?>_input" style="color: #3b82f6; display: none"><u style="cursor: pointer;">[Edit]</u></span>
                                
                                <span class="ml-2" style="color: #ffc107; font-weight: 600;">
                                    <i class="fa fa-calendar-o mr-1"></i> <?= date("d F Y", strtotime($data_member[0]["expire_date"])); ?>
                                </span>

                                <input value="" type="text" id="content<?= $content_index+1 ?>_input" name="content<?= $content_index+1 ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index+1 ?>').attr('contentID'),$('#content<?= $content_index+1 ?>').text())" style="display: none">
                            </div>
                        </div>
                        <?php $content_index += 2; ?>
                    </div>

                    <div class="col-md-4 d-none d-md-block text-center" style="opacity: 0.1;">
                        <i class="fa fa-id-card-o" style="font-size: 10rem; color: white;"></i>
                    </div>
                </div>
            </div>

            <div id="registration-focus-container" class="mt-5" style="display: none;"></div>

        </div>
    </div>
</div>
	</div>

	<div class="modal fade bd-example-modal-lg" id="view_modal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="z-index: 100010;">
	  <div class="modal-dialog modal-dialog-centered modal-lg mx-auto p-0" role="document" style="max-width: 85%; height: auto;">
	    <div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Informasi Exam Report</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<textarea  name="report_info" id="report_info" class="form-control" rows="10" readonly></textarea>
				</div>
			</div>
	    </div>
	  </div>
	</div>

	<div class="modal fade bd-example-modal-lg" id="view_modal_applicant" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true" style="z-index: 100005;">
	  <div class="modal-dialog modal-dialog-centered modal-lg mx-auto p-0" role="document" style="max-width: 85%; height: auto;">
	    <div class="modal-content" >
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel1">Informasi Member</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<div class="modal-body" style="background:url(<?= $background_image_link.$sidebar_background ?>) no-repeat center center fixed;
				   background-size: cover;
				   -webkit-background-size: cover;
		  		   -moz-background-size: cover;
		  		   -o-background-size: cover;
		  		    background-size: cover;">

		  		<h2 class="modal-title" style="color: <?= $title_color ?>; text-decoration: underline;">Informasi Kandidat</h2>
		  		<br>

				<div class="form-group my-5">
					<h3 class="mb-3" style="color: <?= $title_color ?>">Nama Kandidat :</h3>
					<label name="nama" id="nama" style="color: <?= $paragraph_color ?>"></label>
				</div>
				<div class="form-group mb-5">
					<h3 class="mb-3"style="color: <?= $title_color ?>">Email Kandidat :</h3>
					<label name="email" id="email" style="color: <?= $paragraph_color ?>"></label>
				</div>
				<div class="form-group">
					<h3 class="mb-3"style="color: <?= $title_color ?>">Telepon Kandidat :</h3>
					<label name="telepon" id="telepon" style="color: <?= $paragraph_color ?>"></label>
				</div>
				<br>
				<br>
				<br>
				<div class="my-5 py-5" id="schedule_member"></div>
				<div class="my-5 py-5" id="exam_schedule"></div>
				<div class="my-5 pb-5" id="exam_result"></div>	
				<div class="my-5 py-5" id="exam_report"></div>
				<div class="my-5 py-5" id="exam_appointment_details"></div>
			</div>
	    </div>
	  </div>
	</div>

	<?php include '../template_footer.php'; ?>

<script src="../js/jquery-3.3.1.min.js"></script>
<script src="../js/bootstrap/bootstrap.min.js"></script>
<script src="../js/web/navigation.js"></script>
<script src="../js/web/sidebar.js"></script>
<script src="../js/web/close-overlay.js"></script>
<script src="../js/web/iklan.js"></script>
<script src="../js/web/index.js"></script>
<script src="../js/web/membership/account_information.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="../js/DataTables/jquery.dataTables.min.js"></script>
<script src="../js/DataTables/dataTables.bootstrap4.min.js"></script>

<script>
  AOS.init({ once: true, disable: 'mobile' });
</script>

<script type="text/javascript">
	$(document).ready(function() {
		$('#schedule_member_table').DataTable();
		$('#kandidat_applicant_table').DataTable();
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
		</script>
	<?php } ?>

</body>
</html>