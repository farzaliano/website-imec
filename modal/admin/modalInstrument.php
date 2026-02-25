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
$page_data = query("SELECT genre_id, genre_name FROM genre ORDER BY position");
?>

<div class="modals">
	<div class="modal fade" id="sort_modal_instrument" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Instrument Data Order</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<div class="modal-body">
					<!-- RECORD TABLE -->
					<small class="text-muted">
						(Click & Drag table row to arrange the order)
					</small>
					<div id="table_instrument_order"></div>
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
	<div class="modal fade" id="view_modal_instrument" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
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
				<form action="" method="" id="modalFormViewInstrument">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label for="view_instrument_genre">Genre : </label>
							<label name="view_instrument_genre" id="view_instrument_genre" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Instrument Name :</label>
							<label name="view_instrument_name" id="view_instrument_name" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_instrument_info">Info Instrumen :</label>

							<textarea disabled name="view_instrument_info" id="view_instrument_info" rows="4" cols="50" style="resize: none;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label for="view_instrument_status">Status : </label>
							<label name="view_instrument_status" id="view_instrument_status" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_instrument_image">Gambar :</label><br>
							<center><img id="imgPreviewInstrumentView" src="" height:auto;width:auto;"></center>
							<label name="view_instrument_image" id="view_instrument_image" class="form-control"></label>
						</div><br><hr>
	<!-- 							<div class="form-group">
									<label for="view_instrument_active_date">Active Date : </label>
									<label name="view_instrument_active_date" id="view_instrument_active_date" class="form-control"></label>
								</div>
								<div class="form-group">
									<label for="view_instrument_expire_date">Expire Date : </label>
									<label name="view_instrument_expire_date" id="view_instrument_expire_date" class="form-control"></label>
								</div> -->
								
								<div class="form-group">
									<label for="view_instrument_user_create">User Create : </label>
									<label name="view_instrument_user_create" id="view_instrument_user_create" class="form-control"></label>
								</div>
								<div class="form-group">
									<label for="view_instrument_user_create_date">User Create Date : </label>
									<label name="view_instrument_user_create_date" id="view_instrument_user_create_date" class="form-control"></label>
								</div>
								<div class="form-group">	
									<label for="view_instrument_user_update">User Update : </label>
									<label name="view_instrument_user_update" id="view_instrument_user_update" class="form-control"></label>
								</div>
								<div class="form-group">	
									<label for="view_instrument_user_update_date">User Update Date : </label>
									<label name="view_instrument_user_update_date" id="view_instrument_user_update_date" class="form-control"></label>
								</div>

							</div>
						</form>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						</div></div>
						
					</div>
				</div>
			</div>

			<!-- MODAL - UPDATE -->
			<div class="modal fade" id="update_modal_instrument" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
				<!-- MODAL DIALOG -->
				<div class="modal-dialog" role="document">
					<!-- MODAL CONTENT -->
					<div class="modal-content">
						<!-- MODAL HEADER -->
						<div class="modal-header">
							<h4 class="modal-title" id="myModalLabel">Update Instrumen</h4>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
						</div>
						<!-- MODAL BODY -->
						<form action="" method="POST" id="modalFormUpdateInstrument">
							<div class="modal-body">
								<div class="form-group">
									<label for="update_instrument_genre">Genre :</label>
									<select class="form-control" name="update_instrument_genre" id="update_instrument_genre">
										<option hidden value = "">-- PILIH GENRE --</option>
										<?php 
										foreach ($page_data as $row): ?>
											<option value = "<?=  $row['genre_id'] ?>"><?=  $row['genre_name'] ?></option>
										<?php endforeach ?> 
									</select>
								</div>
								<div class="form-group">
									<label for="update_instrument_name">Nama Instrumen :</label>
									<input type="text" name="update_instrument_name" id="update_instrument_name" placeholder="Masukkan nama instrumen" maxlength="25" required class="form-control" >
								</div>
								<div class="form-group">
									<label for="update_instrument_info">Info Instrumen :</label>
									<textarea name="update_instrument_info" id="update_instrument_info" placeholder="Masukkan info tentang instrumen" rows="4" cols="50" required style="resize: none;" class="form-control" ></textarea>
								</div>
								<div class="form-group">
									<label for="update_instrument_status">Status :</label>
									<select class="form-control" name="update_instrument_status" id="update_instrument_status">
										<option value = "0">Tidak Aktif</option>
										<option value = "1">Aktif</option>
									</select>
								</div>
								<div class="form-group">
									<label for="update_instrument_image">Gambar :</label>
									<input type="file" style="margin-bottom: 15px" name="update_instrument_image" id="update_instrument_image" class="form-control-file update-image" onchange="readURL(this,'imgPreviewInstrumentUpdate');"><br>
									<textarea readonly name="current_instrument_image" id="current_instrument_image" rows="2" style="resize: none;" class="form-control"></textarea>
									<center><img id="imgPreviewInstrumentUpdate" src="" ></center>
								</div>
								
