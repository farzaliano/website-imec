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


<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_member_exam_result" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Exam Result / Timetable</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewMemberExamResult">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>Tanggal :</label>
							<label name="view_member_exam_result_date" id="view_member_exam_result_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Pendaftar/Penanggung Jawab :</label>
							<label name="view_member_exam_result_applicant" id="view_member_exam_result_applicant" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>File PDF :</label>
							<label name="view_member_exam_result_file" id="view_member_exam_result_file" class="form-control"></label>
						</div>
						
						<hr class="my-5">
						<div class="form-group">
							<label for="view_member_exam_result_user_create">User Create : </label>
							<label name="view_member_exam_result_user_create" id="view_member_exam_result_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_member_exam_result_user_create_date">User Create Date : </label>
							<label name="view_member_exam_result_user_create_date" id="view_member_exam_result_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_member_exam_result_user_update">User Update : </label>
							<label name="view_member_exam_result_user_update" id="view_member_exam_result_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_member_exam_result_user_update_date">User Update Date : </label>
							<label name="view_member_exam_result_user_update_date" id="view_member_exam_result_user_update_date" class="form-control"></label>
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
<div class="modal fade" id="update_modal_member_exam_result" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Exam Result / Timetable</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateMemberExamResult">
				<div class="modal-body">

					<div class="form-group">
						<label for="update_member_exam_result_date">Tanggal :</label>
						<input type="date" name="update_member_exam_result_date" id="update_member_exam_result_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="update_member_exam_result_applicant">Pendaftar/Penanggung Jawab :</label>
						<select class="form-control file-select" name="update_member_exam_result_applicant" id="update_member_exam_result_applicant">
							<option hidden value = "">-- Pilih Pendaftar/Penanggung Jawab --</option>
							<!-- <option value = "">-- (no file) --</option> -->
							<?php 
							$sql = "SELECT applicant_id, nama FROM applicant WHERE applicant_status = '1' ORDER BY nama";
							$result = mysqli_query($dbconn,$sql);
							$resultCheck = mysqli_num_rows($result);

							if($resultCheck>0){
								while($row = mysqli_fetch_assoc($result)){ ?>
									<option value="<?php echo $row["applicant_id"]; ?>"><?php echo $row["nama"]; ?> </option>
									<?php  
								}
							}
							?>
						</select>
					</div>
					<div class="form-group">
						<label for="update_member_exam_result_file">File PDF :</label>
						<!-- <input type="file" style="margin-bottom: 15px" name="update_syllabusDiploma_detail_3_file" id="update_syllabusDiploma_detail_3_file" class="form-control-file"><br> -->
						<select class="form-control file-select" name="update_member_exam_result_file" id="update_member_exam_result_file">
							<option hidden value = "">-- Pilih FILE --</option>
							<!-- <option value = "">-- (no file) --</option> -->
							<?php 
							$sql = "select file_id, file_name from file where file_category = 'hasil ujian' order by file_name";
							$result = mysqli_query($dbconn,$sql);
							$resultCheck = mysqli_num_rows($result);

							if($resultCheck>0){
								while($row = mysqli_fetch_assoc($result)){ ?>
									<option value="<?php echo $row["file_id"]; ?>"><?php echo $row["file_name"]; ?> </option>
									<?php  
								}
							}
							?>
						</select>

					</div>
			</form>

			<div class="form-group">
				<input type="hidden" name="update_member_exam_result_id" id="update_member_exam_result_id" class="form-control">
			</div>
		</div>	
		<div class="modal-footer">
			<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
			<button type="button" class="btn btn-primary" onclick="UpdateMemberExamResultDetails(id)">Save Changes</button>
		</div>

	</div>
</div>
</div>


<!-- MODAL ADD -->
<div class="modal fade" id="add_modal_member_exam_result" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah Exam Result / Timetable</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddMemberExamResult">
				<div class="modal-body">

					<div class="form-group">
						<label for="member_exam_result_date">Tanggal :</label>
						<input type="date" name="member_exam_result_date" id="member_exam_result_date" value="<?php echo date("Y-m-d"); ?>" class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_member_exam_result_applicant">Pendaftar/Penanggung Jawab :</label>
						<select class="form-control file-select" name="member_exam_result_applicant" id="member_exam_result_applicant">
							<option hidden value = "">-- Pilih Pendaftar/Penanggung Jawab --</option>
							<!-- <option value = "">-- (no file) --</option> -->
							<?php 
							$sql = "SELECT applicant_id, nama FROM applicant WHERE applicant_status = '1' ORDER BY nama";
							$result = mysqli_query($dbconn,$sql);
							$resultCheck = mysqli_num_rows($result);

							if($resultCheck>0){
								while($row = mysqli_fetch_assoc($result)){ ?>
									<option value="<?php echo $row["applicant_id"]; ?>"><?php echo $row["nama"]; ?> </option>
									<?php  
								}
							}
							?>
						</select>
					</div>
					<div class="form-group">
						<label for="member_exam_result_file">File PDF :</label>
						<select class="form-control file-select" name="member_exam_result_file" id="member_exam_result_file">
							<option hidden value = "">-- Pilih FILE --</option>
							<!-- <option value = "">-- (no file) --</option> -->
							<?php 
							$sql = "select file_id, file_name from file where file_category = 'hasil ujian' order by file_name";
							$result = mysqli_query($dbconn,$sql);
							$resultCheck = mysqli_num_rows($result);

							if($resultCheck>0){
								while($row = mysqli_fetch_assoc($result)){ ?>
									<option value="<?php echo $row["file_id"]; ?>"><?php echo $row["file_name"]; ?> </option>
									<?php  
								}
							}
							?>
						</select>

					</div>
				
					
				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="AddRecordMemberExamResult()">Submit</button>
			</div>

		</div>
	</div>
</div>


<script type="text/javascript">

	$('#update_modal_member_exam_result').on('hidden.bs.modal', function () {
		clearRecordsMemberExamResult();
	})

	$('#view_modal_member_exam_result').on('hidden.bs.modal', function () {
		clearRecordsMemberExamResult();

	})

	$('#sort_modal_member_exam_result').on('hidden.bs.modal', function () {
		readRecordsMemberExamResult();

	})


	$(".add-image").filestyle({text: 'Unggah Gambar'});
	$(".update-image").filestyle({text: 'Ubah Gambar'});
	$(".delete-image").filestyle({text: 'Hapus Gambar'});



</script>

