
<div class="modals">
	<div class="modal fade" id="sort_modal_seminarDanKonser" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">'Event' Data Order</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<div class="modal-body">
					<!-- RECORD TABLE -->
					<small class="text-muted">
						(Click & Drag table row to arrange the order)
					</small>
					<div id="table_seminarDanKonser_order"></div>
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
	<div class="modal fade" id="view_modal_seminarDanKonser" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Event </h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewSeminarDanKonser">
					<div class="modal-body">
						<div class="form-group">
							<label>Judul :</label>
							<label name="view_seminarDanKonser_title" id="view_seminarDanKonser_title" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_seminarDanKonser_info">Konten :</label>
							<textarea disabled name="view_seminarDanKonser_info" id="view_seminarDanKonser_info" rows="4" cols="50" style="resize: none;" class="form-control"></textarea>
						</div>
						<br>
						<hr><hr>
						<h5 class="modal-title">Daftar tombol</h5>
						<hr>
						<div class="form-group" id="view_button_list_seminarDanKonser">
							<!-- <hr> -->
									<!-- <label>Button # :</label>
										<label name="view_seminarDanKonser_title" id="view_seminarDanKonser_title" class="form-control"></label> -->
									</div>
									<hr><hr>
									<div class="form-group">
										<label for="view_seminarDanKonser_active_date">Active Date : </label>
										<label name="view_seminarDanKonser_active_date" id="view_seminarDanKonser_active_date" class="form-control"></label>
									</div>
									<div class="form-group">
										<label for="view_seminarDanKonser_expire_date">Expire Date : </label>
										<label name="view_seminarDanKonser_expire_date" id="view_seminarDanKonser_expire_date" class="form-control"></label>
									</div>
									<div class="form-group">
										<label for="view_seminarDanKonser_status">Status : </label>
										<label name="view_seminarDanKonser_status" id="view_seminarDanKonser_status" class="form-control"></label>
									</div>
									<div class="form-group">
										<label for="view_seminarDanKonser_user_create">User Create : </label>
										<label name="view_seminarDanKonser_user_create" id="view_seminarDanKonser_user_create" class="form-control"></label>
									</div>
									<div class="form-group">
										<label for="view_seminarDanKonser_user_create_date">User Create Date : </label>
										<label name="view_seminarDanKonser_user_create_date" id="view_seminarDanKonser_user_create_date" class="form-control"></label>
									</div>
									<div class="form-group">	
										<label for="view_seminarDanKonser_user_update">User Update : </label>
										<label name="view_seminarDanKonser_user_update" id="view_seminarDanKonser_user_update" class="form-control"></label>
									</div>
									<div class="form-group">	
										<label for="view_seminarDanKonser_user_update_date">User Update Date : </label>
										<label name="view_seminarDanKonser_user_update_date" id="view_seminarDanKonser_user_update_date" class="form-control"></label>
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
				<div class="modal fade" id="update_modal_seminarDanKonser" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
					<!-- MODAL DIALOG -->
					<div class="modal-dialog" role="document">
						<!-- MODAL CONTENT -->
						<div class="modal-content">
							<!-- MODAL HEADER -->
							<div class="modal-header">
								<h4 class="modal-title" id="myModalLabel">Update Data Event</h4>
								<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
							</div>
							<!-- MODAL BODY -->
							<form action="" method="POST" id="modalFormUpdateSeminarDanKonser">
								<div class="modal-body">

									<div class="form-group">
										<label for="update_seminarDanKonser_title">Judul :</label>
										<input type="text" name="update_seminarDanKonser_title" id="update_seminarDanKonser_title" placeholder="Masukkan judul" maxlength="100" required class="form-control" >
									</div>
									<div class="form-group">
										<label for="update_seminarDanKonser_info">Konten :</label>
										<textarea name="update_seminarDanKonser_info" id="update_seminarDanKonser_info" placeholder="Masukkan konten " rows="4" cols="50" required style="resize: none;" class="form-control" ></textarea>
									</div>
									<h5 class="modal-title">Daftar tombol</h5>
									<div style="font-size: 3em; color: Tomato; float: right;"><button type="button" class="btn" onclick="addNewButton(1)"><i class="fas fa-plus"></i></button></div>
									<br><br><hr>
									<div class="form-group" id="update_button_list_seminarDanKonser">

									</div>
									<hr>

									<div class="form-group">
										<input type="hidden" name="update_seminarDanKonser_id" id="update_seminarDanKonser_id" class="form-control">
									</div>
									<hr><hr>
									<div class="form-group">
										<label for="update_seminarDanKonser_status">Status :</label>
										<select class="form-control" name="update_seminarDanKonser_status" id="update_seminarDanKonser_status">
											<option value = "0">Tidak Aktif</option>
											<option value = "1">Aktif</option>
										</select>
									</div>
									<div class="form-group">
										<label for="update_seminarDanKonser_active_date">Active Date :</label>
										<input type="date" name="update_seminarDanKonser_active_date" id="update_seminarDanKonser_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
									</div>
									<div class="form-group">
										<label for="update_seminarDanKonser_expire_date">Expire Date :</label>
										<input type="date" name="update_seminarDanKonser_expire_date" id="update_seminarDanKonser_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
									</div>

									
								</div>	</form>
								<div class="modal-footer">
									<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
									<button type="button" class="btn btn-primary" onclick="UpdateSeminarDanKonserDetails()">Save Changes</button>
								</div>

							</div>
						</div>
					</div>


					<!-- MODAL ADD -->
					<div class="modal fade" id="add_modal_seminarDanKonser" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
						<!-- MODAL DIALOG -->
						<div class="modal-dialog" role="document">
							<!-- MODAL CONTENT -->
							<div class="modal-content">
								<!-- MODAL HEADER -->
								<div class="modal-header">
									<h4 class="modal-title" id="myModalLabel">Tambah Event</h4>
									<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
								</div>
								<!-- MODAL BODY -->
								<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddSeminarDanKonser">
									<div class="modal-body" id="bodyModal">
										<div class="form-group">
											<input type="hidden" name="seminarDanKonser_category" id="seminarDanKonser_category" class="form-control">
										</div>
										<div class="form-group">
											<label for="seminarDanKonser_title">Judul :</label>
											<input type="text" name="seminarDanKonser_title" id="seminarDanKonser_title" placeholder="Masukkan judul " maxlength="100" required class="form-control" >
										</div>

										<div class="form-group">
											<label for="seminarDanKonser_info">Konten :</label>
											<textarea name="seminarDanKonser_info" id="seminarDanKonser_info" placeholder="Masukkan konten " rows="4" cols="50" required style="resize: none;" class="form-control" ></textarea>
										</div>


										<h5 class="modal-title">Daftar tombol</h5>
										<div style="font-size: 3em; color: Tomato; float: right;"><button type="button" class="btn" onclick="addNewButton(0)"><i class="fas fa-plus"></i></button></div>
										<br><br><hr>
										<div class="form-group" id="button_list_seminarDanKonser">

										</div>
										<hr>
										
										<br><br>
										<div class="form-group">
											<label for="seminarDanKonser_status">Status :</label>
											<select class="form-control" name="seminarDanKonser_status" id="seminarDanKonser_status">
												<option value = "0">Tidak Aktif</option>
												<option value = "1">Aktif</option>
											</select>
										</div>
										<div class="form-group">
											<label for="seminarDanKonser_active_date">Active Date :</label>
											<input type="date" name="seminarDanKonser_active_date" id="seminarDanKonser_active_date" value="<?php echo date("Y-m-d"); ?>" class="form-control" >
										</div>
										<div class="form-group">
											<label for="seminarDanKonser_expire_date">Expire Date :</label>
											<input type="date" name="seminarDanKonser_expire_date" id="seminarDanKonser_expire_date" value="<?php echo date("Y-m-d"); ?>" class="form-control" >
										</div>	
									</div>
									<div class="modal-footer">
										<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
										<button type="button" class="btn btn-primary" onclick="AddRecordSeminarDanKonser($('#seminarDanKonser_category').val())">Submit</button>
									</div>
								</form>
							</div>
						</div>
					</div>


					<script type="text/javascript">
						// CKEDITOR.replace( 'view_seminarDanKonser_info' );

						CKEDITOR.replace('seminarDanKonser_info', {
							// language: 'id',
							uiColor: '#9AB8F3',
						});
						CKEDITOR.replace('update_seminarDanKonser_info', {
							// language: 'id',
							uiColor: '#9AB8F3',
						});
						CKEDITOR.replace('view_seminarDanKonser_info', {
							// language: 'id',
						});





						$('#update_modal_seminarDanKonser').on('hidden.bs.modal', function () {
							clearRecordsSeminarDanKonser();
						})

						$('#view_modal_seminarDanKonser').on('hidden.bs.modal', function () {

							clearRecordsSeminarDanKonser();

						})

						$('#sort_modal_seminarDanKonser').on('hidden.bs.modal', function () {
							var category = $('#categorySeminarDanKonser').val();
							readRecordsSeminarDanKonser(category);

						})

						$('#sort_modal_seminarDanKonser').on('shown.bs.modal', function () {
							var category = $('#categorySeminarDanKonser').val();
							$.get("../function/admin/seminar-dan-konser/readSeminarDanKonserOrder.php", {
								category:category,
							},
							function (data, status) {
								$("#table_seminarDanKonser_order").html(data);
							}
							)
							// $("#table_seminarDanKonser_order").load("../function/admin/seminar-dan-konser/kunjungan-gratis/readSeminarDanKonserOrder.php");
						});





					</script>