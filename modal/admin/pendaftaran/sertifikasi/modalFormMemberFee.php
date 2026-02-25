<?php 
session_start();
include '../../../../function/query.php';
include '../../../../function/dbc.php';

// LOGIN CHECK
if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../admin/login.php");
	exit;
}


?>


<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_formMemberFee" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewFormMemberFee">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>Nilai Harga :</label>
							<label name="view_formMemberFee_value" id="view_formMemberFee_value" class="form-control"></label>
						</div>

						
					<!-- 	<hr class="my-5">
						<h5 class="modal-title">Detail data</h5>
						<hr>
						<div class="form-group">
							<label>User Create : </label>
							<label name="view_formMemberFee_user_create" id="view_formMemberFee_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>User Create Date : </label>
							<label name="view_formMemberFee_user_create_date" id="view_formMemberFee_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label>User Update : </label>
							<label name="view_formMemberFee_user_update" id="view_formMemberFee_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label>User Update Date : </label>
							<label name="view_formMemberFee_user_update_date" id="view_formMemberFee_user_update_date" class="form-control"></label>
						</div>
					-->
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
<div class="modal fade" id="update_modal_formMemberFee" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Member Fee</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateFormMemberFee">
				<div class="modal-body">
					<!-- <div class="form-group">
						<label for="update_formMemberFee_value">Nama 'Nilai Harga' :</label>
						<input type="text" name="update_formMemberFee_value" id="update_formMemberFee_value" placeholder="Masukkan nilai harga" maxlength="150" required class="form-control" >
					</div>	 -->
					<div class="form-group">
						<label for="update_formMemberFee_value">Nilai Harga :</label>
						<input type="number"  min="0" name="update_formMemberFee_value" id="update_formMemberFee_value" onkeydown="javascript: if(!((event.keyCode > 95 && event.keyCode < 106) || (event.keyCode > 47 && event.keyCode < 58) || event.keyCode == 8)) {return false }; " placeholder="Masukkan nilai member fee" maxlength="15" required class="form-control" >
					</div>
					<div class="form-group">
						<input type="hidden" name="update_formMemberFee_id" id="update_formMemberFee_id" class="form-control">
					</div>
				</div>
			</form>	
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateFormMemberFeeDetails()">Save Changes</button>
			</div>

		</div>
	</div>
</div>



<script type="text/javascript">

	$("#update_formMemberFee_value").keypress(function (e) {
		var inputValueLength = this.value.length + 1;
		if(13 < inputValueLength) {
			return false;
		}
	});

	$("#update_formMemberFee_value").change(function (e) {
		var inputValueLength = this.value.length + 1;
		if(13 < inputValueLength) {
			return false;
		}
	});
</script>