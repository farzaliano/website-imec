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

$item_category = $_GET['category'];

$buku_ujian_category = '38';
$buku_suplemen_ujian_category = '39';
$buku_lainnya_category = '40';
$video_category = '48';

?>
<div class="modals">
	<div class="modal fade" id="sort_modal_belanjaOnline" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Data Order</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<div class="modal-body">
					<!-- RECORD TABLE -->
					<small class="text-muted">
						(Click & Drag table row to arrange the order)
					</small>
					<div id="table_belanjaOnline_order"></div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Done</button>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_belanjaOnline" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Item</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewBelanjaOnline">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div hidden class="form-group">
							<label for="view_belanjaOnline_category">Kategori : </label>
							<label name="view_belanjaOnline_category" id="view_belanjaOnline_category" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Nama Item :</label>
							<label name="view_belanjaOnline_name" id="view_belanjaOnline_name" class="form-control"></label>
						</div>
						<div <?php if(!($item_category == $buku_ujian_category || $item_category == $buku_suplemen_ujian_category)) echo "hidden"; ?> class="form-group">
							<label for="view_belanjaOnline_genre">Genre :</label>
							<label name="view_belanjaOnline_genre" id="view_belanjaOnline_genre" class="form-control"></label>
						</div>
						<div <?php if(!($item_category == $buku_ujian_category)) echo "hidden"; ?> class="form-group">
							<label for="view_belanjaOnline_instrument">Instrumen :</label>
							<label name="view_belanjaOnline_instrument" id="view_belanjaOnline_instrument" class="form-control"></label>
						</div>
						<div <?php if(!($item_category == $buku_lainnya_category)) echo "hidden"; ?> class="form-group">
							<label for="view_belanjaOnline_instrument_2">Instrumen :</label>
							<label name="view_belanjaOnline_instrument_2" id="view_belanjaOnline_instrument_2" class="form-control"></label>
						</div>
						<div <?php if(!($item_category == $video_category)) echo "hidden"; ?> class="form-group">
							<label for="view_belanjaOnline_category_2">Kategori :</label>
							<label name="view_belanjaOnline_category_2" id="view_belanjaOnline_category_2" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Harga Item :</label>
							<label name="view_belanjaOnline_price" id="view_belanjaOnline_price" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Diskon Item :</label>
							<label name="view_belanjaOnline_discount" id="view_belanjaOnline_discount" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Info Item :</label>
							<textarea disabled name="view_belanjaOnline_info" id="view_belanjaOnline_info" rows="4" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label>Status : </label>
							<label name="view_belanjaOnline_status" id="view_belanjaOnline_status" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Tanggal Aktif : </label>
							<label name="view_belanjaOnline_active_date" id="view_belanjaOnline_active_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Tanggal Expire : </label>
							<label name="view_belanjaOnline_expire_date" id="view_belanjaOnline_expire_date" class="form-control"></label>
						</div>

						<hr class="my-5">
						<h5 class="modal-title">Gambar & Preview/Thumbnail Item</h5>
						<hr>
						<div class="form-group">
							<label>Gambar Item :</label><br>
							<center><img id="view_belanjaOnline_image_img" src="" ></center>
							<label name="view_belanjaOnline_image" id="view_belanjaOnline_image" class="form-control"></label>
						</div>
						<hr class="my-5">
						<div class="form-group">
							<label>Gambar Thumbnail 1 :</label><br>
							<center><img id="view_belanjaOnline_image_thumbnail1_img" src="" ></center> <label name="view_belanjaOnline_image_thumbnail1" id="view_belanjaOnline_image_thumbnail1" class="form-control"></label>
						</div>
						<hr class="my-5">
						<div class="form-group">
							<label>Gambar Thumbnail 2 :</label><br>
							<center><img id="view_belanjaOnline_image_thumbnail2_img" src="" ></center> <label name="view_belanjaOnline_image_thumbnail2" id="view_belanjaOnline_image_thumbnail2" class="form-control"></label>
						</div>
						<hr class="my-5">
						<div class="form-group">
							<label>Gambar Thumbnail 3 :</label><br>
							<center><img id="view_belanjaOnline_image_thumbnail3_img" src="" ></center> <label name="view_belanjaOnline_image_thumbnail3" id="view_belanjaOnline_image_thumbnail3" class="form-control"></label>
						</div>

						<hr class="my-5">
						<h5 class="modal-title">Detail Data</h5>
						<hr>
						<div class="form-group">
							<label>User Create : </label>
							<label name="view_belanjaOnline_user_create" id="view_belanjaOnline_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>User Create Date : </label>
							<label name="view_belanjaOnline_user_create_date" id="view_belanjaOnline_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label>User Update : </label>
							<label name="view_belanjaOnline_user_update" id="view_belanjaOnline_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label>User Update Date : </label>
							<label name="view_belanjaOnline_user_update_date" id="view_belanjaOnline_user_update_date" class="form-control"></label>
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
<div class="modal fade" id="update_modal_belanjaOnline" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Data Item</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateBelanjaOnline">
				<div class="modal-body">
					<div hidden class="form-group">
						<input readonly type="text" name="update_belanjaOnline_category" id="update_belanjaOnline_category" required class="form-control" >
