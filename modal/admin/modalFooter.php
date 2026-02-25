<div class="modals">
	<div class="modal fade" id="sort_modal_footer" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-name" id="myModalLabel">Footer Data Order</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<div class="modal-body">
					<!-- RECORD TABLE -->
					<small class="text-muted">
						(Click & Drag table row to arrange the order)
					</small>
					<div id="table_footer_order"></div>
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
	<div class="modal fade" id="view_modal_footer" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-name" id="myModalLabel">Detail Data Footer</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewFooter">
					<div class="modal-body">
						<!-- SETUP -->
						
						
						<div class="form-group">
							<label>Nama Footer :</label>
							<label name="view_footer_name" id="view_footer_name" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Kategori :</label>
							<label name="view_footer_category" id="view_footer_category" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_footer_url">URL :</label>
							<!-- <label name="view_footer_url" id="view_footer_url" class="form-control"></label> -->
							<textarea disabled name="view_footer_url" id="view_footer_url" rows="4" cols="50" style="resize: none;" class="form-control"></textarea>
						</div>
						<div class="form-group" id="view_footer_image_box">
							<label for="view_footer_image">Gambar :</label><br>
							<center><img id="imgPreviewFooterView" src="" height:auto;width:auto;"></center>
							<label name="view_footer_image" id="view_footer_image" class="form-control"></label>
						</div>
<!-- 						<div class="form-group">
							<label for="view_footer_active_date">Active Date : </label>
							<label name="view_footer_active_date" id="view_footer_active_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_footer_expire_date">Expire Date : </label>
							<label name="view_footer_expire_date" id="view_footer_expire_date" class="form-control"></label>
						</div>-->
						<div class="form-group">
							<label for="view_footer_status">Status : </label>
							<label name="view_footer_status" id="view_footer_status" class="form-control"></label>
						</div> 
						<div class="form-group">
							<label for="view_footer_user_create">User Create : </label>
							<label name="view_footer_user_create" id="view_footer_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_footer_user_create_date">User Create Date : </label>
							<label name="view_footer_user_create_date" id="view_footer_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_footer_user_update">User Update : </label>
							<label name="view_footer_user_update" id="view_footer_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_footer_user_update_date">User Update Date : </label>
							<label name="view_footer_user_update_date" id="view_footer_user_update_date" class="form-control"></label>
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
	<div class="modal fade" id="update_modal_footer" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-name" id="myModalLabel">Update Footer</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="POST" id="modalFormUpdateFooter">
					<div class="modal-body">

						<div class="form-group">
							<label for="update_footer_name">Nama Footer :</label>
							<input type="text" name="update_footer_name" id="update_footer_name" placeholder="Masukkan nama footer" maxlength="255" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_footer_category">Kategori :</label>
							<select hidden class="form-control" name="update_footer_category" id="update_footer_category">
								<option value = "app">App</option>
								<option value = "social">Social Media</option>
								<option value = "support">Support</option>
							</select>
							<label name="current_footer_category" id="current_footer_category" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="update_footer_url">URL :</label>
							<!-- <input type="text" name="update_footer_url" id="update_footer_url" placeholder="Enter url of footer" maxlength="25" required class="form-control" > -->
							<textarea name="update_footer_url" id="update_footer_url" placeholder="Masukkan URL" rows="4" cols="50" required style="resize: none;" class="form-control" ></textarea>
						</div>
						<div class="form-group" id="update_footer_image_box">
							<label for="update_footer_image">Gambar :</label>
							<input  type="file" style="margin-bottom: 15px" name="update_footer_image" id="update_footer_image" class="form-control-file update-image" onchange="readURL(this,'imgPreviewFooterUpdate');"><br>
							<!-- <button class="btn btn-default" style="float: right;" onclick="document.getElementById('update_footer_image').click();return false;" />Ubah gambar</button> <br><br> -->
							<input type="text" hidden name="current_footer_image" id="current_footer_image" class="form-control"></input>

							<center><img id="imgPreviewFooterUpdate" src="" ></center>
						</div>
						<div class="form-group">
							<input type="hidden" name="update_footer_id" id="update_footer_id" class="form-control">
						</div>
						<hr><hr>
						<div class="form-group">
							<label for="update_footer_status">Status :</label>
							<select class="form-control" name="update_footer_status" id="update_footer_status">
								<option value = "0">Tidak Aktif</option>
								<option value = "1">Aktif</option>
							</select>
						</div>
						<!-- 
						<div class="form-group">
							<label for="update_footer_active_date">Active Date :</label>
							<input type="date" name="update_footer_active_date" id="update_footer_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
						</div>
						<div class="form-group">
							<label for="update_footer_expire_date">Expire Date :</label>
							<input type="date" name="update_footer_expire_date" id="update_footer_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
						</div>

					-->
				</div>	</form>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
					<button type="button" class="btn btn-primary" onclick="UpdateFooterDetails(id)">Save Changes</button>
				</div>

			</div>
		</div>
	</div>


	<!-- MODAL ADD -->
	<div class="modal fade" id="add_modal_footer" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-name" id="myModalLabel">Add Footer</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddFooter">
					<div class="modal-body" id="bodyModal">
						<div class="form-group">
							<label for="footer_name">Nama Footer :</label>
							<input type="text" name="footer_name" id="footer_name" placeholder="Masukkan nama footer" maxlength="255" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="footer_category">Kategori :</label>
							<select class="form-control" name="footer_category" id="footer_category">
								<option value = "app">App</option>
								<option value = "social">Social Media</option>
								<option value = "support">Support</option>
							</select>
						</div>
						<div class="form-group">
							<label for="footer_url">URL :</label>
							<!-- 								<input type="text" name="footer_url" id="footer_url" placeholder="Enter url of footer" maxlength="255" required class="form-control" > -->
							<textarea name="footer_url" id="footer_url" rows="4" cols="50" style="resize: none;" placeholder="Masukkan URL" maxlength="255" required class="form-control"></textarea>
						</div>
						<div class="form-group" id="footer_image_box">
							<label for="footer_image">Gambar :</label>
							<input type="file" style="margin-bottom: 15px" name="footer_image" class="form-control-file add-image" id="footer_image" onchange="readURL(this,'imgPreviewFooterAdd');">
							<!-- 							
