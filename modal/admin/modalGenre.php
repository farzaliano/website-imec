<div class="modals">
	<div class="modal fade" id="sort_modal_genre" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Genre Data Order</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<div class="modal-body">
					<!-- RECORD TABLE -->
					<small class="text-muted">
						(Click & Drag table row to arrange the order)
					</small>
					<div id="table_genre_order"></div>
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
	<div class="modal fade" id="view_modal_genre" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">View Genre Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewGenre">
					<div class="modal-body">
						<div class="form-group">
							<label>Nama Genre :</label>
							<label name="view_genre_name" id="view_genre_name" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Caption pada Tombol :</label>
							<label name="view_genre_button_name" id="view_genre_button_name" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_genre_info">Info Genre :</label>

							<textarea disabled name="view_genre_info" id="view_genre_info" rows="4" cols="50" style="resize: none;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label for="view_genre_status">Status : </label>
							<label name="view_genre_status" id="view_genre_status" class="form-control"></label>
						</div>

						<br><hr><br>
						<div class="form-group">
							<label for="view_genre_image">Gambar Genre :</label><br>
							<center><img id="view_genre_image_img" src="" ></center>
							<label name="view_genre_image" id="view_genre_image" class="form-control"></label>
						</div>
						<br><hr><br>
						<div class="form-group">
							<label for="view_genre_grade_image">Gambar Grade Map :</label><br>
							<center><img id="view_genre_grade_image_img" src="" ></center>
							<label name="view_genre_grade_image" id="view_genre_grade_image" class="form-control"></label>
						</div>
						<br><hr><br>		
						<br>
						<h5 class="modal-title">Detail data</h5>
						<hr>

						<div class="form-group">
							<label for="view_genre_user_create">User Create : </label>
							<label name="view_genre_user_create" id="view_genre_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_genre_user_create_date">User Create Date : </label>
							<label name="view_genre_user_create_date" id="view_genre_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_genre_user_update">User Update : </label>
							<label name="view_genre_user_update" id="view_genre_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_genre_user_update_date">User Update Date : </label>
							<label name="view_genre_user_update_date" id="view_genre_user_update_date" class="form-control"></label>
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
<div class="modal fade" id="update_modal_genre" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Genre</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateGenre">
				<div class="modal-body">

					<div class="form-group">
						<label for="update_genre_name">Nama Genre :</label>
						<input type="text" name="update_genre_name" id="update_genre_name" placeholder="Masukkan nama genre" maxlength="255" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_genre_button_name">Caption pada Tombol :</label>
						<input type="text" name="update_genre_button_name" id="update_genre_button_name" placeholder="Masukkan caption pada tombol" maxlength="20" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_genre_info">Info Genre :</label>
						<textarea name="update_genre_info" id="update_genre_info" placeholder="Masukkan informasi tentang genre" rows="4" cols="50" maxlength="500" required style="resize: none;" class="form-control" ></textarea>
					</div>
					<div class="form-group">
						<label for="update_genre_status">Status :</label>
						<select class="form-control" name="update_genre_status" id="update_genre_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					<br><hr><br>
					<div class="form-group bg-warning p-2">
						<label for="update_genre_image">Gambar Genre :</label>
						<br>
						<input type="file" style="margin-bottom: 15px" name="update_genre_image" id="update_genre_image" onchange="readURL(this,'update_genre_image_img_new');" class="form-control-file filestyle update-image" button-text="Ubah File" data-btnClass="btn-primary">
						<center><img id="update_genre_image_img_new" src="" ></center>
						<label for="current_genre_image">Gambar yang digunakan saat ini:</label>
						<center><img id="update_genre_image_img" src="" ></center>
						<textarea readonly name="current_genre_image" id="current_genre_image" rows="1" style="resize: vertical;" class="form-control"></textarea>
						<textarea hidden readonly name="current_genre_image2" id="current_genre_image2" rows="1" style="resize: vertical;" class="form-control"></textarea>						
						<div class="text-right">
							<button class="btn btn-danger mt-1 delete-image" onclick="var conf = confirm('Anda yakin ingin menghapus gambar ini?'); if (conf == true) { clearInput2('update_genre_image_img','current_genre_image','update_genre_image','update_genre_image_img_new'); alert('Pilih tombol save untuk melanjutkan penghapusan gambar.');}return false;">Hapus File</button>
						</div>
					</div>
					<br><hr><br>
					<div class="form-group bg-info p-2">
						<label for="update_genre_grade_image">Gambar Grade Map :</label>
						<br>
						<input type="file" style="margin-bottom: 15px" name="update_genre_grade_image" id="update_genre_grade_image" class="form-control-file update-image" onclick="var conf = confirm('Yakin ingin mengubah gambar ?'); if (conf != true) { return false};" onchange="readURL(this,'update_genre_grade_image_img');">
						<center><img id="update_genre_grade_image_img" src="" ></center>
						<label for="current_genre_grade_image">Gambar yang digunakan saat ini:</label>
						<textarea readonly name="current_genre_grade_image" id="current_genre_grade_image" rows="1" style="resize: vertical;" class="form-control"></textarea>
					</div>
					<div class="form-group">
						<input type="hidden" name="update_genre_id" id="update_genre_id" class="form-control">
					</div>
				</div>
			</form>	
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateGenreDetails(id)">Save Changes</button>
			</div>

		</div>
	</div>
