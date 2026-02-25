<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_fileUpload" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Informasi Upload File</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewBelanjaOnline">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>Nama : </label>
							<label name="view_nama" id="view_nama" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Nama File :</label>
							<textarea readonly name="view_nama_file" id="view_nama_file" rows="2" style="resize: vertical;" class="form-control"></textarea>
						</div>
                        <div class="form-group">
							<label>Kategori File :</label>
							<label name="view_kategori" id="view_kategori" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Info File : </label>
							<textarea name="view_info" id="view_info" rows="4" cols="50" required style="resize: none; overflow: auto;" class="form-control" ></textarea>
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