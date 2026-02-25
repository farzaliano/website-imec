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

$audit_trail_data_name = 'Tipe Membership';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name = '$audit_trail_data_name'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

// QUERY DATA
$query_data_all = "SELECT membership_id, membership_name, membership_fee, side_menu_id FROM membership order by position asc";
$data_membershipType = query($query_data_all);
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

		#membershipTypeTable th
		{
			border-color: white;
			color: <?= $row['revenue_button_font_color'] ?>;
			background-color: <?= $row['revenue_button_background_color'] ?>;
		}
		#membershipTypeTable tr .sort:hover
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
	<h4>Yuk Jadi Member <i class="fas fa-angle-double-right"></i> Daftar Tipe Membership :</h4>
</div>

<div class="text-right my-1">
	<button class="btn btn-success" data-toggle="modal" data-target="#add_modal_membershipType"><i class="fas fa-plus-circle"></i> Tipe Membership</button>
</div>

<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="membershipTypeTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th class="sort">No.</th>
				<th class="sort">Tipe Membership</th>
				<th class="sort">Biaya Membership per Tahun</th>
				<th style="position: sticky; right: -1px;;">Action</th>

			</tr>
		</thead>

		<tbody id="tableMembershipTypeBody">
			<?php 

			$i = 1;
			if(is_array($data_membershipType))
			{
				foreach ($data_membershipType as $row) {
					?>
					<tr style="cursor: pointer;">
						<td onclick="ViewDataMembershipType('<?= $row["membership_id"]?>')"><?= $i ?></td>
						<td title="Click to view more details" onclick="ViewDataMembershipType('<?= $row["membership_id"]?>')"><?= $row["membership_name"]?></td>
						<td title="Click to view more details" onclick="ViewDataMembershipType('<?= $row["membership_id"]?>')"><?= rupiah($row["membership_fee"]) ?></td>
						<td bgcolor="<?= $secondarycolor ?>" style="position: sticky; right: -1px;" align="center">
							<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataMembershipType('<?= $row["membership_id"]?>')"><i class="fas fa-info-circle"></i></button>
							<button class="btn btn-warning action" onclick="GetMembershipTypeDetails('<?= $row["membership_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
							<button class="btn btn-danger action" onclick="DeleteMembershipType('<?= $row["membership_id"]?>','<?= $row["side_menu_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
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


<script>$.getScript("../js/admin/membershipType.js")</script>

<script type="text/javascript">
	$('#membershipTypeTable').DataTable({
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
						readRecordsMembershipType();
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