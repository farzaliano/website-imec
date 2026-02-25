<?php 
session_start();
include '../../function/query.php';
include '../../function/dbc.php';

// LOGIN CHECK
if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../admin/login.php");
	exit;
}

$id = $_POST['id'];
$query_data_all = "SELECT * FROM cart_detail c LEFT JOIN item i ON(c.item_id = i.item_id) WHERE cart_id = ?";
$params = array("s" , $id);
$data_cart_detail = queryReadAll($query_data_all,$params);

$data_item_list = query("SELECT * FROM item i LEFT JOIN side_menu s ON(i.item_category = s.side_menu_id) ORDER BY item_category ASC");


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


<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_cart" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog custom_modal_large" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Cart</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewCart">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>ID Penjualan :</label>
							<label name="view_cart_id" id="view_cart_id" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Tanggal Pemesanan :</label>
							<label name="view_cart_date" id="view_cart_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Status Pesanan :</label>
							<label name="view_cart_status" id="view_cart_status" class="form-control"></label>
						</div>
						
						<hr class="my-5">
						<h5 class="modal-title">Data Pemesan</h5>
						<hr>
						<div class="form-group">
							<label>Nama Pemesan :</label>
							<label name="view_cart_name" id="view_cart_name" class="form-control"></label>
						</div>						
						<div class="form-group">
							<label>Email :</label>
							<label name="view_cart_email" id="view_cart_email" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>No.Telp :</label>
							<label name="view_cart_phone" id="view_cart_phone" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Alamat :</label>
							<label name="view_cart_address" id="view_cart_address" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Kode Pos :</label>
							<label name="view_cart_post_code" id="view_cart_post_code" class="form-control"></label>
						</div>
						<hr class="my-5">
						<h5 class="modal-title">Daftar Barang yang Dipesan</h5>
						<hr>
						<div id="view_cart_list_purchased_items">
							<!-- RECORD TABLE -->
							<div class="table-responsive">
								<table id="view_cart_table" class="table table-bordered table-hover">
									<thead class="thead-dark">
										<tr>
											<th class="sort" onclick="sortCart(0)">No.</th>
											<th class="sort" onclick="sortCart(1)"></th>
											<th class="sort" onclick="sortCart(2)">Nama Barang</th>
											<th class="sort" onclick="sortCart(2)">Jumlah</th>
											<th class="sort" onclick="sortCart(3)">Harga(Rp)</th>
											<th class="sort" onclick="sortCart(4)">Potongan(%)</th>
											<th class="sort" onclick="sortCart(5)">Total(Rp)</th>
											<!-- <th style="position: sticky; right: -1px;;">Action</th> -->

										</tr>
									</thead>

									<tbody id="tableCartBody">
										<?php 

										$i = 1;
										$subtotal = 0;

										foreach ($data_cart_detail as $row) {
											?>
											<tr>
												<td><?= $i ?></td>
												<td><center><img class="cart_item_image" id="view_cart_item_image" src="../img/belanja-online/<?= $row["item_image"] ?>"></center></td>
												<td><?= $row["item_name"]?></td>
												<td align="right"><?= $row["quantity"]?></td>
												<td align="right"><?= rupiah($row["harga"])?></td>
												<td align="right"><?= $row['potongan'] ? $row['potongan'] : '0' ?>%</td>
												<td align="right"><?= rupiah($row['quantity'] * $row["harga"] * ( (100-$row["potongan"]) / 100))?></td>
												<!-- <td bgcolor="#ffffff" style="position: sticky; right: -1px;" align="center">
													<button class="btn btn-danger action" onclick="DeleteCart('<?= $row["cart_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
												</td>  -->


											</tr>
											<?php 
											$subtotal = $subtotal + ($row['quantity'] * $row["harga"] * ( (100-$row["potongan"]) / 100));
											$i++;

										}


										?>
										<tr>
											<td colspan="6" align="right">Subtotal</td>
											<td align="right"><?= rupiah($subtotal) ?></td>
											<!-- <td></td>  -->
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</form>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				</div>
			</div>

		</div>
	</div>
</div>

