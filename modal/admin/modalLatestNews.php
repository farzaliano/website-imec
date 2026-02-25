<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_latestNews" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog modal-lg" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Berita</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewLatestNews">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>Warna Background :</label>
							<div class="form-row">
								<div class="col-2">
									<input disabled class="form-control" type="color" id="view_latest_news_background_color_picker"> 
								</div>
								<div class="col">
									<label name="view_latest_news_background_color" id="view_latest_news_background_color" class="form-control"></label>
								</div>							
							</div>
						</div>
						<div class="form-group">
							<label>Tanggal/Waktu Dibagikan : </label>
							<label name="view_latest_news_post_date" id="view_latest_news_post_date" class="form-control"></label>
						</div>
						<hr class="my-5">
						<div class="form-group">
							<label for="view_latest_news_image">Gambar Berita :</label><br>
							<center><img id="view_latest_news_image_img" src="" ></center>
							<label name="view_latest_news_image" id="view_latest_news_image" class="form-control"></label>
						</div>
						<hr class="my-5">
						<div class="form-group">
							<label>Judul Berita :</label>
							<textarea disabled name="view_latest_news_title" id="view_latest_news_title" rows="2" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<hr class="my-5">
						<div class="form-group">
							<label>Header Berita :</label>
							<textarea disabled name="view_latest_news_subtitle" id="view_latest_news_subtitle" rows="3" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<hr class="my-5">
						<div class="form-group">
							<label for="view_latestNews_info">Isi Berita :</label>
							<textarea disabled name="view_latest_news_content" id="view_latest_news_content" rows="10" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<hr class="my-5">
						
						<div class="form-group">
							<label for="view_latestNews_status">Status : </label>
							<label name="view_latestNews_status" id="view_latestNews_status" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_latestNews_active_date">Active Date : </label>
							<label name="view_latestNews_active_date" id="view_latestNews_active_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_latestNews_expire_date">Expire Date : </label>
							<label name="view_latestNews_expire_date" id="view_latestNews_expire_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_latestNews_user_create">User Create : </label>
							<label name="view_latestNews_user_create" id="view_latestNews_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_latestNews_user_create_date">User Create Date : </label>
							<label name="view_latestNews_user_create_date" id="view_latestNews_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_latestNews_user_update">User Update : </label>
							<label name="view_latestNews_user_update" id="view_latestNews_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_latestNews_user_update_date">User Update Date : </label>
							<label name="view_latestNews_user_update_date" id="view_latestNews_user_update_date" class="form-control"></label>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					</div></div>
				</form>
			</div>
		</div>
	</div>

	<!-- MODAL - UPDATE -->
	<div class="modal fade" id="update_modal_latestNews" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog modal-lg" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Update Berita</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="POST" id="modalFormUpdateLatestNews">
					<div class="modal-body">
						<div class="form-group">
							<label for="update_latest_news_background_color">Warna Background :</label>
							<small class="text-muted">(Pick a color or input a hex color)</small>
							<div class="form-row">
								<div class="col-2">
									<input class="form-control" type="color" id="update_latest_news_background_color_picker"value="#000000" onchange="readColor(this,'update_latest_news_background_color');"> 
								</div>
								<div class="col">
									<input class="form-control color-input" type="text" id="update_latest_news_background_color" name="update_latest_news_background_color" placeholder="#" maxlength="255" required onchange="readColor(this,'update_latest_news_background_color_picker');">
								</div>
							</div>
						</div>
						<div class="form-group">
							<label for="update_latest_news_post_date">Tanggal/Waktu Dibagikan :</label>
							<input type="datetime-local" name="update_latest_news_post_date" id="update_latest_news_post_date" class="form-control">
						</div>

						<hr class="my-5">
						<div class="form-group">
							<label for="update_latest_news_image">Gambar Berita :</label>
							<br>
							<input type="file" name="update_latest_news_image" id="update_latest_news_image" onchange="readURL(this,'update_latest_news_image_img_new');" class="form-control-file filestyle update-image" button-text="Ubah File" data-btnClass="btn-primary">
							<center><img id="update_latest_news_image_img_new" src="" ></center>
							<label for="current_latest_news_image">Gambar yang digunakan saat ini:</label>
							<center><img id="update_latest_news_image_img" src="" ></center>
							<textarea readonly name="current_latest_news_image" id="current_latest_news_image" rows="3" style="resize: vertical;" class="form-control"></textarea>
							<textarea hidden readonly name="current_latest_news_image2" id="current_latest_news_image2" rows="3" style="resize: vertical;" class="form-control"></textarea>						
							<button class="btn btn-danger float-right mt-1 delete-image" onclick="var conf = confirm('Anda yakin ingin menghapus gambar ini?'); if (conf == true) { clearInput2('update_latest_news_image_img','current_latest_news_image','update_latest_news_image','update_latest_news_image_img_new'); alert('Pilih tombol save untuk melanjutkan penghapusan gambar.');}return false;">Hapus File</button>

						</div>
						<hr class="my-5">
						<div class="form-group">
							<label for="update_latest_news_title">Judul Berita :</label>
							<textarea name="update_latest_news_title" id="update_latest_news_title" rows="2" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<hr class="my-5">
						<div class="form-group">
							<label for="update_latest_news_subtitle">Header Berita :</label>
							<textarea name="update_latest_news_subtitle" id="update_latest_news_subtitle" rows="3" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<hr class="my-5">
						<div class="form-group">
							<label for="update_latest_news_content">Isi Berita :</label>
							<textarea name="update_latest_news_content" id="update_latest_news_content" rows="10" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<hr class="my-5">
						<div class="form-group">
						<label for="update_latest_news_status">Status :</label>
						<select class="form-control" name="update_latest_news_status" id="update_latest_news_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
						<div class="form-group">
							<label for="update_latest_news_active_date">Active Date :</label>
							<input type="date" name="update_latest_news_active_date" id="update_latest_news_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
						</div>
						<div class="form-group">
							<label for="update_latest_news_expire_date">Expire Date :</label>
							<input type="date" name="update_latest_news_expire_date" id="update_latest_news_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
						</div>

						

					</div>


					<div class="form-group">
						<input type="hidden" name="update_latest_news_id" id="update_latest_news_id" class="form-control">
					</div>

					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="UpdateLatestNewsDetails(id)">Save Changes</button>
					</div>
				</form>
			</div>
		</div>
	</div>


	<!-- MODAL ADD -->
	<div class="modal fade" id="add_modal_latestNews" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog modal-lg" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Tambah Berita</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddLatestNews">
					<div class="modal-body">
						<div class="form-group">
						<label for="latest_news_background_color">Warna Background :</label>
						<small class="text-muted">(Pick a color or input a hex color)</small>
						<div class="form-row">
							<div class="col-2">
								<input class="form-control" type="color" id="latest_news_background_color_picker"value="#000000" onchange="readColor(this,'latest_news_background_color');"> 
							</div>
							<div class="col">
								<input class="form-control color-input" type="text" id="latest_news_background_color" name="latest_news_background_color" placeholder="#" maxlength="255" required onchange="readColor(this,'latest_news_background_color_picker');">
							</div>
						</div>
					</div>
						<div class="form-group">
							<label for="latest_news_post_date">Tanggal/Waktu Dibagikan :</label>
							<input type="datetime-local" name="latest_news_post_date" id="latest_news_post_date" class="form-control">
						</div>

						<hr class="my-5">

					<div class="form-group">
						<label for="genre_image">Gambar Berita :</label><input type="file" style="margin-bottom: 15px" name="latest_news_image" id="latest_news_image" class="form-control-file add-image" onclick="$('#latest_news_image_img').attr('src', '');" onchange="readURL(this,'latest_news_image_img');"><br>
						<center><img id="latest_news_image_img" src="" ></center>
					</div>
					<hr class="my-5">
						<div class="form-group">
							<label for="latest_news_title">Judul Berita :</label>
							<textarea name="latest_news_title" id="latest_news_title" rows="2" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<hr class="my-5">
						<div class="form-group">
							<label for="latest_news_subtitle">Header Berita :</label>
							<div id='latest_news_subtitle_box'><textarea name="latest_news_subtitle" id="latest_news_subtitle" rows="3" style="resize: vertical;" class="form-control"></textarea></div>
						</div>
						<hr class="my-5">
						<div class="form-group">
							<label for="latest_news_content">Isi Berita :</label>
							<div id='latest_news_content_box'><textarea name="latest_news_content" id="latest_news_content" rows="10" style="resize: vertical;" class="form-control"></textarea></div>
						</div>
						<hr class="my-5">
						<div class="form-group">
						<label for="latest_news_status">Status :</label>
						<select class="form-control" name="latest_news_status" id="latest_news_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
						<div class="form-group">
						<label for="latest_news_active_date">Active Date :</label>
						<input type="date" name="latest_news_active_date" id="latest_news_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="latest_news_expire_date">Expire Date :</label>
						<input type="date" name="latest_news_expire_date" id="latest_news_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="AddRecordLatestNews()">Submit</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">


		// $('#update_modal_event').on('hidden.bs.modal', function () {
		// 	clearRecordsEvent();
		// })

		// $('#view_modal_event').on('hidden.bs.modal', function () {
		// 	clearRecordsEvent();

		// })

		$( "#add_modal_latestNews" ).on('shown.bs.modal', function(){
			var currentdate = new Date();
			var m = moment(currentdate);
			m.set({h: 1, m: 0});
			$("#latest_news_post_date").val(m.format("YYYY-MM-DDTkk:mm"));
		});



