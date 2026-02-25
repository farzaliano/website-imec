<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_voucherHistory" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">View VoucherHistory Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewVoucherHistory">
					<div class="modal-body">
						<br>
						<div class="form-group">
							<label>VoucherHistory Name :</label>
							<label name="view_voucherHistory_name" id="view_voucherHistory_name" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_voucherHistory_info">VoucherHistory Info :</label>
							<textarea disabled name="view_voucherHistory_info" id="view_voucherHistory_info" rows="4" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label for="view_voucherHistory_expire_date">Expire Date : </label>
							<label name="view_voucherHistory_expire_date" id="view_voucherHistory_expire_date" class="form-control"></label>
						</div>
						<br><hr><br>
						<div class="form-group">
							<label for="view_voucherHistory_image">VoucherHistory Image :</label><br>
							<center><img id="view_voucherHistory_image_img" src="" ></center>
							<label name="view_voucherHistory_image" id="view_voucherHistory_image" class="form-control"></label>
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
<div class="modal fade" id="update_modal_voucherHistory" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update VoucherHistory</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateVoucherHistory">
				<div class="modal-body">

					<div class="form-group">
						<label for="update_voucherHistory_name">VoucherHistory Name :</label>
						<input type="text" name="update_voucherHistory_name" id="update_voucherHistory_name" placeholder="Enter name of voucherHistory" maxlength="255" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_voucherHistory_info">VoucherHistory Info :</label>
						<textarea name="update_voucherHistory_info" id="update_voucherHistory_info" placeholder="Enter voucherHistory information" rows="4" cols="50" required style="resize: vertical;" class="form-control" ></textarea>
					</div>
					<div class="form-group">
						<label for="update_voucherHistory_expire_date">expire date :</label>
						<input type="date" name="update_voucherHistory_expire_date" id="update_voucherHistory_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<br><hr><br>
					<div class="form-group">
						<label for="update_voucherHistory_image">VoucherHistory Image :</label>
						<br>
						<label for="current_voucherHistory_image">Current VoucherHistory Image :</label>
						<label name="current_voucherHistory_image" id="current_voucherHistory_image" class="form-control">asd</label>
						<center><img id="update_voucherHistory_image_img" src="" ></center>
						<input style="display:none;" type="file" style="margin-bottom: 15px" name="update_voucherHistory_image" id="update_voucherHistory_image" class="form-control-file" onchange="readURL(this,'update_voucherHistory_image_img');">
						<div class="float-right" style="margin : 5px 0px;">
							<button class="btn btn-warning"  onclick="var conf = confirm('Yakin ingin mengubah gambar ?'); if (conf == true) { document.getElementById('update_voucherHistory_image').click();}return false;">Ubah gambar</button> 
						</div>
					</div>
					<br><hr><br>
					<div class="form-group">
						<input type="hidden" name="update_voucherHistory_id" id="update_voucherHistory_id" class="form-control">
					</div>
				</div>
			</form>	
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateVoucherHistoryDetails(id)">Save Changes</button>
			</div>

		</div>
	</div>
</div>


<!-- MODAL ADD -->
<div class="modal fade" id="add_modal_voucherHistory" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Add VoucherHistory</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddVoucherHistory">
				<div class="modal-body">
					<div class="form-group">
						<label for="voucherHistory_name">voucherHistory name :</label>
						<input type="text" name="voucherHistory_name" id="voucherHistory_name" placeholder="Enter name of voucherHistory" maxlength="255" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="voucherHistory_info">voucherHistory info :</label>
						<textarea name="voucherHistory_info" id="voucherHistory_info" placeholder="Enter voucherHistory information" rows="4" cols="50" required style="resize: vertical;" class="form-control" ></textarea>
					</div>
					<div class="form-group">
						<label for="voucherHistory_expire_date">expire date :</label>
						<input type="date" name="voucherHistory_expire_date" id="voucherHistory_expire_date" value="<?php echo date("Y-m-d"); ?>" class="form-control" >
					</div>

					<br><hr><br>
					<div class="form-group">
						<label for="voucherHistory_image">Gambar VoucherHistory :</label><input type="file" style="margin-bottom: 15px" name="voucherHistory_image" id="voucherHistory_image" class="form-control-file" onclick="$('#voucherHistory_image_img').attr('src', '');" onchange="readURL(this,'voucherHistory_image_img');"><br>
						<center><img id="voucherHistory_image_img" src="" ></center>
					</div>
					<br><hr><br>
					
				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="AddRecordVoucherHistory()">Submit</button>
			</div>

		</div>
	</div>
</div>
