<?php 

session_start();
include '../../query.php';
include '../../dbc.php';

// LOGIN CHECK
if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

/*GET AUDIT TRAIL MAX ID*/
$audit_trail_data_name = 'Exam Timetable';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name = '$audit_trail_data_name'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

// QUERY DATA
	$query_data_all = "SELECT member_exam_schedule_id, member_exam_schedule_date, file_name, file_url, m.applicant_id, nama FROM member_exam_schedule m LEFT JOIN file f ON(m.file_id = f.file_id) LEFT JOIN applicant a ON(m.applicant_id = a.applicant_id) ORDER BY member_exam_schedule_date DESC";
	$data_member_exam_schedule = query($query_data_all);


?>


<?php
if(isset($_GET["revenueId"]))
{
	$id = $_GET['revenueId'];
	$sql = "select revenue_button_background_color, revenue_button_font_color from revenue where revenue_id = '$id'";
	$result = mysqli_query($dbconn,$sql);
	$row = mysqli_fetch_assoc($result);
	$primarycolor = $row['revenue_button_background_color'];
	$secondarycolor = $row['revenue_button_font_color'];

	?>
	<style type="text/css">

		#member_exam_scheduleTable th
		{
			border-color: white;

			color: <?= $row['revenue_button_font_color'] ?>;
			background-color: <?= $row['revenue_button_background_color'] ?>;
		}
		#member_exam_scheduleTable tr .sort:hover
		{
			cursor: pointer;
			color: <?= $row['revenue_button_background_color'] ?>;
			background-color: <?= $row['revenue_button_font_color'] ?>;
		}

		.action
		{
			margin: 2px;
			border: 2px solid <?= $primarycolor ?>;
		}


	</style>
<?php } ?>


<div>
	<h4>Daftar Exam Timetable <small>(PDF)</small> :</h4>
</div>

<div class="float-right my-1">
	<button class="btn btn-success"  data-toggle="modal" data-target="#add_modal_member_exam_schedule"><i class="fas fa-plus-circle"></i> Exam Timetable</button>

</div>

<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="member_exam_scheduleTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th class="sort">No.</th>
				<th class="sort">Pendaftar / Penganggung Jawab</th>
				<th class="sort">Tanggal</th>
				<th class="sort">Nama File</th>
				<th style="position: sticky;right: -1px;">Action</th>
			</tr>
		</thead>

		<tbody id="tableMemberExamScheduleBody">
			<?php 
			$i = 1;
			foreach ($data_member_exam_schedule as $row) {
				?>
				<tr style="cursor: pointer;">
					<td onclick="ViewDataMemberExamSchedule('<?= $row["member_exam_schedule_id"]?>')"><?= $i ?></td>
					<td title="Click to view more details" onclick="ViewDataMemberExamSchedule('<?= $row["member_exam_schedule_id"]?>')"><?= $row["nama"]?></td>
					<td title="Click to view more details" onclick="ViewDataMemberExamSchedule('<?= $row["member_exam_schedule_id"]?>')"><?= $row["member_exam_schedule_date"]?></td>
					<td title="Click to view more details" onclick="ViewDataMemberExamSchedule('<?= $row["member_exam_schedule_id"]?>')"><?= $row["file_name"]?></td>
					<td bgcolor="<?= $secondarycolor ?>" style="position: sticky; right: -1px;" align="center">
						<a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/".$row['file_url'] ?>" download class="btn btn-primary" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
						<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataMemberExamSchedule('<?= $row["member_exam_schedule_id"]?>')"><i class="fas fa-info-circle"></i></button>
						<button class="btn btn-warning action" onclick="GetMemberExamScheduleDetails('<?= $row["member_exam_schedule_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
						<button class="btn btn-danger action" onclick="DeleteMemberExamSchedule('<?= $row["member_exam_schedule_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
					</td> 
				</tr>
				<?php 
				$i++;
			}
			
			?>
		</tbody>
	</table>
</div>

	<script>$.getScript("../js/admin/memberExamSchedule.js")</script>

		<script type="text/javascript">
		$('#member_exam_scheduleTable').DataTable({
			"pageLength": 10,
			"bStateSave": true,
		});
	</script>

	<script type="text/javascript">
		// RESET TIMER
		clearInterval(checkChangesTimer);
		var checkChangesTimer = setInterval(ReloadRecordsChange,10000);

		function ReloadRecordsChange()
		{
			var audit_id_max = '<?= $audit_id_max_data ?>';
			var audit_trail_data_name = '<?= $audit_trail_data_name ?>';

			$.ajax({
				url: base_url_audit_trail + "checkAuditTraill.php",
				data: {
					audit_trail_data_name : audit_trail_data_name,
					audit_id_max : audit_id_max
				},
				method: 'POST',
				success: function(response){
					// console.log(response);
					if(response == "UNCHANGED")
					{
						return false;
					}
					else if(response == "CHANGED")
					{
						readRecordsMemberExamSchedule();
					}
					else
					{
						alert('Terjadi kesalahan, harap untuk Reload halaman.')
					}
				},fail: function(xhr, status, error){
					alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
				}
			});
		}
	</script>