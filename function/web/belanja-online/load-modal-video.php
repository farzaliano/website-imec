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

	// Content
	$side_menu_id = "informasi_barang";

	$query_content_title = "SELECT * FROM content WHERE category = ?";

	$params = array("s" , $side_menu_id);

	$content_title = queryReadAll($query_content_title,$params);

	$content_index = 100;


	$id = $_POST['id'];

	$query_data_item = "SELECT * FROM item WHERE item_id = ?";

	$params = array("i" , $id);

	$data_item = queryReadAll($query_data_item,$params);

	$link_belanja_online = "../img/belanja-online/";
?>

<?php foreach ($data_item as $row): ?>
<div class="col-12 col-sm-12 col-md-5 col-lg-5"> 
	<input type="hidden" id="item_id" name="item_id" value="<?= $row['item_id'] ?>">

	<div class="imgBox p-2">
		<a href="<?= $link_belanja_online.$row['item_image']?>" target="_blank" title="<?= $row['item_image'] ?>">
			<img class="w-100 h-100" src="<?= $link_belanja_online.$row['item_image']?>">
		</a>
	</div>
	<div class="row mb-4 mt-2 justify-content-left">
		<?php if ($row['item_image'] != ''): ?>
		<div class="col-3 col-sm-3 col-md-3 col-lg-3 thumb">
			<div>
				<a target="imgBox" title="<?= $row['item_image'] ?>"><img class="p-2 thumb-img" src="<?= $link_belanja_online.$row['item_image'] ?>"></a>
			</div>
		</div>	
		<?php endif ?>

		<?php if ($row['item_image_thumbnail1'] != ''): ?>
		<div class="col-3 col-sm-3 col-md-3 col-lg-3 thumb">
			<div>
				<a target="imgBox" title="<?= $row['item_image_thumbnail1'] ?>"><img class="p-2 thumb-img" src="<?= $link_belanja_online.$row['item_image_thumbnail1'] ?>"></a>
			</div>
		</div>
		<?php endif ?>

		<?php if ($row['item_image_thumbnail2'] != ''): ?>
		<div class="col-3 col-sm-3 col-md-3 col-lg-3 thumb">
			<div>
				<a target="imgBox" title="<?= $row['item_image_thumbnail2'] ?>"><img class="p-2 thumb-img" src="<?= $link_belanja_online.$row['item_image_thumbnail2'] ?>"></a>
			</div>
		</div>
		<?php endif ?>

		<?php if ($row['item_image_thumbnail3'] != ''): ?>
		<div class="col-3 col-sm-3 col-md-3 col-lg-3 thumb">
			<div>
				<a target="imgBox" title="<?= $row['item_image_thumbnail3'] ?>"><img class="p-2 thumb-img" src="<?= $link_belanja_online.$row['item_image_thumbnail3'] ?>"></a>
			</div>
		</div>
		<?php endif ?>

	</div>
</div>
<div class="col-12 col-sm-12 col-md-7 col-lg-7">
	<div class="row my-3">
		<div class="col">
			<h1 style="color: <?= $title_color ?>"><?= $row['item_name'] ?></h1>
		</div>
	</div>
	<div class="row my-3">
		<div class="col">
			<?php 
				$potongan = ($row['item_discount'] / 100) * $row['item_price'];
				$total = ceil($row['item_price'] - $potongan);
			?>
			<input type="hidden" name="potongan" id="potongan" value="<?= $row['item_discount'] ?>">
			<input type="hidden" name="price" id="price" value="<?= $row['item_price'] ?>">

			<?php if ($row['item_discount'] > 0): ?>
				<span style="color: #4B4B4B; text-transform: capitalize; text-decoration: line-through;"><?= rupiah($row['item_price']) ?></span>
				<h2 style="color: <?= $paragraph_color ?>"><?= rupiah($total) ?></h2>	
			<?php else: ?>
				<h2 style="color: <?= $paragraph_color ?>"><?= rupiah($total) ?></h2>	
				<span style="color: #4B4B4B; visibility: hidden; text-transform: capitalize; text-decoration: line-through;"><?= rupiah($row['item_price']) ?></span>	
			<?php endif ?>
		</div>
	</div>
	<div class="row my-3">
		<div class="col">
			<div class="form-inline form-group">
				<label class="mr-3" for="qty">Jumlah :</label>
				<?php if ($row['item_category'] == 48): ?>
					<input style="width: 20%;" type="number" name="qty" id="qty" placeholder="0" min="0" class="form-control" onkeypress="return isNumberKey(event)" value="1" disabled>
				<?php else: ?>
					<input style="width: 20%;" type="number" name="qty" id="qty" placeholder="0" min="0" class="form-control" onkeypress="return isNumberKey(event)" value="1" required>
				<?php endif ?>
				<label class="ml-3" for="qty">Qty</label>
			</div>	
		</div>
	</div>
	<div class="row my-5 text-center">
		<div class="col">
			<h4 class="mb-3" style="color: <?= $title_color ?>">Informasi Produk</h4>
			<div style="max-height: 250px; overflow-y: scroll; color: <?= $paragraph_color ?>"><?= $row['item_info'] ?></div>
		</div>
	</div>
		<div class="row  my-3 justify-content-left">
			<div class="col-sm-12 col-md-12 col-lg-12 mt-3">
				<button data-toggle="modal" onclick="pesan_sekarang_modal_video(); return false;" type="button" class="btn btn-primary btn-block pt-2" 
						style="border: 2px solid <?= $button_color ?>; background-color: <?= $button_color ?>; color: <?= $font_color ?>;">
						pesan sekarang!
				</button>
				</div>
	</div>
		<div class="row  my-3 justify-content-left">
			<div class="col-sm-12 col-md-12 col-lg-6 mt-3">
				<button onclick="addToCartVideo(); return false;" type="button" class="btn btn-outline-primary btn-block pt-2">
						tambahkan ke keranjang
				</button>
			</div>
			<div class="col-sm-12 col-md-12 col-lg-6 mt-3">
				<button type="button" data-dismiss="modal" class="btn btn-outline-primary btn-block pt-2">
						close
				</button>
			</div>
	</div>
</div>
<?php endforeach ?>

<script type="text/javascript">
	
	$(document).ready(function() {
		var source = '';
		var thumb = document.getElementsByClassName("thumb-img");

		for (var i = 0; i < thumb.length; i++) {

		  thumb[i].addEventListener("click", function() {
		  var current = document.getElementsByClassName("active_thumb");
		  if (current.length > 0) { 
		    current[0].className = current[0].className.replace(" active_thumb", "");
		  }
		  this.className += " active_thumb";
		  });
		}

		$('.thumb a .thumb-img').click(function(e){
			e.preventDefault();
			$(this).addClass('active_thumb');
			$('.imgBox img').attr("src", $(this).attr("src"));
			source = $(this).attr("src");
		});

		$('.thumb a .thumb-img').mouseleave(function() {
			console.log(source);
		 	if (!$(this).hasClass('active_thumb') && source != "") {
		 		$('.imgBox img').attr("src", source);
		 	}
		});

		$('.thumb a .thumb-img').mouseover(function(e){
			e.preventDefault();
			$('.imgBox img').attr("src", $(this).attr("src"));
		});
	});

</script>