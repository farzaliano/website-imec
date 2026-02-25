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
$audit_trail_data_name = 'Announcement';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name = '$audit_trail_data_name'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

// QUERY DATA
$query_data_all = "SELECT id, announcement_title, link FROM announcement";
$data_announcement = query($query_data_all);
?>

<style type="text/css">
	#advertisementTable tr .sort
	{
		cursor: pointer;
		color: white;
	}
	#advertisementTable tr .sort:hover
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
	<h4>Announcement :</h4>
</div>
<div class='my-3'></div>

<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="AnnouncementTable" style="margin-top: 25px;" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
			    <th class="sort">No.</th>
				<th class="sort">Announcement Title</th>
				<th class="sort">URL/Link</th>
				<th style="position: sticky;right: -1px;">Action</th>

			</tr>
		</thead>

		<tbody id="tableAnnouncementBody">
			<?php 

			$i = 1;
			
			foreach ($data_announcement as $row) {
				?>
				<tr style="cursor: pointer;">
				    <td onclick="ViewDataAnnouncement('<?= $row["id"]?>')"><?= $i ?></td>
					<td title="Click to view more details" onclick="ViewDataAnnouncement('<?= $row["id"]?>')"><?= $row["announcement_title"]?></td>
					<td title="Click to view more details" onclick="ViewDataAnnouncement('<?= $row["id"]?>')"><?= $row["link"]?></td>
					<td bgcolor="#f4f8ff" style="position: sticky; right: -1px;" align="center">
						<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataAnnouncement('<?= $row["id"]?>')"><i class="fas fa-info-circle"></i></button>
						<button class="btn btn-warning action" onclick="GetAnnouncementDetails('<?= $row["id"]?>')"><i class="fas fa-pencil-alt"></i></button>
					</td> 

				</tr>
				<?php 
				$i++;
			}
			

			?>
		</tbody>
	</table>
</div>


<script>$.getScript("../js/admin/announcement.js")</script>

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
						readRecordsAnnouncement();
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