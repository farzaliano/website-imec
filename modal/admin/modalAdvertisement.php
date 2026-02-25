<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_advertisement" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Data Iklan I-MEC</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewAdvertisement">
					<div class="modal-body">
						<div class="form-group">
							<label>Nama :</label>
							<label name="view_ads_title" id="view_ads_title" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_ads_link">Link Tujuan :</label>
							<label name="view_ads_link" id="view_ads_link" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_ads_image">Gambar :</label><br>
							<center><img id="imgPreviewAdvertisementView" src="" height:auto;width:auto;></center>
							<label name="view_ads_image" id="view_ads_image" class="form-control"></label>
						</div>
						<hr>
						<div class="form-group">	
							<label for="view_advertisement_user_update">User Update : </label>
							<label name="view_advertisement_user_update" id="view_advertisement_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_advertisement_user_update_date">User Update Date : </label>
							<label name="view_advertisement_user_update_date" id="view_advertisement_user_update_date" class="form-control"></label>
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
	<div class="modal fade" id="update_modal_advertisement" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Update Iklan I-MEC</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="POST" id="modalFormUpdateAdvertisement">
					<div class="modal-body">
						<div class="form-group">
							<label for="update_ads_title">Nama :</label>
							<input type="text" name="update_ads_title" id="update_ads_title" placeholder="Enter name of advertisement" maxlength="25" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_ads_link">Link Tujuan :</label>
							<input type="text" name="update_ads_link" id="update_ads_link" placeholder="Enter link of advertisement" maxlength="255" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_ads_image">Gambar :</label>
							<br>
							<div id="current_ads_image_box" class="p-2" style="background-color: lightgrey">
								<label for="current_ads_image">Gambar yang digunakan saat ini :</label>
								<label name="current_ads_image" id="current_ads_image" class="form-control"></label>
								<input hidden readonly name="current_ads_image2" id="current_ads_image2" class="form-control">
								<center><img id="current_ads_image_img" src="" ></center>
							</div>
							<center><img id="update_ads_image_img" src="" ></center>
							<input style="display:none;" type="file" style="margin-bottom: 15px" name="update_ads_image" id="update_ads_image" class="form-control-file update-image"  onclick="var conf = confirm('Yakin ingin mengubah gambar ?'); if (conf == true) { $('#current_ads_image_box').hide(); $('#update_ads_image_img').attr('src', ''); } else { return false; }" onchange="readURL(this,'update_ads_image_img');">
							<div class="float-right" style="margin : 5px 0px;">
							</div>
						</div>
						<div class="form-group">
							<input type="hidden" name="update_ads_id" id="update_ads_id" class="form-control">
						</div>

					</div>	</form>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="UpdateAdvertisementDetails(id)">Save Changes</button>
					</div>

				</div>
			</div>
		</div>


		<!-- MODAL ADD -->
		<div class="modal fade" id="add_modal_advertisement" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<!-- MODAL DIALOG -->
			<div class="modal-dialog" role="document">
				<!-- MODAL CONTENT -->
				<div class="modal-content">
					<!-- MODAL HEADER -->
					<div class="modal-header">
						<h4 class="modal-title" id="myModalLabel">Add Advertisement</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
					</div>
					<!-- MODAL BODY -->
					<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddAdvertisement">
						<div class="modal-body" id="bodyModal">
							<div class="form-group">
								<label for="ads_title">advertisement title :</label>
								<input type="text" name="ads_title" id="ads_title" placeholder="Enter name of advertisement" maxlength="255" required class="form-control" >
							</div>

							<div class="form-group">
								<label for="ads_link">advertisement link :</label>
								<input type="text" name="ads_link" id="ads_link" placeholder="Enter link of advertisement" maxlength="255" required class="form-control" >
							</div>
							<div class="form-group">
								<label for="ads_image">advertisement image :</label>
								<input type="file" style="margin-bottom: 15px" name="ads_image" class="form-control-file" id="ads_image" onchange="readURL(this,'imgPreviewAdvertisementAdd');"><br>
								<center><img id="imgPreviewAdvertisementAdd" src="" style="max-height:460px;max-width:460px;height:auto;width:auto;"></center>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-primary" onclick="AddRecordAdvertisement()">Submit</button>
						</div>
					</form>
				</div>
			</div>
		</div>


		<script type="text/javascript">
			$(document).ready(function()
			{ 
		// $(".add-image").filestyle({text: 'Unggah Gambar'});
		$(".update-image").filestyle({text: 'Ubah Gambar'});
	});
</script>