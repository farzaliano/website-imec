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
	<div class="modal fade" id="sort_modal_tataTertib" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Tata Tertib Data Order</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<div class="modal-body">
					<!-- RECORD TABLE -->
					<small class="text-muted">
						(Click & Drag table row to arrange the order)
					</small>
					<div id="table_tataTertib_order"></div>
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
	<div class="modal fade" id="view_modal_tataTertib" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Tata Tertib</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewTataTertib">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>Judul :</label>
							<label name="view_tataTertib_title" id="view_tataTertib_title" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_tataTertib_info">Info :</label>
							<textarea disabled name="view_tataTertib_info" id="view_tataTertib_info" rows="4" cols="50" style="resize: none;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label>File Tata Tertib :</label>
							<label name="view_tataTertib_file" id="view_tataTertib_file" class="form-control"></label>
						</div>
						<hr>
						<div class="form-group">
							<label for="view_tataTertib_user_create">User Create : </label>
							<label name="view_tataTertib_user_create" id="view_tataTertib_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_tataTertib_user_create_date">User Create Date : </label>
							<label name="view_tataTertib_user_create_date" id="view_tataTertib_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_tataTertib_user_update">User Update : </label>
							<label name="view_tataTertib_user_update" id="view_tataTertib_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_tataTertib_user_update_date">User Update Date : </label>
							<label name="view_tataTertib_user_update_date" id="view_tataTertib_user_update_date" class="form-control"></label>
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
	<div class="modal fade" id="update_modal_tataTertib" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Update Tata Tertib</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="POST" id="modalFormUpdateTataTertib">
					<div class="modal-body">

						<div class="form-group">
							<label for="update_tataTertib_title">Judul :</label>
							<input type="text" name="update_tataTertib_title" id="update_tataTertib_title" placeholder="Enter name of tataTertib" maxlength="150" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_tataTertib_info">Info :</label>
							<div id="update_tataTertib_info_box"><textarea name="update_tataTertib_info" id="update_tataTertib_info" placeholder="Enter tataTertib information" rows="4" cols="50" required style="resize: none;" class="form-control" ></textarea></div>
						</div>
						<div class="form-group">
										<label for="update_tataTertib_file">File Tata Tertib :</label>
										<!-- <input type="file" style="margin-bottom: 15px" name="update_syllabusDiploma_detail_3_file" id="update_syllabusDiploma_detail_3_file" class="form-control-file"><br> -->
										<select class="form-control file-select" name="update_tataTertib_file" id="update_tataTertib_file">
											<option hidden value = "">-- Pilih FILE --</option>
											<option value = "">-- (no file) --</option>
											<?php 
											$sql = "select file_id, file_name from file where file_category = 'tata tertib' order by file_name";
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
							<input type="hidden" name="update_tataTertib_id" id="update_tataTertib_id" class="form-control">
						</div>


					</div>	</form>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="UpdateTataTertibDetails(id)">Save Changes</button>
					</div>

				</div>
			</div>
		</div>


		<!-- MODAL ADD -->
		<div class="modal fade" id="add_modal_tataTertib" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<!-- MODAL DIALOG -->
			<div class="modal-dialog" role="document">
				<!-- MODAL CONTENT -->
				<div class="modal-content">
					<!-- MODAL HEADER -->
					<div class="modal-header">
						<h4 class="modal-title" id="myModalLabel">Tambah Tata Tertib</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
					</div>
					<!-- MODAL BODY -->
					<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddTataTertib">
						<div class="modal-body" id="bodyModal">
							<div class="form-group">
								<label for="tataTertib_title">Judul :</label>
								<input type="text" name="tataTertib_title" id="tataTertib_title" placeholder="Enter name of tataTertib" maxlength="150" required class="form-control" >
							</div>

							<div class="form-group">
								<label for="tataTertib_info">Info :</label>
								<div id="tataTertib_info_box"><textarea name="tataTertib_info" id="tataTertib_info" placeholder="Enter tataTertib information" rows="4" cols="50" required style="resize: none;" class="form-control" ></textarea></div>
							</div>
							<div class="form-group">
								<label for="tataTertib_file">File Tata Tertib :</label>
								<select class="form-control file-select" name="tataTertib_file" id="tataTertib_file">
									<option hidden value = "">-- Pilih FILE --</option>
									<option value = "">-- (no file) --</option>
									<?php 
									$sql = "select file_id, file_name from file where file_category = 'tata tertib' order by file_name";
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

						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-primary" onclick="AddRecordTataTertib()">Submit</button>
						</div>
					</form>
				</div>
			</div>
		</div>


		<script type="text/javascript">
			CKEDITOR.replace('tataTertib_info', {
				// language: 'id',
				uiColor: '#9AB8F3',
			});
			CKEDITOR.replace('update_tataTertib_info', {
				// language: 'id',
				uiColor: '#9AB8F3',
			});
			CKEDITOR.replace('view_tataTertib_info', {
				// language: 'id',
			});



			$('#update_modal_tataTertib').on('hidden.bs.modal', function () {
				clearRecordsTataTertib();
			})

			$('#view_modal_tataTertib').on('hidden.bs.modal', function () {
				clearRecordsTataTertib();

			})

			$('#sort_modal_tataTertib').on('hidden.bs.modal', function () {
				readRecordsTataTertib();

			})

                
            $(".add-image").filestyle({text: 'Unggah Gambar'});
            $(".update-image").filestyle({text: 'Ubah Gambar'});
            $(".delete-image").filestyle({text: 'Hapus Gambar'});


		</script>