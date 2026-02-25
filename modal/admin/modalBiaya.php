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
?>
<div class="modals">
	<div class="modal fade" id="sort_modal_biaya" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Biaya Data Order</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<div class="modal-body">
					<!-- RECORD TABLE -->
					<small class="text-muted">
						(Click & Drag table row to arrange the order)
					</small>
					<div id="table_biaya_order"></div>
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
	<div class="modal fade" id="view_modal_biaya" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Biaya</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewBiaya">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>Kategori Biaya :</label>
							<label name="view_biaya_category" id="view_biaya_category" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>File Biaya :</label>
							<label name="view_biaya_file" id="view_biaya_file" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_biaya_active_date">Active Date : </label>
							<label name="view_biaya_active_date" id="view_biaya_active_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_biaya_expire_date">Expire Date : </label>
							<label name="view_biaya_expire_date" id="view_biaya_expire_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_biaya_status">Status : </label>
							<label name="view_biaya_status" id="view_biaya_status" class="form-control"></label>
						</div>
						<hr class="my-5">
						<div class="form-group">
							<label for="view_biaya_image">Gambar Biaya :</label><br>
							<center><img id="view_biaya_image_img" src="" style="height:auto;width:auto;"></center>
							<textarea readonly name="view_biaya_image" id="view_biaya_image" rows="2" class="form-control"></textarea>
						</div>
						<hr class="my-5">
						<div class="form-group">
							<label for="view_biaya_cover">Gambar Cover :</label><br>
							<center><img id="view_biaya_cover_img" src=""  style="height:auto;width:auto;"></center>
							<textarea readonly name="view_biaya_cover" id="view_biaya_cover" rows="2" class="form-control"></textarea>
						</div>
						<hr class="my-5">
						<div class="form-group">
							<label for="view_biaya_user_create">User Create : </label>
							<label name="view_biaya_user_create" id="view_biaya_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_biaya_user_create_date">User Create Date : </label>
							<label name="view_biaya_user_create_date" id="view_biaya_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_biaya_user_update">User Update : </label>
							<label name="view_biaya_user_update" id="view_biaya_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_biaya_user_update_date">User Update Date : </label>
							<label name="view_biaya_user_update_date" id="view_biaya_user_update_date" class="form-control"></label>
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
<div class="modal fade" id="update_modal_biaya" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Biaya</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateBiaya">
				<div class="modal-body">
					<div class="form-group">
						<label for="update_biaya_category">Kategori :</label>
						<input type="text" name="update_biaya_category" id="update_biaya_category" placeholder="Enter category of biaya" maxlength="25" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_biaya_file">File Biaya :</label>
						<!-- <input type="file" style="margin-bottom: 15px" name="update_syllabusDiploma_detail_3_file" id="update_syllabusDiploma_detail_3_file" class="form-control-file"><br> -->
						<select class="form-control file-select" name="update_biaya_file" id="update_biaya_file">
							<option hidden value = "">-- Pilih FILE --</option>
							<option value = "">-- (no file) --</option>
							<?php 
							$sql = "select file_id, file_name from file where file_category = 'biaya' order by file_name";
							$result = mysqli_query($dbconn,$sql);
							$resultCheck = mysqli_num_rows($result);

							if($resultCheck>0){
								while($row = mysqli_fetch_assoc($result)){ ?>
									<option value="<?php echo $row["file_id"]; ?>"><?php echo $row["file_name"]; ?> </option>
									<?php  
								}
							}
							?>
						</select>

					</div>
					<div class="form-group">
						<label for="update_biaya_status">Status :</label>
						<select class="form-control" name="update_biaya_status" id="update_biaya_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					<div class="form-group">
						<label for="update_biaya_active_date">Active date :</label>
						<input type="date" name="update_biaya_active_date" id="update_biaya_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="update_biaya_expire_date">Expire date :</label>
						<input type="date" name="update_biaya_expire_date" id="update_biaya_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>


<!-- 					<div class="form-group">
						<label for="update_biaya_image">biaya image :</label><input type="file" style="margin-bottom: 15px" name="update_biaya_image" id="update_biaya_image" class="form-control-file" onchange="readURL(this,'imgPreviewBiayaUpdate');"><br>
						<label name="current_biaya_image" id="current_biaya_image" class="form-control"></label>
						<center><img id="imgPreviewBiayaUpdate" src="" ></center>
					</div>
				-->
				<div class="form-group bg-info p-2">
					<label for="update_belanjaOnline_image">Gambar Biaya :</label>
					<br>
					<div id="update_biaya_image_box"><input type="file" style="margin-bottom: 15px" name="update_biaya_image" id="update_biaya_image" onchange="readURL(this,'update_biaya_image_img_new');" class="form-control-file filestyle update-image" button-text="Ubah File" data-btnClass="btn-primary"></div>
					<center><img id="update_biaya_image_img_new" src="" ></center>
					<label for="current_biaya_image">Gambar yang digunakan saat ini:</label>
					<center><img id="update_biaya_image_img" src="" ></center>
					<textarea readonly name="current_biaya_image" id="current_biaya_image" rows="2" style="resize: vertical;" class="form-control"></textarea>
					<textarea hidden readonly name="current_biaya_image2" id="current_biaya_image2" rows="1" style="resize: vertical;" class="form-control"></textarea>						
					<!-- <div class="text-right">
						<button class="btn btn-danger mt-1 delete-image" onclick="var conf = confirm('Anda yakin ingin menghapus gambar ini?'); if (conf == true) { clearInput2('update_biaya_image_img','current_biaya_image','update_biaya_image','update_biaya_image_img_new'); alert('Pilih tombol save untuk melanjutkan penghapusan gambar.');}return false;">Hapus File</button>
					</div> -->
				</div>

				<div class="form-group bg-warning p-2">
					<label for="update_belanjaOnline_cover">Gambar Cover :</label>
					<br>
					<div id="update_biaya_cover_box"><input type="file" style="margin-bottom: 15px" name="update_biaya_cover" id="update_biaya_cover" onchange="readURL(this,'update_biaya_cover_img_new');" class="form-control-file filestyle update-image" button-text="Ubah File" data-btnClass="btn-primary"></div>
					<center><img id="update_biaya_cover_img_new" src="" ></center>
					<label for="current_biaya_cover">Gambar yang digunakan saat ini:</label>
					<center><img id="update_biaya_cover_img" src="" ></center>
					<textarea readonly name="current_biaya_cover" id="current_biaya_cover" rows="2" style="resize: vertical;" class="form-control"></textarea>
					<textarea hidden readonly name="current_biaya_cover2" id="current_biaya_cover2" rows="1" style="resize: vertical;" class="form-control"></textarea>						
					<!-- <div class="text-right">
						<button class="btn btn-danger mt-1 delete-cover" onclick="var conf = confirm('Anda yakin ingin menghapus gambar ini?'); if (conf == true) { clearInput2('update_biaya_cover_img','current_biaya_cover','update_biaya_cover','update_biaya_cover_img_new'); alert('Pilih tombol save untuk melanjutkan penghapusan gambar.');}return false;">Hapus File</button>
					</div> -->
				</div>



			</form>

			<div class="form-group">
				<input type="hidden" name="update_biaya_id" id="update_biaya_id" class="form-control">
			</div>
		</div>	
		<div class="modal-footer">
			<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
			<button type="button" class="btn btn-primary" onclick="UpdateBiayaDetails(id)">Save Changes</button>
		</div>

	</div>
