<?php 
	session_start();
	require '../../dbc.php';
	require '../../query.php';

	$revenue = 4;

	$query_data_homepage = "SELECT revenue_title_color, revenue_paragraph_color, revenue_button_background_color, revenue_button_font_color FROM revenue WHERE revenue_id = ?";

	$params = array("i" , $revenue);

	$data_homepage = queryReadAll($query_data_homepage,$params);

	$title_color = $data_homepage[0]["revenue_title_color"];
	$paragraph_color = $data_homepage[0]["revenue_paragraph_color"];
	$button_color = $data_homepage[0]["revenue_button_background_color"];
	$font_color = $data_homepage[0]["revenue_button_font_color"];

	$side_menu_id = 38;

	$genre_id = $_POST['idg'];
	$instrument_id = $_POST['idi'];
	$searchText = "%".$_POST["searchText"]."%";
	$status = '1';

	if ($genre_id != '' && $instrument_id != '') {
		$query_data_item = "SELECT * FROM item WHERE (item_category = ? AND status = ?) AND (genre_id = ? AND instrument_id = ?) AND item_name like ? AND (active_date <= DATE(NOW()) AND expire_date >= DATE(NOW())) ORDER BY position";

		$params = array("isiis" , $side_menu_id, $status, $genre_id, $instrument_id, $searchText);

		$data_item = queryReadAll($query_data_item,$params);
	}
	else if($genre_id != '' && $instrument_id == '')
	{
		$query_data_item = "SELECT * FROM item WHERE (((item_category = ? AND status = ?) AND genre_id = ?) AND item_name like ?) AND (active_date <= DATE(NOW()) AND expire_date >= DATE(NOW())) ORDER BY position";

		$params = array("isis" , $side_menu_id, $status, $genre_id, $searchText);

		$data_item = queryReadAll($query_data_item,$params);
	}
	else if($instrument_id != '' && $genre_id == '')
	{
		$query_data_item = "SELECT * FROM item WHERE (((item_category = ? AND status = ?) AND instrument_id = ?) AND item_name like ?) AND (active_date <= DATE(NOW()) AND expire_date >= DATE(NOW())) ORDER BY position";

		$params = array("isis" , $side_menu_id, $status, $instrument_id, $searchText);

		$data_item = queryReadAll($query_data_item,$params);
	}
	else
	{
		$query_data_item = "SELECT * FROM item WHERE ((item_category = ? AND status = ?) AND item_name like ?) AND (active_date <= DATE(NOW()) AND expire_date >= DATE(NOW())) ORDER BY position";

		$params = array("iss" , $side_menu_id, $status, $searchText);

		$data_item = queryReadAll($query_data_item,$params);
	}

	$link_belanja_online = "../img/belanja-online/";
?>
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