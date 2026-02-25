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

$membership_data = query("SELECT membership_id, membership_name FROM membership ORDER BY position");

?>


<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_accountInformationAccess" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Hak Akses Tipe Membership</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewAccountInformationAccess">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">Detail Data</h3> -->
						<div class="form-group mt-3">
							<h5>Tipe Membership :</h5>
							<h3 class="" name="view_account_information_access_membership_name" id="view_account_information_access_membership_name"></h3>
						</div>
						<div class="my-5"></div>
						<div class="form-group">
							<label class="checkbox mr-5"><input onclick="return false;" id="view_account_information_access_daftar_jadwal_ujian" class="mr-2" type="checkbox" value="">Individual Timetable</label>
						</div>
						<div class="form-group">
							<label class="checkbox mr-5"><input onclick="return false;" id="view_account_information_access_exam_schedule" class="mr-2" type="checkbox" value="">Exam Timetable</label>
						</div>		
						<div class="form-group">
							<label class="checkbox mr-5"><input onclick="return false;" id="view_account_information_access_appointment_detail" class="mr-2" type="checkbox" value="">Appointment Details</label>
						</div>
						<div class="form-group">
							<label class="checkbox mr-5"><input onclick="return false;" id="view_account_information_access_exam_reports" class="mr-2" type="checkbox" value="">Examiner Materials</label>
						</div>
						<div class="form-group">
							<label class="checkbox mr-5"><input onclick="return false;" id="view_account_information_access_exam_result" class="mr-2" type="checkbox" value="">Exam Result</label>
						</div>
						<div class="form-group">
							<label class="checkbox mr-5"><input onclick="return false;" id="view_account_information_access_voucher" class="mr-2" type="checkbox" value="">Voucher</label>
						</div>
						<div class="form-group">
							<label class="checkbox mr-5"><input onclick="return false;" id="view_account_information_access_reward_points" class="mr-2" type="checkbox" value="">Reward Points</label>
						</div>		
						<div class="form-group">
							<label class="checkbox mr-5"><input onclick="return false;" id="view_account_information_access_ubah_data_akun" class="mr-2" type="checkbox" value="">Update Data Akun</label>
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
<div class="modal fade" id="update_modal_accountInformationAccess" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Hak Akses Tipe Membership</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateAccountInformationAccess">
				<div class="modal-body">
					<div class="form-group mt-3">
						<h5>Tipe Membership :</h5>
						<h3 class="" name="update_account_information_access_membership_name" id="update_account_information_access_membership_name"></h3>
					</div>
					<div class="my-5"></div>
					<div class="form-group">
						<label class="checkbox mr-5"><input id="update_account_information_access_daftar_jadwal_ujian" class="mr-2" type="checkbox" value="">Individual Timetable</label>
					</div>
					<div class="form-group">
						<label class="checkbox mr-5"><input id="update_account_information_access_exam_schedule" class="mr-2" type="checkbox" value="">Exam Timetable</label>
					</div>		
					<div class="form-group">
						<label class="checkbox mr-5"><input id="update_account_information_access_appointment_detail" class="mr-2" type="checkbox" value="">Appointment Details</label>
					</div>
					<div class="form-group">
						<label class="checkbox mr-5"><input id="update_account_information_access_exam_reports" class="mr-2" type="checkbox" value="">Examiner Materials</label>
					</div>
					<div class="form-group">
						<label class="checkbox mr-5"><input id="update_account_information_access_exam_result" class="mr-2" type="checkbox" value="">Exam Result</label>
					</div>
					<div class="form-group">
						<label class="checkbox mr-5"><input id="update_account_information_access_voucher" class="mr-2" type="checkbox" value="">Voucher</label>
					</div>
					<div class="form-group">
						<label class="checkbox mr-5"><input id="update_account_information_access_reward_points" class="mr-2" type="checkbox" value="">Reward Points</label>
					</div>		
					<div class="form-group">
						<label class="checkbox mr-5"><input id="update_account_information_access_ubah_data_akun" class="mr-2" type="checkbox" value="">Update Data Akun</label>
					</div>
					<div class="form-group">
						<input type="hidden" name="update_account_information_access_id" id="update_account_information_access_id" class="form-control">
					</div>
				</div>
			</form>	
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateAccountInformationAccessDetails(id)">Save Changes</button>
			</div>

		</div>
	</div>
</div>


<script type="text/javascript">
	$(document).ready(function()
	{ 


	});

</script>



