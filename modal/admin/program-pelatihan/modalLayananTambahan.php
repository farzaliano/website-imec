
<div class="modals">
	<div class="modal fade" id="sort_modal_layananTambahan" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Layanan Tambahan Data Order</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<div class="modal-body">
					<!-- RECORD TABLE -->
					<small class="text-muted">
						(Click & Drag table row to arrange the order)
					</small>
					<div id="table_layananTambahan_order"></div>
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
	<div class="modal fade" id="view_modal_layananTambahan" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Layanan Tambahan</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewLayananTambahan">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>Nama Layanan:</label>
							<label name="view_layananTambahan_name" id="view_layananTambahan_name" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_layananTambahan_info">Info Layanan:</label>
							<textarea disabled name="view_layananTambahan_info" id="view_layananTambahan_info" rows="4" cols="50" style="resize: none;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label>Harga :</label>
							<label name="view_layananTambahan_price" id="view_layananTambahan_price" class="form-control"></label>
						</div>				
						<br>
						<h5 class="modal-title">Detail data</h5>
						<hr>
						<div class="form-group">
							<label for="view_layananTambahan_status">Status : </label>
							<label name="view_layananTambahan_status" id="view_layananTambahan_status" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_layananTambahan_user_create">User Create : </label>
							<label name="view_layananTambahan_user_create" id="view_layananTambahan_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_layananTambahan_user_create_date">User Create Date : </label>
							<label name="view_layananTambahan_user_create_date" id="view_layananTambahan_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_layananTambahan_user_update">User Update : </label>
							<label name="view_layananTambahan_user_update" id="view_layananTambahan_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_layananTambahan_user_update_date">User Update Date : </label>
							<label name="view_layananTambahan_user_update_date" id="view_layananTambahan_user_update_date" class="form-control"></label>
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
<div class="modal fade" id="update_modal_layananTambahan" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Data Layanan Tambahan</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateLayananTambahan">
				<div class="modal-body">

					<div class="form-group">
						<label for="update_layananTambahan_name">Nama Layanan:</label>
						<input type="text" name="update_layananTambahan_name" id="update_layananTambahan_name" placeholder="Masukkan nama layanan" maxlength="200" required class="form-control" >
					</div>
					
					<div class="form-group">
						<label for="update_layananTambahan_info">Info Layanan:</label>
						<textarea name="update_layananTambahan_info" id="update_layananTambahan_info" placeholder="Masukkan info layanan" rows="4" cols="50" maxlength="500" required style="resize: none;" class="form-control" ></textarea>
					</div>
					<div class="form-group">
						<label for="update_layananTambahan_price">Harga :</label>
						<input type="number" name="update_layananTambahan_price" id="update_layananTambahan_price" placeholder="Masukkan harga layanan" maxlength="11" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_layananTambahan_status">status :</label>
						<select class="form-control" name="update_layananTambahan_status" id="update_layananTambahan_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					<div class="form-group">
						<input type="hidden" name="update_layananTambahan_id" id="update_layananTambahan_id" class="form-control">
					</div>
				</div>
			</form>	
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateLayananTambahanDetails()">Save Changes</button>
			</div>

		</div>
	</div>
</div>


<!-- MODAL ADD -->
<div class="modal fade" id="add_modal_layananTambahan" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah Data Layanan Tambahan</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddLayananTambahan">
				<div class="modal-body">
					<div class="form-group">
						<label for="layananTambahan_name">Nama Layanan  :</label>
						<input type="text" name="layananTambahan_name" id="layananTambahan_name" placeholder="Masukkan nama layanan" maxlength="200" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="layananTambahan_info">Info Layanan :</label>
						<textarea name="layananTambahan_info" id="layananTambahan_info" placeholder="Masukkan info layanan" rows="4" cols="50" maxlength="500" required style="resize: none;" class="form-control" ></textarea>
					</div>
					<div class="form-group">
						<label for="layananTambahan_name">Harga :</label>
						<input type="number" name="layananTambahan_price" id="layananTambahan_price" placeholder="Masukkan harga layanan" maxlength="11" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="layananTambahan_status">status :</label>
						<select class="form-control" name="layananTambahan_status" id="layananTambahan_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
				</div>
			
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<!-- <button type="submit" value="Submit">Submit</button> -->
				<button type="button" class="btn btn-primary" onclick="AddRecordLayananTambahan()">Submit</button>
			</div>
			</form>
		</div>
	</div>
</div>

<script type="text/javascript">
	CKEDITOR.replace('layananTambahan_info', {
		language: 'id',
		uiColor: '#9AB8F3',
	});
	CKEDITOR.replace('update_layananTambahan_info', {
		language: 'id',
		uiColor: '#9AB8F3',
	});
	CKEDITOR.replace('view_layananTambahan_info', {
		language: 'id',
	});
</script>