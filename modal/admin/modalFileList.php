<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_fileList" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Gambar / File</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewFileList">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>Nama File :</label>
							<label name="view_fileList_name" id="view_fileList_name" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Catatan File :</label>
							<textarea name="view_fileList_info" id="view_fileList_info" placeholder="-" rows="4" cols="50" required style="resize: none; overflow: auto;" class="form-control" readonly></textarea>
							<!-- <label name="view_fileList_info" id="view_fileList_info" class="form-control"></label> -->
						</div>
						<div class="form-group">
							<label>Kategori File :</label>
							<label name="view_fileList_category" id="view_fileList_category" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>URL File :</label>
							<!-- <label name="view_fileList_file" id="view_fileList_file" class="form-control"></label> -->
							<textarea disabled name="view_fileList_file" id="view_fileList_file" rows="4" cols="50" style="resize: vertical;" class="form-control"></textarea>
						</div>
<!-- 						<div class="form-group">
							<label for="view_fileList_active_date">Active Date : </label>
							<label name="view_fileList_active_date" id="view_fileList_active_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_fileList_expire_date">Expire Date : </label>
							<label name="view_fileList_expire_date" id="view_fileList_expire_date" class="form-control"></label>
						</div> -->
<!-- 						<div class="form-group">
							<label for="view_fileList_status">Status : </label>
							<label name="view_fileList_status" id="view_fileList_status" class="form-control"></label>
						</div>-->
						<div class="form-group">
							<label for="view_fileList_user_create">User Create : </label>
							<label name="view_fileList_user_create" id="view_fileList_user_create" class="form-control">-</label>
						</div>
						<div class="form-group">
							<label for="view_fileList_user_create_date">User Create Date : </label>
							<label name="view_fileList_user_create_date" id="view_fileList_user_create_date" class="form-control">-</label>
						</div>
						<div class="form-group">	
							<label for="view_fileList_user_update">User Update : </label>
							<label name="view_fileList_user_update" id="view_fileList_user_update" class="form-control">-</label>
						</div> 
						<div class="form-group">	
							<label for="view_fileList_user_update_date">User Update Date : </label>
							<!-- <input type="text" disabled name="view_fileList_user_update_date" id="view_fileList_user_update_date" class="form-control" value="-"> -->
							<label name="view_fileList_user_update_date" id="view_fileList_user_update_date" class="form-control">-</label>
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
	<div class="modal fade" id="update_modal_fileList" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Update Gambar / File</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="POST" id="modalFormUpdateFileList">
					<div class="modal-body">
						<div class="form-group">
							<label for="update_fileList_name">Nama File : </label>
							<input type="text" name="update_fileList_name" id="update_fileList_name" placeholder="Masukkan nama file" maxlength="50" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_fileList_info">Catatan : </label>
							<textarea name="update_fileList_info" id="update_fileList_info" placeholder="Masukkan catatan mengenai file" rows="4" cols="50" required style="resize: none; overflow: auto;" class="form-control" ></textarea>
						</div>
						<div hidden class="form-group">
							<label for="update_fileList_category">Kategori File : </label>
							<input readonly type="text" name="update_fileList_category" id="update_fileList_category" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_fileList_file">File :</label>
							<br>
							<div id="current_fileList_file_box" class="p-2" style="background-color: lightgrey">
								<label for="current_fileList_file">File yang digunakan saat ini :</label>
								<textarea readonly name="current_fileList_file" id="current_fileList_file" rows="2" class="form-control"></textarea>
								<input hidden readonly name="current_fileList_file2" id="current_fileList_file2" class="form-control">
							</div>
							<input type="file" style="margin-bottom: 15px" name="update_fileList_file" id="update_fileList_file" class="form-control-file update-image"  onclick="var conf = confirm('Yakin ingin mengubah file ?'); if (conf == true) { $('#current_fileList_file_box').hide(); } else { return false; }">
						</div>
						<div class="form-group">
							<input type="hidden" name="update_fileList_id" id="update_fileList_id" class="form-control">
						</div>
					</div>	</form>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="UpdateFileListDetails(id)">Save Changes</button>
					</div>

				</div>
			</div>
		</div>


		<!-- MODAL ADD -->
		<div class="modal fade" id="add_modal_fileList" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<!-- MODAL DIALOG -->
			<div class="modal-dialog" role="document">
				<!-- MODAL CONTENT -->
				<div class="modal-content">
					<!-- MODAL HEADER -->
					<div class="modal-header">
						<h4 class="modal-title" id="myModalLabel">Upload Gambar / File ke server</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
					</div>
					<!-- MODAL BODY -->
					<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddFileList">
						<div class="modal-body">
							<div class="form-group">
								<!-- <div class="form-group"> -->
									<label for="fileList_name">Nama File : </label>
									<input type="text" name="fileList_name" id="fileList_name" placeholder="Masukkan nama file" maxlength="50" required class="form-control" >
								</div>
								<div class="form-group">
									<label for="fileList_info">Catatan : </label>
									<textarea name="fileList_info" id="fileList_info" placeholder="Masukkan catatan mengenai file" rows="4" cols="50" required style="resize: none;" class="form-control" ></textarea>
								</div>
								<div class="form-group">
									<label for="fileList_category">Kategori File : </label>
									<select class="form-control" name="fileList_category" id="fileList_category">
										<option value="lainnya">Lainnya</option>
										<option value="syllabus">Silabus</option>
										<option value="digital syllabus">Silabus Digital</option>
										<option value="tata tertib">Tata Tertib</option>
										<option value="akreditasi">Akreditasi</option>
										<option value="biaya">Biaya</option>
										<option value="prosedur">Prosedur</option>
<!-- 										<option value="form pendaftaran solo grade exam">Form Pendaftaran Solo Grade Exam</option>
										<option value="form pendaftaran solo performance certificate">Form Pendaftaran Solo Performance Certificate</option>
										<option value="form pendaftaran duet dan choral certificate">Form Pendaftaran Duet dan Choral Certificate</option>
										<option value="form pendaftaran group certificate">Form Pendaftaran Group Certificate</option>
										<option value="form pendaftaran theory grade exam">Form Pendaftaran Theory</option> -->
										<option value="program pelatihan">Program Pelatihan</option>
										<option value="seminar dan konser">Event</option>
										<option value="yuk jadi member">Yuk Jadi Member</option>
										<option value="berita baru">Berita Baru</option>
										<option value="jadwal ujian">Jadwal Ujian (Timetable)</option>
										<option value="hasil ujian">Hasil Ujian</option>
										
									</select>
								</div>
								<div class="form-group">
									<label for="fileList_file">Pilih File :</label>
									<div id="fileList_file_box"><input type="file" style="margin-bottom: 15px" name="fileList_file" id="fileList_file" class="form-control-file add-image" onclick="$('#voucher_image_img').attr('src', '');"></div>
								</div><br>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
								<button type="button" class="btn btn-primary" onclick="AddRecordFileList()">Submit</button>
							</div>
						</form>
					</div>
				</div>
			</div>

			<script type="text/javascript">
				$(document).ready(function()
				{ 
					$(".add-image").filestyle({text: 'Unggah File'});
					$(".update-image").filestyle({text: 'Ubah File'});
				});
			</script>


			<script type="text/javascript">


				$('#update_modal_fileList').on('hidden.bs.modal', function () {
					clearRecordsFileList();
				})

				$('#view_modal_fileList').on('hidden.bs.modal', function () {
					clearRecordsFileList();

				})

			</script>