</div>
</div>


<!-- MODAL ADD -->
<div class="modal fade" id="add_modal_biaya" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah Biaya</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddBiaya">
				<div class="modal-body">

					<div class="form-group">
						<label for="biaya_category">Kategori :</label>
						<input type="text" name="biaya_category" id="biaya_category" placeholder="Enter category of biaya" maxlength="255" required class="form-control" >
					</div>

					<div class="form-group">
						<label for="biaya_file">File Biaya :</label>
						<!-- <input type="file" style="margin-bottom: 15px" name="update_syllabusDiploma_detail_3_file" id="update_syllabusDiploma_detail_3_file" class="form-control-file"><br> -->
						<select class="form-control file-select" name="biaya_file" id="biaya_file">
							<option hidden value = "">-- Pilih FILE --</option>
							<option value = "">-- (no file) --</option>
							<?php 
							$sql = "select file_id, file_name from file where file_category = 'biaya' order by file_name";
							$result = mysqli_query($dbconn,$sql);
							$resultCheck = mysqli_num_rows($result);

							if($resultCheck>0){
								while($row = mysqli_fetch_assoc($result)){ ?>
									<option value="<?php echo $row["file_id"]; ?>"><?php echo $row["file_name"]; ?> </option>
									<?php  
								}
							}
							?>
						</select>

					</div>
					<div class="form-group">
						<label for="biaya_status">Status :</label>
						<select class="form-control" name="biaya_status" id="biaya_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					<div class="form-group">
						<label for="biaya_active_date">Active date :</label>
						<input type="date" name="biaya_active_date" id="biaya_active_date" value="<?php echo date("Y-m-d"); ?>" class="form-control" >
					</div>
					<div class="form-group">
						<label for="biaya_expire_date">Expire date :</label>
						<input type="date" name="biaya_expire_date" id="biaya_expire_date" value="<?php echo date("Y-m-d"); ?>" class="form-control" >
					</div>
					<!-- <div class="form-group">
						<label for="biaya_image">biaya image :</label>
						<input type="file" style="margin-bottom: 15px" name="biaya_image" class="form-control-file" id="biaya_image" onchange="readURL(this,'imgPreviewBiayaAdd');"><br>
						<center><img id="imgPreviewBiayaAdd" src="" style="max-height:460px;max-width:460px;height:auto;width:auto;"></center>
					</div> -->

					<div class="form-group" >
						<label for="biaya_image">Gambar Biaya :</label>
						<div id="biaya_image_box">
							<input type="file" style="margin-bottom: 15px" name="biaya_image" id="biaya_image" class="form-control-file add-image" onclick="$('#biaya_image_img').attr('src', '');" onchange="readURL(this,'biaya_image_img');">
						</div><br>
						<center><img id="biaya_image_img" src="" ></center>
					</div>
					<div class="form-group">
						<label for="biaya_cover">Gambar Cover :</label>
						<div id="biaya_cover_box">
							<input type="file" style="margin-bottom: 15px" name="biaya_cover" id="biaya_cover" class="form-control-file add-image" onclick="$('#biaya_cover_img').attr('src', '');" onchange="readURL(this,'biaya_cover_img');">
						</div><br>
						<center><img id="biaya_cover_img" src="" ></center>
					</div>
					
				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="AddRecordBiaya()">Submit</button>
			</div>

		</div>
	</div>
</div>


<script type="text/javascript">

	$('#update_modal_biaya').on('hidden.bs.modal', function () {
		clearRecordsBiaya();
	})

	$('#view_modal_biaya').on('hidden.bs.modal', function () {
		clearRecordsBiaya();

	})

	$('#sort_modal_biaya').on('hidden.bs.modal', function () {
		readRecordsBiaya();

	})


	$(".add-image").filestyle({text: 'Unggah Gambar'});
	$(".update-image").filestyle({text: 'Ubah Gambar'});
	$(".delete-image").filestyle({text: 'Hapus Gambar'});



</script>

