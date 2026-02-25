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
$audit_trail_data_name = 'Email Admin PHPMailer';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name = '$audit_trail_data_name'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

// QUERY DATA
$query_data_all = "SELECT phpmailer_id, email, receive_email FROM phpmailer";
$data_adminPhpmailer = query($query_data_all);

?>

<style type="text/css">
	#adminPhpmailerTable th
	{
		border-color: white;
		color: white;
	}
	#adminPhpmailerTable tr .sort:hover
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
	<h4>Data Email Admin [Phpmailer] :</h4>
</div>

<!-- RECORD TABLE -->
<div class="table-responsive mt-5">
	<table id="adminPhpmailerTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th class="sort">Email</th>
				<th class="sort">Email Penerima</th>
				<th style="position: sticky; right: -1px;">Action</th>

			</tr>
		</thead>

		<tbody id="tableAdminPhpmailerBody">
			<?php 
			foreach ($data_adminPhpmailer as $row) {
				?>
				<tr style="cursor: pointer;">
					<td title="Click to view more details" onclick="ViewDataAdminPhpmailer('<?= $row["phpmailer_id"]?>')"><?= $row["email"]?></td>
					<td title="Click to view more details" onclick="ViewDataAdminPhpmailer('<?= $row["phpmailer_id"]?>')"><?= $row["receive_email"]?></td>
					<td bgcolor="#f4f8ff" style="position: sticky; right: -1px;" align="center">
						<button class="btn btn-warning action" onclick="GetAdminPhpmailerDetails('<?= $row["phpmailer_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
					</td> 
				</tr>
				<?php 
			}


			?>
		</tbody>
	</table>
</div>

<p class="text-danger">*) Pastikan Anda telah mengaktifkan akses fitur <b>Less Secure App</b> pada akun Google Anda agar dapat mengaktifkan fitur send dan receive email melalui web. <br>Fitur akses <b>Less Secure App</b> berada paling bawah dari pada menu <b>Security</b>.</p>

<script>$.getScript("../js/admin/adminPhpmailer.js")</script>

<script type="text/javascript">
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
					readRecordsAdminPhpmailer();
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
