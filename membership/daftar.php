<?php
session_start();
require '../function/dbc.php';
require '../function/query.php';

// Maintenance
$query_data_maintenance = "SELECT * FROM maintenance";
$data_maintenance = query($query_data_maintenance);

if ($data_maintenance[0]['status'] == '1'  && !isset($_SESSION["bypass"])) {
	header("Location: ../maintenance_page");
	exit;
}

// Setting Background, Side Background, dan Font Color
$revenue = 5;

// Link
$footer_image_social_link = "../img/footer/social/";
$footer_image_app_link = "../img/footer/app/";
$background_image_link = "../img/navigasi_menu/";
$loading_link = "../img/loading/";
$ads_link = "../img/iklan/";
$navigasi_logo = "../img/";
$logo_link = "../";
$menu = "navbar";

// Side menu
$side_menu_order = 0;
$query_side_menu = "SELECT * FROM side_menu WHERE revenue_id = $revenue ORDER BY position";
$side_menu = query($query_side_menu);

$content_index = 0;

//COOKIE EXPIRE TIME
$expire_time = 60 * 60 * 60; //dalam detik.

//cek cookie
if (isset($_COOKIE['keym'])) {
	//set variabel values.
	$keym = mysqli_real_escape_string($dbconn, $_COOKIE['keym']);

	//Mengambil username member
	$query = "SELECT email, member_id  FROM member";
	$result = mysqli_query($dbconn, $query);
	$row = mysqli_fetch_assoc($result);

	//verify password.
	if (password_verify($row['email'], $keym)) {
		//set session.
		$_SESSION["bypassm"] = true;
		$_SESSION['idm'] = $row['member_id'];
	} else {
		//ambil username applicant
		$query = "SELECT email, applicant_id  FROM applicant";
		$result = mysqli_query($dbconn, $query);
		$row = mysqli_fetch_assoc($result);

		//verify password.
		if (password_verify($row['email'], $keym)) {
			//set session.
			$_SESSION["bypassm"] = true;
			$_SESSION['idm'] = $row['applicant_id'];
		}
	}
}

if (isset($_SESSION['bypassm'])) {
	header("Location: account_information");
	exit;
}


// Return No Applicant Baru
$result_noapplicant = noapplicantbaru();
?>

<?php include '../template_header.php' ?>

