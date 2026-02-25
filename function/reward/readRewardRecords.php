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
$audit_trail_data_name = 'Reward';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name LIKE '%$audit_trail_data_name%'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

// QUERY DATA
$query_data_all = "SELECT member_reward_id, nama, email, reward_point, reward_receive_date FROM member_reward r left join member m on(r.member_id = m.member_id)";
$data_reward = query($query_data_all);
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

		#rewardTable th
		{
			border-color: white;
			color: <?= $row['revenue_button_font_color'] ?>;
			background-color: <?= $row['revenue_button_background_color'] ?>;
		}
		#rewardTable tr .sort:hover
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
	<h4>Riwayat Pemberian Reward untuk Kandidat :</h4>
</div>
<div class="my-5"></div>


<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="rewardTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th class="sort">No.</th>
				<th class="sort">Tanggal</th>
				<th class="sort">Nama Member</th>
				<th class="sort">Email Member</th>
				<th class="sort">Reward Point</th>
			</tr>
		</thead>

		<tbody id="tableRewardBody">
			<?php 

			$i = 1;
			if(is_array($data_reward))
			{
				foreach ($data_reward as $row) {
					?>
					<tr>
						<td ><?= $i ?></td>
						<td> <?= $row["reward_receive_date"]?></td>	
						<td><?= $row["nama"]?></td>
						<td><?= $row["email"]?></td>
						<td><?= $row["reward_point"]?></td>
					</tr>
					<?php 
					$i++;
				}
			}
			?>
		</tbody>
	</table>
</div>

<script>$.getScript("../js/admin/reward.js")</script>

<script type="text/javascript">
	$('#rewardTable').DataTable({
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
					// console.log(response);
					if(response == "UNCHANGED")
					{
						return false;
					}
					else if(response == "CHANGED")
					{
						readRecordsReward();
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