<!-- MODAL - UPDATE -->
<div class="modal fade" id="update_modal_cart" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog custom_modal_large" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Data Cart</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateCart">
				<div class="modal-body">
					<!-- <div class="form-group"> -->
						<div class="form-group">
							<label for="update_cart_id">ID Penjualan :</label>
							<input readonly type="text" name="update_cart_id" id="update_cart_id" required class="form-control">
						</div>
						<div class="form-group">
							<label>Tanggal Pemesanan :</label>
							<label name="update_cart_date" id="update_cart_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="update_cart_status">Status Pesanan :</label>
							<select class="form-control browser-default custom-select cart_status_select" onchange="ChangeColorStatusCart()" id="update_cart_status" name="update_cart_status">
								<option cart_status_color="#d3d3d3" style="background-color: #d3d3d3" value="menunggu diproses">Menunggu Diproses</option>
								<option cart_status_color="#ffff6a" style="background-color: #ffff6a" value="sedang diproses">Sedang Diproses</option>
								<option cart_status_color="#63f17b" style="background-color: #63f17b" value="selesai">Selesai Diproses</option>
								<option cart_status_color="#ffbbbd" style="background-color: #ffbbbd" value="gagal">Proses Gagal / Dibatalkan</option>
							</select>
						</div>
						
						<hr class="my-5">
						<h5 class="modal-title">Data Pemesan</h5>
						<hr>
						<div class="form-group">
							<label for="update_cart_name">Nama Pemesan :</label>
							<input type="text" name="update_cart_name" id="update_cart_name" placeholder="Masukkan nama pemesan" maxlength="255" required class="form-control" >
						</div>						
						<div class="form-group">
							<label for="update_cart_email">Email :</label>
							<input type="text" name="update_cart_email" id="update_cart_email" placeholder="Masukkan email pemesan" maxlength="255" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_cart_phone">No.Telp :</label>
							<input type="text" name="update_cart_phone" id="update_cart_phone" placeholder="Masukkan nomor telepon pemesan" maxlength="255" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_cart_address">Alamat :</label>
							<input type="text" name="update_cart_address" id="update_cart_address" placeholder="Masukkan alamat pemesan" maxlength="255" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_cart_post_code">Kode Pos :</label>
							<input type="text" name="update_cart_post_code" id="update_cart_post_code" placeholder="Masukkan kode pos pemesan" maxlength="255" required class="form-control" >
						</div>
						<hr class="my-5">
						<h5 class="modal-title">Daftar Barang yang Dipesan</h5>
						<hr>
						<div id="update_cart_list_purchased_items">
							<!-- RECORD TABLE -->
							<div class="table-responsive">
								<table id="update_cart_table" class="table table-bordered table-hover">
									<thead class="thead-dark">
										<tr>
											<th class="sort" onclick="sortCart(0)">No.</th>
											<th class="sort" onclick="sortCart(1)"></th>
											<th class="sort" onclick="sortCart(2)">Nama Barang</th>
											<th class="sort" onclick="sortCart(2)">Jumlah</th>
											<th class="sort" onclick="sortCart(3)">Harga(Rp)</th>
											<th class="sort" onclick="sortCart(4)">Potongan(%)</th>
											<!-- <th class="sort" onclick="sortCart(5)">Total</th> -->
											<th style="position: sticky; right: -1px;;">Action</th>

										</tr>
									</thead>

									<tbody id="tableCartBody">
										<?php 

										$i = 1;
										$subtotal = 0;

										foreach ($data_cart_detail as $row) {
											?>
											<tr>
												<td><?= $i ?></td>
												<td><center><img class="cart_item_image" id="update_cart_item_image" src="../img/belanja-online/<?= $row["item_image"] ?>"></center></td>
												<td><input hidden type="text" name="update_cart_detail_id_<?= $i ?>" value="<?= $row["cart_detail_id"]?>"><?= $row["item_name"]?></td>
												<?php if ($row['item_category'] == 48): ?>
													<td align="center"><input style="min-width: 60px; max-width: 70px" type="number" id="current_cart_quantity_<?= $i ?>" name="current_cart_quantity_<?= $i ?>" onkeydown="javascript: return event.keyCode !== 69" min="1" maxlength="10" value="<?= $row['quantity']?>" readonly class="form-control" ><input hidden readonly type="text" id="update_cart_quantity_<?= $i ?>" name="update_cart_quantity_<?= $i ?>" value="<?= $row['quantity']?>"></td>
												<?php else: ?>
													<td align="center"><input style="min-width: 60px; max-width: 70px" type="number" id="update_cart_quantity_<?= $i ?>" name="update_cart_quantity_<?= $i ?>" onkeydown="javascript: return event.keyCode !== 69" min="1" maxlength="10" value="<?= $row['quantity']?>" required class="form-control" ><input hidden readonly type="text" id="current_cart_quantity_<?= $i ?>" name="current_cart_quantity_<?= $i ?>" value="<?= $row['quantity']?>"></td>
												<?php endif ?>
												<td align="left"><?= rupiah($row["harga"])?></td>
												<td align="left"><?= $row['potongan'] ? $row['potongan'] : '0' ?></td>
												<!-- <td align="right"><?= $row['potongan']*0.01 ? $row['potongan'] : '0' ?>%</td> -->
												<!-- <td align="right"><?= $row['quantity'] * $row["item_price"] * ( (100-$row["potongan"]) / 100)?></td> -->
												<td bgcolor="#ffffff" style="position: sticky; right: -1px;" align="center">
													<!-- <button class="btn btn-warning action" onclick="GetCartDetails('<?= $row["cart_id"]?>')"><i class="fas fa-pencil-alt"></i></button> -->
													<button class="btn btn-danger action" onclick="DeleteCartDetail('<?= $row["cart_detail_id"]?>'); return false;"><i class="fas fa-trash-alt"> </i> </button>
												</td> 

											</tr>
											<?php 
											$i++;
											$subtotal = $subtotal + ($row['quantity'] * $row["item_price"] * ( (100-$row["potongan"]) / 100));
										}

										?>
										<!-- <tr>
												<td colspan="6" align="right">Subtotal</td>
												<td align="right">Rp <?= $subtotal ?></td>
												<td></td> 
											</tr> -->
										</tbody>
									</table>
									<div class="text-right">
										<!-- <button class="btn btn-default action" onclick="alert('add...'); return false;"><i class="fas fa-plus"></i> Tambah Barang</button> -->
										<!-- <button class="form-control btn btn-outline-secondary" onclick="alert('Pilih barang dan masukkan jumlah barang yang dibeli'); return false;" data-dismiss="modal" data-toggle="modal" data-target="#add_modal_cart_item"><i class="fas fa-plus"></i> Barang</button> -->
										<button class="form-control btn btn-outline-secondary" id="update_btn_add_new_item" onclick="ShowListItem($('#update_cart_id').val());return false;" data-dismiss="modal" data-toggle="modal" ><i class="fas fa-plus"></i> Item</button>
									</div>

								</div>
							</div>

							<input hidden readonly type="text" id="update_cart_item_count" name="update_cart_item_count" value="<?= $i-1 ?>">
						</div>

						<!-- </div> -->


						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-primary" onclick="UpdateCartDetails()">Save Changes</button>
							<!-- <button type="submit" class="btn btn-primary">Save Changes</button> -->
						</div>
					</form>	</div>
				</div>
			</div>
		</div>


	<!-- </div> -->

	<!-- MODAL ADD ITEM -->
	<div class="modal fade" id="add_modfgfdgdal_cart_item_add" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog custom_modal_large" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Tambah Barang Baru</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddCartItem">
					<div class="modal-body">
