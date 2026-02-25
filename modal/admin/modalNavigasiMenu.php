
<div class="modals">
	<div class="modal fade" id="sort_modal_navigasiMenu" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">'Navigasi Menu' Data Order</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<div class="modal-body">
					<!-- RECORD TABLE -->
					<small class="text-muted">
						(Click & Drag table row to arrange the order)
					</small>
					<div id="table_navigasiMenu_order"></div>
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
	<div class="modal fade" id="view_modal_navigasiMenu" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Navigasi Menu</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewNavigasiMenu">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>Nama Navigasi :</label>
							<label name="view_navigasi_menu_name" id="view_navigasi_menu_name" class="form-control"></label>
						</div>
                        <div class="form-group">
							<label>Url Navigasi :</label>
							<label name="view_navigasi_menu_url" id="view_navigasi_menu_url" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Warna Title : </label>
							<div class="form-row">
								<div class="col-2">
									<input disabled class="form-control" type="color" id="view_navigasi_menu_title_color_picker"> 
								</div>
								<div class="col">
									<label name="view_navigasi_menu_title_color" id="view_navigasi_menu_title_color" class="form-control"></label>
								</div>							
							</div>
						</div>
						<div class="form-group">
							<label>Warna Paragraf :</label>
							<div class="form-row">
								<div class="col-2">
									<input disabled class="form-control" type="color" id="view_navigasi_menu_paragraph_color_picker"> 
								</div>
								<div class="col">
									<label name="view_navigasi_menu_paragraph_color" id="view_navigasi_menu_paragraph_color" class="form-control"></label>
								</div>							
							</div>
						</div>
						<div class="form-group">
							<label>Warna Font Tombol: </label>
							<div class="form-row">
								<div class="col-2">
									<input disabled class="form-control" type="color" id="view_navigasi_menu_button_font_color_picker"> 
								</div>
								<div class="col">
									<label name="view_navigasi_menu_button_font_color" id="view_navigasi_menu_button_font_color" class="form-control"></label>
								</div>							
							</div>
						</div>
						<div class="form-group">
							<label>Warna Background Tombol :</label>
							<div class="form-row">
								<div class="col-2">
									<input disabled class="form-control" type="color" id="view_navigasi_menu_button_background_color_picker"> 
								</div>
								<div class="col">
									<label name="view_navigasi_menu_button_background_color" id="view_navigasi_menu_button_background_color" class="form-control"></label>
								</div>							
							</div>
						</div>
						<hr class="my-5">
						<div class="form-group">
							<label for="view_navigasi_menu_background">Gambar Background :</label><br>
							<center><img id="view_navigasi_menu_background_img" src="" ></center>
							<label name="view_navigasi_menu_background" id="view_navigasi_menu_background" class="form-control"></label>
						</div>
