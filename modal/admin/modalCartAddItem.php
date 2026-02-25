<?php 
session_start();
require '../../function/dbc.php';
require '../../function/query.php';

$revenue = 4;
$query_data_feature = "SELECT * FROM footer_feature";
$query_data_homepage = "SELECT * FROM revenue WHERE revenue_id = $revenue";

$data_feature = query($query_data_feature);
$data_homepage = query($query_data_homepage);

$title_color = $data_homepage[0]["revenue_title_color"];
$paragraph_color = $data_homepage[0]["revenue_paragraph_color"];
$button_color = $data_homepage[0]["revenue_button_background_color"];
$font_color = $data_homepage[0]["revenue_button_font_color"];

$data_item_list = query("SELECT * FROM item i LEFT JOIN side_menu s ON(i.item_category = s.side_menu_id) ORDER BY item_category ASC");

if(isset($_POST["item_id"])) 
{ 
	$item_id = $_POST['item_id'];
	$query_data_item = "SELECT * FROM item WHERE item_id = '$item_id'";
	$data_item = query($query_data_item);
}

$link_belanja_online = "../img/belanja-online/";
?>

<style type="text/css">
.cart_item_image{
	max-height:150px;
	max-width:150px;
	padding:10px 0px;
	height:auto;
	width:auto;
}
</style>



<!-- MODAL ADD ITEM -->
<div class="modal fade" id="add_modal_cart_item" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog custom_modal_large" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Pilih barang :</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<div class="modal-body">
				<!-- FOR SAVING CART ID -->
				<input readonly hidden type="text" name="update_cart_id" id="update_cart_id">
				<!-- LIST ITEM -->
