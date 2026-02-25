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
$audit_trail_data_name = 'Sertifikasi : Prosedur';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name = '$audit_trail_data_name'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

// QUERY DATA
	$query_data_all = "SELECT prosedur_id, prosedur_title, position, file_url FROM prosedur p left join file f on(p.file_id = f.file_id) order by position asc";
	$data_prosedur = query($query_data_all);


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

		#prosedurTable th
		{
			border-color: white;
			color: <?= $row['revenue_button_font_color'] ?>;
			background-color: <?= $row['revenue_button_background_color'] ?>;
		}
		#prosedurTable tr .sort:hover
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
	<h4>Sertifikasi <i class="fas fa-angle-double-right"></i> Prosedur :</h4>
</div>

<div class="text-right">
	<button class="btn btn-info" data-toggle="modal" data-target="#sort_modal_prosedur">Arrange Data Order</button>
	<button class="btn btn-success" data-toggle="modal" data-target="#add_modal_prosedur"><i class="fas fa-plus-circle"></i> Prosedur</button>
</div>

<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="prosedurTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th class="sort" onclick="sortProsedur(0)">No.</th>
				<th class="sort" onclick="sortProsedur(1)">Judul Prosedur</th>

	<th style="position: sticky; right: -1px;;">Action</th>

</tr>
</thead>

<tbody id="tableProsedurBody">
	<?php 

	$i = 1;
	
	foreach ($data_prosedur as $row) {
		?>
		<tr style="cursor: pointer;">
			<td onclick="ViewDataProsedur('<?= $row["prosedur_id"]?>')"><?= $i ?></td>
			

			<td title="Click to view more details" onclick="ViewDataProsedur('<?= $row["prosedur_id"]?>')"><?= $row["prosedur_title"]?></td>
					<td bgcolor="<?= $secondarycolor ?>" style="position: sticky; right: -1px;" align="center">
						<?php if($row["file_url"]) {?>
							<a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/".$row['file_url'] ?>" download class="btn btn-primary" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
						<?php } else { ?>
							<a target="_blank" download class="btn" style="text-transform: uppercase; background-color: grey;" onclick="alert('Tidak ada file untuk diunduh')"><i class="fa fa-download"></i></a>
						<?php } ?>
						<!-- <a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/".$row['file_url'] ?>" download class="btn btn-primary" style="text-transform: uppercase;"><i class="fa fa-download"></i></a> -->
						<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataProsedur('<?= $row["prosedur_id"]?>')"><i class="fas fa-info-circle"></i></button>
						<button class="btn btn-warning action" onclick="GetProsedurDetails('<?= $row["prosedur_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
						<button class="btn btn-danger action" onclick="DeleteProsedur('<?= $row["prosedur_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
					</td> 

				</tr>
				<?php 
				$i++;
			}
			

			?>
		</tbody>
	</table>
</div>


	<script>$.getScript("../js/admin/prosedur.js")</script>

		<script type="text/javascript">
		$('#prosedurTable').DataTable({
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
						readRecordsProsedur();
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