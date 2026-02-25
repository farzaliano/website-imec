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
$audit_trail_data_name = 'Silabus Sertifikat';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name = '$audit_trail_data_name'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

// QUERY DATA
$query_data_all = "SELECT syllabus_id, genre_name, instrument_name, exam_name, file_url FROM syllabus s join genre g on(s.genre_id=g.genre_id) join instrument i on(s.instrument_id=i.instrument_id) join exam e on(s.exam_id = e.exam_id) join level_pathway l on(e.level_id = l.level_id) left join file f on(s.file_id = f.file_id) WHERE level_certificate is not null ORDER BY exam_name,  g.position, i.position ";
$data_syllabusCertificate = query($query_data_all);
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

		#syllabusCertificateTable th
		{
			border-color: white;
			color: <?= $row['revenue_button_font_color'] ?>;
			background-color: <?= $row['revenue_button_background_color'] ?>;
		}
		#syllabusCertificateTable tr .sort:hover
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
	<h4>Informasi Ujian <i class="fas fa-angle-double-right"></i> Data Silabus <i class="fas fa-angle-double-right"></i> Sertifikat :</h4>
</div>
<div class='my-3'></div>

<div class="text-right">
	<button class="btn btn-success" data-toggle="modal" data-target="#add_modal_syllabusCertificate"><i class="fas fa-plus-circle"></i> Silabus</button>
</div>

<!-- RECORD TABLE -->
<div class="table-responsive ">
	<table id="syllabusCertificateTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th class="sort">No.</th>
				<th class="sort">Certification Level</th>
				<th class="sort">Genre Name</th>
				<th class="sort">Instrument Name</th>
				<th style="position: sticky; right: -1px;;">Action</th>
			</tr>
		</thead>

		<tbody id="tableSyllabusCertificateBody">
			<?php 
			$i = 1;
			foreach ($data_syllabusCertificate as $row) {
				?>
				<tr style="cursor: pointer;">
					<td onclick="ViewDataSyllabusCertificate('<?= $row["syllabus_id"]?>')"><?= $i ?></td>
					
					<td title="Click to view more details" onclick="ViewDataSyllabusCertificate('<?= $row["syllabus_id"]?>')"><?= $row["exam_name"]?></td>
					<td title="Click to view more details" onclick="ViewDataSyllabusCertificate('<?= $row["syllabus_id"]?>')"><?= $row["genre_name"]?></td>
					<td title="Click to view more details" onclick="ViewDataSyllabusCertificate('<?= $row["syllabus_id"]?>')"><?= $row["instrument_name"]?></td>
					<td bgcolor="<?= $secondarycolor ?>" style="position: sticky; right: -1px;" align="center">
						<a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/".$row['file_url'] ?>" download class="btn btn-primary" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
						<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataSyllabusCertificate('<?= $row["syllabus_id"]?>')"><i class="fas fa-info-circle"></i></button>
						<button class="btn btn-warning action" onclick="GetSyllabusCertificateDetails('<?= $row["syllabus_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
						<button class="btn btn-danger action" onclick="DeleteSyllabusCertificate('<?= $row["syllabus_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
					</td> 

				</tr>
				<?php 
				$i++;
			}
			?>
		</tbody>
	</table>
</div>

<script>$.getScript("../js/admin/syllabusCertificate.js")</script>

<script type="text/javascript">
	$('#syllabusCertificateTable').DataTable({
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
						readRecordsSyllabusCertificate();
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