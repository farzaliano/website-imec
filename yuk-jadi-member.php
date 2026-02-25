<?php 
	session_start();
	require 'function/dbc.php';
	require 'function/query.php';

	// Maintenance
	$query_data_maintenance = "SELECT status FROM maintenance";
	$data_maintenance = query($query_data_maintenance);

    if($data_maintenance[0]['status'] == '1' && !isset($_SESSION["bypass"]))
    {
        header("Location: maintenance_page");
        exit;
    }

	$revenue = 5;

	$footer_image_social_link = "img/footer/social/";
	$footer_image_app_link = "img/footer/app/";
	// $background_image_link = "img/revenue/background-lv2/";
	$loading_link = "img/loading/";
	$ads_link = "img/iklan/";
	$navigasi_logo = "img/";
	$logo_link = "";
	$sidebar = "#";

	// Settings Sidemenu
	$sidemenutype = "static";
	$sidemenuname = "Tipe Membership";
	$sidemenuorder = "none";
	$sidebar_tipe = "yuk-jadi-member";

	// Membership
	$status = '1';
		
	$query_data_membership = "SELECT * FROM membership WHERE status = ?";

	$params = array("s", $status);
	$data_membership = queryReadAll($query_data_membership,$params);

	$content_index = 0;
	
?>

<?php include 'template_header.php' ?>

	<link rel="stylesheet" href="css/bootstrap/bootstrap.min.css">
	<link rel="stylesheet" href="css/web/sidebar.css">
	<link rel="stylesheet" href="css/web/navigation.css">
	<link rel="stylesheet" href="css/web/tipesertifikasi.css">
	<link rel="stylesheet" href="css/web/footer.css">
	<link rel="stylesheet" href="css/web/index.css">
	<link rel="stylesheet" href="css/web/table.css">
	<link rel="stylesheet" href="css/web/overlay-image.css">
	<link rel="stylesheet" href="css/web/loading.css">
	<link rel="stylesheet" href="css/web/iklan.css">

<style>
		body {
    margin: 0;
    background: black;
	font-family: 'Inter', sans-serif;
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
.content-lv2 {
        display: flex;
        padding: 20px;
        gap: 30px;
    }

    /* Asumsi container sidebar Anda memiliki class sidebar-container di template_sidebar */
    #sidebar, .sidebar { 
        background: rgba(255, 255, 255, 0.05) !important;
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 20px;
        padding: 25px 15px;
        min-height: 80vh;
        box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
    }

    /* Styling link di dalam sidebar */
    .sidebar a, .side-menu-item {
        color: rgba(255, 255, 255, 0.7) !important;
        transition: all 0.3s ease;
        padding: 12px 20px;
        border-radius: 12px;
        margin-bottom: 8px;
        display: block;
        text-decoration: none;
        font-weight: 500;
    }

    .sidebar a:hover {
        background: rgba(255, 255, 255, 0.1);
        color: #fff !important;
        transform: translateX(5px);
    }

    .sidebar a.active {
        background: linear-gradient(45deg, #9600ff, #ae00ff);
        color: #fff !important;
        box-shadow: 0 4px 15px rgba(150, 0, 255, 0.4);
    }

    /* 4. Content Area Modernization */
    .column.content {
        background: rgba(255, 255, 255, 0.03);
        backdrop-filter: blur(10px);
        border-radius: 24px;
        padding: 40px;
        border: 1px solid rgba(255, 255, 255, 0.05);
    }

    h2 {
        letter-spacing: 2px;
        background: linear-gradient(to right, #fff, #ccc);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 800 !important;
    }

    /* 5. Modern Button Styling */
    .btn-primary {
        background: linear-gradient(45deg, #7b2ff7, #2196f3) !important;
        border: none !important;
        border-radius: 12px !important;
        padding: 12px 25px !important;
        font-weight: 600 !important;
        transition: all 0.3s transform !important;
        box-shadow: 0 4px 15px rgba(123, 47, 247, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(123, 47, 247, 0.5);
    }

    /* Custom Scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
    }
    ::-webkit-scrollbar-track {
        background: #0a0a0a;
    }
    ::-webkit-scrollbar-thumb {
        background: #333;
        border-radius: 10px;
    }
    ::-webkit-scrollbar-thumb:hover {
        background: #444;
    }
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
		h2, h3, h5, label, span, p, a, option {
    color: gray !important;
}
</style>
</head>

<?php include 'template_navbar.php' ?>
<div class="bg-aurora"></div>

	<div class="content-lv2" >

		<?php include 'template_sidebar.php' ?>

		<div class="column content">
			<div class="container-fluid" id="membership-type">
				<?php if (empty($data_membership)): ?>
					<h1 style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;">Membership tidak tersedia</h1>
				<?php else: ?>
					<div class="row my-3" data-aos="fade-down" data-aos-duration="2500">
						<h1 style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"><?= $data_membership[0]["membership_name"] ?></h1>
					</div>
					<div class="row text-center" data-aos="fade-right" data-aos-duration="2500">
						<div style="color:<?=$paragraph_color;?>;"><?= $data_membership[0]["membership_info"] ?></div>
					</div>
				<?php endif ?>
			</div>
		</div>
	</div>

	<?php include 'template_footer.php' ?>

    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap/bootstrap.min.js"></script>
    <script src="js/web/navigation.js"></script>
    <script src="js/web/sidebar.js"></script>
    <script src="js/web/close-overlay.js"></script>
    <script src="js/web/iklan.js"></script>
    <script src="js/web/index.js"></script>
    <script src="js/web/yuk-jadi-member/yuk-jadi-member.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js" integrity="sha256-VazP97ZCwtekAsvgPBSUwPFKdrwD3unUfSGVYrahUqU=" crossorigin="anonymous"></script>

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

		$('#btn_side_menu_order').show();

		function GetSideMenuOrder(id)
		{

			var revenue_id = id;
			$.post("function/side_menu/readSideMenuOrder.php", 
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
