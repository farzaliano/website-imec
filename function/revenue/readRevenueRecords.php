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

$audit_trail_data_name = 'Revenue';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name LIKE '%$audit_trail_data_name%'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

// QUERY DATA
$query_data_all = "SELECT revenue_id, revenue_name, active_date, expire_date, status FROM revenue ORDER BY position";
$data_revenue = query($query_data_all);

?>

<style type="text/css">
	#revenueTable tr .sort
	{
		cursor: pointer;
		color: white;
	}
	#revenueTable tr .sort:hover
	{
		cursor: pointer;
		background-color: #007BFF;
		color: white;
	}
	.action
	{
		margin: 2px;
		border: 2px solid white;
	}
</style>


<div>
	<h4>Data Revenue <small>(Halaman Utama)</small> :</h4>
</div>
<div class=my-3></div> 
<div class="text-right">
	<button class="btn btn-info" data-toggle="modal" data-target="#sort_modal_revenue">Arrange Data Order</button>
	<button class="btn btn-success" onclick="setButtonRevenue(0)" data-toggle="modal" data-target="#add_modal_revenue"><i class="fas fa-plus-circle"></i> Revenue</button>
</div>

<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="revenueTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th class="sort">No.</th>
				<th class="sort">Revenue Name</th>
				<th class="sort">Active Date</th>
				<th class="sort">Expire Date</th>
				<th class="sort">Status</th>
				<th style="position: sticky; right: -1px;;">Action</th>
			</tr>
		</thead>

		<tbody id="tableRevenueBody">
			<?php 

			$i = 1;
			foreach ($data_revenue as $row) {
				?>
				<tr style="cursor: pointer;">
					<td onclick="ViewDataRevenue('<?= $row["revenue_id"]?>')"><?= $i ?></td>
					<td title="Click to view more details" onclick="ViewDataRevenue('<?= $row["revenue_id"]?>')"><?= $row["revenue_name"]?></td>
					<td title="Click to view more details" onclick="ViewDataRevenue('<?= $row["revenue_id"]?>')"><?= $row["active_date"]?></td>
					<td title="Click to view more details" onclick="ViewDataRevenue('<?= $row["revenue_id"]?>')"> <?= $row["expire_date"]?></td>		
					<td title="Click to view more details" onclick="ViewDataRevenue('<?= $row["revenue_id"]?>')"><?= ($row["status"] == 0)?'Tidak Aktif':'Aktif' ?></td>
					<td bgcolor='#f4f8ff' style="position: sticky; right: -1px;" align="center">
						<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataRevenue('<?= $row["revenue_id"]?>')"><i class="fas fa-info-circle"></i></button>
						<button class="btn btn-warning action" onclick="GetRevenueDetails('<?= $row["revenue_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
						<button class="btn btn-danger action" <?php if($row["revenue_id"] <= '5') { echo "disabled"; }; ?> onclick="DeleteRevenue('<?= $row["revenue_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
					</td>
				</tr>
				<?php 
				$i++;
			}
			?>
		</tbody>
	</table>
</div>

<script>$.getScript("../js/admin/revenue.js")</script>

<script type="text/javascript">
	$('#revenueTable').DataTable({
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
						readRecordsRevenue();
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