<!-- 						<label for="update_belanjaOnline_category">Kategori Item :</label>
						<select class="form-control" name="update_belanjaOnline_category" id="update_belanjaOnline_category">
							<option value = "38">Buku Ujian</option>
							<option value = "39">Buku Suplemen Ujian</option>
							<option value = "40">Buku Lainnya</option>
							<option value = "41">Suvenir dan Gifts</option>
							<option value = "42">Alat Musik</option>
						</select> -->
					</div>
					<div class="form-group">
						<label for="update_belanjaOnline_name">Nama Item :</label>
						<input type="text" name="update_belanjaOnline_name" id="update_belanjaOnline_name" placeholder="Masukkan nama item" maxlength="150" required class="form-control" >
					</div>	
					<div <?php if(!($item_category == $buku_ujian_category || $item_category == $buku_suplemen_ujian_category)) echo "hidden"; ?> class="form-group">
						<label  for="update_belanjaOnline_genre">Genre :</label>
						<select class="form-control genre-select" name="update_belanjaOnline_genre" id="update_belanjaOnline_genre">
							<option value="" hidden>-- pilih genre --</option>
							<?php 
							$sql = "select genre_id, genre_name from genre order by position";
							$result = mysqli_query($dbconn,$sql);
							$resultCheck = mysqli_num_rows($result);

							if($resultCheck>0){
								while($row = mysqli_fetch_assoc($result)){ ?>
									<option value="<?php echo $row["genre_id"]; ?>"><?php echo $row["genre_name"]; ?> </option>
									<?php  
								}
							}
							?>
						</select>
					</div>
					<div <?php if(!($item_category == $buku_ujian_category)) echo "hidden"; ?> class="form-group">
						<label  for="update_belanjaOnline_instrument">Instrumen :</label>
						<select class="form-control instrument-select" name="update_belanjaOnline_instrument" id="update_belanjaOnline_instrument">
							<?php if(!($item_category == $buku_suplemen_ujian_category)){?>
								<!-- <option hidden value = "">-- (pilih genre terlebih dahulu) --</option> -->

							<?php } else {?>
								<!-- <option hidden value = "">-- pilih instrumen --</option> -->
								<?php 
								$sql = "select instrument_id, instrument_name from instrument order by position";
								$result = mysqli_query($dbconn,$sql);
								$resultCheck = mysqli_num_rows($result);

								if($resultCheck>0){
									while($row = mysqli_fetch_assoc($result)){ ?>
										<option value="<?php echo $row["instrument_id"]; ?>"><?php echo $row["instrument_name"]; ?> </option>
										<?php  
									}
								}
							}
							?>
						</select>
					</div>
					<div <?php if(!($item_category == $buku_lainnya_category)) echo "hidden"; ?> class="form-group">
						<label  for="update_belanjaOnline_instrument_2">Instrumen :</label>
						<select class="form-control instrument-select" name="update_belanjaOnline_instrument_2" id="update_belanjaOnline_instrument_2">
							<option value="" hidden>-- pilih instrument --</option>
							<?php 
							$sql = "select instrument_belanja_online_id, instrument_belanja_online_name from instrument_belanja_online order by position";
							$result = mysqli_query($dbconn,$sql);
							$resultCheck = mysqli_num_rows($result);

							if($resultCheck>0){
								while($row = mysqli_fetch_assoc($result)){ ?>
									<option value="<?php echo $row["instrument_belanja_online_id"]; ?>"><?php echo $row["instrument_belanja_online_name"]; ?> </option>
									<?php  
								}
							}
							
							?>
						</select>
					</div>
					<div <?php if(!($item_category == $video_category)) echo "hidden"; ?> class="form-group">
						<label  for="update_belanjaOnline_category_2">Kategori :</label>
						<select class="form-control category-select" name="update_belanjaOnline_category_2" id="update_belanjaOnline_category_2">
							<option value="" hidden>-- pilih kategori --</option>
							<?php 
							$sql = "select category_belanja_online_id, category_belanja_online_name from category_belanja_online order by position";
							$result = mysqli_query($dbconn,$sql);
							$resultCheck = mysqli_num_rows($result);

							if($resultCheck>0){
								while($row = mysqli_fetch_assoc($result)){ ?>
									<option value="<?php echo $row["category_belanja_online_id"]; ?>"><?php echo $row["category_belanja_online_name"]; ?> </option>
									<?php  
								}
							}
							
							?>
						</select>
					</div>
					<div class="form-group">
						<label for="update_belanjaOnline_price">Harga Item :</label>
						<input type="number" name="update_belanjaOnline_price" id="update_belanjaOnline_price" onkeydown="javascript: return event.keyCode !== 69" placeholder="Masukkan harga item" maxlength="10" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_belanjaOnline_discount">Diskon Item :</label>
						<input type="number" name="update_belanjaOnline_discount" id="update_belanjaOnline_discount" onkeydown="javascript: return event.keyCode !== 69" placeholder="Masukkan diskon item" min="0" max="100" maxlength="4" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_belanjaOnline_info">Info Item :</label>
						<div id='update_belanjaOnline_info_box'><textarea name="update_belanjaOnline_info" id="update_belanjaOnline_info" rows="4" min="0" maxlength="10000" style="resize: vertical;" class="form-control"></textarea></div>
					</div>
					<div class="form-group">
						<label for="update_belanjaOnline_status">status :</label>
						<select class="form-control" name="update_belanjaOnline_status" id="update_belanjaOnline_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					<div class="form-group">
						<label for="update_belanjaOnline_active_date">Tanggal Aktif :</label>
						<input type="date" name="update_belanjaOnline_active_date" id="update_belanjaOnline_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="update_belanjaOnline_expire_date">Tanggal Expire :</label>
						<input type="date" name="update_belanjaOnline_expire_date" id="update_belanjaOnline_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<hr class="my-5">
					<!-- <hr class="my-5"> -->
					<h5 class="modal-title">Gambar & Preview/Thumbnail Item</h5>
					<hr>
					<div class="form-group bg-info p-2">
						<label for="update_belanjaOnline_image">Gambar Item :</label>
						<br>
						<input type="file" style="margin-bottom: 15px" name="update_belanjaOnline_image" id="update_belanjaOnline_image" onchange="readURL(this,'update_belanjaOnline_image_img_new');" class="form-control-file filestyle update-image" button-text="Ubah File" data-btnClass="btn-primary">
						<center><img id="update_belanjaOnline_image_img_new" src="" ></center>
						<label for="current_belanjaOnline_image">Gambar yang digunakan saat ini:</label>
						<center><img id="update_belanjaOnline_image_img" src="" ></center>
						<textarea readonly name="current_belanjaOnline_image" id="current_belanjaOnline_image" rows="1" style="resize: vertical;" class="form-control"></textarea>
						<textarea hidden readonly name="current_belanjaOnline_image2" id="current_belanjaOnline_image2" rows="1" style="resize: vertical;" class="form-control"></textarea>						
						<div class="text-right">
							<button class="btn btn-danger mt-1 delete-image" onclick="var conf = confirm('Anda yakin ingin menghapus gambar ini?'); if (conf == true) { clearInput2('update_belanjaOnline_image_img','current_belanjaOnline_image','update_belanjaOnline_image','update_belanjaOnline_image_img_new'); alert('Pilih tombol save untuk melanjutkan penghapusan gambar.');}return false;">Hapus File</button>
						</div>
					</div>
					<!-- <hr class="my-5"> -->
					<hr>
					<div class="form-group bg-warning p-2">
						<label for="update_belanjaOnline_image_thumbnail1">Gambar Thumbnail 1 :</label>
						<br>
						<input type="file" style="margin-bottom: 15px" name="update_belanjaOnline_image_thumbnail1" id="update_belanjaOnline_image_thumbnail1" onchange="readURL(this,'update_belanjaOnline_image_thumbnail1_img_new');" class="form-control-file filestyle update-image" button-text="Ubah File" data-btnClass="btn-primary">
						<center><img id="update_belanjaOnline_image_thumbnail1_img_new" src="" ></center>
						<label for="current_belanjaOnline_image_thumbnail1">Gambar yang digunakan saat ini:</label>
						<center><img id="update_belanjaOnline_image_thumbnail1_img" src="" ></center>
						<textarea readonly name="current_belanjaOnline_image_thumbnail1" id="current_belanjaOnline_image_thumbnail1" rows="1" style="resize: vertical;" class="form-control"></textarea>
						<textarea hidden readonly name="current_belanjaOnline_image_thumbnail12" id="current_belanjaOnline_image_thumbnail12" rows="1" style="resize: vertical;" class="form-control"></textarea>
						<div class="text-right">
						<button class="btn btn-danger mt-1 delete-image" onclick="var conf = confirm('Anda yakin ingin menghapus gambar ini?'); if (conf == true) { clearInput2('update_belanjaOnline_image_thumbnail1_img','current_belanjaOnline_image_thumbnail1','update_belanjaOnline_image_thumbnail1','update_belanjaOnline_image_thumbnail1_img_new'); alert('Pilih tombol save untuk melanjutkan penghapusan gambar.');}return false;">Hapus File</button>
						</div>
					</div>
					<!-- <hr class="my-5"> -->
					<hr>
					<div class="form-group bg-info p-2">
						<label for="update_belanjaOnline_image_thumbnail2">Gambar Thumbnail 2 :</label>
						<br>
						<input type="file" style="margin-bottom: 15px" name="update_belanjaOnline_image_thumbnail2" id="update_belanjaOnline_image_thumbnail2" onchange="readURL(this,'update_belanjaOnline_image_thumbnail2_img_new');" class="form-control-file filestyle update-image" button-text="Ubah File" data-btnClass="btn-primary">
						<center><img id="update_belanjaOnline_image_thumbnail2_img_new" src="" ></center>
						<label for="current_belanjaOnline_image_thumbnail2">Gambar yang digunakan saat ini:</label>
						<center><img id="update_belanjaOnline_image_thumbnail2_img" src="" ></center>
						<textarea readonly name="current_belanjaOnline_image_thumbnail2" id="current_belanjaOnline_image_thumbnail2" rows="1" style="resize: vertical;" class="form-control"></textarea>
						<textarea hidden readonly name="current_belanjaOnline_image_thumbnail22" id="current_belanjaOnline_image_thumbnail22" rows="1" style="resize: vertical;" class="form-control"></textarea>
						<div class="text-right">
						<button class="btn btn-danger mt-1 delete-image" onclick="var conf = confirm('Anda yakin ingin menghapus gambar ini?'); if (conf == true) { clearInput2('update_belanjaOnline_image_thumbnail2_img','current_belanjaOnline_image_thumbnail2','update_belanjaOnline_image_thumbnail2','update_belanjaOnline_image_thumbnail2_img_new'); alert('Pilih tombol save untuk melanjutkan penghapusan gambar.');}return false;">Hapus File</button>
						</div>
					</div>
					<!-- <hr class="my-5"> -->
					<hr>
					<div class="form-group bg-warning p-2">
						<label for="update_belanjaOnline_image_thumbnail3">Gambar Thumbnail 3 :</label>
						<br>
						<input type="file" style="margin-bottom: 15px" name="update_belanjaOnline_image_thumbnail3" id="update_belanjaOnline_image_thumbnail3" onchange="readURL(this,'update_belanjaOnline_image_thumbnail3_img_new');" class="form-control-file filestyle update-image" button-text="Ubah File" data-btnClass="btn-primary">
						<center><img id="update_belanjaOnline_image_thumbnail3_img_new" src="" ></center>
						<label for="current_belanjaOnline_image_thumbnail3">Gambar yang digunakan saat ini:</label>
						<center><img id="update_belanjaOnline_image_thumbnail3_img" src="" ></center>
						<textarea readonly name="current_belanjaOnline_image_thumbnail3" id="current_belanjaOnline_image_thumbnail3" rows="1" style="resize: vertical;" class="form-control"></textarea>
						<textarea hidden readonly name="current_belanjaOnline_image_thumbnail32" id="current_belanjaOnline_image_thumbnail32" rows="1" style="resize: vertical;" class="form-control"></textarea>
						<div class="text-right">
						<button class="btn btn-danger mt-1 delete-image" onclick="var conf = confirm('Anda yakin ingin menghapus gambar ini?'); if (conf == true) { clearInput2('update_belanjaOnline_image_thumbnail3_img','current_belanjaOnline_image_thumbnail3','update_belanjaOnline_image_thumbnail3','update_belanjaOnline_image_thumbnail3_img_new'); alert('Pilih tombol save untuk melanjutkan penghapusan gambar.');}return false;">Hapus File</button>
						</div>
					</div>
					<div class="form-group">
						<input type="hidden" name="update_belanjaOnline_id" id="update_belanjaOnline_id" class="form-control">
					</div>
				</div>
			</form>	
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateBelanjaOnlineDetails()">Save Changes</button>
			</div>

		</div>
	</div>
