<?php 
	session_start();
	require '../function/dbc.php';
	require '../function/query.php';

	// Maintenance
	$query_data_maintenance = "SELECT * FROM maintenance";
	$data_maintenance = query($query_data_maintenance);

    if($data_maintenance[0]['status'] == '1'  && !isset($_SESSION["bypass"]))
    {
        header("Location: ../maintenance_page");
        exit;
    }
    
    // Setting Background, Side Background, dan Font Color
	$revenue = 4;

	// Link
	$footer_image_social_link = "../img/footer/social/";
	$footer_image_app_link = "../img/footer/app/";
	$loading_link = "../img/loading/";
	$ads_link = "../img/iklan/";
	$navigasi_logo = "../img/";
	$logo_link = "../";
	$menu = "navbar";

	// Side menu
	$side_menu_order = 0;

	$query_side_menu = "SELECT * FROM side_menu WHERE revenue_id = ? ORDER BY position";

	$params = array("i" , $revenue);

	$side_menu = queryReadAll($query_side_menu,$params);

	$content_index = 0;
	
	//COOKIE EXPIRE TIME
	$expire_time = 60 * 60 * 60; //dalam detik.

	//cek cookie
	if(isset($_COOKIE['keym']))
	{	
		//set variabel values.
		$keym = mysqli_real_escape_string($dbconn,$_COOKIE['keym']);
		
		//Mengambil username member
		$query = "SELECT email, member_id FROM member";
		$result = mysqli_query($dbconn, $query);
		$row = mysqli_fetch_assoc($result);
		
		//verify password.
		if(password_verify($row['email'], $keym))
		{
			//set session.
			$_SESSION["bypassm"] = true;
			$_SESSION['idm'] = $row['member_id'];
		}
		else
		{
			//ambil username applicant
			$query = "SELECT email, applicant_id FROM applicant";
			$result = mysqli_query($dbconn, $query);
			$row = mysqli_fetch_assoc($result);
			
			//verify password.
			if(password_verify($row['email'], $keym))
			{
				//set session.
				$_SESSION["bypassm"] = true;
				$_SESSION['idm'] = $row['applicant_id'];
			}
		}
	}

	if(isset($_SESSION['bypassm']))
	{
		header("Location: account_information");
		exit;
	}

	if(isset($_POST['login']))
	{
		// Set variabel value.
		$email = mysqli_real_escape_string($dbconn, stripslashes(strip_tags(htmlspecialchars($_POST['email_login']))));
		$password = mysqli_real_escape_string($dbconn, stripslashes(strip_tags(htmlspecialchars($_POST['password_login']))));

		$query2 = "SELECT email, password, member_status, member_id, expire_date FROM member WHERE (email = ? OR member_id = ?) AND password != ''";

		$params = array("ss", $email, $email);

		$result = queryReadAll($query2,$params);

// 		if ($password == "" || $email =="") {
// 			$error_null = true;
// 		}
// 		else
// 		{
// 			$error_null = false;
// 		}

// 		if (!$error_null) {
			if(!empty($result))
			{
				if(password_verify($password, $result[0]["password"]))
				{
					if($result[0]["member_status"] == 1 && $result[0]["expire_date"] >= date('Y-m-d'))
					{
						// set session value.
						$_SESSION['bypassm'] = true;
						$_SESSION['idm'] = $result[0]["member_id"];

						header("Location: ../index");
						exit;
					}
					else if ($result[0]["member_status"] == 0) {
						$errorVerifikasi = true;
					}
					else
					{
						$errorExpired = true;
					}
				}
				else
		 		{
		 			$error = true;
		 		}
		 	}
		 	else
		 	{
				$query2 = "SELECT email, password, applicant_status, applicant_id, expire_date FROM applicant WHERE (email = ? OR applicant_id = ?) AND password != ''";

				$params = array("ss", $email, $email);

				$result = queryReadAll($query2,$params);

				if(!empty($result))
				{
					if(password_verify($password, $result[0]["password"]))
					{
						if($result[0]["applicant_status"] == 1 &&  $result[0]["expire_date"] >= date('Y-m-d'))
						{
							// set session value.
							$_SESSION['bypassm'] = true;
							$_SESSION['idm'] = $result[0]["applicant_id"];

							header("Location: ../index");
							exit;
						}
						else if(strtotime($result[0]["expire_date"]) < strtotime(date('Y-m-d')) && $result[0]["expire_date"] != "")
						{
							$errorExpired = true;
						}
						else if ($result[0]["applicant_status"] == 0) {
							$errorVerifikasi = true;
						}
					}
					else
			 		{
			 			$error = true;
			 		}
			 	}
			 	else
			 	{
					$error = true;
			 	}
		 	}
// 		}
	}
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

    #login, #forget {
        background: rgba(255, 255, 255, 0.13) !important;
        backdrop-filter: blur(12px);
        border-radius: 22px;
        border: 1px solid rgba(255, 255, 255, 0.25);
        box-shadow: 0 10px 32px rgba(0, 0, 0, 0.25);
    }

    h1 {
        font-weight: 700;
        letter-spacing: .5px;
        color: #FFFFFF !important;
        text-decoration: none !important;
    }