<input type="file" disabled style="margin-bottom: 15px" name="footer_image" class="form-control-file add-image" id="footer_image_support" onchange="readURL(this,'imgPreviewFooterAdd');"><br>
 -->							<br>
							<center><img id="imgPreviewFooterAdd" src="" style="max-height:460px;max-width:460px;height:auto;width:auto;"></center>
						</div>
						<div class="form-group">
							<label for="footer_status">Status :</label>
							<select class="form-control" name="footer_status" id="footer_status">
								<option value = "0">Tidak Aktif</option>
								<option value = "1">Aktif</option>
							</select>
						</div>
							<!-- <div class="form-group">
								<label for="footer_active_date">Active Date :</label>
								<input type="date" name="footer_active_date" id="footer_active_date" value="<?php echo date("Y-m-d"); ?>" class="form-control" >
							</div>
							<div class="form-group">
								<label for="footer_expire_date">Expire Date :</label>
								<input type="date" name="footer_expire_date" id="footer_expire_date" value="<?php echo date("Y-m-d"); ?>" class="form-control" >
							</div>	 -->
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-primary" onclick="AddRecordFooter()">Submit</button>
						</div>
					</form>
				</div>
			</div>
		</div>


		<script type="text/javascript">
		
		$(document).ready(function(){
			$(".add-image").filestyle({text: 'Unggah Gambar'});
			$(".update-image").filestyle({text: 'Ubah Gambar'});
		}); 
	
			$('.color-input').on('keydown keyup change',function(e){
				var val_color = $(this).val();
				if(val_color.charAt(0) != '#'){
					var newVal = $(this).val().replace(/[^0-9a-f]/g,'');
					$(this).val('#'+newVal);
				}
			});

			$('#update_modal_footer').on('hidden.bs.modal', function () {
				clearRecordsFooter();
			})

			$('#view_modal_footer').on('hidden.bs.modal', function () {
				clearRecordsFooter();

			})

			$('#sort_modal_footer').on('hidden.bs.modal', function () {
				readRecordsFooter();

			})



		</script>