</div>


<!-- MODAL ADD -->
<div class="modal fade" id="add_modal_belanjaOnline" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah Data Item</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddBelanjaOnline">
				<div class="modal-body">
					<div hidden class="form-group">
<!-- 						<label for="belanjaOnline_category">Kategori Item :</label>
						<select class="form-control" name="belanjaOnline_category" id="belanjaOnline_category">
							<option value = "">--Pilih Kategori Item--</option>
							<option value = "38">Buku Ujian</option>
							<option value = "39">Buku Suplemen Ujian</option>
							<option value = "40">Buku Lainnya</option>
							<option value = "41">Suvenir dan Gifts</option>
							<option value = "42">Alat Musik</option>
							<option value = "43">Alat Musik</option>
						</select> -->
						<input type="text" readonly name="belanjaOnline_category" id="belanjaOnline_category" required class="form-control" >
					</div>

					<div class="form-group">
						<label for="belanjaOnline_name">Nama Item :</label>
						<input type="text" name="belanjaOnline_name" id="belanjaOnline_name" placeholder="Masukkan nama item" maxlength="150" required class="form-control" >
					</div>
					<div <?php if(!($item_category == $buku_ujian_category || $item_category == $buku_suplemen_ujian_category)) echo "hidden"; ?> class="form-group">
						<label  for="belanjaOnline_genre">Genre :</label>
						<select class="form-control genre-select" name="belanjaOnline_genre" id="belanjaOnline_genre">
							<option value="" hidden>-- pilih genre --</option>
							<?php 
							$sql = "select genre_id, genre_name from genre order by position";
							$result = mysqli_query($dbconn,$sql);
							$resultCheck = mysqli_num_rows($result);

							if($resultCheck>0){
								while($row = mysqli_fetch_assoc($result)){ ?>
									<option value="<?php echo $row["genre_id"]; ?>"><?php echo $row["genre_name"]; ?> </option>
									<?php  
								}
							}
							?>
						</select>
					</div>
					<div <?php if(!($item_category == $buku_ujian_category)) echo "hidden"; ?> class="form-group">
						<label  for="belanjaOnline_instrument">Instrumen :</label>
						<select class="form-control instrument-select" name="belanjaOnline_instrument" id="belanjaOnline_instrument">
							<?php if(!($item_category == $buku_suplemen_ujian_category)){?>
								<option hidden value = "">-- (pilih genre terlebih dahulu) --</option>
							<?php } else {?>
								<option hidden value = "">-- pilih instrumen --</option>
								<?php 
								$sql = "select instrument_id, instrument_name from instrument order by position";
								$result = mysqli_query($dbconn,$sql);
								$resultCheck = mysqli_num_rows($result);

								if($resultCheck>0){
									while($row = mysqli_fetch_assoc($result)){ ?>
										<option value="<?php echo $row["instrument_id"]; ?>"><?php echo $row["instrument_name"]; ?> </option>
										<?php  
									}
								}
							}
							?>
						</select>
					</div>
					<div <?php if(!($item_category == $buku_lainnya_category)) echo "hidden"; ?> class="form-group">
						<label  for="belanjaOnline_instrument_2">Instrumen :</label>
						<select class="form-control" name="belanjaOnline_instrument_2" id="belanjaOnline_instrument_2">
							<option hidden value ="">-- pilih instrumen --</option>
							<?php 
							$sql = "select instrument_belanja_online_id, instrument_belanja_online_name from instrument_belanja_online order by position";
							$result = mysqli_query($dbconn,$sql);
							$resultCheck = mysqli_num_rows($result);

							if($resultCheck>0){
								while($row = mysqli_fetch_assoc($result)){ ?>
									<option value="<?php echo $row["instrument_belanja_online_id"]; ?>"><?php echo $row["instrument_belanja_online_name"]; ?> </option>
									<?php  
								}
							}
							
							?>
						</select>
					</div>
					<div <?php if(!($item_category == $video_category)) echo "hidden"; ?> class="form-group">
						<label  for="belanjaOnline_category_2">Kategori :</label>
						<select class="form-control" name="belanjaOnline_category_2" id="belanjaOnline_category_2">
							<option hidden value ="">-- pilih kategori --</option>
							<?php 
							$sql = "select category_belanja_online_id, category_belanja_online_name from category_belanja_online order by position";
							$result = mysqli_query($dbconn,$sql);
							$resultCheck = mysqli_num_rows($result);

							if($resultCheck>0){
								while($row = mysqli_fetch_assoc($result)){ ?>
									<option value="<?php echo $row["category_belanja_online_id"]; ?>"><?php echo $row["category_belanja_online_name"]; ?> </option>
									<?php  
								}
							}
							
							?>
						</select>
					</div>
					<div class="form-group">
						<label for="belanjaOnline_price">Harga Item :</label>
						<input type="number" name="belanjaOnline_price" id="belanjaOnline_price" min="0" onkeydown="javascript: if(!((event.keyCode > 95 && event.keyCode < 106) || (event.keyCode > 47 && event.keyCode < 58) || event.keyCode == 8)) {return false }" placeholder="Masukkan harga item" maxlength="10" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="belanjaOnline_discount">Diskon Item :</label>
						<input type="number" name="belanjaOnline_discount" id="belanjaOnline_discount" min="0" max="100" onkeydown="javascript: if(!((event.keyCode > 95 && event.keyCode < 106) || (event.keyCode > 47 && event.keyCode < 58) || event.keyCode == 8)) {return false }" placeholder="Masukkan diskon item" maxlength="10" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="belanjaOnline_info">Info Item :</label>
						<div id='belanjaOnline_info_box'><textarea name="belanjaOnline_info" id="belanjaOnline_info" rows="4" maxlength="10000" style="resize: vertical;" class="form-control"></textarea></div>
					</div>

					<div class="form-group">
						<label for="belanjaOnline_status">Status :</label>
						<select class="form-control" name="belanjaOnline_status" id="belanjaOnline_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					<div class="form-group">
						<label for="belanjaOnline_active_date">Tanggal Aktif :</label>
						<input type="date" name="belanjaOnline_active_date" id="belanjaOnline_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="belanjaOnline_expire_date">Tanggal Expire :</label>
						<input type="date" name="belanjaOnline_expire_date" id="belanjaOnline_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<hr class="my-5">
					<h5 class="modal-title">Gambar & Preview/Thumbnail Item</h5>
					<hr>
					<div class="form-group">
						<label for="belanjaOnline_image">Gambar Item :</label>
						<div id="belanjaOnline_image_box"><input type="file" style="margin-bottom: 15px" name="belanjaOnline_image" id="belanjaOnline_image" class="form-control-file add-image" onclick="$('#belanjaOnline_image_img').attr('src', '');" onchange="readURL(this,'belanjaOnline_image_img');"></div><br>
						<center><img id="belanjaOnline_image_img" src="" ></center>
					</div>
					<hr class="my-5">
					<div class="form-group">
						<label for="belanjaOnline_image_thumbnail1">Gambar Thumbnail 1 :</label><input type="file" style="margin-bottom: 15px" name="belanjaOnline_image_thumbnail1" id="belanjaOnline_image_thumbnail1" class="form-control-file add-image" onclick="$('#belanjaOnline_image_thumbnail1_img').attr('src', '');" onchange="readURL(this,'belanjaOnline_image_thumbnail1_img');"><br>
						<center><img id="belanjaOnline_image_thumbnail1_img" src="" ></center>
					</div>
					<hr class="my-5">
					<div class="form-group">
						<label for="belanjaOnline_image_thumbnail2">Gambar Thumbnail 2 :</label><input type="file" style="margin-bottom: 15px" name="belanjaOnline_image_thumbnail2" id="belanjaOnline_image_thumbnail2" class="form-control-file add-image" onclick="$('#belanjaOnline_image_thumbnail2_img').attr('src', '');" onchange="readURL(this,'belanjaOnline_image_thumbnail2_img');"><br>
						<center><img id="belanjaOnline_image_thumbnail2_img" src="" ></center>
					</div>
					<hr class="my-5">
					<div class="form-group">
						<label for="belanjaOnline_image_thumbnail3">Gambar Thumbnail 3 :</label><input type="file" style="margin-bottom: 15px" name="belanjaOnline_image_thumbnail3" id="belanjaOnline_image_thumbnail3" class="form-control-file add-image" onclick="$('#belanjaOnline_image_thumbnail3_img').attr('src', '');" onchange="readURL(this,'belanjaOnline_image_thumbnail3_img');"><br>
						<center><img id="belanjaOnline_image_thumbnail3_img" src="" ></center>
					</div>
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
					<!-- <button type="submit" value="Submit">Submit</button> -->
					<button type="button" class="btn btn-primary" onclick="AddRecordBelanjaOnline()">Submit</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script type="text/javascript">

	$(document).ready(function()
	{ 
		CKEDITOR.replace('belanjaOnline_info', {
			// language: 'id',
			uiColor: '#9AB8F3',
		});

		CKEDITOR.replace('update_belanjaOnline_info', {
			// language: 'id',
			uiColor: '#9AB8F3',
		});


		CKEDITOR.replace('view_belanjaOnline_info', {
			// language: 'id',
		});


		$(".add-image").filestyle({text: 'Unggah Gambar'});
		$(".update-image").filestyle({text: 'Ubah Gambar'});
		$(".delete-image").filestyle({text: 'Hapus Gambar'});
	});

</script>