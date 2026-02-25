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
	<div class="modal fade" id="sort_modal_belanjaOnlineInstrument" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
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
					<div id="table_belanjaOnlineInstrument_order"></div>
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
	<div class="modal fade" id="view_modal_belanjaOnlineInstrument" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Instrumen</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewBelanjaOnlineInstrument">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>Nama Instrumen :</label>
							<label name="view_belanjaOnlineInstrument_name" id="view_belanjaOnlineInstrument_name" class="form-control"></label>
						</div>

						<div class="form-group">
							<label>Status : </label>
							<label name="view_belanjaOnlineInstrument_status" id="view_belanjaOnlineInstrument_status" class="form-control"></label>
						</div>
						
						<hr class="my-5">
						<h5 class="modal-title">Detail data</h5>
						<hr>
						<div class="form-group">
							<label>User Create : </label>
							<label name="view_belanjaOnlineInstrument_user_create" id="view_belanjaOnlineInstrument_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>User Create Date : </label>
							<label name="view_belanjaOnlineInstrument_user_create_date" id="view_belanjaOnlineInstrument_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label>User Update : </label>
							<label name="view_belanjaOnlineInstrument_user_update" id="view_belanjaOnlineInstrument_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label>User Update Date : </label>
							<label name="view_belanjaOnlineInstrument_user_update_date" id="view_belanjaOnlineInstrument_user_update_date" class="form-control"></label>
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
<div class="modal fade" id="update_modal_belanjaOnlineInstrument" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Data Instrumen</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateBelanjaOnlineInstrument">
				<div class="modal-body">
					<div class="form-group">
						<label for="update_belanjaOnlineInstrument_name">Nama Instrumen :</label>
						<input type="text" name="update_belanjaOnlineInstrument_name" id="update_belanjaOnlineInstrument_name" placeholder="Masukkan nama instrumen" maxlength="150" required class="form-control" >
					</div>	
					<div class="form-group">
						<label for="update_belanjaOnlineInstrument_status">status :</label>
						<select class="form-control" name="update_belanjaOnlineInstrument_status" id="update_belanjaOnlineInstrument_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					<div class="form-group">
						<input type="hidden" name="update_belanjaOnlineInstrument_id" id="update_belanjaOnlineInstrument_id" class="form-control">
					</div>
				</div>
			</form>	
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateBelanjaOnlineInstrumentDetails()">Save Changes</button>
			</div>

		</div>
	</div>
</div>


<!-- MODAL ADD -->
<div class="modal fade" id="add_modal_belanjaOnlineInstrument" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah Data Instrument</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddBelanjaOnlineInstrument">
				<div class="modal-body">
					<div class="form-group">
						<label for="belanjaOnlineInstrument_name">Nama Instrumen :</label>
						<input type="text" name="belanjaOnlineInstrument_name" id="belanjaOnlineInstrument_name" placeholder="Masukkan nama instrumen" maxlength="150" required class="form-control" >
					</div>
					
					<div class="form-group">
						<label for="belanjaOnlineInstrument_status">Status :</label>
						<select class="form-control" name="belanjaOnlineInstrument_status" id="belanjaOnlineInstrument_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
					<!-- <button type="submit" value="Submit">Submit</button> -->
					<button type="button" class="btn btn-primary" onclick="AddRecordBelanjaOnlineInstrument()">Submit</button>
				</div>
			</form>
		</div>
	</div>
</div>
