<?php 

session_start();
include '../../../../query.php';
include '../../../../dbc.php';

// LOGIN CHECK
if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../../i-mec-org/signout-page.php");
	exit;
}

/*GET AUDIT TRAIL MAX ID*/
$audit_trail_data_name = 'Pendaftaran : Sertifikasi : Form drama';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name = '$audit_trail_data_name'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

$digital_type = "Digital Exam";
$live_type = "Live Exam";

// Ambil parameter filter tanggal
$start_date = $_POST['start_date'] ?? $_GET['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? $_GET['end_date'] ?? '';

// QUERY DATA LIVE - DENGAN FILTER TANGGAL
$query_data_all = "SELECT * FROM form_drama WHERE exam_type = '$live_type'";

// Tambahkan kondisi WHERE untuk rentang tanggal jika ada
if (!empty($start_date) && !empty($end_date)) {
    $query_data_all .= " AND DATE(form_submitted_time) BETWEEN '$start_date' AND '$end_date'";
} elseif (!empty($start_date)) {
    $query_data_all .= " AND DATE(form_submitted_time) >= '$start_date'";
} elseif (!empty($end_date)) {
    $query_data_all .= " AND DATE(form_submitted_time) <= '$end_date'";
}

$query_data_all .= " ORDER BY form_drama_id DESC";
$data_formdrama = query($query_data_all);

// QUERY DATA DIGITAL - DENGAN FILTER TANGGAL
$query_data_all_digital = "SELECT * FROM form_drama WHERE exam_type = '$digital_type'";

if (!empty($start_date) && !empty($end_date)) {
    $query_data_all_digital .= " AND DATE(form_submitted_time) BETWEEN '$start_date' AND '$end_date'";
} elseif (!empty($start_date)) {
    $query_data_all_digital .= " AND DATE(form_submitted_time) >= '$start_date'";
} elseif (!empty($end_date)) {
    $query_data_all_digital .= " AND DATE(form_submitted_time) <= '$end_date'";
}

$query_data_all_digital .= " ORDER BY form_drama_id DESC";
$data_formdrama_digital = query($query_data_all_digital);

?>

<!-- STYLE -->
<?php
if(isset($_GET["revenueId"]) || isset($_POST["revenueId"]))
{
	$id = $_GET["revenueId"] ?? $_POST["revenueId"] ?? '';
	$sql = "select revenue_button_background_color, revenue_button_font_color from revenue where revenue_id = '$id'";

	$result = mysqli_query($dbconn,$sql);
	$row = mysqli_fetch_assoc($result);
	$primarycolor = $row['revenue_button_background_color'];
	$secondarycolor = $row['revenue_button_font_color'];
	?>
	<style type="text/css">
		#formdramaTable th, #formdramaDigitalTable th
		{
			border-color: white;
			color: <?= $row['revenue_button_font_color'] ?>;
			background-color: <?= $row['revenue_button_background_color'] ?>;
		}
		#formdramaTable tr .sort:hover, #formdramaDigitalTable tr .sort:hover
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
		.date-filter-container {
			background-color: #f8f9fa;
			padding: 15px;
			border-radius: 5px;
			margin-bottom: 20px;
			border: 1px solid #dee2e6;
		}
	</style>
<?php } ?>

<!-- CONTAINER UNTUK AJAX CONTENT -->
<div class="records_content">
	<div>
		<h4>Pendaftaran Sertifikasi <i class="fas fa-angle-double-right"></i> Form drama :</h4>
	</div>

	<div class='my-5'></div>

	<!-- DATE FILTER SECTION -->
	<div class="date-filter-container">
		<div class="row">
			<div class="col-md-3">
				<label for="startDateFilter" style="color: blue;">Dari Tanggal</label>
				<input type="date" id="startDateFilter" class="form-control" value="<?= $start_date ?>">
			</div>
			<div class="col-md-3">
				<label for="endDateFilter" style="color: blue;">Sampai Tanggal</label>
				<input type="date" id="endDateFilter" class="form-control" value="<?= $end_date ?>">
			</div>
			<div class="col-md-3">
				<label>&nbsp;</label><br>
				<button class="btn btn-primary" onclick="applyDateFilterFormdrama()">
					<i class="fas fa-filter"></i> Terapkan Filter
				</button>
				<button class="btn btn-secondary ml-2" onclick="resetDateFilterFormdrama()">
					<i class="fas fa-times"></i> Reset
				</button>
			</div>
		</div>
	</div>

	<!-- INFO FILTER AKTIF -->
	<?php if (!empty($start_date) || !empty($end_date)): ?>
	<div class="alert alert-info mb-4">
		<h6><i class="fas fa-info-circle"></i> <strong>Filter Sedang Aktif:</strong></h6>
		<p class="mb-1">
			<?php 
			if (!empty($start_date) && !empty($end_date)) {
				echo "Menampilkan data dari tanggal <strong>" . date('d F Y', strtotime($start_date)) . "</strong> sampai <strong>" . date('d F Y', strtotime($end_date)) . "</strong>";
			} elseif (!empty($start_date)) {
				echo "Menampilkan data dari tanggal <strong>" . date('d F Y', strtotime($start_date)) . "</strong> sampai data terbaru";
			} elseif (!empty($end_date)) {
				echo "Menampilkan data sampai tanggal <strong>" . date('d F Y', strtotime($end_date)) . "</strong>";
			}
			?>
		</p>
		<p class="mb-0">
			Jumlah data yang ditemukan: 
			<span class="badge badge-primary"><?= is_array($data_formdrama) ? count($data_formdrama) : 0 ?> Live Exam</span>
			<span class="badge badge-success"><?= is_array($data_formdrama_digital) ? count($data_formdrama_digital) : 0 ?> Digital Exam</span>
		</p>
	</div>
	<?php endif; ?>

	<h4>Exam Type : Live</h4>

	<!-- RECORD TABLE -->
	<div class="table-responsive">
		<table id="formdramaTable" class="table table-bordered table-hover">
			<thead class="thead-dark">
				<tr>
					<th class="text-center align-middle sort">No.</th>
					<th class="text-center align-middle sort">ID Pendaftaran</th>
					<th class="text-center align-middle sort">Tanggal Submit</th>
					<th class="text-center align-middle sort">Nama Pendaftar</th>
					<th class="text-center align-middle sort">Email Pendaftar</th>
					<th class="text-center align-middle">Payment Proof</th>
					<th class="text-center align-middle">Payment Summary</th>
					<th class="text-center align-middle">Entry Detail</th>
					<th class="text-center align-middle">Status Pendaftaran</th>
					<th class="text-center align-top" style="position: sticky; right: -1px;border-top-style: none;">Action</th>
				</tr>
			</thead>

			<tbody id="tableFormdramaBody">
				<?php 
				$i = 1;
				if(is_array($data_formdrama) && !empty($data_formdrama))
				{
					foreach ($data_formdrama as $row) {
						?>
						<tr style="cursor: pointer;">
							<td onclick="ViewDataFormdrama('<?= $row["form_drama_id"]?>')"><?= $i ?></td>
							<td title="Click to view more details" onclick="ViewDataFormdrama('<?= $row["form_drama_id"]?>')"><?= $row["form_drama_id"]?></td>
							<td title="Click to view more details" onclick="ViewDataFormdrama('<?= $row["form_drama_id"]?>')">
								<?= date('d/m/Y H:i', strtotime($row["form_submitted_time"])) ?>
							</td>
							<td title="Click to view more details" onclick="ViewDataFormdrama('<?= $row["form_drama_id"]?>')"><?= $row["applicant_name"]?></td>
							<td title="Click to view more details" onclick="ViewDataFormdrama('<?= $row["form_drama_id"]?>')"> <?= $row["applicant_email"]?></td>
							<td align="center">
								<?php if($row["uploaded_payment_proof"]) {?>
									<a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/upload_file/registrasi/proof_payment/".$row['uploaded_payment_proof'] ?>" download class="btn btn-primary action" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
								<?php } else { ?>
									<a target="_blank" download class="btn action" style="text-transform: uppercase; background-color: grey;" onclick="alert('Tidak ada file untuk diunduh')"><i class="fa fa-download"></i></a>
								<?php } ?>
							</td>	
							<td align="center"><button title="View Payment Summary" class="btn btn-info action" onclick="ViewDataFormdramaReceipt('<?= $row["form_drama_id"]?>')"><i class="fas fa-file-alt"></i></button></td>
							<td align="center"><button title="View Entry Detail" class="btn btn-info action" onclick="ViewDataFormdrama('<?= $row["form_drama_id"]?>')"><i class="fas fa-info-circle"></i></button></td>		
							<td formdrama_id="<?= $row["form_drama_id"]?>" bgcolor="<?= $secondarycolor ?>" align="center">
								<select class="browser-default custom-select formdrama_status_select" onchange="ChangeFormDramaStatus('<?= $row["form_drama_id"]?>', this)">
									<option formdrama_status_color="#d3d3d3" style="background-color: #d3d3d3" <?php if($row["payment_status"] == 'menunggu diproses') echo 'selected' ?> value="menunggu diproses">Menunggu Diproses</option>
									<option formdrama_status_color="#ffff6a" style="background-color: #ffff6a" <?php if($row["payment_status"] == 'sedang diproses') echo 'selected' ?> value="sedang diproses">Sedang Diproses</option>
									<option formdrama_status_color="#63f17b" style="background-color: #63f17b" <?php if($row["payment_status"] == 'selesai') echo 'selected' ?> value="selesai">Selesai Diproses</option>
									<option formdrama_status_color="#ffbbbd" style="background-color: #ffbbbd" <?php if($row["payment_status"] == 'gagal') echo 'selected' ?> value="gagal">Proses Gagal / Dibatalkan</option>
								</select>
							</td>
							<td bgcolor="<?= $secondarycolor ?>" align="center" style="position: sticky; right: -1px;">
								<button class="btn btn-danger action" onclick="DeleteFormdrama('<?= $row["form_drama_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
							</td> 
						</tr>
						<?php 
						$i++;
					}
				} else {
					echo '<tr><td colspan="10" class="text-center">Tidak ada data ditemukan.</td></tr>';
				}
				?>
			</tbody>
		</table>
	</div>		
	<div class='my-5'></div>

	<h4>Exam Type : Digital</h4>
	
	<div class="table-responsive">		
		<table id="formdramaDigitalTable" class="table table-bordered table-hover">
			<thead class="thead-dark">
				<tr>
					<th class="text-center align-middle sort">No.</th>
					<th class="text-center align-middle sort">ID Pendaftaran</th>
					<th class="text-center align-middle sort">Tanggal Submit</th>
					<th class="text-center align-middle sort">Nama Pendaftar</th>
					<th class="text-center align-middle sort">Email Pendaftar</th>
					<th class="text-center align-middle">Payment Proof</th>
					<th class="text-center align-middle">Payment Summary</th>
					<th class="text-center align-middle">Entry Detail</th>
					<th class="text-center align-middle">Status Pendaftaran</th>
					<th class="text-center align-top" style="position: sticky; right: -1px;border-top-style: none;">Action</th>
				</tr>
			</thead>

			<tbody id="tableFormdramaDigitalBody">
				<?php 
				$i = 1;
				if(is_array($data_formdrama_digital) && !empty($data_formdrama_digital))
				{
					foreach ($data_formdrama_digital as $row) {
						?>
						<tr style="cursor: pointer;">
							<td onclick="ViewDataFormdrama('<?= $row["form_drama_id"]?>')"><?= $i ?></td>
							<td title="Click to view more details" onclick="ViewDataFormdrama('<?= $row["form_drama_id"]?>')"><?= $row["form_drama_id"]?></td>
							<td title="Click to view more details" onclick="ViewDataFormdrama('<?= $row["form_drama_id"]?>')">
								<?= date('d/m/Y H:i', strtotime($row["form_submitted_time"])) ?>
							</td>
							<td title="Click to view more details" onclick="ViewDataFormdrama('<?= $row["form_drama_id"]?>')"><?= $row["applicant_name"]?></td>
							<td title="Click to view more details" onclick="ViewDataFormdrama('<?= $row["form_drama_id"]?>')"> <?= $row["applicant_email"]?></td>
							<td align="center">
								<?php if($row["uploaded_payment_proof"]) {?>
									<a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/upload_file/registrasi/proof_payment/".$row['uploaded_payment_proof'] ?>" download class="btn btn-primary action" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
								<?php } else { ?>
									<a target="_blank" download class="btn action" style="text-transform: uppercase; background-color: grey;" onclick="alert('Tidak ada file untuk diunduh')"><i class="fa fa-download"></i></a>
								<?php } ?>
							</td>	
							<td align="center"><button title="View Payment Summary" class="btn btn-info action" onclick="ViewDataFormdramaReceipt('<?= $row["form_drama_id"]?>')"><i class="fas fa-file-alt"></i></button></td>
							<td align="center"><button title="View Entry Detail" class="btn btn-info action" onclick="ViewDataFormdrama('<?= $row["form_drama_id"]?>')"><i class="fas fa-info-circle"></i></button></td>		
							<td formdrama_id="<?= $row["form_drama_id"]?>" bgcolor="<?= $secondarycolor ?>" align="center">
								<select class="browser-default custom-select formdrama_status_select" 
									onchange="ChangeFormDramaStatus('<?= $row['form_drama_id']?>', this)">
								</select>
							</td>
							<td bgcolor="<?= $secondarycolor ?>" align="center" style="position: sticky; right: -1px;">
								<button class="btn btn-danger action" onclick="DeleteFormrama('<?= $row["form_drama_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
							</td> 
						</tr>
						<?php 
						$i++;
					}
				} else {
					echo '<tr><td colspan="10" class="text-center">Tidak ada data ditemukan.</td></tr>';
				}
				?>
			</tbody>
		</table>
	</div>
</div>

<script src="../js/admin/pendaftaran/sertifikasi/formDrama.js"></script>

<script type="text/javascript">
	$('.table').DataTable({
		"pageLength": 10,
		"bStateSave": true,
		"ordering": false,
		"searching": true,
		"paging": true
	});
</script>

<script type="text/javascript">
	$(document).ready(function()
	{
		$(".formdrama_status_select").each(function () {
			var selectedOption = $('option:selected', this);
			var color = selectedOption.attr('formdrama_status_color'); 
			$(this).css('background-color', color);
		});
	});
</script>

<script type="text/javascript">
	// DATE FILTER FUNCTIONS FOR FORM drama
	function applyDateFilterFormdrama() {
		var startDate = $('#startDateFilter').val();
		var endDate = $('#endDateFilter').val();
		
		// Validate dates
		if (startDate && endDate && startDate > endDate) {
			alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir');
			return;
		}
		
		// Reload with filter parameters
		readRecordsFormdramaWithDateFilter(startDate, endDate);
	}

	function resetDateFilterFormdrama() {
		$('#startDateFilter').val('');
		$('#endDateFilter').val('');
		readRecordsFormdramaWithDateFilter('', '');
	}

	function readRecordsFormdramaWithDateFilter(startDate, endDate) {
		var revenueId = '<?= $_GET["revenueId"] ?? $_POST["revenueId"] ?? "" ?>';
		
		// Show loading
		$('.records_content').html('<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i><br>Memuat data...</div>');
		
		// POST ke file yang sama
		$.post("<?= $_SERVER['PHP_SELF'] ?>", {
			start_date: startDate,
			end_date: endDate,
			revenueId: revenueId
		},
		function (data, status) {
			$('.records_content').html(data);
		}).fail(function() {
			alert('Terjadi kesalahan saat memuat data. Silakan refresh halaman.');
		});
	}

	// RESET TIMER
	clearInterval(checkChangesTimer);
	var checkChangesTimer = setInterval(ReloadRecordsChange, 10000);

	function ReloadRecordsChange() {
		var audit_id_max = '<?= $audit_id_max_data ?>';
		var audit_trail_data_name = '<?= $audit_trail_data_name ?>';
		var startDate = $('#startDateFilter').val();
		var endDate = $('#endDateFilter').val();

		$.ajax({
			url: base_url_audit_trail + "checkAuditTraill.php",
			data: {
				audit_trail_data_name: audit_trail_data_name,
				audit_id_max: audit_id_max
			},
			method: 'POST',
			success: function(response){
				if(response == "CHANGED") {
					// Get current filter values and reload with same filters
					readRecordsFormdramaWithDateFilter(startDate, endDate);
				}
			},
			fail: function(xhr, status, error){
				console.error('Error:', xhr.status);
			}
		});
	}
</script>