<!-- 					<hr class="my-5">
					<h5 class="modal-title">Daftar Barang</h5>
					<hr> -->
					<div id="update_cart_item_list">
						<!-- RECORD TABLE -->
						<div class="table-responsive">
							<table id="update_cart_table_item_list" class="table table-bordered table-hover">
								<thead class="thead-dark">
									<tr>
										<th class="sort" onclick="sortCart(0)"></th>
										<th class="sort" onclick="sortCart(1)">Nama Barang</th>
										<th class="sort" onclick="sortCart(2)">Kategori</th>
										<th class="sort" onclick="sortCart(3)">Harga(Rp)</th>
										<th class="sort" onclick="sortCart(4)">Potongan(%)</th>

									</tr>
								</thead>
								<tbody id="tableCartBody">
									<?php 
									$i = 1;
									foreach ($data_item_list as $row) {
										?>
										<tr title="Klik untuk memilih barang ini" onclick="ShowItemInfo(<?= $row["item_id"]?>)">
											<!-- <td><?= $i ?></td> -->
											<td><center><img class="cart_item_image" src="../img/belanja-online/<?= $row["item_image"] ?>"></center></td>
											<td><?= $row["item_name"]?></td>
											<td><?= $row["side_menu_name"]?></td>
											<td align="right"><?= rupiah($row["item_price"])?></td>
											<td align="right"><?= $row['item_discount'] ? $row['item_discount'] : '0' ?>%</td>

										</tr>
										<?php 
										$i++;
									}
									?>
								</tbody>
							</table>

						</div>
					</div>
				</div>
				<!-- </form> -->
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
					<button type="button" class="btn btn-primary" data-dismiss="modal" data-toggle="modal">Submit</button>

				</div>
			</div>
		</div>
	</div>

	<?php  if(isset($_POST["item_id"])) { ?>
		<!-- <link rel="stylesheet" href="../css/web/belanja-online.css"> -->

		<div class="modal fade p-0" id="add_modal_cart_item_add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" >
			<!-- MODAL DIALOG -->
			<div class="modal-dialog modal-dialog-centered modal-lg mx-auto p-0" role="document" style="max-width: 85%; height: auto;">
				<!-- MODAL CONTENT -->
				<div class="modal-content">
					<div class="modal-body">
						

						<div class="container-fluid">
							<div class="row">
								<div class="col">
									<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
								</div>
							</div>
							<div id="load-info" class="row">
								<?php foreach ($data_item as $row): ?>


									<!-- <form enctype="multipart/form-data" action="" method="POST" id="modalFormAddCartItem">
										

											<input readonly hidden type="text" name="add_cart_id" id="add_cart_id" class="form-control" >
											<input readonly hidden type="text" name="add_cart_item_id" id="add_cart_item_id" class="form-control" >
											<input readonly hidden type="text" name="add_cart_item_price" id="add_cart_item_price" class="form-control" >
											<input readonly hidden type="text" name="add_cart_item_discount" id="add_cart_item_discount" class="form-control" >
											<input readonly hidden type="text" name="add_cart_item_quantity" id="add_cart_item_quantity" class="form-control" > -->

										
									<!-- </form> -->


									<div class="col-12 col-sm-12 col-md-5 col-lg-5">

										<input type="hidden" id="cart_add_item_id" name="cart_add_item_id" value="<?= $row['item_id'] ?>">

										<div class="imgBox p-2">
											<a href="<?= $link_belanja_online.$row['item_image']?>" target="_blank" title="<?= $row['item_image'] ?>">
												<img class="w-100 h-100" src="<?= $link_belanja_online.$row['item_image']?>">
											</a>
										</div>
										<div class="row mb-4 mt-2 justify-content-left">
											<?php if ($row['item_image'] != ''): ?>
												<div class="col-3 col-sm-3 col-md-3 col-lg-3 thumb">
													<div class="p-2">
														<a target="imgBox" title="<?= $row['item_image'] ?>"><img class="thumb-img" src="<?= $link_belanja_online.$row['item_image'] ?>"></a>
													</div>
												</div>	
											<?php endif ?>

											<?php if ($row['item_image_thumbnail1'] != ''): ?>
												<div class="col-3 col-sm-3 col-md-3 col-lg-3 thumb">
													<div class="p-2">
														<a target="imgBox" title="<?= $row['item_image_thumbnail1'] ?>"><img class="thumb-img" src="<?= $link_belanja_online.$row['item_image_thumbnail1'] ?>"></a>
													</div>
												</div>
											<?php endif ?>

											<?php if ($row['item_image_thumbnail2'] != ''): ?>
												<div class="col-3 col-sm-3 col-md-3 col-lg-3 thumb">
													<div class="p-2">
														<a target="imgBox" title="<?= $row['item_image_thumbnail2'] ?>"><img class="thumb-img" src="<?= $link_belanja_online.$row['item_image_thumbnail2'] ?>"></a>
													</div>
												</div>
											<?php endif ?>

											<?php if ($row['item_image_thumbnail3'] != ''): ?>
												<div class="col-3 col-sm-3 col-md-3 col-lg-3 thumb">
													<div class="p-2">
														<a target="imgBox" title="<?= $row['item_image_thumbnail3'] ?>"><img class="thumb-img" src="<?= $link_belanja_online.$row['item_image_thumbnail3'] ?>"></a>
													</div>
												</div>
											<?php endif ?>

										</div>
									</div>
									<div class="col-12 col-sm-12 col-md-7 col-lg-7">
										<div class="row my-3">
											<div class="col">
												<h1 id="add_cart_item_name" style="color: <?= $title_color ?>"><?= $row['item_name'] ?></h1>
											</div>
										</div>
										<div class="row my-3">
											<div class="col">
												<?php 
												$potongan = ($row['item_discount'] / 100) * $row['item_price'];
												$total = $row['item_price'] - $potongan;
												?>
												<input type="hidden" name="potongan" id="potongan" value="<?= $potongan ?>">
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
													<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddCartItem">
										
											<input readonly hidden type="text" name="update_cart_id_add" id="update_cart_id_add">
											<!-- <input readonly hidden type="text" name="add_cart_id" id="add_cart_id" class="form-control" > -->
											<input readonly hidden type="text" name="add_cart_item_id" id="add_cart_item_id" value="<?= $row['item_id'] ?>" class="form-control" >
											<input readonly hidden type="text" name="add_cart_item_price" id="add_cart_item_price" value="<?= $row['item_price'] ?>" class="form-control" >
											<input readonly hidden type="text" name="add_cart_item_discount" id="add_cart_item_discount" value="<?= $row['item_discount'] ?>" class="form-control" >
											<!-- <input readonly hidden type="text" name="add_cart_item_quantity" id="add_cart_item_quantity" class="form-control" > -->
													<div class="form-inline form-group">
														<label class="mr-3" for="qty">Jumlah :</label>
														<?php if ($row['item_category'] == 48): ?>
															<!-- <input hidden readonly type="number" name="add_cart_item_quantity" id="add_cart_item_quantity" value="1" > -->
															<!-- <input style="width: 20%;" type="number" name="add_cart_item_quantity" id="add_cart_item_quantity" placeholder="0" min="0" class="form-control" onkeypress="return isNumberKey(event)" value="1" disabled> -->
															<input style="width: 20%;" type="number" name="add_cart_item_quantity" id="add_cart_item_quantity" placeholder="0" min="0" class="form-control" onkeypress="return isNumberKey(event)" value="1" readonly>
														<?php else: ?>
															<input style="width: 20%;" type="number" name="add_cart_item_quantity" id="add_cart_item_quantity" placeholder="0" min="0" class="form-control" onkeypress="return isNumberKey(event)" value="1" required>
														<?php endif ?>
														
														<label class="ml-3" for="qty">Qty</label>
													</div>	
													</form>
												</div>
											</div>
											<div class="row my-5">
												<div class="col">
													<h4 class="mb-3" style="color: <?= $paragraph_color ?>">Informasi Produk</h4>
													<div style="max-height: 250px; overflow-y: scroll; color: <?= $paragraph_color ?>"><?= $row['item_info'] ?></div>
												</div>
											</div>
											<!-- <div class="row  my-3 justify-content-left">
												<div class="col-sm-12 col-md-12 col-lg-12 mt-3">
													<button data-toggle="modal" onclick="pesan_sekarang_modal_info(); return false;" type="button" class="btn btn-primary btn-block pt-2" 
													style="border: 2px solid <?= $button_color ?>; background-color: <?= $button_color ?>; color: <?= $font_color ?>;">
													pesan sekarang!
												</button>
											</div>
										</div> -->
										<div class="row  my-3 justify-content-left">
											<div class="col-sm-12 col-md-12 col-lg-6 mt-3">
												<button type="button" id="btnBackItemSelect" data-dismiss="modal" class="btn btn-outline-primary btn-block pt-2">
													Kembali
												</button>
											</div>
											<div class="col-sm-12 col-md-12 col-lg-6 mt-3">
												<?php if ($row['item_category'] == 48): ?>
													<button onclick="AddRecordCartVideo(); return false;" type="button" class="btn btn-outline-primary btn-block pt-2">
													Tambahkan ke Keranjang
													</button>
												<?php else: ?>
													<button onclick="AddRecordCart(); return false;" type="button" class="btn btn-outline-primary btn-block pt-2">
													Tambahkan ke Keranjang
												</button>
												<?php endif ?>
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

	<?php } ?>



	<script type="text/javascript">

		$(document).ready(function() {
			$('#update_cart_table_item_list').DataTable();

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
			});

			$('.thumb a .thumb-img').mouseover(function(e){
				e.preventDefault();
				$('.imgBox img').attr("src", $(this).attr("src"));
			});
		});

		$('#btnBackItemSelect').click(function(e){
			e.preventDefault();
			$('#add_modal_cart_item_add')
			.modal('hide')
			.on('hidden.bs.modal', function (e) {
				$('#add_modal_cart_item').modal('show');

                $(this).off('hidden.bs.modal'); // Remove the 'on' event binding
            });

		});

		function isNumberKey(evt){
			var charCode = (evt.which) ? evt.which : event.keyCode
			if (charCode > 31 && (charCode < 48 || charCode > 57))
				return false;
			return true;
		}

		/*WHEN MODAL ADD NEW ITEM CLOSED, OPEN MODAL ITEM LIST*/
   // $('#add_modal_cart_item_add').on('hidden.bs.modal', function () {
   //       $('#add_modal_cart_item').modal('show');
   //    })

   /*WHEN MODAL ITEM LIST CLOSED, BACK TO UPDATE MODAL*/
   // $('#add_modal_cart_item').on('hidden.bs.modal', function () {
   //       var cart_id = $('#update_cart_id').val();
   //       GetCartDetails(cart_id);
   //    })

		// $('#add_modal_cart_item_add').on('hidden.bs.modal', function () {
		// 	$('#add_modal_cart_item').modal('show');
		// })

	</script>