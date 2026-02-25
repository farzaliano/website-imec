<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_voucher" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">View Voucher Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewVoucher">
					<div class="modal-body">
						<div class="form-group">
							<label>Kategori :</label>
							<label name="view_voucher_category" id="view_voucher_category" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Nama Voucher :</label>
							<label name="view_voucher_name" id="view_voucher_name" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_voucher_info">Info Voucher :</label>
							<textarea disabled name="view_voucher_info" id="view_voucher_info" rows="4" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label for="view_voucher_active_date">Active Date : </label>
							<label name="view_voucher_active_date" id="view_voucher_active_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_voucher_expire_date">Expire Date : </label>
							<label name="view_voucher_expire_date" id="view_voucher_expire_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Status :</label>
							<label name="view_voucher_status" id="view_voucher_status" class="form-control"></label>
						</div>
						<br><hr><br>
						<div class="form-group">
							<label for="view_voucher_image">Gambar Voucher :</label><br>
							<center><img id="view_voucher_image_img" src="" ></center>
							<label name="view_voucher_image" id="view_voucher_image" class="form-control"></label>
						</div>
						<br><hr><br>			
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
<div class="modal fade" id="update_modal_voucher" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Voucher</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateVoucher">
				<div class="modal-body">
					<div class="form-group">
						<label for="update_voucher_category">Kategori :</label>
						<select class="form-control" name="update_voucher_category" id="update_voucher_category">
							<option value = "manual">Manual</option>
							<option value = "first member">First Member</option>
						</select>
					</div>
					<div class="form-group">
						<label for="update_voucher_name">Nama Voucher :</label>
						<input type="text" name="update_voucher_name" id="update_voucher_name" placeholder="Enter name of voucher" maxlength="255" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_voucher_info">Info Voucher :</label>
						<textarea name="update_voucher_info" id="update_voucher_info" placeholder="Enter voucher information" rows="4" cols="50" required style="resize: vertical;" class="form-control" ></textarea>
					</div>
					<div class="form-group">
						<label for="update_voucher_active_date">Active Date :</label>
						<input type="date" name="update_voucher_active_date" id="update_voucher_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="update_voucher_expire_date">Expire Date :</label>
						<input type="date" name="update_voucher_expire_date" id="update_voucher_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="update_voucher_status">Status :</label>
						<select class="form-control" name="update_voucher_status" id="update_voucher_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					<br><hr><br>
					<div class="form-group">
						<label for="update_voucher_image">Gambar Voucher :</label>
						<br>
						<div id="current_voucher_image_box" class="p-2" style="background-color: lightgrey">
							<label for="current_voucher_image">Gambar yang digunakan saat ini :</label>
							<label name="current_voucher_image" id="current_voucher_image" class="form-control"></label>
							<input hidden readonly name="current_voucher_image2" id="current_voucher_image2" class="form-control">
							<center><img id="current_voucher_image_img" src="" ></center>
						</div>
						<center><img id="update_voucher_image_img" src="" ></center>
						<input style="display:none;" type="file" style="margin-bottom: 15px" name="update_voucher_image" id="update_voucher_image" class="form-control-file update-image"  onclick="var conf = confirm('Yakin ingin mengubah gambar ?'); if (conf == true) { $('#current_voucher_image_box').hide(); $('#update_voucher_image_img').attr('src', ''); } else { return false; }" onchange="readURL(this,'update_voucher_image_img');">
						<div class="float-right" style="margin : 5px 0px;">
						</div>
					</div>
					<br><hr><br>
					<div class="form-group">
						<input type="hidden" name="update_voucher_id" id="update_voucher_id" class="form-control">
					</div>
				</div>
			</form>	
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateVoucherDetails(id)">Save Changes</button>
			</div>

		</div>
	</div>
</div>


<!-- MODAL ADD -->
<div class="modal fade" id="add_modal_voucher" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah Voucher</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddVoucher">
				<div class="modal-body">
					<div class="form-group">
						<label for="voucher_category">Kategori :</label>
						<select class="form-control" name="voucher_category" id="voucher_category">
							<option value = "manual">Manual</option>
							<option value = "first member">First Member</option>
						</select>
					</div>
					<div class="form-group">
						<label for="voucher_name">Nama Voucher :</label>
						<input type="text" name="voucher_name" id="voucher_name" placeholder="Enter name of voucher" maxlength="255" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="voucher_info">Info Voucher :</label>
						<textarea name="voucher_info" id="voucher_info" placeholder="Enter voucher information" rows="4" cols="50" required style="resize: vertical;" class="form-control" ></textarea>
					</div>
					<div class="form-group">
						<label for="voucher_active_date">Active Date :</label>
						<input type="date" name="voucher_active_date" id="voucher_active_date" value="<?php echo date("Y-m-d"); ?>" class="form-control" >
					</div>
					<div class="form-group">
						<label for="voucher_expire_date">Expire Date :</label>
						<input type="date" name="voucher_expire_date" id="voucher_expire_date" value="<?php echo date("Y-m-d"); ?>" class="form-control" >
					</div>
					<div class="form-group">
						<label for="voucher_status">Status :</label>
						<select class="form-control" name="voucher_status" id="voucher_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					<br><hr><br>
					<div class="form-group">
						<label for="voucher_image">Gambar Voucher :</label>
						<div id="voucher_image_box"><input type="file" style="margin-bottom: 15px" name="voucher_image" id="voucher_image" class="form-control-file add-image" onclick="$('#voucher_image_img').attr('src', '');" onchange="readURL(this,'voucher_image_img');"></div><br>
						<center><img id="voucher_image_img" src="" ></center>
					</div>
					<br><hr><br>
					
				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="AddRecordVoucher()">Submit</button>
			</div>

		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function()
	{ 
		$(".add-image").filestyle({text: 'Unggah Gambar'});
		$(".update-image").filestyle({text: 'Ubah Gambar'});
	});
</script>