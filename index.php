<?php
session_start();
require 'function/dbc.php';
require 'function/query.php';

// Maintenance
$query_data_maintenance = "SELECT status FROM maintenance";
$data_maintenance = query($query_data_maintenance);


if ($data_maintenance[0]['status'] == '1'  && !isset($_SESSION["bypass"])) {
	header("Location: maintenance_page");
	exit;
}

// Link + setting
$footer_image_social_link = "img/footer/social/";
$footer_image_app_link = "img/footer/app/";
$bg_revenue_link = "img/revenue/background/";
$loading_link = "img/loading/";
$ads_link = "img/iklan/";
$announcement_link = "img/announcement/";
$navigasi_logo = "img/";
$logo_link = "";
$menu = 'index';
$background_image_link = "img/revenue/background/background-lv2";
$content_index = 0;
?>

<?php include 'template_header.php' ?>

<link rel="stylesheet" href="css/bootstrap/bootstrap.min.css">
<link rel="stylesheet" href="css/web/navigation.css">
<link rel="stylesheet" href="css/web/homepage.css">
<link rel="stylesheet" href="css/web/footer.css">
<link rel="stylesheet" href="css/web/index.css">
<link rel="stylesheet" href="css/web/loading.css">
<link rel="stylesheet" href="css/web/iklan.css">
<link rel="stylesheet" href="css/web/announcement.css">
<link rel="stylesheet" href="css/animate.min.css">
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

<style>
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
</style>
</head>

<?php include 'template_navbar.php' ?>

<div class="home-section">
	<br>
	<div class="music-banner-container">
		<div class="banner-content">
			<div class="text-area">
				<h1 class="headline">Sertifikasi Ujian</h1>
				<p class="sub-text">Punya kualifikasi keahlian bermusik tapi belum disertifikasi secara internasional? Di jaman globalisasi seperti sekarang ini, sangatlah penting loh untuk mendapatkan pengakuan yang absolut dan dikenal worldwide. Apapun jenis musik yang anda mainkan dari Musik Klasik, Jazz, Contemporer, Rock Pop, atau berasal dari latar belakang pendidikan yang berbeda, ataupun mereka yang belajar sendiri (otodidak), Sekarang #siapaaja dapat disertifikasi melalui #ujianinternasionalmusik Trinity College London. </p>
				<button class="explore-button" onclick="goToPage('/imec/sertifikasi/informasi-ujian')">
					Explore Now
				</button>

			</div>

			<div class="image-person-area">
				<img src="gass.png" alt="Pemain Musik I-MEC" class="person-image">
			</div>
		</div>
	</div>
	

	<div class="card-container">

		<div class="feature-card">
			<h2 class="card-title">Program Pelatihan</h2>
			<img src="program.jpg" alt="" class="card-image">

			<p class="card-body">Tidak puas dengan pencapaianmu? Kami siap mendampingimu meraih sertifikasi musik Internasional dengan pelayanan terbaik untuk hasil maksimal.</p>
<button class="card-button" onclick="goToPage('/imec/program-pelatihan/kunjungan-gratis')">
    Explore Now
</button>

		</div>

		<div class="feature-card">
			<h2 class="card-title">Event Special</h2>
			<img src="event.jpg" alt="" class="card-image">
			<p class="card-body">Jangan ketinggalan! <span style="color: #8A2BE2;">#ujianinternasionalmusik</span> tidak membatasi kreativitas. Nantikan seminar, workshop, konser, dan pembaruan syllabus untuk terus belajar dan maju bersama. <span style="color: #8A2BE2;">#neverstoplearning</span></p>
<button class="card-button" onclick="goToPage('/imec/event')">
    Explore Now
</button>

		</div>

		<div class="feature-card">
			<h2 class="card-title">Yuk Jadi Member</h2>
			<img src="yuk.jpg" alt="" class="card-image">
			<p class="card-body">Loyalitas Anda berarti bagi kami. Dengan membership, dapatkan akses acara, dukungan khusus, <span style="color: #8A2BE2;">#rewardpoints</span>, dan bantuan persiapan <span style="color: #8A2BE2;">#ujianinternasionalmusik</span>. Terbuka untuk semua—<span style="color: #8A2BE2;">#daftarsekarang!</span></p>
<button class="card-button" onclick="goToPage('/imec/yuk-jadi-member')">
    Explore Now
</button>

		</div>

	</div>
</div>

<?php include 'template_footer.php' ?>

<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/bootstrap/bootstrap.min.js"></script>
<script src="js/web/navigation.js"></script>
<script src="js/web/close-overlay.js"></script>
<script src="js/web/iklan.js"></script>
<script src="js/web/announcement.js"></script>	
<script src="js/web/index.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
	AOS.init({
		once: true,
		disable: 'mobile'
	});
</script>
<script>
function goToPage(url) {
    window.location.href = url;
}
</script>

</body>

</html>