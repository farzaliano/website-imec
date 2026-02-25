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
	<div class="modal fade" id="sort_modal_prosedur" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Prosedur Data Order</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<div class="modal-body">
					<!-- RECORD TABLE -->
					<small class="text-muted">
						(Click & Drag table row to arrange the order)
					</small>
					<div id="table_prosedur_order"></div>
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
	<div class="modal fade" id="view_modal_prosedur" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Prosedur</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewProsedur">
					<div class="modal-body">
						<div class="form-group">
							<label>Judul Prosedur :</label>
							<label name="view_prosedur_title" id="view_prosedur_title" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_prosedur_info">Info :</label>
							<textarea disabled name="view_prosedur_info" id="view_prosedur_info" rows="4" cols="50" style="resize: none;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label>File Prosedur :</label>
							<label name="view_prosedur_file" id="view_prosedur_file" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_prosedur_image">Gambar Prosedur :</label><br>
							<center><img id="imgPreviewProsedurView" src=""  style="max-height:460px;max-width:460px;height:auto;width:auto;"></center>
							<textarea readonly name="view_prosedur_image" id="view_prosedur_image" rows="2" style="resize: vertical;" class="form-control"></textarea> 
						</div><br>
						<br>
						<h5 class="modal-title">Daftar tombol</h5>
						<hr>
						<div class="form-group" id="view_button_list_prosedur">
							<hr>

						</div>
						<hr><hr>

						<div class="form-group">
							<label for="view_prosedur_user_create">User Create : </label>
							<label name="view_prosedur_user_create" id="view_prosedur_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_prosedur_user_create_date">User Create Date : </label>
							<label name="view_prosedur_user_create_date" id="view_prosedur_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_prosedur_user_update">User Update : </label>
							<label name="view_prosedur_user_update" id="view_prosedur_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_prosedur_user_update_date">User Update Date : </label>
							<label name="view_prosedur_user_update_date" id="view_prosedur_user_update_date" class="form-control"></label>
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
	<div class="modal fade" id="update_modal_prosedur" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Update Prosedur</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="POST" id="modalFormUpdateProsedur">
					<div class="modal-body">

						<div class="form-group">
							<label for="update_prosedur_title">Judul Prosedur :</label>
							<input type="text" name="update_prosedur_title" id="update_prosedur_title" placeholder="Masukkan judul prosedur" maxlength="100" required class="form-control" >
						</div>

						<div class="form-group">
							<label for="update_prosedur_file">File Prosedur :</label>
							<!-- <input type="file" style="margin-bottom: 15px" name="update_syllabusDiploma_detail_3_file" id="update_syllabusDiploma_detail_3_file" class="form-control-file"><br> -->
							<select class="form-control file-select" name="update_prosedur_file" id="update_prosedur_file">
								<option hidden value = "">-- Pilih FILE --</option>
								<option value = "">-- (no file) --</option>
								<?php 
								$sql = "select file_id, file_name from file where file_category = 'prosedur' order by file_name";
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
							<label for="update_prosedur_info">Info :</label>
							<div id="update_prosedur_info_box"><textarea name="update_prosedur_info" id="update_prosedur_info" rows="4" cols="50" required style="resize: none;" class="form-control" ></textarea></div>
						</div>
						<div class="form-group">
							<label for="update_prosedur_image">Gambar Prosedur :</label><input type="file" style="margin-bottom: 15px" name="update_prosedur_image" id="update_prosedur_image" class="form-control-file update-image" onchange="readURL(this,'imgPreviewProsedurUpdate');"><br>
							<textarea readonly name="current_prosedur_image" id="current_prosedur_image" rows="2" required style="resize: vertical;" class="form-control"></textarea>
							<center><img id="imgPreviewProsedurUpdate" src="" ></center>

							<div class="text-right" style="margin : 5px 0px;"> 
								<button class="btn btn-danger" onclick=" clearInput2('imgPreviewProsedurUpdate','current_prosedur_image','update_prosedur_image');return false;">Hapus gambar</button> 
							 </div> 
						</div>

						<h5 class="modal-title">Daftar tombol</h5>
						<div style="font-size: 3em; color: Tomato; float: right;"><button type="button" class="btn" onclick="addNewButton(1)"><i class="fas fa-plus"></i></button></div>
						<br><br><hr>
						<div class="form-group" id="update_button_list_prosedur">

						</div>
						<hr>

						<div class="form-group">
							<input type="hidden" name="update_prosedur_id" id="update_prosedur_id" class="form-control">
						</div>

					</div>	</form>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="UpdateProsedurDetails(id)">Save Changes</button>
					</div>

				</div>
			</div>
		</div>


		<!-- MODAL ADD -->
		<div class="modal fade" id="add_modal_prosedur" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<!-- MODAL DIALOG -->
			<div class="modal-dialog" role="document">
				<!-- MODAL CONTENT -->
				<div class="modal-content">
					<!-- MODAL HEADER -->
					<div class="modal-header">
						<h4 class="modal-title" id="myModalLabel">Tambah Prosedur</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
					</div>
					<!-- MODAL BODY -->
					<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddProsedur">
						<div class="modal-body" id="bodyModal">
							<div class="form-group">
								<label for="prosedur_title">Judul Prosedur :</label>
								<input type="text" name="prosedur_title" id="prosedur_title" placeholder="Masukkan judul prosedur" maxlength="100" required class="form-control" >
							</div>
							<div class="form-group">
								<label for="prosedur_file">File Prosedur :</label>
								<!-- <input type="file" style="margin-bottom: 15px" name="update_syllabusDiploma_detail_3_file" id="update_syllabusDiploma_detail_3_file" class="form-control-file"><br> -->
								<select class="form-control file-select" name="prosedur_file" id="prosedur_file">
									<option hidden value = "">-- Pilih FILE --</option>
									<option value = "">-- (no file) --</option>
									<?php 
									$sql = "select file_id, file_name from file where file_category = 'prosedur' order by file_name";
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
								<label for="prosedur_info">Info :</label>
								<div id="prosedur_info_box"><textarea name="prosedur_info" id="prosedur_info" rows="4" cols="50" required style="resize: none;" class="form-control" ></textarea></div>
							</div>
							<div class="form-group">
								<label for="prosedur_image">Gambar Prosedur :</label>
								<input type="file" style="margin-bottom: 15px" name="prosedur_image" class="form-control-file add-image" id="prosedur_image" onchange="readURL(this,'imgPreviewProsedurAdd');"><br>
								<center><img id="imgPreviewProsedurAdd" src="" style="max-height:460px;max-width:460px;height:auto;width:auto;"></center>
							</div>

							<h5 class="modal-title">Daftar tombol</h5>
							<div style="font-size: 3em; color: Tomato; float: right;"><button type="button" class="btn" onclick="addNewButton(0)"><i class="fas fa-plus"></i></button></div>
							<br><br><hr>
							<div class="form-group" id="button_list_prosedur">

							</div>
							<hr>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-primary" onclick="AddRecordProsedur()">Submit</button>
						</div>
					</form>
				</div>
			</div>
		</div>


		<script type="text/javascript">

			$(document).ready(function()
			{ 
				$(".add-image").filestyle({text: 'Unggah Gambar'});
				$(".update-image").filestyle({text: 'Ubah Gambar'});

			});

			CKEDITOR.replace('prosedur_info', {
				uiColor: '#9AB8F3',
			});
			CKEDITOR.replace('update_prosedur_info', {
				uiColor: '#9AB8F3',
			});
			CKEDITOR.replace('view_prosedur_info', {
			});

			$('#update_modal_prosedur').on('hidden.bs.modal', function () {
				clearRecordsProsedur();
			})

			$('#view_modal_prosedur').on('hidden.bs.modal', function () {
				clearRecordsProsedur();

			})

			$('#sort_modal_prosedur').on('hidden.bs.modal', function () {
				readRecordsProsedur();

			})

		</script>