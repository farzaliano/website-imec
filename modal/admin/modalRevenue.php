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
if(isset( $_POST['revenue_id']))
{
	$revenue_id = $_POST['revenue_id'];
}

?>
<div class="modals">
	<div class="modal fade" id="sort_modal_revenue" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Revenue Data Order</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<div class="modal-body">
					<!-- RECORD TABLE -->
					<small class="text-muted">
						(Click & Drag table row to arrange the order)
					</small>
					<div id="table_revenue_order"></div>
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
	<div class="modal fade" id="view_modal_revenue" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog modal-lg" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Revenue</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewRevenue">
					<div class="modal-body">
						<!-- SETUP -->
						<br>
						<div class="form-group">
							<label>Nama Revenue :</label>
							<label name="view_revenue_name" id="view_revenue_name" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_revenue_info">Info Revenue :</label>

							<textarea disabled name="view_revenue_info" id="view_revenue_info" rows="4" cols="50" style="resize: none;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label>URL :</label>
							<label name="view_revenue_url" id="view_revenue_url" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_revenue_active_date">Active Date : </label>
							<label name="view_revenue_active_date" id="view_revenue_active_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_revenue_expire_date">Expire Date : </label>
							<label name="view_revenue_expire_date" id="view_revenue_expire_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_revenue_status">Status : </label>
							<label name="view_revenue_status" id="view_revenue_status" class="form-control"></label>
						</div>

						<br>
						<h5 class="modal-title">Detail data</h5>
						<hr>
						<div class="form-group">
							<label>Warna Text Judul : </label>
							<div class="form-row">
								<div class="col-2">
									<input disabled class="form-control" type="color" id="view_revenue_title_color_picker"> 
								</div>
								<div class="col">
									<label name="view_revenue_title_color" id="view_revenue_title_color" class="form-control"></label>
								</div>							
							</div>
						</div>
						<div class="form-group">
							<label>Warna Text Paragraf :</label>
							<div class="form-row">
								<div class="col-2">
									<input disabled class="form-control" type="color" id="view_revenue_paragraph_color_picker"> 
								</div>
								<div class="col">
									<label name="view_revenue_paragraph_color" id="view_revenue_paragraph_color" class="form-control"></label>
								</div>							
							</div>
						</div>
						<div class="form-group">
							<label for="view_revenue_button">Ada tombol? : </label>
							<label name="view_revenue_button" id="view_revenue_button" class="form-control"></label>
						</div>
						<div class="form-group toggle-button-status" style="display: none;">
							<label>Warna Tombol :</label>
							<div class="form-row">
								<div class="col-2">
									<input disabled class="form-control" type="color" id="view_revenue_button_background_color_picker"> 
								</div>
								<div class="col">
									<label name="view_revenue_button_background_color" id="view_revenue_button_background_color" class="form-control"></label>
								</div>							
							</div>


							<label>Warna Text Tombol :</label>
							<div class="form-row">
								<div class="col-2">
									<input disabled class="form-control" type="color" id="view_revenue_button_font_color_picker"> 
								</div>
								<div class="col">
									<label name="view_revenue_button_font_color" id="view_revenue_button_font_color" class="form-control"></label>
								</div>							
							</div>
						</div>

						<div class="form-group">
							<label for="view_revenue_image">Gambar Revenue (Homepage) :</label><br>
							<center><img id="imgPreviewRevenueView" src="" height:auto;width:auto;"></center>
							<label name="view_revenue_image" id="view_revenue_image" class="form-control"></label>
						</div><br><hr>
						<div class="form-group">
							<label for="view_revenue_bg_image">Gambar Background (Homepage) :</label><br>
							<center><img id="imgBgPreviewRevenueView" src="" ></center>
							<label name="view_revenue_background_image" id="view_revenue_background_image" class="form-control"></label>
						</div><br><hr>
						<div class="form-group">
							<label for="view_revenue_bg_main_image">Gambar Main Background :</label><br>
							<center><img id="imgBgMainPreviewRevenueView" src="" ></center>
							<label name="view_revenue_bg_main_image" id="view_revenue_bg_main_image" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_revenue_bg_side_image">Gambar Side Background :</label><br>
							<center><img id="imgBgSidePreviewRevenueView" src="" ></center>
							<label name="view_revenue_bg_side_image" id="view_revenue_bg_side_image" class="form-control"></label>
						</div><br><hr>
						

						<div class="form-group">
							<label for="view_revenue_user_create">User Create : </label>
							<label name="view_revenue_user_create" id="view_revenue_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_revenue_user_create_date">User Create Date : </label>
							<label name="view_revenue_user_create_date" id="view_revenue_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_revenue_user_update">User Update : </label>
							<label name="view_revenue_user_update" id="view_revenue_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_revenue_user_update_date">User Update Date : </label>
							<label name="view_revenue_user_update_date" id="view_revenue_user_update_date" class="form-control"></label>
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
	<div class="modal fade" id="update_modal_revenue" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog modal-lg" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Update Revenue</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="POST" id="modalFormUpdateRevenue">
					<div class="modal-body">

						<div class="form-group">
							<label for="update_revenue_name">Nama Revenue :</label>
							<input type="text" name="update_revenue_name" id="update_revenue_name" placeholder="Enter name of revenue" maxlength="25" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_revenue_info">Info Revenue :</label>
							<textarea name="update_revenue_info" id="update_revenue_info" placeholder="Enter revenue information" rows="4" cols="50" required style="resize: none;" class="form-control" ></textarea>
						</div>
						<div class="form-group">
							<label for="update_revenue_url">URL :</label>
							<input type="text" name="update_revenue_url" id="update_revenue_url" placeholder="Enter URL of revenue" maxlength="255" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_revenue_status">Status :</label>
							<select class="form-control" name="update_revenue_status" id="update_revenue_status">
								<option value = "0">Tidak Aktif</option>
								<option value = "1">Aktif</option>
							</select>
						</div>
						<div class="form-group">
							<label for="update_revenue_active_date">Active Date :</label>
							<input type="date" name="update_revenue_active_date" id="update_revenue_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
						</div>
						<div class="form-group">
							<label for="update_revenue_expire_date">Expire Date :</label>
							<input type="date" name="update_revenue_expire_date" id="update_revenue_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
						</div>

						<br>
						<h5 class="modal-title">Detail data</h5>
						<hr><hr>

						<div class="form-group">
							<label for="update_revenue_title_color">Warna Text Judul/Title : </label>
							<small class="text-muted">
								(Pick a color or input a hex color)
							</small>
							<div class="form-row">
								<div class="col-2">
									<input class="form-control" type="color" id="update_revenue_title_color_picker"value="#000000" onchange="readColor(this,'update_revenue_title_color');"> 
								</div>
								<div class="col">
									<input class="form-control color-input" type="text" id="update_revenue_title_color" placeholder="#" maxlength="25" required onchange="readColor(this,'update_revenue_title_color_picker');">
								</div>
							</div>
						</div>
						<div class="form-group">
							<label for="update_revenue_paragraph_color">Warna Text Paragraf :</label>
							<small class="text-muted">(Pick a color or input a hex color)</small>
							<div class="form-row">
								<div class="col-2">
									<input class="form-control" type="color" id="update_revenue_paragraph_color_picker"value="#000000" onchange="readColor(this,'update_revenue_paragraph_color');"> 
								</div>
								<div class="col">
									<input class="form-control color-input" type="text" id="update_revenue_paragraph_color" placeholder="#" maxlength="25" required onchange="readColor(this,'update_revenue_paragraph_color_picker');">
								</div>
							</div>
						</div>


						<div class="form-group">
							<label for="update_revenue_button">Ada tombol ? :</label>
							<select class="form-control" name="update_revenue_button" id="update_revenue_button">
								<option value = "0">False</option>
								<option value = "1">True</option>
							</select>
						</div>
						<div class="form-group">
							<div class="toggle-button-status">
								<div class="form-group">
									<label for="update_revenue_button_background_color">Warna Tombol :</label>
									<small class="text-muted">(Pick a color or input a hex color)</small>
									<div class="form-row">
										<div class="col-2">
											<input class="form-control" type="color" id="update_revenue_button_background_color_picker"value="#000000" onchange="readColor(this,'update_revenue_button_background_color');"> 
										</div>
										<div class="col">
											<input class="form-control color-input" type="text" id="update_revenue_button_background_color" placeholder="#" maxlength="25" required onchange="readColor(this,'update_revenue_button_background_color_picker');">
										</div>
									</div>
								</div>
								<div class="form-group">
									<label for="update_revenue_button_font_color">Warna Text Tombol :</label>
									<small class="text-muted">(Pick a color or input a hex color)</small>
									<div class="form-row">
										<div class="col-2">
											<input class="form-control" type="color" id="update_revenue_button_font_color_picker"value="#000000" onchange="readColor(this,'update_revenue_button_font_color');"> 
										</div>
										<div class="col">
											<input class="form-control color-input" type="text" id="update_revenue_button_font_color" placeholder="#" maxlength="25" required onchange="readColor(this,'update_revenue_button_font_color_picker');">
										</div>
									</div>
								</div>
							</div>
						</div>

						

						<div class="form-group">
							<label for="update_revenue_image">Gambar Revenue (Homepage) :</label><input type="file" style="margin-bottom: 15px" name="update_revenue_image" id="update_revenue_image" class="form-control-file update-image" onchange="readURL(this,'imgPreviewRevenueUpdate');"><br>
							<input readonly type="text" name="current_revenue_image" id="current_revenue_image" class="form-control">
							<input readonly hidden type="text" name="current_revenue_image2" id="current_revenue_image2" class="form-control">
							<center><img id="imgPreviewRevenueUpdate" src="" ></center>
							<div class="text-right" style="margin : 5px 0px;"> 
								<button class="btn btn-danger" onclick=" clearInput2('imgPreviewRevenueUpdate','current_revenue_image','update_revenue_image');return false;">Hapus gambar</button> 
							 </div> 


						</div><hr><br>
						<div class="form-group">
							<label for="update_revenue_background_image">Gambar Background (Homepage) :</label><input type="file" style="margin-bottom: 15px" name="update_revenue_background_image" id="update_revenue_background_image" class="form-control-file update-image" onchange="readURL(this,'imgBgPreviewRevenueUpdate');"><br>
							<input readonly type="text" name="current_revenue_background_image" id="current_revenue_background_image" class="form-control">
							<center><img id="imgBgPreviewRevenueUpdate" src="" ></center>


						</div><hr><br>
						<div class="form-group">
							<label for="update_revenue_image_bg_main">Gambar Main Background :</label><input type="file" style="margin-bottom: 15px" name="update_revenue_image_bg_main" id="update_revenue_image_bg_main" class="form-control-file update-image" onchange="readURL(this,'imgBgMainPreviewRevenueUpdate');"><br>
							<input readonly type="text" name="current_revenue_image_bg_main" id="current_revenue_image_bg_main" class="form-control">
							<center><img id="imgBgMainPreviewRevenueUpdate" src="" ></center>


						</div><hr><br>
						<div class="form-group">
							<label for="update_revenue_image_bg_side">Gambar Side Background :</label><input type="file" style="margin-bottom: 15px" name="update_revenue_image_bg_side" id="update_revenue_image_bg_side" class="form-control-file update-image" onchange="readURL(this,'imgBgSidePreviewRevenueUpdate');"><br>
							<input readonly type="text"name="current_revenue_image_bg_side" id="current_revenue_image_bg_side" class="form-control">
							<center><img id="imgBgSidePreviewRevenueUpdate" src="" ></center>


						</div><br>


						<div class="form-group">
							<input type="hidden" name="update_revenue_id" id="update_revenue_id" class="form-control">
						</div>
					</div>	</form>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="UpdateRevenueDetails(id)">Save Changes</button>
					</div>

				</div>
			</div>
		</div>


		<!-- MODAL ADD -->
		<div class="modal fade" id="add_modal_revenue" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<!-- MODAL DIALOG -->
			<div class="modal-dialog modal-lg" role="document">
				<!-- MODAL CONTENT -->
				<div class="modal-content">
					<!-- MODAL HEADER -->
					<div class="modal-header">
						<h4 class="modal-title" id="myModalLabel">Tambah Revenue</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
					</div>
					<!-- MODAL BODY -->
					<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddRevenue">
						<div class="modal-body">
							<div class="form-group">
								<label for="revenue_name">Nama Revenue :</label>
								<input type="text" name="revenue_name" id="revenue_name" placeholder="Enter name of revenue" maxlength="255" required class="form-control" >
							</div>

							<div class="form-group">
								<label for="revenue_info">Info Revenue :</label>
								<div id="revenue_info_box"><textarea name="revenue_info" id="revenue_info" placeholder="Enter revenue information" rows="4" cols="50" required style="resize: none;" class="form-control" ></textarea></div>
							</div>
							<div class="form-group">
								<label for="revenue_url">URL :</label>
								<input type="text" name="revenue_url" id="revenue_url" placeholder="Enter URL of revenue" maxlength="255" required class="form-control" >
							</div>

							<div class="form-group">
								<label for="revenue_status">Status :</label>
								<select class="form-control" name="revenue_status" id="revenue_status">
									<option value = "0">Tidak Aktif</option>
									<option value = "1">Aktif</option>
								</select>
							</div>
							<div class="form-group">
								<label for="revenue_active_date">Active Date :</label>
								<input type="date" name="revenue_active_date" id="revenue_active_date" value="<?php echo date("Y-m-d"); ?>" class="form-control" >
							</div>
							<div class="form-group">
								<label for="revenue_expire_date">Expire Date :</label>
								<input type="date" name="revenue_expire_date" id="revenue_expire_date" value="<?php echo date("Y-m-d"); ?>" class="form-control" >
							</div>
							<br>
							<h5 class="modal-title">Detail data</h5>
							<hr><hr>
							<div class="form-group">
								<label for="revenue_title_color">Warna Text Judul/Title : </label>
								<small class="text-muted">
									(Pick a color or input a hex color)
								</small>
								<div class="form-row">
									<div class="col-2">
										<input class="form-control" type="color" id="revenue_title_color_picker"value="#000000" onchange="readColor(this,'revenue_title_color');"> 
									</div>
									<div class="col">
										<input class="form-control color-input" type="text" id="revenue_title_color" placeholder="#" maxlength="25" required onchange="readColor(this,'revenue_title_color_picker');">
									</div>
								</div>
							</div>

							<div class="form-group">
								<label for="revenue_paragraph_color">Warna Text Paragraf :</label>
								<small class="text-muted">(Pick a color or input a hex color)</small>
								<div class="form-row">
									<div class="col-2">
										<input class="form-control" type="color" id="revenue_paragraph_color_picker"value="#000000" onchange="readColor(this,'revenue_paragraph_color');"> 
									</div>
									<div class="col">
										<input class="form-control color-input" type="text" id="revenue_paragraph_color" placeholder="#" maxlength="25" required onchange="readColor(this,'revenue_paragraph_color_picker');">
									</div>
								</div>
							</div>

							<div class="form-group">
								<label for="revenue_button">Ada tombol ? :</label>
								<select class="form-control" name="revenue_button" id="revenue_button">
									<option hidden value = "-1"></option>
									<option value = "0">False</option>
									<option value = "1">True</option>
								</select>
							</div>

							<div class="form-group toggle-button-status" style="display: none;">
								<div class="form-group">
									<label for="revenue_button_background_color">Warna Tombol :</label>
									<small class="text-muted">(Pick a color or input a hex color)</small>
									<div class="form-row">
										<div class="col-2">
											<input class="form-control " type="color" id="revenue_button_background_color_picker"value="#000000" onchange="readColor(this,'revenue_button_background_color');"> 
										</div>
										<div class="col">
											<input class="form-control color-input" type="text" id="revenue_button_background_color" placeholder="#" maxlength="25" required onchange="readColor(this,'revenue_button_background_color_picker');">
										</div>
									</div>
								</div>

								<div class="form-group">
									<label for="revenue_font_button_color">Warna Text Tombol :</label>
									<small class="text-muted">(Pick a color or input a hex color)</small>
									<div class="form-row">
										<div class="col-2">
											<input class="form-control" type="color" id="revenue_button_font_color_picker"value="#000000" onchange="readColor(this,'revenue_button_font_color');"> 
										</div>
										<div class="col">
											<input class="form-control color-input" type="text" id="revenue_button_font_color" placeholder="#" maxlength="25" required onchange="readColor(this,'revenue_button_font_color_picker');">
										</div>
									</div>
								</div>

							</div>

							<div class="form-group">
								<label for="revenue_image">Gambar Revenue (Homepage) :</label>
								<input type="file" style="margin-bottom: 15px" name="revenue_image" class="form-control-file add-image" id="revenue_image" onchange="readURL(this,'imgPreviewRevenueAdd');"><br>
								<center><img id="imgPreviewRevenueAdd" src="" style="max-height:460px;max-width:460px;height:auto;width:auto;"></center>
							</div>
							<hr><br>

							<div class="form-group">
								<label for="revenue_background_image">Gambar Background (Homepage) :</label>
								<div class="revenue_image_box">
									<input type="file" style="margin-bottom: 15px" name="revenue_background_image" class="form-control-file add-image" id="revenue_background_image" onchange="readURL(this,'imgBgPreviewRevenueAdd');">
								</div>
								<br>
								<center><img id="imgBgPreviewRevenueAdd" src="" ></center>
							</div>
							<hr><br>

							<div class="form-group">
								<label for="revenue_image_bg_main">Gambar Main Background :</label>
								<div class="revenue_image_box">
									<input type="file" style="margin-bottom: 15px" name="revenue_image_bg_main" id="revenue_image_bg_main" class="form-control-file add-image" onchange="readURL(this,'imgBgMainPreviewRevenueAdd');">
								</div>
								<br>
								<center><img id="imgBgMainPreviewRevenueAdd" src="" ></center>
							</div><hr><br>

							<div class="form-group">
								<label for="revenue_image_bg_side">Gambar Side Background :</label>
								<div class="revenue_image_box">
									<input type="file" style="margin-bottom: 15px" name="revenue_image_bg_side" id="revenue_image_bg_side" class="form-control-file add-image" onchange="readURL(this,'imgBgSidePreviewRevenueAdd');">
								</div>
								<br>
								<center><img id="imgBgSidePreviewRevenueAdd" src="" ></center>


							</div><br>
							<div class="form-group">
								<input type="hidden" name="revenue_user_create_date" id="revenue_user_create_date" value="<?php echo date("Y-m-d"); ?>" class="form-control">
								<input type="hidden" name="revenue_user_update_date" id="revenue_user_update_date" value="<?php echo date("Y-m-d"); ?>" class="form-control">
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-primary" onclick="AddRecordRevenue()">Submit</button>
						</div>
					</form>
				</div>
			</div>
		</div>


		<script type="text/javascript">
			$(document).ready(function()
			{ 
				CKEDITOR.replace('revenue_info', {
					uiColor: '#9AB8F3',
				});
				CKEDITOR.replace('update_revenue_info', {
					uiColor: '#9AB8F3',
				});
				CKEDITOR.replace('view_revenue_info', {
				});


				$(".add-image").filestyle({text: 'Unggah Gambar'});
				$(".update-image").filestyle({text: 'Ubah Gambar'});

			});



			$('.color-input').on('keydown keyup change',function(e){
				var val_color = $(this).val();

				if((val_color.match(/#/g)||[]).length != 1)
				{
					var newVal = $(this).val().replace(/#/g,'');
					$(this).val('#'+newVal);
				}

			});


		</script>
