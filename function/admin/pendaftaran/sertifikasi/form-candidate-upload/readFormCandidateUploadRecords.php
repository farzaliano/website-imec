<?php 

session_start();
include '../../../../query.php';
include '../../../../dbc.php';

// LOGIN CHECK
if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../../i-mec-org/signout-page.php");
	exit;
}

/*GET AUDIT TRAIL MAX ID*/
$audit_trail_data_name = 'Pendaftaran : Sertifikasi : File Form Upload Kandidat';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name LIKE '%$audit_trail_data_name%'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];



// QUERY DATA
$query_data_all = "SELECT file_id, file_name, file_url, file_category FROM file WHERE file_category LIKE 'form pendaftaran %'";
$data_formCandidateUpload = query($query_data_all);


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

		#formCandidateUploadTable th
		{
			border-color: white;
			color: <?= $row['revenue_button_font_color'] ?>;
			background-color: <?= $row['revenue_button_background_color'] ?>;
		}
		#formCandidateUploadTable tr .sort:hover
		{
			/*opacity: 0.75;*/
			cursor: pointer;
			color: <?= $row['revenue_button_background_color'] ?>;
			background-color: <?= $row['revenue_button_font_color'] ?>;

		}

		.action
		{
			margin: 2px;
			border: 2px solid <?= $primarycolor ?>;
			/*box-shadow: 2px 2px <?= $secondarycolor ?>;*/
		}

	</style>
<?php } ?>


<div>
	<h4>Sertifikasi <i class="fas fa-angle-double-right"></i> Form Pendaftaran <i class="fas fa-angle-double-right"></i> File Form Upload Kandidat</h4> 
</div>
<div class='my-5'></div>

<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="formCandidateUploadTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr style="cursor: pointer;">
				<th class="sort">No.</th>
				<th class="sort">Form</th>
				<th class="sort">URL</th>
				<th style="position: sticky; right: -1px;">Action</th>

			</tr>
		</thead>

		<tbody id="tableFormCandidateUploadBody">
			<?php 

			$i = 1;

			foreach ($data_formCandidateUpload as $row) {
				?>
				<tr>
					<td><?= $i ?></td>
					<td title="Click to view more details"><?= ucwords($row["file_category"]) ?></td>	
					<?php if($row['file_url']) : ?>
					<td><u><a class="text-primary" target="_blank" href="../files/uploaded_images_and_files/<?= $row["file_url"] ?>"><?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/". $row["file_url"];?></a></u></td>
					<?php else: ?>
						<td>-</td>
					<?php endif; ?>
					<td bgcolor="<?= $secondarycolor ?>" style="position: sticky; right: -1px;" align="center">
						<!-- <button title="Click to view more details" class="btn btn-info action" onclick="ViewDataFormCandidateUpload('<?= $row["file_id"]?>')"><i class="fas fa-info-circle"></i></button> -->
						<button class="btn btn-warning action" onclick="GetFormCandidateUploadDetails('<?= $row["file_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
					</td> 

				</tr>
				<?php 
				$i++;
			}

			?>
		</tbody>
	</table>
</div>

<script>$.getScript("../js/admin/pendaftaran/sertifikasi/formCandidateUpload.js")</script>

<script type="text/javascript">
	// $('#formCandidateUploadTable').DataTable({
	// 	"pageLength": 10,
	// 		// "scrollX": true
	// 	});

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
						readRecordsFormCandidateUpload();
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