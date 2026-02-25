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

<!-- MODAL - UPDATE -->
<div class="modal fade" id="update_modal_formCandidateUpload" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update File Formulir Pendaftaran</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateFormCandidateUpload">
				<div class="modal-body">
					<div class="form-group">
						<label for="update_formCandidateUpload_form">Tipe Form :</label>
						<input readonly type="text" name="update_formCandidateUpload_form" id="update_formCandidateUpload_form" maxlength="150" required class="form-control" >
					</div>	
<!-- 					<div class="form-group">
							<label for="update_formCandidateUpload_name">Nama File : </label>
							<input type="text" name="update_formCandidateUpload_name" id="update_formCandidateUpload_name" placeholder="Masukkan nama file" maxlength="50" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_formCandidateUpload_info">Catatan : </label>
							<textarea name="update_formCandidateUpload_info" id="update_formCandidateUpload_info" placeholder="Masukkan catatan mengenai file" rows="4" cols="50" required style="resize: none; overflow: auto;" class="form-control" ></textarea>
						</div> -->
					<div class="form-group">
						<label for="update_formCandidateUpload_file">File :</label>
						<br>
						<div id="current_formCandidateUpload_file_box" class="p-2" style="background-color: lightgrey">
							<label for="current_formCandidateUpload_file">File yang digunakan saat ini :</label>
							<textarea readonly name="current_formCandidateUpload_file" id="current_formCandidateUpload_file" rows="2" class="form-control"></textarea>
							<input hidden readonly name="current_formCandidateUpload_file2" id="current_formCandidateUpload_file2" class="form-control">
						</div>
						<div id="update_formCandidateUpload_file_box"><input type="file" style="margin-bottom: 15px" name="update_formCandidateUpload_file" id="update_formCandidateUpload_file" class="form-control-file update-image"  onclick="var conf = confirm('Yakin ingin mengubah file ?'); if (conf == true) { $('#current_formCandidateUpload_file_box').hide(); } else { return false; }"></div>
					</div>
					
					<div class="form-group">
						<input type="hidden" name="update_formCandidateUpload_id" id="update_formCandidateUpload_id" class="form-control">
					</div>
				</div>
			</form>	
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateFormCandidateUploadDetails()">Save Changes</button>
			</div>

		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function()
	{ 
		$(".add-image").filestyle({text: 'Unggah File'});
		$(".update-image").filestyle({text: 'Ubah File'});
	});
</script>
