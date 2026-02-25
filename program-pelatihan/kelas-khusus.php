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

    // Member Login
	if (isset($_SESSION['bypassm'])) {
		
		$member_id = $_SESSION['idm'];

		// Member
		$query_data_member = "SELECT nama, email, telepon FROM member WHERE member_id = ?";

		$params = array("s" , $member_id);

		$data_member = queryReadAll($query_data_member,$params);

		if (empty($data_member)) {

			// Applicant
			$query_data_member = "SELECT nama, email, telepon FROM applicant WHERE applicant_id = ?";

			$params = array("s" , $member_id);

			$data_member = queryReadAll($query_data_member,$params);

		}
	}

	$revenue = 2;

	// Link
	$footer_image_social_link = "../img/footer/social/";
	$footer_image_app_link = "../img/footer/app/";
	// $background_image_link = "../img/revenue/background-lv2/";
	$loading_link = "../img/loading/";
	$ads_link = "../img/iklan/";
	$navigasi_logo = "../img/";
	$logo_link = "../";
	$sidebar = "";

	// Content
	// Sidemenu - 1
	$side_menu_id1 = "button1";
	
	$query_content_title1 = "SELECT content_id, content_name FROM content WHERE category = ?";

	$params = array("s" , $side_menu_id1);

	$content_title1 = queryReadAll($query_content_title1,$params);

	if (empty($content_title1)) {
    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}

	// Sidemenu - 2
	$side_menu_id2 = "form_pelatihan";

	$query_content_title2 = "SELECT content_id, content_name FROM content WHERE category = ?";

	$params = array("s" , $side_menu_id2);

	$content_title2 = queryReadAll($query_content_title2,$params);

	if (empty($content_title2)) {
    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}
	
	// Sidemenu - 3
	$side_menu_id = 30;

	$query_content_title = "SELECT content_id, content_name FROM content WHERE side_menu_id = ?";

	$params = array("i" , $side_menu_id);

	$content_title = queryReadAll($query_content_title,$params);

	if (empty($content_title)) {
    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}

	$content_index = 0;

	$status = '1';

	// Side menu order Judul + position
	$query_side_menu_order = "SELECT side_menu_id, side_menu_name, position FROM side_menu WHERE revenue_id = ? AND side_menu_id = ? ORDER BY position";

	$params = array("ii" , $revenue, $side_menu_id);

	$data_menu_order = queryReadAll($query_side_menu_order,$params);

	if (empty($data_menu_order)) {
    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}

	$side_menu_order = $data_menu_order[0]["position"];

	// Program pelatihan 
	$query_data_content = "SELECT program_pelatihan_title, program_pelatihan_content, program_pelatihan_id FROM program_pelatihan WHERE ((program_pelatihan_category = ?) AND ((active_date <= DATE(NOW()) AND expire_date >= DATE(NOW())) AND status = ?)) ORDER BY position";

	$params = array("is" , $side_menu_id, $status);

	$data_content = queryReadAll($query_data_content,$params);

	$query_data_content_button = "SELECT p.program_pelatihan_id, program_pelatihan_url, program_pelatihan_button_title FROM program_pelatihan p join program_pelatihan_list_button l on p.program_pelatihan_id = l.program_pelatihan_id WHERE ((program_pelatihan_category = ?) AND ((active_date <= DATE(NOW()) AND expire_date >= DATE(NOW())) AND status = ?)) ORDER BY position";

	$params = array("is" , $side_menu_id, $status);

	$data_content_button = queryReadAll($query_data_content_button,$params);

	// Kelas Khusus
	$query_data_genre = "SELECT genre_name FROM genre";
	$data_genre = query($query_data_genre);
?>

