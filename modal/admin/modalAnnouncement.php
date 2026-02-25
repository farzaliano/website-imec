<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_announcement" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Data Announcement</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewAnnouncement">
					<div class="modal-body">
						<div class="form-group">
							<label>Nama :</label>
							<label name="view_announcement_title" id="view_announcement_title" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_announcement_link">Link Tujuan :</label>
							<label name="view_announcement_link" id="view_announcement_link" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_announcement_image">Gambar :</label><br>
							<center><img id="imgPreviewAnnouncementView" src="" height:auto;width:auto;></center>
							<label name="view_announcement_image" id="view_announcement_image" class="form-control"></label>
						</div>
						<hr>
						<div class="form-group">	
							<label for="view_announcement_user_update">User Update : </label>
							<label name="view_announcement_user_update" id="view_announcement_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_announcement_user_update_date">User Update Date : </label>
							<label name="view_announcement_user_update_date" id="view_announcement_user_update_date" class="form-control"></label>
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
	<div class="modal fade" id="update_modal_announcement" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Update Announcement</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="POST" id="modalFormUpdateAnnouncement">
					<div class="modal-body">
						<div class="form-group">
							<label for="update_announcement_title">Nama :</label>
							<input type="text" name="update_announcement_title" id="update_announcement_title" placeholder="Enter name of announcement" maxlength="25" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_announcement_link">Link Tujuan :</label>
							<input type="text" name="update_announcement_link" id="update_announcement_link" placeholder="Enter link of announcement" maxlength="25" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_announcement_image">Gambar :</label>
							<br>
							<div id="current_announcement_image_box" class="p-2" style="background-color: lightgrey">
								<label for="current_announcement_image">Gambar yang digunakan saat ini :</label>
								<label name="current_announcement_image" id="current_announcement_image" class="form-control"></label>
								<input hidden readonly name="current_announcement_image2" id="current_announcement_image2" class="form-control">
								<center><img id="current_announcement_image_img" src="" ></center>
							</div>
							<center><img id="update_announcement_image_img" src="" ></center>
							<input style="display:none;" type="file" style="margin-bottom: 15px" name="update_announcement_image" id="update_announcement_image" class="form-control-file update-image"  onclick="var conf = confirm('Yakin ingin mengubah gambar ?'); if (conf == true) { $('#current_announcement_image_box').hide(); $('#update_announcement_image_img').attr('src', ''); } else { return false; }" onchange="readURL(this,'update_announcement_image_img');">
							<div class="float-right" style="margin : 5px 0px;">
							</div>
						</div>
						<div class="form-group">
							<input type="hidden" name="update_announcement_id" id="update_announcement_id" class="form-control">
						</div>

					</div>	</form>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="UpdateAnnouncementDetails(id)">Save Changes</button>
					</div>

				</div>
			</div>
		</div>


		<!-- MODAL ADD -->
		<div class="modal fade" id="add_modal_announcement" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<!-- MODAL DIALOG -->
			<div class="modal-dialog" role="document">
				<!-- MODAL CONTENT -->
				<div class="modal-content">
					<!-- MODAL HEADER -->
					<div class="modal-header">
						<h4 class="modal-title" id="myModalLabel">Add Announcement</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
					</div>
					<!-- MODAL BODY -->
					<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddAnnouncement">
						<div class="modal-body" id="bodyModal">
							<div class="form-group">
								<label for="announcement_title">nnouncement title :</label>
								<input type="text" name="announcement_title" id="announcement_title" placeholder="Enter name of announcement" maxlength="255" required class="form-control" >
							</div>

							<div class="form-group">
								<label for="announcement_link">announcement link :</label>
								<input type="text" name="announcement_link" id="announcement_link" placeholder="Enter link of announcement" maxlength="255" required class="form-control" >
							</div>
							<div class="form-group">
								<label for="announcement_image">announcement image :</label>
								<input type="file" style="margin-bottom: 15px" name="announcement_image" class="form-control-file" id="announcement_image" onchange="readURL(this,'imgPreviewannouncementAdd');"><br>
								<center><img id="imgPreviewAnnouncementAdd" src="" style="max-height:460px;max-width:460px;height:auto;width:auto;"></center>
							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-primary" onclick="AddRecordAnnouncement()">Submit</button>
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