$('.color-input').on('keydown keyup change',function(e){
			var val_color = $(this).val();
			// if(val_color.charAt(0) != '#')
			// {
			// 	var newVal = $(this).val().replace(/[^0-9a-f]/g,'');
			// 	$(this).val('#'+newVal);
			// }
			if((val_color.match(/#/g)||[]).length != 1)
			{
				var newVal = $(this).val().replace(/#/g,'');
				$(this).val('#'+newVal);
			}

		});

		CKEDITOR.replace('latest_news_subtitle', {
			language: 'id',
			uiColor: '#9AB8F3',
		});
		CKEDITOR.replace('latest_news_content', {
			language: 'id',
			uiColor: '#9AB8F3',
		});

		CKEDITOR.replace('update_latest_news_subtitle', {
			language: 'id',
			uiColor: '#9AB8F3',
		});
		CKEDITOR.replace('update_latest_news_content', {
			language: 'id',
			uiColor: '#9AB8F3',
		});

		CKEDITOR.replace('view_latest_news_subtitle', {
			language: 'id',
		});
		CKEDITOR.replace('view_latest_news_content', {
			language: 'id',
		});

		// $('#update_modal_latestNews').on('hidden.bs.modal', function () {
		// 	clearRecordsLatestNews();
		// })

		// $('#view_modal_latestNews').on('hidden.bs.modal', function () {
		// 	clearRecordsLatestNews();

		// })

		$( "#add_modal_latestNews" ).on('shown.bs.modal', function(){
			var currentdate = new Date();
			var m = moment(currentdate);
			m.set({h: 1, m: 0});
			$("#start_latestNews,#end_latestNews").val(m.format("YYYY-MM-DDTkk:mm"));
		});

		$(document).ready(function()
		{ 
			$(".add-image").filestyle({text: 'Unggah Gambar'});
			$(".update-image").filestyle({text: 'Ubah Gambar'});
			$(".delete-image").filestyle({text: 'Hapus Gambar'});
		});

	</script>