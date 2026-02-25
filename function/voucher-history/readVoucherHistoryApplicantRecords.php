<?php 

session_start();
include '../query.php';
include '../dbc.php';

// LOGIN CHECK
if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

/*GET AUDIT TRAIL MAX ID*/
$audit_trail_data_name = 'Voucher';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name LIKE '%$audit_trail_data_name%'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

// QUERY DATA
$query_data_all = "SELECT applicant_voucher_id, voucher_name, nama, email, voucher_receive_date, voucher_expire_date, r.status FROM applicant_voucher r left join voucher m on(r.voucher_id = m.voucher_id) left join applicant a on(r.applicant_id = a.applicant_id)";
$data_voucherApplicantHistory  = query($query_data_all);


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

		#voucherApplicantHistoryTable th
		{
			border-color: white;
			color: <?= $row['revenue_button_font_color'] ?>;
			background-color: <?= $row['revenue_button_background_color'] ?>;
		}
		#voucherApplicantHistoryTable tr .sort:hover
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
	<h4>Riwayat Pemberian Voucher untuk Pendaftar / Penanggung Jawab :</h4>
</div>

<div class="my-5"></div>

<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="voucherApplicantHistoryTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th class="sort">No.</th>
				<th class="sort">Tanggal Diberikan</th>
				<th class="sort">Nama Voucher</th>
				<th class="sort">Nama Sekolah / Exam Centre</th>
				<th class="sort">Email Sekolah / Exam Centre</th>
				<th class="sort">Tanggal Expire</th>
				<th class="sort">Status</th>
				<!--<th style="position: sticky; right: -1px;;">Action</th>-->
			</tr>
		</thead>

		<tbody id="tableVoucherApplicantHistoryBody">
			<?php 

			$i = 1;
			if(is_array($data_voucherApplicantHistory))
			{
				foreach ($data_voucherApplicantHistory as $row) {
					?>
					<tr>
						<td><?= $i ?></td>
						<td> <?= $row["voucher_receive_date"]?></td>	
						<td><?= $row["voucher_name"]?></td>
						<td><?= $row["nama"]?></td>
						<td><?= $row["email"]?></td>
						<td><?= $row["voucher_expire_date"]?></td>
						<td><?= ($row["status"] == 0)?'Terpakai':'Tersedia' ?></td>

					</tr>
					<?php 
					$i++;
				}
			}
			?>
		</tbody>
	</table>
</div>

<script>$.getScript("../js/admin/voucherHistoryApplicant.js")</script>

<script type="text/javascript">
	$('#voucherApplicantHistoryTable').DataTable({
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
						readRecordsVoucherApplicantHistory();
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