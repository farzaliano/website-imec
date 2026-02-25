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

if(isset($_POST["member_exam_report_id"]))
{
	$query_data_exam_report = "SELECT * FROM member_exam_report WHERE member_exam_report_id = ?";
	$params = array("s" , $_POST['member_exam_report_id']);
	$data_exam_report = queryRead($query_data_exam_report,$params);
}
?>


<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_member_exam_report" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog modal-lg" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Informasi Exam Report - <?= date("d F Y", strtotime($data_exam_report["member_exam_report_date"])) ?></h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewMemberExamReport">
					<div class="modal-body">
						<textarea name="member_exam_report_info" id="member_exam_report_info" class="form-control" rows="10" readonly=""><?= $data_exam_report['member_exam_report_info'] ?></textarea>
					</div>
				</form>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				</div>
			</div>

		</div>
	</div>
</div>

