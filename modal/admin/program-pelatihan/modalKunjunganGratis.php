
<div class="modals">
	<div class="modal fade" id="sort_modal_kunjunganGratis" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">'Program Pelatihan' Data Order</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<div class="modal-body">
					<!-- RECORD TABLE -->
					<small class="text-muted">
						(Click & Drag table row to arrange the order)
					</small>
					<div id="table_kunjunganGratis_order"></div>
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
	<div class="modal fade" id="view_modal_kunjunganGratis" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Program Pelatihan </h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewKunjunganGratis">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>Judul :</label>
							<label name="view_kunjunganGratis_title" id="view_kunjunganGratis_title" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_kunjunganGratis_info">Konten :</label>
							<textarea disabled name="view_kunjunganGratis_info" id="view_kunjunganGratis_info" rows="4" cols="50" style="resize: none;" class="form-control"></textarea>
						</div>
						<br>
						<hr><hr>
						<h5 class="modal-title">Daftar tombol</h5>
						<hr>
						<div class="form-group" id="view_button_list_kunjunganGratis">
							<!-- <hr> -->
									<!-- <label>Button # :</label>
										<label name="view_kunjunganGratis_title" id="view_kunjunganGratis_title" class="form-control"></label> -->
									</div>
									<hr><hr>
									<div class="form-group">
										<label for="view_kunjunganGratis_active_date">Active Date : </label>
										<label name="view_kunjunganGratis_active_date" id="view_kunjunganGratis_active_date" class="form-control"></label>
									</div>
									<div class="form-group">
										<label for="view_kunjunganGratis_expire_date">Expire Date : </label>
										<label name="view_kunjunganGratis_expire_date" id="view_kunjunganGratis_expire_date" class="form-control"></label>
									</div>
									<div class="form-group">
										<label for="view_kunjunganGratis_status">Status : </label>
										<label name="view_kunjunganGratis_status" id="view_kunjunganGratis_status" class="form-control"></label>
									</div>
									<div class="form-group">
										<label for="view_kunjunganGratis_user_create">User Create : </label>
										<label name="view_kunjunganGratis_user_create" id="view_kunjunganGratis_user_create" class="form-control"></label>
									</div>
									<div class="form-group">
										<label for="view_kunjunganGratis_user_create_date">User Create Date : </label>
										<label name="view_kunjunganGratis_user_create_date" id="view_kunjunganGratis_user_create_date" class="form-control"></label>
									</div>
									<div class="form-group">	
										<label for="view_kunjunganGratis_user_update">User Update : </label>
										<label name="view_kunjunganGratis_user_update" id="view_kunjunganGratis_user_update" class="form-control"></label>
									</div>
									<div class="form-group">	
										<label for="view_kunjunganGratis_user_update_date">User Update Date : </label>
										<label name="view_kunjunganGratis_user_update_date" id="view_kunjunganGratis_user_update_date" class="form-control"></label>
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
				<div class="modal fade" id="update_modal_kunjunganGratis" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
					<!-- MODAL DIALOG -->
					<div class="modal-dialog" role="document">
						<!-- MODAL CONTENT -->
						<div class="modal-content">
							<!-- MODAL HEADER -->
							<div class="modal-header">
								<h4 class="modal-title" id="myModalLabel">Update Data Program Pelatihan</h4>
								<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
							</div>
							<!-- MODAL BODY -->
							<form action="" method="POST" id="modalFormUpdateKunjunganGratis">
								<div class="modal-body">

									<div class="form-group">
										<label for="update_kunjunganGratis_title">Judul :</label>
										<input type="text" name="update_kunjunganGratis_title" id="update_kunjunganGratis_title" placeholder="Masukkan judul" maxlength="100" required class="form-control" >
									</div>
									<div class="form-group">
										<label for="update_kunjunganGratis_info">Konten :</label>
										<textarea name="update_kunjunganGratis_info" id="update_kunjunganGratis_info" placeholder="Masukkan konten " rows="4" cols="50" required style="resize: none;" class="form-control" ></textarea>
									</div>
									<h5 class="modal-title">Daftar tombol</h5>
									<div style="font-size: 3em; color: Tomato; float: right;"><button type="button" class="btn" onclick="addNewButton(1)"><i class="fas fa-plus"></i></button></div>
									<br><br><hr>
									<div class="form-group" id="update_button_list_kunjunganGratis">

									</div>
									<hr>

									<div class="form-group">
										<input type="hidden" name="update_kunjunganGratis_id" id="update_kunjunganGratis_id" class="form-control">
									</div>
									<hr><hr>
									<div class="form-group">
										<label for="update_kunjunganGratis_status">status :</label>
										<select class="form-control" name="update_kunjunganGratis_status" id="update_kunjunganGratis_status">
											<option value = "0">Tidak Aktif</option>
											<option value = "1">Aktif</option>
										</select>
									</div>
									<div class="form-group">
										<label for="update_kunjunganGratis_active_date">active date :</label>
										<input type="date" name="update_kunjunganGratis_active_date" id="update_kunjunganGratis_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
									</div>
									<div class="form-group">
										<label for="update_kunjunganGratis_expire_date">expire date :</label>
										<input type="date" name="update_kunjunganGratis_expire_date" id="update_kunjunganGratis_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
									</div>

									
								</div>	</form>
								<div class="modal-footer">
									<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
									<button type="button" class="btn btn-primary" onclick="UpdateKunjunganGratisDetails(	)">Save Changes</button>
								</div>

							</div>
						</div>
					</div>


					<!-- MODAL ADD -->
					<div class="modal fade" id="add_modal_kunjunganGratis" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
						<!-- MODAL DIALOG -->
						<div class="modal-dialog" role="document">
							<!-- MODAL CONTENT -->
							<div class="modal-content">
								<!-- MODAL HEADER -->
								<div class="modal-header">
									<h4 class="modal-title" id="myModalLabel">Tambah Program Pelatihan</h4>
									<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
								</div>
								<!-- MODAL BODY -->
								<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddKunjunganGratis">
									<div class="modal-body" id="bodyModal">
										<div class="form-group">
											<input type="hidden" name="kunjunganGratis_category" id="kunjunganGratis_category" class="form-control">
										</div>
										<div class="form-group">
											<label for="kunjunganGratis_title">Judul :</label>
											<input type="text" name="kunjunganGratis_title" id="kunjunganGratis_title" placeholder="Masukkan judul " maxlength="100" required class="form-control" >
										</div>

										<div class="form-group">
											<label for="kunjunganGratis_info">Konten :</label>
											<textarea name="kunjunganGratis_info" id="kunjunganGratis_info" placeholder="Masukkan konten " rows="4" cols="50" required style="resize: none;" class="form-control" ></textarea>
										</div>


										<h5 class="modal-title">Daftar tombol</h5>
										<div style="font-size: 3em; color: Tomato; float: right;"><button type="button" class="btn" onclick="addNewButton(0)"><i class="fas fa-plus"></i></button></div>
										<br><br><hr>
										<div class="form-group" id="button_list_kunjunganGratis">

										</div>
										<hr>
										
										<br><br>
										<div class="form-group">
											<label for="kunjunganGratis_status">status :</label>
											<select class="form-control" name="kunjunganGratis_status" id="kunjunganGratis_status">
												<option value = "0">Tidak Aktif</option>
												<option value = "1">Aktif</option>
											</select>
										</div>
										<div class="form-group">
											<label for="kunjunganGratis_active_date">active date :</label>
											<input type="date" name="kunjunganGratis_active_date" id="kunjunganGratis_active_date" value="<?php echo date("Y-m-d"); ?>" class="form-control" >
										</div>
										<div class="form-group">
											<label for="kunjunganGratis_expire_date">expire date :</label>
											<input type="date" name="kunjunganGratis_expire_date" id="kunjunganGratis_expire_date" value="<?php echo date("Y-m-d"); ?>" class="form-control" >
										</div>	
									</div>
									<div class="modal-footer">
										<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
										<button type="button" class="btn btn-primary" onclick="AddRecordProgramPelatihan($('#kunjunganGratis_category').val())">Submit</button>
									</div>
								</form>
							</div>
						</div>
					</div>


					<script type="text/javascript">

	$(document).ready(function() {
						CKEDITOR.replace('kunjunganGratis_info', {
							language: 'id',
							uiColor: '#9AB8F3',
						});
						CKEDITOR.replace('update_kunjunganGratis_info', {
							language: 'id',
							uiColor: '#9AB8F3',
						});
						CKEDITOR.replace('view_kunjunganGratis_info', {
							language: 'id',
						});

})



						$('#update_modal_kunjunganGratis').on('hidden.bs.modal', function () {
							clearRecordsKunjunganGratis();
						})

						$('#view_modal_kunjunganGratis').on('hidden.bs.modal', function () {

							clearRecordsKunjunganGratis();

						})

						$('#sort_modal_kunjunganGratis').on('hidden.bs.modal', function () {
							var category = $('#categoryKunjunganGratis').val();
							readRecordsProgramPelatihan(category);

						})

						$('#sort_modal_kunjunganGratis').on('shown.bs.modal', function () {
							var category = $('#categoryKunjunganGratis').val();
							$.get("../function/admin/program-pelatihan/kunjungan-gratis/readKunjunganGratisOrder.php", {
								category:category,
							},
							function (data, status) {
								$("#table_kunjunganGratis_order").html(data);
							}
							)
							// $("#table_kunjunganGratis_order").load("../function/admin/program-pelatihan/kunjungan-gratis/readKunjunganGratisOrder.php");
						});





					</script>