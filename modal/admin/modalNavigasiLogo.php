
<div class="modals">
	<div class="modal fade" id="sort_modal_navigasiLogo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">'Navigasi Logo' Data Order</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<div class="modal-body">
					<!-- RECORD TABLE -->
					<small class="text-muted">
						(Click & Drag table row to arrange the order)
					</small>
					<div id="table_navigasiLogo_order"></div>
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
	<div class="modal fade" id="view_modal_navigasiLogo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Navigasi Logo</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewNavigasiLogo">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>Nama Logo :</label>
							<label name="view_navigasi_logo_title" id="view_navigasi_logo_title" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>URL :</label>
							<label name="view_navigasi_logo_url" id="view_navigasi_logo_url" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Letak URL (dalam / luar website I-MEC) :</label>
							<label name="view_navigasi_logo_site_url" id="view_navigasi_logo_site_url" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Status :</label>
							<label name="view_navigasi_logo_status" id="view_navigasi_logo_status" class="form-control"></label>
						</div>
						<hr class="my-5">
						<div class="form-group">
							<label for="view_navigasi_logo_image">Gambar Logo :</label><br>
							<center><img id="view_navigasi_logo_image_img" src="" ></center>
							<label name="view_navigasi_logo_image" id="view_navigasi_logo_image" class="form-control"></label>
						</div>
						<hr class="my-5">
						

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
<div class="modal fade" id="update_modal_navigasiLogo" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Data Navigasi Logo</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateNavigasiLogo">
				<div class="modal-body">
					<div class="form-group">
						<label for="update_navigasi_logo_title">Nama Logo :</label>
						<input type="text" name="update_navigasi_logo_title" id="update_navigasi_logo_title" placeholder="Masukkan nama logo navigasi" maxlength="150" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_navigasi_logo_url">URL :</label>
						<input type="text" name="update_navigasi_logo_url" id="update_navigasi_logo_url" placeholder="Masukkan URL logo navigasi" maxlength="150" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_navigasi_logo_site_url">Letak URL (dalam / luar website I-MEC) :</label>
						<select class="form-control" name="update_navigasi_logo_site_url" id="update_navigasi_logo_site_url" >
							<option hidden value = "">-- pilih Lokasi Site --</option>
							<option value = "inside">Di Dalam Website I-MEC</option>
							<option value = "outside">Di Luar Website I-MEC</option>
						</select>
					</div>
					<div class="form-group">
						<label for="update_navigasi_logo_status">Status :</label>
						<select class="form-control" name="update_navigasi_logo_status" id="update_navigasi_logo_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					<hr class="my-5">

					<div class="form-group p-2">
						<label for="update_navigasi_logo_image">Gambar Logo :</label>
						<br>
						<input type="file" name="update_navigasi_logo_image" id="update_navigasi_logo_image" onchange="readURL(this,'update_navigasi_logo_image_img_new');" class="form-control-file filestyle update-image" button-text="Ubah File" data-btnClass="btn-primary">
						<center><img id="update_navigasi_logo_image_img_new" src="" ></center>
						<label for="current_navigasi_logo_image">Gambar yang digunakan saat ini:</label>
						<center><img id="update_navigasi_logo_image_img" src="" ></center>
						<textarea readonly name="current_navigasi_logo_image" id="current_navigasi_logo_image" rows="3" style="resize: vertical;" class="form-control"></textarea>
						<textarea hidden readonly name="current_navigasi_logo_image2" id="current_navigasi_logo_image2" rows="3" style="resize: vertical;" class="form-control"></textarea>						
						<div class="text-right" style="margin : 5px 0px;"> 
								<button class="btn btn-danger" onclick=" clearInput2('update_navigasi_logo_image_img','current_navigasi_logo_image','update_navigasi_logo_image');return false;">Hapus gambar</button> 
							 </div> 

					</div>
					<hr class="my-5">
				
					<div class="form-group">
						<input type="hidden" name="update_navigasi_logo_id" id="update_navigasi_logo_id" class="form-control">
					</div>
				</div>
			</form>	
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateNavigasiLogoDetails(id)">Save Changes</button>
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