<!-- 							<div class="form-group">
								<input type="hidden" name="cart_item_id" id="cart_item_id" class="form-control">
							</div> -->
							<input hidden type="text" name="cart_item_id" id="cart_item_id" class="form-control" >
							<div class="form-group">
								<label for="cart_item_name">Nama Barang</label>
								<input readonly style="background-color: '#e1e1e1'" type="text" name="cart_item_name" id="cart_item_name" class="form-control" >
							</div>
							<div class="form-group">
								<label for="cart_item_price">Harga</label>
								<input readonly style="background-color: '#e1e1e1'" type="text" name="cart_item_price" id="cart_item_price" class="form-control" >
							</div>
							<div class="form-group">
								<label for="cart_item_discount">Diskon</label>
								<input readonly style="background-color: '#e1e1e1'" type="text" name="cart_item_discount" id="cart_item_discount" class="form-control" >
							</div>
							<div class="form-group">
								<label for="cart_item_quantity">Jumlah</label>
								<input type="number" name="cart_item_quantity" id="cart_item_quantity" min="0" onkeydown="javascript: if(!((event.keyCode > 95 && event.keyCode < 106) || (event.keyCode > 47 && event.keyCode < 58) || event.keyCode == 8)) {return false }" placeholder="Masukkan jumlah barang" maxlength="10" required class="form-control" >
							</div>

						</div>
					</form>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" data-dismiss="modal" data-toggle="modal" onclick="alert('added');readRecordsCart();$('#update_modal_cart').modal('show');">Submit</button>

					</div>

				</div>
			</div>
		</div>

		<script type="text/javascript">

			$(document).ready(function() {
				$('#update_cart_table_item_list').DataTable();
			} );

			// $('#update_btn_add_new_item').click(function(e){
			// 	e.preventDefault();
			// 	alert('Pilih barang dan masukkan jumlah barang yang dibeli');
			// 	$('#update_modal_cart')
			// 	.modal('hide')
			// 	.on('hidden.bs.modal', function (e) {
			// 		$('#add_modal_cart_item').modal('show');

   //              $(this).off('hidden.bs.modal'); // Remove the 'on' event binding
   //          });

			// });

			// function ShowItemInfo()
			// {
			// 	$('#add_modal_cart_item')
			// 	.modal('hide')
			// 	.on('hidden.bs.modal', function (e) {

			// 		$('#add_modal_cart_item_add').modal('show');

   //              $(this).off('hidden.bs.modal'); // Remove the 'on' event binding
   //          });
			// }
			// $('#update_btn_add_new_item').click(function(e){
			// 	e.preventDefault();


			// });

		</script>