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
$audit_trail_data_name = 'Informasi Ujian : Grade Map';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name = '$audit_trail_data_name'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

// QUERY DATA
	$query_data_all = "SELECT syllabus_map_id, genre_name, exam_name, coords FROM grade_map m LEFT JOIN genre g ON(m.genre_id = g.genre_id) LEFT JOIN exam e ON(m.exam_id = e.exam_id) ORDER BY g.genre_id, e.exam_id";
	$data_gradeMap = query($query_data_all);

?>

<!-- STYLE -->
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

	#gradeMapTable th
	{
		border-color: white;
		color: <?= $row['revenue_button_font_color'] ?>;
		background-color: <?= $row['revenue_button_background_color'] ?>;
	}
	#gradeMapTable tr .sort:hover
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
	<h4>Informasi Ujian <i class="fas fa-angle-double-right"></i> Grade Map :</h4>
</div>
<div class='my-3'></div>
<div class="text-right">
	<button class="btn btn-success" data-toggle="modal" data-target="#add_modal_gradeMap"><i class="fas fa-plus-circle"></i> Koordinat Map</button>
</div>

<!-- RECORD TABLE -->
<div class="table-responsive">
<table id="gradeMapTable" class="table table-bordered table-hover">
	<thead class="thead-dark">
		<tr>
			<th class="sort">No.</th>
			<th class="sort">Genre</th>
			<th class="sort">Level</th>
			<th class="sort">Koordinat</th>
			<th style="position: sticky; right: -1px;;">Action</th>

		</tr>
	</thead>

	<tbody id="tableGradeMapBody">
		<?php 
		$i = 1;
			foreach ($data_gradeMap as $row) {
				?>
				<tr style="cursor: pointer;">
					<td onclick="ViewDataGradeMap('<?= $row["syllabus_map_id"]?>')"><?= $i ?></td>
					<td title="Click to view more details" onclick="ViewDataGradeMap('<?= $row["syllabus_map_id"]?>')"><?= $row["genre_name"]?></td>
					<td title="Click to view more details" onclick="ViewDataGradeMap('<?= $row["syllabus_map_id"]?>')"><?= $row["exam_name"]?></td>
					<td title="Click to view more details" onclick="ViewDataGradeMap('<?= $row["syllabus_map_id"]?>')"><?= $row["coords"]?></td>
					<td bgcolor="#f4f8ff" style="position: sticky; right: -1px;" align="center">
						<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataGradeMap('<?= $row["syllabus_map_id"]?>')"><i class="fas fa-info-circle"></i></button>
						<button class="btn btn-warning action" onclick="GetGradeMapDetails('<?= $row["syllabus_map_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
						<button class="btn btn-danger action" onclick="DeleteGradeMap('<?= $row["syllabus_map_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
					</td> 

				</tr>
				<?php 
				$i++;
			}
	

		?>
	</tbody>
</table>
</div>

	<script>$.getScript("../js/admin/gradeMap.js")</script>

		<script type="text/javascript">
		$('#gradeMapTable').DataTable({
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
					if(response == "UNCHANGED")
					{
						return false;
					}
					else if(response == "CHANGED")
					{
						readRecordsGradeMap();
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