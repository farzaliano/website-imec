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

$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail";
$audit_id_max = query($query_audit);
$_SESSION['audit_id_max'] = $audit_id_max[0]['auditIdMax'];

$id = $_SESSION['id'];
$query = "SELECT level_admin, a.username as admin_username FROM admin a join detail_admin d on a.username = d.username WHERE id = ?";
$params = array("i" , $id);
$row = queryRead($query,$params);
$level_admin = $row['level_admin'];
$username = $row['admin_username'];
$master_key_user = "root";
if($level_admin == 0)
{
	$audit_trail_status = '%%';
}
else if($level_admin == 1)
{
	$audit_trail_status = '%1%';
}
else
{
	echo "Error Admin Level";
}

$query_data_all = "SELECT audit_trail_id, audit_trail_user, audit_trail_username, audit_trail_time, audit_trail_data_name, audit_trail_action, username FROM audit_trail a LEFT JOIN detail_admin d ON(a.audit_trail_user = d.id) WHERE audit_trail_status LIKE ? ORDER BY audit_trail_time DESC";
$params = array("s" , $audit_trail_status);
$data_audit_trail = queryReadAll($query_data_all,$params);


function time_elapsed_string($datetime) {
	$now = new DateTime;
	$ago = new DateTime($datetime);
	$diff = $now->diff($ago);
	$diff->w = floor($diff->d / 7);
	$diff->d -= $diff->w * 7;
	$string = array(
		'y' => 'tahun',
		'm' => 'bulan',
		'w' => 'minggu',
		'd' => 'hari',
		'h' => 'jam',
		'i' => 'menit',
		's' => 'detik',
	);
	foreach ($string as $k => &$v) {
		if ($diff->$k) {
			$v = $diff->$k . ' ' . $v;
		} else {
			unset($string[$k]);
		}
	}
	$string = array_slice($string, 0, 1);

	return $string ? implode(', ', $string) . ' yang lalu' : 'Baru saja';
}
?>

<style type="text/css">
	#audit_trailTable th
	{
		border-color: white;
		color: white;
	}

	#audit_trailTable tr .sort:hover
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
}
</style>


<div>
	<h4>Log Aktivitas Admin :</h4>
</div>

<div class="text-right my-1">
	<?php if($level_admin == 0) { ?>
		<a title="Download Admin Log (PDF)" arget="_blank" href="../function/admin/audit-trail/getAuditTrailPDF.php" download class="btn btn-primary"><i class="fa fa-download"></i> Backup</a>
		<?php if($username == $master_key_user) { ?>
			<button title="Reset Admin Log" class="btn btn-danger" data-toggle="modal" data-target="#add_modal_audit_trail"><i class="far fa-trash-alt"></i> Reset</button>
		<?php } } ?>
	</div>

	<!-- RECORD TABLE -->
	<div class="table-responsive">
		<table id="audit_trailTable" class="table table-striped table-hover">
			<thead class="thead-dark">
				<tr>
					<th class="sort">No.</th>
					<th class="sort">User</th>
					<th class="sort">Waktu</th>
					<th class="sort">Nama Data</th>
					<th class="sort">Aksi</th>
				</tr>
			</thead>

			<tbody id="tableAuditTrailBody">
				<?php 
				$i = 1;
				foreach ($data_audit_trail as $row) {
					?>
					<tr style="cursor: pointer;">
						<td><?= $i ?></td>
						<td><?php echo($row["audit_trail_username"]); if(!$row["username"]) {	echo(" <small class='text-danger'>(User telah dihapus)<small>");} else {echo" <small>[".($row["username"])."]</small>";}?></td>
						<td><?= $row["audit_trail_time"]." (".time_elapsed_string($row['audit_trail_time']).")"?></td>
						<td><?= $row["audit_trail_data_name"]?></td>
						<td><?= $row["audit_trail_action"]?></td>
					</tr>
					<?php 
					$i++;
				}
				?>
			</tbody>
		</table>
	</div>

	<script>$.getScript("../js/admin/auditTrail.js")</script>

	<script type="text/javascript">
		$('#audit_trailTable').DataTable({
			"pageLength": 10,
			"bStateSave": true,
		});
	</script>

	<script type="text/javascript">
		// RESET TIMER
		clearInterval(checkChangesTimer);
		var checkChangesTimer = setInterval(ReloadRecordAuditTrail,10000);

		function ReloadRecordAuditTrail()
		{
			readRecordsAuditTrailTimer();
		}
	</script>