<link rel="stylesheet" href="../css/bootstrap/bootstrap.min.css">
<link rel="stylesheet" href="../css/web/sidebar.css">
<link rel="stylesheet" href="../css/web/navigation.css">
<link rel="stylesheet" href="../css/web/footer.css">
<link rel="stylesheet" href="../css/web/index.css">
<link rel="stylesheet" href="../css/web/loading.css">
<link rel="stylesheet" href="../css/web/iklan.css">
<link rel="stylesheet" href="../css/web/account.css">
<link rel="stylesheet" href="../css/animate.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
	body {
		margin: 0 !important;
		background: black !important;
	}

	.bg-aurora {
		position: fixed !important;
		inset: 0 !important;
		z-index: -1 !important;

		background:
			/* Glow kiri memanjang */
			radial-gradient(1000px 400px at 20% 10%,
				rgba(150, 0, 255, 0.9),
				rgba(60, 0, 80, 0.1) 70%,
				transparent 100%),

			/* Glow kanan memanjang */
			radial-gradient(900px 450px at 85% 10%,
				rgba(170, 0, 255, 0.9),
				rgba(60, 0, 80, 0.1) 70%,
				transparent 100%),

			/* Garis diagonal tajam */
			linear-gradient(155deg,
				rgba(200, 0, 255, 0.9) 0%,
				rgba(200, 0, 255, 0.35) 5%,
				rgba(0, 0, 0, 0) 15%),

			/* Fade hitam bawah */
			linear-gradient(180deg,
				transparent 40%,
				black 90%);

		filter: blur(35px);
		animation: auroraMove 12s ease-in-out infinite alternate;
	}


	/* ANIMASI — halus, elegan, tapi bentuk tetap sama */
	@keyframes auroraMove {
		0% {
			transform: translateY(0px) translateX(0px) scale(1);
			opacity: 1;
		}

		50% {
			transform: translateY(-25px) translateX(15px) scale(1.03);
			opacity: 0.95;
		}

		100% {
			transform: translateY(-15px) translateX(-10px) scale(1.02);
			opacity: 1;
		}
	}

	.valid {
		color: <?= $paragraph_color ?>;
	}

	.invalid {
		color: <?= $paragraph_color ?>;
	}

	/* GLOBAL PAGE IMPROVEMENT */
	/* body {
		background: linear-gradient(135deg, #4b0082, #8A2BE2) ;
		font-family: 'Poppins', sans-serif;
		overflow-x: hidden;
	} */

	#pendaftaran {
		background: rgba(255, 255, 255, 0.08) !important;
		border-radius: 18px;
		backdrop-filter: blur(20px);
		-webkit-backdrop-filter: blur(20px);
		padding: 40px !important;
		box-shadow: 0 0 25px rgba(0, 0, 0, 0.2);
		border: 1px solid rgba(255, 255, 255, 0.15);
		animation: fadeIn 1.2s ease-in-out;
	}

	@keyframes fadeIn {
		from {
			opacity: 0;
			transform: translateY(30px);
		}

		to {
			opacity: 1;
			transform: translateY(0);
		}
	}

	#pendaftaran h1 {
		font-weight: 700;
		letter-spacing: 1px;
		text-align: center;
		margin-bottom: 35px;
		color: #ffffff;
	}

	.floating_label {
		position: relative;
		margin-top: 30px;
	}

	.floating_label input {
		padding: 16px 15px 12px 15px;
		width: 100%;
		padding: 14px 15px;
		font-size: 15px;
		border-radius: 10px;
		border: 1.5px solid rgba(255, 255, 255, 0.4);
		background: rgba(255, 255, 255, 0.05);
		backdrop-filter: blur(8px);
		color: white;
		outline: none;
		transition: all .3s ease;
	}

	.floating_label input:focus {
		border-color: #8A2BE2;
		background: rgba(255, 255, 255, 0.1);
		box-shadow: 0 0 10px rgba(138, 43, 226, 0.5);
	}

	.floating_label label {
		top: 50%;
		transform: translateY(-50%);
		left: 15px;
		font-size: 14px;
		color: rgba(255, 255, 255, 0.7);
		transition: 0.25s ease;
	}

	.floating_label span {
		position: absolute;
		right: 14px;
		top: 50%;
		transform: translateY(-50%);
		cursor: pointer;
		display: flex;
		align-items: center;
	}


	.floating_label input:focus+label,
	.floating_label input:not(:placeholder-shown)+label {
		top: -10px;
		left: 10px;
		font-size: 12px;
		padding: 0 4px;
		background: none !important;
		color: #ffffff;
	}

	.floating_label input[type="password"]:focus+label,
	.floating_label input[type="password"]:not(:placeholder-shown)+label {
		top: -3px !important;
		font-size: 12px !important;
	}

	#togglePassword,
	#toggleConfirmPassword {
		top: 50% !important;
		transform: translateY(-50%) !important;
	}



	.form-check-label,
	.col-form-label {
		color: white !important;
		opacity: .95;
		font-size: 14px;
	}

	.form-check-input {
		transform: scale(1.2);
		cursor: pointer;
		border: 2px solid #8A2BE2;
	}

	.form-check-input:checked {
		background-color: #8A2BE2;
		border-color: #8A2BE2;
	}

	#togglePassword svg,
	#toggleConfirmPassword svg {
		stroke: #ffff !important;
	}

	.btn.btn-primary {
		width: 100%;
		padding: 14px 0;
		font-size: 16px;
		border-radius: 12px;
		background-color: #ffff !important;
		cursor: pointer;
		transition: all .3s ease;
	}

	.btn.btn-primary:hover {
		transform: translateY(-2px);
		box-shadow: 0 8px 20px rgba(138, 43, 226, 0.4);
	}

	.message label {
		font-size: 13px;
		color: #ff9d9d;
	}

	@media (max-width: 768px) {
		#pendaftaran {
			padding: 25px !important;
		}

		.floating_label input {
			padding: 12px;
		}
	}
</style>

</head>

