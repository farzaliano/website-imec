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
$audit_trail_data_name = 'Daftar Voucher';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name = '$audit_trail_data_name'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

// QUERY DATA
$query_data_all = "SELECT voucher_id, voucher_name, voucher_info, voucher_active_date, voucher_expire_date, voucher_status, voucher_category FROM voucher";
$data_voucher = query($query_data_all);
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

		#voucherTable th
		{
			border-color: white;
			color: <?= $row['revenue_button_font_color'] ?>;
			background-color: <?= $row['revenue_button_background_color'] ?>;
		}
		#voucherTable tr .sort:hover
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
	<h4>Daftar Voucher :</h4>
</div>

<div class="float-right my-1">
	<button class="btn btn-success" data-toggle="modal" data-target="#add_modal_voucher"><i class="fas fa-plus-circle"></i> Voucher</button>
</div>

<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="voucherTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th class="sort">No.</th>
				<th class="sort">Kategori</th>
				<th class="sort">Voucher Name</th>
				<th class="sort">Voucher Info</th>
				<th class="sort">Active Date</th>
				<th class="sort">Expire Date</th>
				<th class="sort">Status</th>
				<th style="position: sticky; right: -1px;">Action</th>

			</tr>
		</thead>

		<tbody id="tableVoucherBody">
			<?php 
			$i = 1;
			if(is_array($data_voucher))
			{
				foreach ($data_voucher as $row) {
					?>
					<tr style="cursor: pointer;">
						<td onclick="ViewDataVoucher('<?= $row["voucher_id"]?>')"><?= $i ?></td>
						<td title="Click to view more details" onclick="ViewDataVoucher('<?= $row["voucher_id"]?>')"><?= ucwords($row["voucher_category"])?></td>				
						<td title="Click to view more details" onclick="ViewDataVoucher('<?= $row["voucher_id"]?>')"><?= $row["voucher_name"]?></td>
						<td title="Click to view more details" onclick="ViewDataVoucher('<?= $row["voucher_id"]?>')"><?= substr($row["voucher_info"],0, 50); if(strlen($row["voucher_info"]) > 50) {echo " .... ";}?></td>
						<td title="Click to view more details" onclick="ViewDataVoucher('<?= $row["voucher_id"]?>')"> <?= $row["voucher_active_date"]?></td>
						<td title="Click to view more details" onclick="ViewDataVoucher('<?= $row["voucher_id"]?>')"> <?= $row["voucher_expire_date"]?></td>
						<td title="Click to view more details" onclick="ViewDataVoucher('<?= $row["voucher_id"]?>')"> <?= ($row["voucher_status"] == 0)?'Tidak Aktif':'Aktif' ?></td>		
						<td bgcolor="<?= $secondarycolor ?>" style="position: sticky; right: -1px;" align="center">
							<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataVoucher('<?= $row["voucher_id"]?>')"><i class="fas fa-info-circle"></i></button>
							<button class="btn btn-warning action" onclick="GetVoucherDetails('<?= $row["voucher_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
							<button class="btn btn-danger action" onclick="DeleteVoucher('<?= $row["voucher_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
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

<script>$.getScript("../js/admin/voucher.js");</script>

<script type="text/javascript">
	$('#voucherTable').DataTable({
		"pageLength": 10,
		"bStateSave": true,
	});
</script>

<script type="text/javascript">
	/*RESET TIMER*/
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
					readRecordsVoucher();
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