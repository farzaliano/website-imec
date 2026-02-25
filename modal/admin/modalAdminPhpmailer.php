<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_adminPhpmailer" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Email Admin</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewAdminPhpmailer">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>Email :</label>
							<label name="view_adminPhpmailer_email" id="view_adminPhpmailer_email" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Email Penerima :</label>
							<label name="view_adminPhpmailer_email_receive" id="view_adminPhpmailer_email_receive" class="form-control"></label>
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
<div class="modal fade" id="update_modal_adminPhpmailer" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Data Email Admin</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateAdminPhpmailer">
				<div class="modal-body">
					<div class="form-group">
						<label for="update_adminPhpmailer_email">Email :</label>
						<input type="email" name="update_adminPhpmailer_email" id="update_adminPhpmailer_email" placeholder="Masukkan alamat email" maxlength="255" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_adminPhpmailer_password">Pasword :</label>
						<input type="password" name="update_adminPhpmailer_password" id="update_adminPhpmailer_password" placeholder="Masukkan password" maxlength="150" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_adminPhpmailer_email_receive">Email Penerima :</label>
						<input type="email" name="update_adminPhpmailer_email_receive" id="update_adminPhpmailer_email_receive" placeholder="Masukkan alamat email penerima" maxlength="255" required class="form-control" >
					</div>
					<hr class="my-5">
					<div class="form-group">
						<input type="hidden" name="update_adminPhpmailer_id" id="update_adminPhpmailer_id" class="form-control">
					</div>
				</div>
				
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
					<button type="button" class="btn btn-primary" onclick="UpdateAdminPhpmailerDetails(id)">Save Changes</button>
				</div>
			</form>
		</div>
	</div>
</div>


