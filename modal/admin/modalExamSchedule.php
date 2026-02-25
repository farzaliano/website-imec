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

?>
<div class="modals">
	<div class="modal fade" id="sort_modal_examSchedule" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Data Order</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<div class="modal-body">
					<!-- RECORD TABLE -->
					<small class="text-muted">
						(Click & Drag table row to arrange the order)
					</small>
					<div id="table_examSchedule_order"></div>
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
	<div class="modal fade" id="view_modal_examSchedule" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Jadwal Ujian</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewExamSchedule">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<!-- <br> -->
						<div class="form-group">
							<label>Nama Jadwal :</label>
							<label name="view_exam_schedule_name" id="view_exam_schedule_name" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Tanggal Mulai :</label>
							<label name="view_exam_schedule_start_date" id="view_exam_schedule_start_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Tanggal Akhir :</label>
							<label name="view_exam_schedule_end_date" id="view_exam_schedule_end_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>User Create : </label>
							<label name="view_exam_schedule_user_create" id="view_exam_schedule_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>User Create Date : </label>
							<label name="view_exam_schedule_user_create_date" id="view_exam_schedule_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label>User Update : </label>
							<label name="view_exam_schedule_user_update" id="view_exam_schedule_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label>User Update Date : </label>
							<label name="view_exam_schedule_user_update_date" id="view_exam_schedule_user_update_date" class="form-control"></label>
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
<div class="modal fade" id="update_modal_examSchedule" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Data Jadwal Ujian</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateExamSchedule">
				<div class="modal-body">
					<div class="form-group">
						<label for="update_exam_schedule_name">Nama Jadwal :</label>
						<input type="text" name="update_exam_schedule_name" id="update_exam_schedule_name" placeholder="Masukkan nama jadwal" maxlength="255" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_exam_schedule_start_date">Tanggal Mulai :</label>
						<input type="datetime-local" name="update_exam_schedule_start_date" id="update_exam_schedule_start_date"  class="form-control">
					</div>
					<div class="form-group">
						<label for="update_exam_schedule_end_date">Tanggal Akhir :</label>
						<input type="datetime-local" name="update_exam_schedule_end_date" id="update_exam_schedule_end_date" class="form-control">
					</div>
					<div class="form-group">
						<input type="hidden" name="update_exam_schedule_id" id="update_exam_schedule_id" class="form-control">
					</div>
				</div>
			</form>	
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateExamScheduleDetails()">Save Changes</button>
			</div>

		</div>
	</div>
</div>


<!-- MODAL ADD -->
<div class="modal fade" id="add_modal_examSchedule" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah Data Jadwal Ujian</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddExamSchedule">
				<div class="modal-body">
					<div class="form-group">
						<label for="exam_schedule_name">Nama Jadwal :</label>
						<input type="text" name="exam_schedule_name" id="exam_schedule_name" placeholder="Masukkan nama jadwal" maxlength="255" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="exam_schedule_start_date">Tanggal Mulai :</label>
						<input type="datetime-local" name="exam_schedule_start_date" id="exam_schedule_start_date"class="form-control">
					</div>
					<div class="form-group">
						<label for="exam_schedule_end_date">Tanggal Akhir :</label>
						<input type="datetime-local" name="exam_schedule_end_date" id="exam_schedule_end_date" class="form-control">
					</div>
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
					<!-- <button type="submit" value="Submit">Submit</button> -->
					<button type="button" class="btn btn-primary" onclick="AddRecordExamSchedule()">Submit</button>
				</div>
			</form>
		</div>
	</div>
</div>