<!-- 								<div class="form-group">
									<label for="update_instrument_active_date"Active Date :</label>
									<input type="date" name="update_instrument_active_date" id="update_instrument_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
								</div>
								<div class="form-group">
									<label for="update_instrument_expire_date">Expire Date :</label>
									<input type="date" name="update_instrument_expire_date" id="update_instrument_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
								</div> -->
								<div class="form-group">
									<input type="hidden" name="update_instrument_id" id="update_instrument_id" class="form-control">
								</div>
							</div>
						</form>	
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-primary" onclick="UpdateInstrumentDetails(id)">Save Changes</button>
						</div>
						
					</div>
				</div>
			</div>


			<!-- MODAL ADD -->
			<div class="modal fade" id="add_modal_instrument" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
				<!-- MODAL DIALOG -->
				<div class="modal-dialog" role="document">
					<!-- MODAL CONTENT -->
					<div class="modal-content">
						<!-- MODAL HEADER -->
						<div class="modal-header">
							<h4 class="modal-title" id="myModalLabel">Tambah Instrumen</h4>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
						</div>
						<!-- MODAL BODY -->
						<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddInstrument">
							<div class="modal-body">
								<div class="form-group">
									<label for="instrument_genre">Genre :</label>
									<select class="form-control" name="instrument_genre" id="instrument_genre">
										<option hidden value = "">-- PILIH GENRE --</option>
										<?php 
										foreach ($page_data as $row): ?>
											<option value = "<?=  $row['genre_id'] ?>"><?=  $row['genre_name'] ?></option>
										<?php endforeach ?> 
									</select>
								</div>
								<div class="form-group">
									<label for="instrument_name">Nama Instrumen :</label>
									<input type="text" name="instrument_name" id="instrument_name" placeholder="Masukkan nama instrumen" maxlength="255" required class="form-control" >
								</div>

								<div class="form-group">
									<label for="instrument_info">Info Instrumen :</label>
									<textarea name="instrument_info" id="instrument_info" placeholder="Masukkan info tentang instrumen" rows="4" cols="50" required style="resize: none;" class="form-control" ></textarea>
								</div>
								<div class="form-group">
									<label for="instrument_status">Status :</label>
									<select class="form-control" name="instrument_status" id="instrument_status">
										<option value = "0">Tidak Aktif</option>
										<option value = "1">Aktif</option>
									</select>
								</div>
								<div class="form-group">
									<label for="instrument_image">Gambar :</label>
									<input type="file" style="margin-bottom: 15px" name="instrument_image" class="form-control-file add-image" id="instrument_image" onchange="readURL(this,'imgPreviewInstrumentAdd');"><br>
									<center><img id="imgPreviewInstrumentAdd" src="" style="max-height:460px;max-width:460px;height:auto;width:auto;"></center>
								</div>

<!-- 							<div class="form-group">
								<label for="instrument_active_date">Active Date :</label>
								<input type="date" name="instrument_active_date" id="instrument_active_date" value="<?php echo date("Y-m-d"); ?>" class="form-control" >
							</div>
							<div class="form-group">
								<label for="instrument_expire_date">Expire Date :</label>
								<input type="date" name="instrument_expire_date" id="instrument_expire_date" value="<?php echo date("Y-m-d"); ?>" class="form-control" >
							</div> -->
						</div>
					</form>

					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="AddRecordInstrument()">Submit</button>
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

			$('#update_modal_instrument').on('hidden.bs.modal', function () {
				clearRecordsInstrument();
			})

			$('#view_modal_instrument').on('hidden.bs.modal', function () {
				clearRecordsInstrument();

			})

			$('#sort_modal_instrument').on('hidden.bs.modal', function () {
				readRecordsInstrument();

			})



		</script>