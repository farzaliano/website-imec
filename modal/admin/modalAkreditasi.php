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
	<div class="modal fade" id="sort_modal_akreditasi" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Akreditasi Data Order</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<div class="modal-body">
					<!-- RECORD TABLE -->
					<small class="text-muted">
						(Click & Drag table row to arrange the order)
					</small>
					<div id="table_akreditasi_order"></div>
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
	<div class="modal fade" id="view_modal_akreditasi" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewAkreditasi">
					<div class="modal-body">
						<div class="form-group">
							<label>Judul :</label>
							<label name="view_akreditasi_title" id="view_akreditasi_title" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_akreditasi_info">Info :</label>
							<textarea disabled name="view_akreditasi_info" id="view_akreditasi_info" rows="4" cols="50" style="resize: none;" class="form-control"></textarea>
							<hr>
							<div class="form-group">
								<label for="view_akreditasi_user_create">User Create : </label>
								<label name="view_akreditasi_user_create" id="view_akreditasi_user_create" class="form-control"></label>
							</div>
							<div class="form-group">
								<label for="view_akreditasi_user_create_date">User Create Date : </label>
								<label name="view_akreditasi_user_create_date" id="view_akreditasi_user_create_date" class="form-control"></label>
							</div>
							<div class="form-group">	
								<label for="view_akreditasi_user_update">User Update : </label>
								<label name="view_akreditasi_user_update" id="view_akreditasi_user_update" class="form-control"></label>
							</div>
							<div class="form-group">	
								<label for="view_akreditasi_user_update_date">User Update Date : </label>
								<label name="view_akreditasi_user_update_date" id="view_akreditasi_user_update_date" class="form-control"></label>
							</div>

						</div></form>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						</div>
					</div>

				</div>
			</div>
		</div>

		<!-- MODAL - UPDATE -->
		<div class="modal fade" id="update_modal_akreditasi" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<!-- MODAL DIALOG -->
			<div class="modal-dialog" role="document">
				<!-- MODAL CONTENT -->
				<div class="modal-content">
					<!-- MODAL HEADER -->
					<div class="modal-header">
						<h4 class="modal-title" id="myModalLabel">Update Data</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
					</div>
					<!-- MODAL BODY -->
					<form action="" method="POST" id="modalFormUpdateAkreditasi">
						<div class="modal-body">
							<div class="form-group">
								<label for="update_akreditasi_title">Judul :</label>
								<input type="text" name="update_akreditasi_title" id="update_akreditasi_title" placeholder="Enter name of akreditasi" maxlength="255" required class="form-control" >
							</div>
							<div class="form-group">
								<label for="update_akreditasi_info">Info :</label>
								<div id="update_akreditasi_info_box"><textarea name="update_akreditasi_info" id="update_akreditasi_info" placeholder="Enter akreditasi information" rows="4" cols="50" required style="resize: none;" class="form-control" ></textarea></div>
							</div>
							<div class="form-group">
								<input type="hidden" name="update_akreditasi_id" id="update_akreditasi_id" class="form-control">
							</div>


						</div>	</form>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-primary" onclick="UpdateAkreditasiDetails(id)">Save Changes</button>
						</div>

					</div>
				</div>
			</div>


			<!-- MODAL ADD -->
			<div class="modal fade" id="add_modal_akreditasi" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
				<!-- MODAL DIALOG -->
				<div class="modal-dialog" role="document">
					<!-- MODAL CONTENT -->
					<div class="modal-content">
						<!-- MODAL HEADER -->
						<div class="modal-header">
							<h4 class="modal-title" id="myModalLabel">Tambah Data</h4>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
						</div>
						<!-- MODAL BODY -->
						<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddAkreditasi">
							<div class="modal-body" id="bodyModal">
								<div class="form-group">
									<label for="akreditasi_title">Judul :</label>
									<input type="text" name="akreditasi_title" id="akreditasi_title" placeholder="Enter name of akreditasi" maxlength="255" required class="form-control" >
								</div>

								<div class="form-group">
									<label for="akreditasi_info">Info :</label>
									<div id="akreditasi_info_box"><textarea name="akreditasi_info" id="akreditasi_info" placeholder="Enter akreditasi information" rows="4" cols="50" required style="resize: none;" class="form-control" ></textarea></div>
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
								<button type="button" class="btn btn-primary" onclick="AddRecordAkreditasi()">Submit</button>
							</div>
						</form>
					</div>
				</div>
			</div>


			<script type="text/javascript">
				CKEDITOR.replace('akreditasi_info', {
					uiColor: '#9AB8F3',
				});
				CKEDITOR.replace('update_akreditasi_info', {
					uiColor: '#9AB8F3',
				});
				CKEDITOR.replace('view_akreditasi_info', {
				});



				$('#update_modal_akreditasi').on('hidden.bs.modal', function () {
					clearRecordsAkreditasi();
				})

				$('#view_modal_akreditasi').on('hidden.bs.modal', function () {
					clearRecordsAkreditasi();
				})

				$('#sort_modal_akreditasi').on('hidden.bs.modal', function () {
					readRecordsAkreditasi();

				})

			</script>