/* === Floating Label FIXED === */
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
    color: transparent; /* hilangkan placeholder asli */
}

/* FIX: posisi label */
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

/* Saat input fokus ATAU ada isi → label naik */
.floating_label input:focus + label,
.floating_label input:not(:placeholder-shown) + label {
    top: -10px;
    left: 10px;
    font-size: 12px;
    color: #fff;
}

/* FIX untuk input password supaya label tidak ketabrak icon mata */
.floating_label input[type="password"]:focus + label,
.floating_label input[type="password"]:not(:placeholder-shown) + label {
    top: -10px;
}


#togglePassword {
    position: absolute;
    right: 14px;
    top: 50% !important;
    transform: translateY(-50%) !important;
    cursor: pointer;
}

#togglePassword svg {
    stroke: #fff;
}

/* Button Style Sama */
.btn.btn-primary {
    width: 100%;
    padding: 14px 0;
    font-size: 16px;
    border-radius: 12px;
    background-color: #fff !important;
    color: #8A2BE2 !important;
    cursor: pointer;
    transition: all .3s ease;
}

.btn.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(138, 43, 226, 0.4);
}


    /* #toggleViewPassword svg {
        stroke: #FFFFFF !important;
    } */

    small, span, label, p {
        color: #E9D7FF !important;
    }

    a {
        color: #FFFFFF;
        font-weight: 600;
    }

    a:hover {
        color: #E9D7FF;
        text-decoration: underline;
    }


</style>


</head>