</div>


<!-- MODAL ADD -->
<div class="modal fade" id="add_modal_genre" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah Genre</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddGenre">
				<div class="modal-body">
					<div class="form-group">
						<label for="genre_name">Nama Genre :</label>
						<input type="text" name="genre_name" id="genre_name" placeholder="Masukkan nama genre" maxlength="255" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="genre_name">Caption pada Tombol :</label>
						<input type="text" name="genre_button_name" id="genre_button_name" placeholder="Masukkan caption pada tombol" maxlength="20" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="genre_info">Info Genre :</label>
						<textarea name="genre_info" id="genre_info" placeholder="Masukkan informasi tentang genre" rows="4" cols="50" maxlength="500" required style="resize: none;" class="form-control" ></textarea>
					</div>
					<div class="form-group">
						<label for="genre_status">Status :</label>
						<select class="form-control" name="genre_status" id="genre_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					<br><hr><br>
					<div class="form-group">
						<label for="genre_image">Gambar Genre :</label>
						<input type="file" style="margin-bottom: 15px" name="genre_image" id="genre_image" class="form-control-file add-image" onclick="$('#genre_image_img').attr('src', '');" onchange="readURL(this,'genre_image_img');"><br>
						<center><img id="genre_image_img" src="" ></center>
					</div>
					<br><hr><br>
					<div class="form-group">
						<label for="genre_grade_image">Gambar Grade Map :</label>
						<div id="genre_grade_image_box"><input type="file" style="margin-bottom: 15px" name="genre_grade_image" id="genre_grade_image" class="form-control-file add-image" onclick="$('#genre_grade_image_img').attr('src', '');" onchange="readURL(this,'genre_grade_image_img');"></div><br>
						<center><img id="genre_grade_image_img" src="" ></center>
					</div>
					<br><hr><br>

				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
					<button type="button" class="btn btn-primary" onclick="AddRecordGenre()">Submit</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script type="text/javascript">

	$(document).ready(function()
	{ 
		CKEDITOR.replace('genre_info', {
			uiColor: '#9AB8F3',
		});
		CKEDITOR.replace('update_genre_info', {
			uiColor: '#9AB8F3',
		});
		CKEDITOR.replace('view_genre_info', {
		});
		
		$(".add-image").filestyle({text: 'Unggah Gambar'});
		$(".update-image").filestyle({text: 'Ubah Gambar'});
		$(".delete-image").filestyle({text: 'Hapus Gambar'});
	});

</script>