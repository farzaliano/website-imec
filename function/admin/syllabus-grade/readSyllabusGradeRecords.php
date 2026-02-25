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
$audit_trail_data_name = 'Silabus Grade';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name = '$audit_trail_data_name'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

// QUERY DATA

$query_data_all = "SELECT syllabus_id, genre_name, instrument_name, file_url, (select file_url from file where file_id = file_id_digital) as file_url_digital FROM syllabus s join genre g on(s.genre_id=g.genre_id) join instrument i on(s.instrument_id=i.instrument_id) left join file f on(s.file_id = f.file_id) WHERE exam_id = '1' ORDER BY  g.position, i.position ";

$data_syllabusGrade = query($query_data_all);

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

		#syllabusGradeTable th
		{
			border-color: white;
			color: <?= $row['revenue_button_font_color'] ?>;
			background-color: <?= $row['revenue_button_background_color'] ?>;
		}
		#syllabusGradeTable tr .sort:hover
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
</style>

<div>
	<h4>Informasi Ujian <i class="fas fa-angle-double-right"></i> Data Silabus <i class="fas fa-angle-double-right"></i> Grade :</h4>
</div>
<div class='my-3'></div>
<div class="text-right">
	<button class="btn btn-success" data-toggle="modal" data-target="#add_modal_syllabusGrade"><i class="fas fa-plus-circle"></i> Silabus</button>
</div>

<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="syllabusGradeTable"class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th class="sort">No.</th>
				<th class="sort">Genre Name</th>
				<th class="sort" min>Instrument Name</th>
				<th class="sort" style="max-width:60px">Download Syallbus</th>
				<th class="sort" style="max-width:60px">Download Syallbus Digital</th>
				<th style="position: sticky; right: -1px;;">Action</th>
			</tr>
		</thead>

		<tbody id="tableSyllabusGradeBody">
			<?php 
			$i = 1;
			foreach ($data_syllabusGrade as $row) {
				?>
				<tr style="cursor: pointer;">
					<td onclick="ViewDataSyllabusGrade('<?= $row["syllabus_id"]?>')"><?= $i ?></td>
					<td title="Click to view more details" onclick="ViewDataSyllabusGrade('<?= $row["syllabus_id"]?>')"><?= $row["genre_name"]?></td>
					<td title="Click to view more details" onclick="ViewDataSyllabusGrade('<?= $row["syllabus_id"]?>')"><?= $row["instrument_name"]?></td>
					
					<td align="center"><a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/".$row['file_url'] ?>" download class="btn btn-primary" style="text-transform: uppercase;"><i class="fa fa-download"></i></a></td>
					
					<td align="center"><a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/".$row['file_url_digital'] ?>" download class="btn btn-primary" style="text-transform: uppercase;"><i class="fa fa-download"></i></a></td>
					
					<td bgcolor="<?= $secondarycolor ?>" style="position: sticky; right: -1px;" align="center">
						
						
						<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataSyllabusGrade('<?= $row["syllabus_id"]?>')"><i class="fas fa-info-circle"></i></button>
						<button class="btn btn-warning action" onclick="GetSyllabusGradeDetails('<?= $row["syllabus_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
						<button class="btn btn-danger action" onclick="DeleteSyllabusGrade('<?= $row["syllabus_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
					</td> 
				</tr>
				<?php 
				$i++;
			}
			?>
		</tbody>
	</table>
</div>

<script>$.getScript("../js/admin/syllabusGrade.js")</script>

<script type="text/javascript">
	$('#syllabusGradeTable').DataTable({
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
						readRecordsSyllabusGrade2();
						$('.modal-backdrop').remove();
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