<?php include '../template_navbar.php' ?>
<div class="bg-aurora"></div>
	<div class="content-lv2 m-0 p-0">
		<div class="container-fluid">
			<div class="row py-5 justify-content-center">
				<div id="login_cover" class="col-sm-12 col-md-6 col-lg-6 mt-5" >
					<div id="login"
						 data-aos="fade-up"
						 data-aos-duration="1500"
						 class="p-5 col-sm-12 col-md-12 col-lg-12" 
					     style="background: #8A2BE2 !important;
								border-radius: 22px;
								backdrop-filter: blur(10px);">

						
						<h1 style="color: <?= $title_color ?>; text-transform: capitalize; text-decoration: underline;">Member Login</h1>
						<form id="login_form" class="py-4" action="#" method="POST">
							 <div class="form-group row">
								<!--<p style="color: <?= $title_color ?>; text-align: center;">Selamat datang! Silahkan Login untuk mengakses fitur member.</p>-->
							 </div>
							 
							<?php if (isset($error)): ?>
								<script>
									Swal.fire({
									  type: 'error',
									  title: 'Gagal Login',
									  text: 'Email/ID atau password salah'
									});
								</script>
							<?php endif; ?>
							<?php if (isset($errorExpired)): ?>
								<script>
									Swal.fire({
									  type: 'warning',
									  title: 'Masa Berlaku Akun Habis',
									  text: 'Akun kamu sudah tidak bisa dipakai, silahkan hubungi admin'
									});
								</script>
							<?php endif ?>
							<?php if (isset($error_null)): ?>
								<script>
									Swal.fire({
									  type: 'error',
									  title: 'Field Kosong',
									  text: 'Harap isi field yang kosong'
									});
								</script>
							<?php endif ?>
							<?php if (isset($errorVerifikasi)): ?>
								<script>
									Swal.fire({
									  type: 'info',
									  title: 'Gagal Verifikasi',
									  text: 'Silahkan verifikasi id terlebih dahulu'
									});
								</script>
							<?php endif; ?>
							
							  <div class="row floating_label my-5">
						      <?php if (isset($_POST["email_login"])): ?>
						      	<input type="text" id="email_login" name="email_login" value="<?= $_POST["email_login"] ?>" required>
						      <?php else: ?>
						      	<input type="text" id="email_login" name="email_login" required placeholder=" ">
						      <?php endif ?>
						      <label for="email_login">Email atau ID</label>
							  </div>
							  <div class="row floating_label my-5">
							     <input type="password" id="password_login" name="password_login" placeholder=" " required>
								 <span id="toggleViewPassword" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); cursor: pointer;">
									<svg id="eyeIcon3" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
									<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
									<circle cx="12" cy="12" r="3"></circle>
									</svg>
								 </span>
							     <label for="password_login">Password</label>
							  </div>
							  <div class="form-group row float-right mt-3">
							 	 <button style="text-transform: uppercase; font-weight:bold; background-color: <?= $main_button ?>; color: #8A2BE2;" type="submit" name="login" class="btn btn-primary px-5">Login</button>
							  </div>
							  <div class="form-group row mt-3">
								 <span class="mt-3" style="color: <?= $title_color ?>;" class="psw">Apakah kamu <a href="#lupa_password"> lupa password kamu?</a></span>
							  </div> <br>

                              <div>
                                <center>
                                    <span class="mt-3" style="color: <?= $title_color ?>;">Belum punya akun? <a href="https://localhost/imec/membership/daftar"> Daftar Di Sini !</a></span>
                                </center>
                              </div>

							  <div class="form-group row mt-5 clearfix">
							      <small style="color: <?= $title_color ?>;">NOTE : Jika kamu memiliki akun dengan kategori Exam Centre/Private Studio dan Kandidat Peserta Individual dengan email yang sama, maka jika ingin login ke akun Exam Centre/Private Studio maka kamu harus menggunakan ID Exam Centre/Private Studio.</small>
							  </div>
						</form>
					</div>
				</div>
			</div>
			<div class="row py-5 justify-content-center">
				<div id="lupa_password" class="col-sm-12 col-md-6 col-lg-6 mt-5 pb-5 float-right">
					<div id="forget"
						 data-aos="fade-up"
						 data-aos-duration="3000"
						 class="p-5 col-sm-12 col-md-12 col-lg-12" 
					     style="background: #8A2BE2 !important;
       border-radius: 22px;
       backdrop-filter: blur(10px);">

						<h1 style="color: <?= $title_color ?>; text-transform: capitalize; text-decoration: underline;">Lupa Password</h1>

						<form id="forget_form" class="py-4" action="" method="POST">
						 <p id="recovery_text" style="color: <?= $paragraph_color ?>; font-weight: bold;"></p>
						 <!-- Member ID -->
						  <div class="row floating_label my-5">
						     <input type="text" id="id_forget" required placeholder=" ">
						     <label for="id_forget">Member ID</label>
						  </div>
						  <div class="row my-1 text-center">
						  	<div class="col text-center">
						  		<label style="color: <?= $title_color ?>;">--- OR ---</label>
						  	</div>
						  </div>
						  <!-- Email Member -->
						  <div class="row floating_label my-5">
						     <input type="text" id="email_forget" required placeholder=" ">
						     <label for="email_forget">Member Email</label>
						  </div>
						  <div id="kategori_content">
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
						  </div>
						  <div class="container">
						  		<div class="row justify-content-end">
									<div class="col-sm-12 col-md-12 col-lg-6 mt-3 btn-block ">
					  					<button style="text-transform: uppercase; font-weight:bold; background-color: <?= $main_button ?>; color: #8A2BE2;" type="button" class="btn btn-primary btn-block" onclick="GetPassword()">Dapatkan Password</button>
					  				</div>
								</div>
						   </div>
						</form>
					</div>
				</div>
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
	  AOS.init({ once: true, disable: 'mobile' });
	</script>
	
</body>
</html>