<?php include '../template_header.php' ?>

	<link rel="stylesheet" href="../css/bootstrap/bootstrap.min.css">
	<link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
	<link rel="stylesheet" href="../css/web/sidebar.css">
	<link rel="stylesheet" href="../css/web/navigation.css">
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
	font-family: 'Inter', sans-serif;
}
h2, h3, h5, label, span, p, a, option {
    color: gray !important;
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
</style>
</head>

<?php include '../template_navbar.php' ?>
<div class="bg-aurora"></div>

	<div class="content-lv2" >
		
		<?php include '../template_sidebar.php' ?>

		<div class="column content">
			<?php foreach ($data_content as $row): ?>
			<div class="mb-5">	
				<div class="container-fluid mb-5">
					<div class="row">
						<h2 data-aos="fade-right" 
							   data-aos-duration="2500"  class="my-4" style="color:#fff; font-weight: bold; text-transform: uppercase;"><?= $row["program_pelatihan_title"] ?></h2>
					</div>
					<div class="row text-center">
						<div data-aos="fade-left" 
							 data-aos-duration="2500" style="color:#fff;"><?= $row["program_pelatihan_content"] ?></div>
					</div>
				</div>
				<div class="container-fluid mt-4">
					<div class="row justify-content-end">
					<?php foreach ($data_content_button as $row_button): ?>
						<?php if ($row["program_pelatihan_id"] == $row_button["program_pelatihan_id"]): ?>
							<div class="col-sm-12 col-xs-12 col-md-3 col-lg-3">
						    	<a class="btn btn-primary btn-block mt-3" style="text-transform: capitalize; background-color: <?= $button_color ?>; color: <?= $font_color ?>" href="<?= $row_button["program_pelatihan_url"]?>"><?= $row_button["program_pelatihan_button_title"] ?></a>
						    </div>
						<?php endif ?>
					<?php endforeach ?>
					</div>
				</div>
			</div>
			<?php endforeach ?>

			<div class="container-fluid my-3">
				<div class="row">
					<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
					<label    data-aos="fade-down" 
						      data-aos-duration="1500"
						      class="editableLabel h3 title-content my-4" 
							  style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;" 
							   id="content<?= $content_index ?>" 
							   contentID=<?= $content_title[3]["content_id"] ?> 
							   for="content<?= $content_index ?>_input"><?= $content_title[3]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right my-4" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
							<?php $content_index++; ?>
					</div>
				</div>
				<div class="row">
					<div class="col-sm-12 col-md-12 col-lg-4">
					<label    data-aos="fade-down" 
						      data-aos-duration="1500"
						      class="editableLabel h3 title-content my-4" 
							  style="color:#fff; font-weight: bold; text-transform: uppercase;" 
							   id="content<?= $content_index ?>" 
							   contentID=<?= $content_title[0]["content_id"] ?> 
							   for="content<?= $content_index ?>_input"><?= $content_title[0]["content_name"] ?></label><span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right my-4" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
							<?php $content_index++; ?>

						<select data-aos="fade-up" 
						        data-aos-duration="1500" 
						        data-aos-offset="-250"
						        class="form-control" 
						        id="cmbGenre" 
						        name="cmbGenre" >
						   <option value="">Pilih Genre</option>
						   <?php foreach ($data_genre as $row): ?>
						   		<option value="<?= $row["genre_name"] ?>"><?= $row["genre_name"] ?></option>
						   <?php endforeach ?>
						</select>
					</div>	

					<div id="instrument" class="col-sm-12 col-md-12 col-lg-4"></div>	
					<div id="grade" class="col-sm-12 col-md-12 col-lg-4"></div>	
				</div>
			</div>

			<div class="container-fluid mt-4" id="pesan" style="display: none;">
				<div class="row justify-content-end">
				    <?php if (isset($_SESSION["bypass"])): ?>
					    <div class="col-sm-12 col-xs-12 col-md-12 col-lg-4">
							<button data-toggle="modal" onclick="check(); return false;" type="button" class="btn btn-primary btn-block mt-3" style="text-transform: capitalize; background-color: <?= $button_color ?>; color: <?= $font_color ?>"><label  
							   class="editableLabel btn-primary"
							   style="margin-bottom: 0"
							   id="content<?= $content_index ?>" 
							   contentID=<?= $content_title[4]["content_id"] ?> 
							   for="content<?= $content_index ?>_input"><?= $content_title[4]["content_name"] ?></label></button>
								<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mt-2" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">

						<?php $content_index++; ?>
					    </div>
					    <?php else: ?>
					    <div class="col-sm-12 col-xs-12 col-md-12 col-lg-4">
							<button data-toggle="modal" onclick="check(); return false;" type="button" class="btn btn-primary btn-block mt-3" style="text-transform: capitalize; background-color: <?= $button_color ?>; color: <?= $font_color ?>"><?= $content_title[4]["content_name"] ?></button>
					    </div>
						<?php endif; ?>
				</div>
			</div>
		</div>

		<div id="modal">
			<?php  
				include 'modal_add.php';
			?>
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
    <script src="../js/web/program-pelatihan/pelatihan.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js" integrity="sha256-VazP97ZCwtekAsvgPBSUwPFKdrwD3unUfSGVYrahUqU=" crossorigin="anonymous"></script>
    <script>
	  AOS.init({ once: true, disable: 'mobile' });

      $( document ).ready(function() {
          $.getScript('../js/web/ckeditor-settings.js');
      });
	</script>

	<script>
		var base_url = '../function/web/program-pelatihan/'

		 $("#cmbGenre").change(function() {

		  	$.post(base_url + 'load_instrument.php', 
		   	{
		   		id:  $("#cmbGenre").val()
		   	},
	        function (data, status) {   
	          $("#instrument").html(data);
	        });

	        $.post(base_url + 'load_level.php', 
		   	{
		   		id:  $("#cmbGenre").val()
		   	},
	        function (data, status) {   
	          $("#grade").html(data);
	        });

	        if ($("#cmbGenre").val() != "") 
	        {
	        	$("#pesan").css('display', 'block');
	        }
	        else
	        {
	        	$("#pesan").css('display', 'none');
	        }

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

