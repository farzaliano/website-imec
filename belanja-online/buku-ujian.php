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

	$revenue = 4;

	// Link
	$footer_image_social_link = "../img/footer/social/";
	$footer_image_app_link = "../img/footer/app/";
	$background_image_link = "../img/revenue/background-lv2/";
	$loading_link = "../img/loading/";
	$ads_link = "../img/iklan/";
	$link_belanja_online = "../img/belanja-online/";
	$navigasi_logo = "../img/";
	$logo_link = "../";
	$sidebar = "";

	// Content
	$side_menu_id = 38;

	$query_content_title = "SELECT content_id, content_name FROM content WHERE side_menu_id = ?";

	$params = array("i" , $side_menu_id);

	$content_title = queryReadAll($query_content_title,$params);

	if (empty($content_title)) {
    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}

	$category = 'cart';

	$query_content_title1 = "SELECT content_id, content_name FROM content WHERE category = ?";

	$params = array("s" , $category);

	$content_title1 = queryReadAll($query_content_title1,$params);

	if (empty($content_title1)) {
    	header("Location: ". (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") ."://".$_SERVER[HTTP_HOST]."/error") ;
    	exit;
	}

	// Side menu order Judul + position
	$query_side_menu_order = "SELECT side_menu_name, position FROM side_menu WHERE revenue_id = ? AND side_menu_id = ?  ORDER BY position";

	$params = array("ii" , $revenue, $side_menu_id);

	$data_menu_order = queryReadAll($query_side_menu_order,$params);

	$side_menu_order = $data_menu_order[0]["position"];

	$content_index = 0;

	$status = '1';

	// Buku ujian menu
	$query_data_genre = "SELECT genre_id, genre_name FROM genre WHERE status = ? ORDER BY position";
	$params = array("s" , $status);

	$data_genre  = queryReadAll($query_data_genre,$params);

	// Data Item
	$query_data_item = "SELECT item_image, item_id, item_discount, item_name, item_price, i.instrument_id FROM item i join genre g on i.genre_id = g.genre_id join instrument t on i.instrument_id = t.instrument_id WHERE ((item_category = ?) AND i.status = ? AND (g.status = ? AND t.status = ?)) AND (active_date <= DATE(NOW()) AND expire_date >= DATE(NOW())) ORDER BY i.position;";

	$params = array("isss" , $side_menu_id, $status, $status, $status);

	$data_item = queryReadAll($query_data_item,$params);

	$total = 0;

	if (isset($_SESSION['cart_id'])) {
		$max = $_SESSION['cart_id'];

		$query_data_max = "SELECT * FROM cart WHERE cart_id = ?";

		$params = array("i" , $max);

		$data_max = queryReadAll($query_data_max,$params);

		if (!empty($data_max)) {
			$query_data_cart = "SELECT * FROM cart c join cart_detail d on c.cart_id = d.cart_id join item i on d.item_id = i.item_id WHERE c.cart_id = ?";

			$params = array("i" , $max);

			$data_cart = queryReadAll($query_data_cart,$params);

			foreach ($data_cart as $row) {
				$total += $row['quantity'];
			}
		}
		else
		{
			$total = 0;
		}

	}
?>

<?php include '../template_header.php' ?>

	<link rel="stylesheet" href="../css/bootstrap/bootstrap.min.css">
	<script defer src="https://use.fontawesome.com/releases/v5.0.13/js/solid.js" integrity="sha384-tzzSw1/Vo+0N5UhStP3bvwWPq+uvzCMfrN1fEFe+xBmv1C/AtVX5K0uZtmcHitFZ" crossorigin="anonymous"></script>
    <script defer src="https://use.fontawesome.com/releases/v5.0.13/js/fontawesome.js" integrity="sha384-6OIrr52G08NpOFSZdxxz1xdNSndlD4vdcf/q2myIUVO0VsqaGHJsB0RaBE01VTOY" crossorigin="anonymous"></script>
	<link rel="stylesheet" href="../css/web/sidebar.css">
	<link rel="stylesheet" href="../css/web/navigation.css">
	<link rel="stylesheet" href="../css/web/footer.css">
	<link rel="stylesheet" href="../css/web/index.css">
	<link rel="stylesheet" href="../css/web/loading.css">
	<link rel="stylesheet" href="../css/web/iklan.css">
	<link rel="stylesheet" href="../css/web/belanja-online.css">
	<link rel="stylesheet" href="../css/animate.min.css">
	<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
	<style>
		p {
		  	margin-bottom: 0;
		}

		p img {
		  	display: block;
			padding-left: 10px;
			padding-right: 10px;
			max-width: 100%;
			max-height: auto;
			margin-left: auto;
			margin-right: auto;
			overflow: hidden;
		}

		 @media (max-width: 768px) {
			p img {
				max-width: 100%;
				height: auto;
				padding-left: 0;
				padding-right: 0;
			}
		}

		.btn-outline-primary 
		{
			background-color: transparent;
			color: <?= $button_color ?>; 
			border: 2px solid <?= $button_color ?>;
		}

		.btn-outline-primary:hover
		{
			background-color: <?= $button_color ?>;
			color: <?= $font_color ?>; 
			border: 2px solid <?= $button_color ?>;
		}

		.btn-outline-primary:not(:disabled):not(.disabled):active, .btn-outline-primary:not(:disabled):not(.disabled).active,
		.show > .btn-outline-primary.dropdown-toggle {
		   color: <?= $font_color ?>; 
		   background-color: <?= $button_color ?>;
		   border-color: <?= $button_color ?>;
		}
	</style>
</head>

<?php include '../template_navbar.php' ?>

	<div class="content-lv2" >

		<?php include '../template_sidebar.php' ?>

		<div class="column content">
			<div class="container mt-4">
				<div class="row my-5">
					<div class="col">
						<h2 style="color: <?= $title_color ?>; text-transform: uppercase; font-weight: bold;"><?= $data_menu_order[0]["side_menu_name"] ?></h2>
					</div>
				</div>
				<div class="row my-3">
					<div class="col-12 col-sm-12 col-md-12 col-lg-7 justify-content-left">
				      <label class="sr-only" for="inlineFormInputGroup">Cari</label>
				      <div class="input-group mb-2">
				        <input type="text" class="form-control" id="searchText" placeholder="Cari Barang">
				        <div class="input-group-prepend">
				        <button type="button"
				        		onclick="load_produk_buku_ujian(); return false;" 
								class="cari btn btn-outline-primary btn-block" >
						   <i class="fa fa-search"></i>
						   <p class="d-inline">Search</p>
						</button>
				        </div>
				      </div>
				    </div>
					<div class="col-12 col-sm-6 col-md-6 col-lg-5 justify-content-end">
						<button id="cart-button" type="button" onclick="ReadCart(); return false;"
								data-toggle="modal" data-target="#cart" 
								class="btn btn-outline-primary btn-block pt-2" >
						   <i class="fa fa-shopping-cart mx-2"></i> Keranjang Belanja ( <?= $total ." barang" ?> )
						</button>
					</div>
				</div>
			</div>

			<div id="product-container" class="container mt-2">
				<div class="row my-5">
					<div class="col-12 col-sm-12 col-md-6 col-lg-6">
						<label  
						   data-aos="fade-down" 
						   data-aos-duration="2500"  
						   class="editableLabel h3 my-4"
						   style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"
						   id="content<?= $content_index ?>" 
						   contentID=<?= $content_title[0]["content_id"] ?> 
						   for="content<?= $content_index ?>_input"><?= $content_title[0]["content_name"] ?></label></a>
							<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mt-2 my-4" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
							<?php $content_index++; ?>

						<select data-aos="fade-up" 
						        data-aos-duration="2500"
						        class="form-control" 
						        id="cmbGenre" 
						        name="cmbGenre" >
						   <option value="">Pilih Genre</option>
						   <?php foreach ($data_genre as $row): ?>
						   		<option value="<?= $row["genre_id"] ?>"><?= $row["genre_name"] ?></option>
						   <?php endforeach ?>
						</select>
					</div>
					<div class="col-12 col-sm-12 col-md-6 col-lg-6">
						<label  
						   data-aos="fade-down" 
						   data-aos-duration="2500"  
						   class="editableLabel h3 my-4"
						   style="color:<?=$title_color;?>; font-weight: bold; text-transform: uppercase;"
						   id="content<?= $content_index ?>" 
						   contentID=<?= $content_title[1]["content_id"] ?> 
						   for="content<?= $content_index ?>_input"><?= $content_title[1]["content_name"] ?></label></a>
							<span class="editableLabel2" forLabel="content<?= $content_index ?>" for="content<?= $content_index ?>_input" style="color: blue; display: none"><u class="float-right mt-2 my-4" style="cursor: pointer;">[Edit]</u></span><input value="" type="text" id="content<?= $content_index ?>_input" name="content<?= $content_index ?>_input" class="blur2" maxlength="100" onfocusout="changeLabelCaption($('#content<?= $content_index ?>').attr('contentID'),$('#content<?= $content_index ?>').text())" style="display: none">
							<?php $content_index++; ?>
						<select data-aos="fade-up" 
						        data-aos-duration="2500"
						        class="form-control" 
						        id="cmbInstrument" 
						        name="cmbInstrument" >
						   <option value="">Pilih Instrumen</option>
						</select>
					</div>
				</div>
				<div id="list-product" class="row justify-content-left">
					<?php if (!empty($data_item)): ?>
					<?php foreach ($data_item as $row): ?>
					<div class="col-6 col-sm-4 col-md-4 col-lg-3 mb-5 p-0">
						<div class="product mx-2" title="Informasi Barang">
							<div class="product-top">
								<div class="img mb-3" style="background-image:url('<?= $link_belanja_online.$row['item_image'] ?>');">
									<a data-toggle="modal" data-target="#informasi" onclick="load_modal_info('<?= $row['item_id'] ?>'); return false;">
										<div class="overlay-text justify-content-center" style="color: <?= $title_color ?>">
											<i class="text-center text fa fa-search-plus" title="Informasi Barang"></i>
										</div>
									</a>
								</div>
								<?php if ($row['item_discount'] > 0): ?>
								<div class="overlay px-2 justify-content-center" style="background-color: <?= $button_color ?>; color: <?= $font_color ?>">
									<h5 class="text-center mt-1"><?= sprintf("%.0f", $row['item_discount']).'%' ?> <span>OFF</span></h5> 
								</div>
								<?php endif ?>
							</div>

							<div class="product-bottom px-3">
								<div class="product-name mb-2" title="<?= $row['item_name'] ?>">
									<h4 style="color: <?= $title_color ?>; 
											   text-transform: capitalize; 
											   text-decoration: none;"><?= $row['item_name'] ?></h4>
								</div>
								<div class="product-price pb-2">
									<?php 
										$potongan = ($row['item_discount'] / 100) * $row['item_price'];
										$total = $row['item_price'] - $potongan;
									?>
								<?php if ($row['item_discount'] > 0): ?>
									<span style="color: #4B4B4B; text-transform: capitalize; text-decoration: line-through;"><?= rupiah($row['item_price']) ?></span>
									<h5 style="color: <?= $paragraph_color ?>; text-transform: capitalize;"><?= rupiah($total) ?></h5>	
								<?php else: ?>
									<h5 style="color: <?= $paragraph_color ?>; text-transform: capitalize;"><?= rupiah($total) ?></h5>		
									<span style="color: #4B4B4B; visibility: hidden; text-transform: capitalize; text-decoration: line-through;"><?= rupiah($row['item_price']) ?></span>
								<?php endif ?>
								</div>
							</div>
						</div>
					</div>
					<?php endforeach ?>
					<?php else: ?>
						<div class="col-12 col-sm-12 col-md-12 col-lg-12 my-5 p-0">
							<h2 class="text-center d-block" style="color: <?= $title_color ?>; text-transform: uppercase;">Item Kosong</h2>	
						</div>
					<?php endif ?>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade p-0" id="informasi" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" style="z-index: 1059;">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog modal-dialog-centered modal-lg mx-auto p-0" role="document" style="max-width: 85%; height: auto;">
			<!-- MODAL CONTENT -->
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
						<div id="load-info" class="row"></div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<?php include 'modal_cart.php'; ?>

</div>

	<?php include '../template_footer.php'; ?>

    <script src="../js/jquery-3.3.1.min.js"></script>
    <script src="../js/bootstrap/bootstrap.min.js"></script>
    <script src="../js/web/navigation.js"></script>
    <script src="../js/web/sidebar.js"></script>
    <script src="../js/web/close-overlay.js"></script>
    <script src="../js/web/iklan.js"></script>
    <script src="../js/web/index.js"></script>
    <script src="../js/web/belanja-online.js"></script>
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

