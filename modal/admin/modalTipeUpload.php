
<div class="modals">
	<div class="modal fade" id="sort_modal_tipeUpload" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel"> Data Order</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<div class="modal-body">
					<!-- RECORD TABLE -->
					<small class="text-muted">
						(Click & Drag table row to arrange the order)
					</small>
					<div id="table_tipeUpload_order"></div>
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
	<div class="modal fade" id="view_modal_tipeUpload" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog modal-lg" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Tipe Upload</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewTipeUpload">
					<div class="modal-body">
						
						<div class="form-group">
							<label>Nama Tipe :</label>
							<label name="view_tipeUpload_name" id="view_tipeUpload_name" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_tipeUpload_user_create">User Create : </label>
							<label name="view_tipeUpload_user_create" id="view_tipeUpload_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_tipeUpload_user_create_date">User Create Date : </label>
							<label name="view_tipeUpload_user_create_date" id="view_tipeUpload_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_tipeUpload_user_update">User Update : </label>
							<label name="view_tipeUpload_user_update" id="view_tipeUpload_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_tipeUpload_user_update_date">User Update Date : </label>
							<label name="view_tipeUpload_user_update_date" id="view_tipeUpload_user_update_date" class="form-control"></label>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					</div></div>
				</form>
			</div>
		</div>
	</div>

	<!-- MODAL - UPDATE -->
	<div class="modal fade" id="update_modal_tipeUpload" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog modal-lg" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Update Tipe Upload</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="POST" id="modalFormUpdateTipeUpload">
					<div class="modal-body">
						
						<div class="form-group">
							<label for="update_tipeUpload_name">Nama Tipe :</label>
							<input type="text" name="update_tipeUpload_name" id="update_tipeUpload_name" placeholder="Masukkan tipe upload" maxlength="255" required class="form-control" >
						</div>
					</div>

					<div class="form-group">
						<input type="hidden" name="update_tipe_upload_id" id="update_tipe_upload_id" class="form-control">
					</div>

					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="UpdateTipeUploadDetails()">Save Changes</button>
					</div>
				</form>
			</div>
		</div>
	</div>


	<!-- MODAL ADD -->
	<div class="modal fade" id="add_modal_tipeUpload" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog modal-lg" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Tambah Tipe Upload</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddTipeUpload">
					<div class="modal-body">
						<div class="form-group">
						<label for="tipeUpload_name">Tipe Upload :</label>
						<input type="text" name="tipeUpload_name" id="tipeUpload_name" placeholder="Masukkan tipe upload" maxlength="255" required class="form-control" >
					</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="AddRecordTipeUpload()">Submit</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

