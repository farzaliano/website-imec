<?php 

session_start();
include '../../../query.php';
include '../../../dbc.php';

// LOGIN CHECK
if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../i-mec-org/signout-page.php");
	exit;
}

/*GET AUDIT TRAIL MAX ID*/
$audit_trail_data_name = 'Pendaftaran : Form Event';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name = '$audit_trail_data_name'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

// QUERY DATA
$query_data_all = "SELECT * FROM form_seminar f JOIN seminar_dan_konser s ON(f.form_seminar_category_seminar = s.seminar_dan_konser_id) order by form_seminar_id desc";
$data_formSeminarDanKonser = query($query_data_all);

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

		#formSeminarDanKonserTable th
		{
			border-color: white;
			color: <?= $row['revenue_button_font_color'] ?>;
			background-color: <?= $row['revenue_button_background_color'] ?>;
		}
		#formSeminarDanKonserTable tr .sort:hover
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
	<h4>Pendaftaran Event </h4> 
</div>

<div class='my-5'></div>

<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="formSeminarDanKonserTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th class="sort">No.</th>
				<th class="sort">ID Pendaftaran</th>
				<th class="sort">Tanggal Submit</th>
				<th class="sort">Nama Event</th>
				<th class="sort">Nama Pendaftar</th>
				<th class="sort">Email Pendaftar</th>
				<th class="sort">No Telp</th>
				<th class="sort">Status</th>
				<th style="position: sticky; right: -1px;;">Action</th>

			</tr>
		</thead>

		<tbody id="tableFormSeminarDanKonserBody">
			<?php 

			$i = 1;
			if(is_array($data_formSeminarDanKonser))
			{
				foreach ($data_formSeminarDanKonser as $row) {
					?>
					<tr style="cursor: pointer;">
						<td onclick="ViewDataFormSeminarDanKonser('<?= $row["form_seminar_id"]?>')"><?= $i ?></td>
						<td title="Click to view more details" onclick="ViewDataFormSeminarDanKonser('<?= $row["form_seminar_id"]?>')"><?= $row["form_seminar_id"]?></td>
						<td title="Click to view more details" onclick="ViewDataFormSeminarDanKonser('<?= $row["form_seminar_id"]?>')"><?= $row["tanggal_registrasi"]?></td>
						<td title="Click to view more details" onclick="ViewDataFormSeminarDanKonser('<?= $row["form_seminar_id"]?>')"><?= $row["seminar_dan_konser_title"]?></td>
						<td title="Click to view more details" onclick="ViewDataFormSeminarDanKonser('<?= $row["form_seminar_id"]?>')"><?= $row["nama"]?></td>
						<td title="Click to view more details" onclick="ViewDataFormSeminarDanKonser('<?= $row["form_seminar_id"]?>')"> <?= $row["email"]?></td>		
						<td title="Click to view more details" onclick="ViewDataFormSeminarDanKonser('<?= $row["form_seminar_id"]?>')"><?= $row["no_telp"]?></td>
						<td formSeminar_id="<?= $row["form_seminar_id"]?>" bgcolor="#f4f8ff" align="center">
							<select class="browser-default custom-select formSeminar_status_select" onchange="ChangeFormSeminarStatus(<?= $row["form_seminar_id"]?>, this)">
								<option formSeminar_status_color="#d3d3d3" style="background-color: #d3d3d3" <?php if($row["payment_status"] == 'menunggu diproses') echo 'selected' ?> value="menunggu diproses">Menunggu Diproses</option>
								<option formSeminar_status_color="#ffff6a" style="background-color: #ffff6a" <?php if($row["payment_status"] == 'sedang diproses') echo 'selected' ?> value="sedang diproses">Sedang Diproses</option>
								<option formSeminar_status_color="#63f17b" style="background-color: #63f17b" <?php if($row["payment_status"] == 'selesai') echo 'selected' ?> value="selesai">Selesai Diproses</option>
								<option formSeminar_status_color="#ffbbbd" style="background-color: #ffbbbd" <?php if($row["payment_status"] == 'gagal') echo 'selected' ?> value="gagal">Proses Gagal / Dibatalkan</option>
							</select>
						</td>
						<td bgcolor="<?= $secondarycolor ?>" style="position: sticky; right: -1px;" align="center">
							<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataFormSeminarDanKonser('<?= $row["form_seminar_id"]?>');"><i class="fas fa-info-circle"></i></button>
						<!-- <button disabled class="btn btn-warning action" onclick="GetFormSeminarDanKonserDetails('<?= $row["form_seminar_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
							<button class="btn btn-danger action" onclick="DeleteFormSeminarDanKonser('<?= $row["form_seminar_id"]?>')"><i class="fas fa-trash-alt"> </i> </button> -->
							<button class="btn btn-danger action" onclick="DeleteFormSeminarDanKonser('<?= $row["form_seminar_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
						</td>  

					</tr>
					<?php 
					$i++;
				}
			}

			?>
		</tbody>
	</table>
</div>

<script>$.getScript("../js/admin/pendaftaran/seminar-dan-konser/formSeminarDanKonser.js")</script>

<script type="text/javascript">
	$('#formSeminarDanKonserTable').DataTable({
		"pageLength": 10,
		"bStateSave": true,
	});
</script>

<script type="text/javascript">

	$(document).ready(function()
	{
		$(".formSeminar_status_select").each(function () {
			var color = this.value;
			var id = $('option:selected', $(this)).attr('formSeminar_status_color'); 
			$(this).css('background-color', id);
		})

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
						readRecordsFormSeminarDanKonser();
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