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
$audit_trail_data_name = 'Pendaftar / Penanggung jawab';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name LIKE '%$audit_trail_data_name%'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];


// QUERY DATA
$query_data_all = "SELECT password, applicant_id, create_date, update_date, nama, email, telepon, membership_name, active_date, expire_date, applicant_status, kategori_applicant FROM applicant a LEFT JOIN membership m  ON(a.applicant_membership = m.membership_id) ORDER BY applicant_id";
$data_applicant = query($query_data_all);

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

		#applicantTable th
		{
			border-color: <?= $row['revenue_button_font_color'] ?>;
			color: <?= $row['revenue_button_font_color'] ?>;
			background-color: <?= $row['revenue_button_background_color'] ?>;
		}
		#applicantTable tr .sort:hover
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
	<h4>Daftar Member <i class="fas fa-angle-double-right"></i> Pendaftar / Penanggung Jawab :</h4>
</div>

<div class="my-5"></div>

<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="applicantTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th class="text-center align-middle sort">No.</th>
				<th class="text-center align-middle sort">ID Pendaftar</th>
				<th class="text-center align-middle sort">Resend Email</th>
				<th class="text-center align-middle sort">Registered Date</th>
				<th class="text-center align-middle sort">Nama Pendaftar</th>
				<th class="text-center align-middle sort">Kategori</th>
				<th class="text-center align-middle sort">Status</th>
				<th class="text-center align-middle sort">Tipe Member</th>
				<th class="text-center align-middle sort">Active Date</th>
				<th class="text-center align-middle sort">Expire Date</th>

				<th class="text-center align-middle sort">No Telp</th>
				<th class="text-center align-middle sort">Email</th>

				<th class="text-center align-middle sort">Last Update by User</th>
				<th class="text-center align-middle">Daftar Kandidat</th>
				<th class="text-center align-middle">Appointment Detail</th>
				<th class="text-center align-middle">Reward</th>
				<th class="text-center align-middle">Voucher</th>
				<th class="text-center align-middle" style="position: sticky; right: -1px;">Action</th>
			</tr>

		</thead>

		<tbody id="tableApplicantBody">
			<?php 

			$i = 1;
			if(is_array($data_applicant))
			{
				foreach ($data_applicant as $row) {
					?>
					<tr style="cursor: pointer;">
						<td onclick="ViewDataApplicant('<?= $row["applicant_id"]?>')"><?= $i ?></td>
						<td title="Click to view more details" onclick="ViewDataApplicant('<?= $row["applicant_id"]?>')"><?= $row["applicant_id"]?></td>
						<td align="center">
                            <?php if ($row["password"] == ''): ?>
                                <small>(Belum terdaftar)</small>
                            <?php else: ?>
                                <button class="btn btn-warning action" onclick="resendEmail('<?= $row["applicant_id"]?>');"><i class="fas fa-paper-plane"></i></button>
                            <?php endif ?>
						</td>
						<td title="Click to view more details" onclick="ViewDataApplicant('<?= $row["applicant_id"]?>')"><?= ($row["create_date"])? $row["create_date"]:'-' ?></td>
				        <td title="Click to view more details" onclick="ViewDataApplicant('<?= $row["applicant_id"]?>')"><?= ($row["nama"])? $row["nama"]:'-'?></td>
						<td title="Click to view more details" onclick="ViewDataApplicant('<?= $row["applicant_id"]?>')"><?= ($row["kategori_applicant"])? $row["kategori_applicant"] : '-' ?></td>
						<td title="Click to view more details" onclick="ViewDataApplicant('<?= $row["applicant_id"]?>')"><?= ($row["applicant_status"] == 0)?'Tidak Aktif':'Aktif' ?></td>
						<td title="Click to view more details" onclick="ViewDataApplicant('<?= $row["applicant_id"]?>')"><?= ($row["membership_name"])? $row["membership_name"]:'-'?></td>
						<td title="Click to view more details" onclick="ViewDataApplicant('<?= $row["applicant_id"]?>')"><?= ($row["active_date"])? $row["active_date"]:'-'?></td>
						<td title="Click to view more details" onclick="ViewDataApplicant('<?= $row["applicant_id"]?>')"> <?= ($row["expire_date"])? $row["expire_date"]:'-'?></td>
						
						<td title="Click to view more details" onclick="ViewDataApplicant('<?= $row["applicant_id"]?>')"><?= ($row["telepon"])? $row["telepon"]:'-'?></td>
						<td title="Click to view more details" onclick="ViewDataApplicant('<?= $row["applicant_id"]?>')"><?= ($row["email"])? $row["email"]:'-'?></td>
					    <td title="Click to view more details" onclick="ViewDataApplicant('<?= $row["applicant_id"]?>')"><?= ($row["update_date"])? $row["update_date"]:'-' ?></td>
					    
						<td align="center">
							<button class="btn btn-info action" onclick="GetApplicantDetailsMember('<?= $row["applicant_id"]?>');"><i class="fas fa-wrench"></i></button>
						</td>	
						<td align="center">
							<button class="btn btn-info action" onclick="GetApplicantDetailsAppointmentDetail('<?= $row["applicant_id"]?>')"><i class="fas fa-wrench"></i></button>
						</td>
						<td align="center">
							<button class="btn btn-info action" onclick="GetApplicantDetailsReward('<?= $row["applicant_id"]?>');"><i class="fas fa-wrench"></i></button>
						</td>	
						<td align="center">
							<button class="btn btn-info action" onclick="GetApplicantDetailsVoucher('<?= $row["applicant_id"]?>')"><i class="fas fa-wrench"></i></button>
						</td>

						<td bgcolor="<?= $secondarycolor ?>" align="center" style="position: sticky; right: -1px;">
							<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataApplicant('<?= $row["applicant_id"]?>')"><i class="fas fa-info-circle"></i></button>
							<button class="btn btn-warning action" onclick="GetApplicantDetails('<?= $row["applicant_id"]?>')"><i class="fas fa-user-edit"></i></button>
							<?php 
							$enableStat = true;
							if(!$enableStat){?>
							<button class="btn btn-danger action" onclick="DeleteApplicant('<?= $row["applicant_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
							<?php }?>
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

<script>$.getScript("../js/admin/applicant.js")</script>

<script type="text/javascript">
	$('#applicantTable').DataTable({
		"pageLength": 5,
		"bStateSave": true,
	});
</script>

<script type="text/javascript">
		// RESET TIMER
		clearInterval(checkChangesTimer);
		var checkChangesTimer = setInterval(ReloadRecordsChange,60000);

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
						readRecordsApplicant();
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