<?php include '../template_navbar.php' ?>
<div class="bg-aurora"></div>
<div class="content-lv2 m-0 p-0">
	<div class="container-fluid">
		<div class="row py-5 justify-content-center">
			<div id="pendaftaran_cover" class="col-sm-12 col-md-6 col-lg-6 mt-5">
				<div id="pendaftaran"
					data-aos="fade-up"
					data-aos-duration="3000"
					class="p-5 col-sm-12 col-md-12 col-lg-12"
					style="background: #8A2BE2 !important;
								border-radius: 22px;
								backdrop-filter: blur(10px);">

					<h1 style="color: <?= $title_color ?>; text-transform: capitalize; text-decoration: underline;">Pendaftaran</h1>

					<form id="pendaftaran_form" class="py-4" action="" method="POST">
						<div class="form-group row" hidden>
							<label for="kode" class="col-sm-2 col-md-12 col-lg-4 col-form-label" style="color: <?= $title_color ?>; font-weight: bold;">Kode</label>
							<div class="col-sm-10 col-md-12 col-lg-8">
								<input type="text" class="form-control" id="kode" maxlength="10" readonly required value="<?= $result_noapplicant ?>">
							</div>
						</div>

						<div class="row floating_label my-5">
							<input type="text" id="nama" maxlength="150" required placeholder=" ">
							<label for="nama">Nama</label>
						</div>

						<div class="row floating_label my-5">
							<input type="text" id="email" maxlength="150" required placeholder=" ">
							<label for="email">Email</label>
						</div>

						<div class="form-group row">
							<label for="kategori_member" class="col-sm-12 col-md-12 col-lg-4 col-form-label mr-3" style="color: <?= $title_color ?>;">Kategori Member</label>
							<div class="form-check form-check-inline">
								<input class="form-check-input" type="radio" name="kategori_member" id="kategori_member1" value="centre" checked>
								<label style="color: <?= $title_color ?>;" class="col-form-label" for="kategori_member1">
									Exam Centre/Sekolah Musik
								</label>
							</div>
						</div>
						<div class="form-group row">
							<label for="kategori_member" class="d-sm-none d-md-block d-lg-block d-xl-block col-sm-2 col-md-12 col-lg-4 col-form-label mr-3" style="color: <?= $title_color ?>; font-weight: bold;"></label>
							<div class="form-check form-check-inline">
								<input class="form-check-input" type="radio" name="kategori_member" id="kategori_member2" value="studio">
								<label style="color: <?= $title_color ?>;" class="col-form-label" for="kategori_member2">
									Private Studio/Guru Musik
								</label>
							</div>
						</div>
						<div class="form-group row">
							<label for="kategori_member" class="d-sm-none d-md-block d-lg-block d-xl-block col-sm-2 col-md-12 col-lg-4 col-form-label mr-3" style="color: <?= $title_color ?>; font-weight: bold;"></label>
							<div class="form-check form-check-inline">
								<input class="form-check-input" type="radio" name="kategori_member" id="kategori_member3" value="individual">
								<label style="color: <?= $title_color ?>;" class="col-form-label" for="kategori_member3">
									Kandidat Peserta Individual
								</label>
							</div>
						</div>

						<div class="row floating_label my-5">
							<input type="text" id="telp" maxlength="20" required placeholder=" " onkeypress="return isNumberKey(event)">
							<label for="telp">Telepon</label>
						</div>

						<div class="row floating_label my-5">
							<input type="password" id="password" minlength="8" maxlength="15" required autocomplete placeholder=" ">
							<span id="togglePassword" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
								<!-- Default visible eye icon -->
								<svg id="eyeIcon1" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
									<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
									<circle cx="12" cy="12" r="3"></circle>
								</svg>
							</span>
							<label for="password">Password</label>
						</div>
						<div class="message">
							<label for="password" class="warning3 invalid"></label>
						</div>

						<div class="row floating_label my-5">
							<input type="password" id="confirm_password" required autocomplete placeholder=" ">
							<span id="toggleConfirmPassword" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
								<!-- Default visible eye icon -->
								<svg id="eyeIcon2" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
									<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
									<circle cx="12" cy="12" r="3"></circle>
								</svg>
							</span>
							<label for="confirm_password">Konfirmasi Password</label>
						</div>

						<div class="container">
							<div class="row justify-content-left">
								<div class="col-sm-12 col-md-12 col-lg-12 mt-3 btn-block ">
									<button style="text-transform: uppercase; font-weight:bold; background-color: <?= $main_button ?>; color: #8A2BE2;" type="button" class="btn btn-primary btn-block" onclick="AddRecord()">Daftar</button>
								</div>
							</div>
						</div>
				</div>
				</form>
			</div>
		</div>
	</div>

	<?php include '../template_footer.php'; ?>

	<script src="../js/jquery-3.3.1.min.js"></script>
	<script src="../js/bootstrap/bootstrap.min.js"></script>
	<script src="../js/web/navigation.js"></script>
	<script src="../js/web/close-overlay.js"></script>
	<script src="../js/web/iklan.js"></script>
	<script src="../js/web/index.js"></script>
	<script src="../js/web/membership/account.js"></script>
	<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
	<script>
		AOS.init({
			once: true,
			disable: 'mobile'
		});
	</script>
	</body>

	</html>