<!-- 						<hr class="my-5">
						<div class="form-group">
							<label for="view_navigasi_menu_side_background">Gambar Background Samping :</label><br>
							<center><img id="view_navigasi_menu_side_background_img" src="" ></center>
							<label name="view_navigasi_menu_side_background" id="view_navigasi_menu_side_background" class="form-control"></label>
						</div> -->
						<!-- <hr class="my-5"> -->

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
<div class="modal fade" id="update_modal_navigasiMenu" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Data Navigasi Menu</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateNavigasiMenu">
				<div class="modal-body">
					<div class="form-group">
						<label for="update_navigasi_menu_name">Caption Nama Navigasi Menu :</label>
						<input type="text" name="update_navigasi_menu_name" id="update_navigasi_menu_name" placeholder="Masukkan caption nama menu navigasi" maxlength="50" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_navigasi_menu_url">Url Navigasi Menu :</label>
						<input type="text" name="update_navigasi_menu_url" id="update_navigasi_menu_url" placeholder="Masukkan url menu navigasi" maxlength="255" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_navigasi_menu_title_color">Title Color : </label>
						<small class="text-muted">
							(Pick a color or input a hex color)
						</small>
						<div class="form-row">
							<div class="col-2">
								<input class="form-control" type="color" id="update_navigasi_menu_title_color_picker"value="#000000" onchange="readColor(this,'update_navigasi_menu_title_color');"> 
							</div>
							<div class="col">
								<input class="form-control color-input" type="text" id="update_navigasi_menu_title_color" name="update_navigasi_menu_title_color" placeholder="#" maxlength="25" required onchange="readColor(this,'update_navigasi_menu_title_color_picker');">
							</div>
						</div>
					</div>
					<div class="form-group">
						<label for="update_navigasi_menu_paragraph_color">Paragraph Color :</label>
						<small class="text-muted">(Pick a color or input a hex color)</small>
						<div class="form-row">
							<div class="col-2">
								<input class="form-control" type="color" id="update_navigasi_menu_paragraph_color_picker"value="#000000" onchange="readColor(this,'update_navigasi_menu_paragraph_color');"> 
							</div>
							<div class="col">
								<input class="form-control color-input" type="text" id="update_navigasi_menu_paragraph_color" name="update_navigasi_menu_paragraph_color" placeholder="#" maxlength="25" required onchange="readColor(this,'update_navigasi_menu_paragraph_color_picker');">
							</div>
						</div>
					</div>
					<div class="form-group">
						<label for="update_navigasi_menu_button_font_color">Warna Font Tombol : </label>
						<small class="text-muted">
							(Pick a color or input a hex color)
						</small>
						<div class="form-row">
							<div class="col-2">
								<input class="form-control" type="color" id="update_navigasi_menu_button_font_color_picker"value="#000000" onchange="readColor(this,'update_navigasi_menu_button_font_color');"> 
							</div>
							<div class="col">
								<input class="form-control color-input" type="text" id="update_navigasi_menu_button_font_color" name="update_navigasi_menu_button_font_color" placeholder="#" maxlength="25" required onchange="readColor(this,'update_navigasi_menu_button_font_color_picker');">
							</div>
						</div>
					</div>
					<div class="form-group">
						<label for="update_navigasi_menu_button_background_color">Warna Background Tombol :</label>
						<small class="text-muted">(Pick a color or input a hex color)</small>
						<div class="form-row">
							<div class="col-2">
								<input class="form-control" type="color" id="update_navigasi_menu_button_background_color_picker"value="#000000" onchange="readColor(this,'update_navigasi_menu_button_background_color');"> 
							</div>
							<div class="col">
								<input class="form-control color-input" type="text" id="update_navigasi_menu_button_background_color" name="update_navigasi_menu_button_background_color" placeholder="#" maxlength="25" required onchange="readColor(this,'update_navigasi_menu_button_background_color_picker');">
							</div>
						</div>
					</div>
					<!-- <div class="form-group">
						<label for="update_navigasi_menu_background">Gambar Background :</label><br>
						<input type="file" name="update_navigasi_menu_background" id="update_navigasi_menu_background" class="form-control-file filestyle update-image">
						<label  for="current_navigasi_menu_background">Gambar Background yg digunakan saat ini :</label><input name="current_navigasi_menu_background" id="current_navigasi_menu_background" class="form-control">
						<center><img id="update_navigasi_menu_background_img" src="" ></center>

						<button class="btn btn-danger float-right delete-image" onclick="alert('delete img'); clearInput('','current_navigasi_menu_image','update_navigasi_menu_image');return false;">Hapus File</button>

					</div> -->
					<hr class="my-5">
					<div class="form-group">
						<label for="update_navigasi_menu_background">Gambar Background :</label>
						<br>
						<input type="file" name="update_navigasi_menu_background" id="update_navigasi_menu_background" onchange="readURL(this,'update_navigasi_menu_background_img_new');" class="form-control-file filestyle update-image" button-text="Ubah File" data-btnClass="btn-primary">
						<center><img id="update_navigasi_menu_background_img_new" src="" ></center>
						<label for="current_navigasi_menu_background">Gambar yang digunakan saat ini:</label>
						<center><img id="update_navigasi_menu_background_img" src="" ></center>
						<textarea readonly name="current_navigasi_menu_background" id="current_navigasi_menu_background" rows="3" style="resize: vertical;" class="form-control"></textarea>
						<textarea hidden readonly name="current_navigasi_menu_background2" id="current_navigasi_menu_background2" rows="3" style="resize: vertical;" class="form-control"></textarea>						
						<button class="btn btn-danger float-right mt-1 delete-image" onclick="var conf = confirm('Anda yakin ingin menghapus gambar ini?'); if (conf == true) { clearInput2('update_navigasi_menu_background_img','current_navigasi_menu_background','update_navigasi_menu_background','update_navigasi_menu_background_img_new'); alert('Pilih tombol save untuk melanjutkan penghapusan gambar.');}return false;">Hapus File</button>

					</div>
					<!-- <hr class="my-5"> -->
<!-- 					<div class="form-group">
						<label for="update_navigasi_menu_side_background">Gambar Background Samping :</label>
						<br>
						<input type="file" name="update_navigasi_menu_side_background" id="update_navigasi_menu_side_background" onchange="readURL(this,'update_navigasi_menu_side_background_img_new');" class="form-control-file filestyle update-image" button-text="Ubah File" data-btnClass="btn-primary">
						<center><img id="update_navigasi_menu_side_background_img_new" src="" ></center>
						<label for="current_navigasi_menu_side_background">Gambar yang digunakan saat ini:</label>
						<center><img id="update_navigasi_menu_side_background_img" src="" ></center>
						<textarea readonly name="current_navigasi_menu_side_background" id="current_navigasi_menu_side_background" rows="3" style="resize: vertical;" class="form-control"></textarea>
						<textarea hidden readonly name="current_navigasi_menu_side_background2" id="current_navigasi_menu_side_background2" rows="3" style="resize: vertical;" class="form-control"></textarea>						
						<button class="btn btn-danger float-right mt-1 delete-image" onclick="var conf = confirm('Anda yakin ingin menghapus gambar ini?'); if (conf == true) { clearInput2('update_navigasi_menu_side_background_img','current_navigasi_menu_side_background','update_navigasi_menu_side_background','update_navigasi_menu_side_background_img_new'); alert('Pilih tombol save untuk melanjutkan penghapusan gambar.');}return false;">Hapus File</button>

					</div> -->
					<!-- <hr class="my-5"> -->
					<div class="form-group">
						<input type="hidden" name="update_navigasi_menu_id" id="update_navigasi_menu_id" class="form-control">
					</div>
				</div>
			</form>	
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateNavigasiMenuDetails(id)">Save Changes</button>
			</div>

		</div>
	</div>
</div>

<script type="text/javascript">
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

	$(document).ready(function()
	{ 
		$(".add-image").filestyle({text: 'Unggah Gambar'});
		$(".update-image").filestyle({text: 'Ubah Gambar'});
		$(".delete-image").filestyle({text: 'Hapus Gambar'});
	});

</script>



