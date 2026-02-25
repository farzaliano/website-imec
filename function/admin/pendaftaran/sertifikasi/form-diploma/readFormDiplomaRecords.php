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
$audit_trail_data_name = 'Pendaftaran : Sertifikasi : Form Diploma';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name = '$audit_trail_data_name'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

$digital_type = "Digital Exam";
$live_type = "Live Exam";

// Ambil parameter filter tanggal
$start_date = $_POST['start_date'] ?? $_GET['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? $_GET['end_date'] ?? '';

// QUERY DATA LIVE - DENGAN FILTER TANGGAL
$query_data_all = "SELECT * FROM form_diploma WHERE exam_type = '$live_type'";

// Tambahkan kondisi WHERE untuk rentang tanggal jika ada
if (!empty($start_date) && !empty($end_date)) {
    $query_data_all .= " AND DATE(form_submitted_time) BETWEEN '$start_date' AND '$end_date'";
} elseif (!empty($start_date)) {
    $query_data_all .= " AND DATE(form_submitted_time) >= '$start_date'";
} elseif (!empty($end_date)) {
    $query_data_all .= " AND DATE(form_submitted_time) <= '$end_date'";
}

$query_data_all .= " ORDER BY form_diploma_id DESC";
$data_formDiploma = query($query_data_all);

// QUERY DATA DIGITAL - DENGAN FILTER TANGGAL
$query_data_all_digital = "SELECT * FROM form_diploma WHERE exam_type = '$digital_type'";

if (!empty($start_date) && !empty($end_date)) {
    $query_data_all_digital .= " AND DATE(form_submitted_time) BETWEEN '$start_date' AND '$end_date'";
} elseif (!empty($start_date)) {
    $query_data_all_digital .= " AND DATE(form_submitted_time) >= '$start_date'";
} elseif (!empty($end_date)) {
    $query_data_all_digital .= " AND DATE(form_submitted_time) <= '$end_date'";
}

$query_data_all_digital .= " ORDER BY form_diploma_id DESC";
$data_formDiploma_digital = query($query_data_all_digital);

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
		#formDiplomaTable th, #formDiplomaDigitalTable th
		{
			border-color: white;
			color: <?= $row['revenue_button_font_color'] ?>;
			background-color: <?= $row['revenue_button_background_color'] ?>;
		}
		#formDiplomaTable tr .sort:hover, #formDiplomaDigitalTable tr .sort:hover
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
		<h4>Pendaftaran Sertifikasi <i class="fas fa-angle-double-right"></i> Form Diploma :</h4>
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
				<button class="btn btn-primary" onclick="applyDateFilterFormDiploma()">
					<i class="fas fa-filter"></i> Terapkan Filter
				</button>
				<button class="btn btn-secondary ml-2" onclick="resetDateFilterFormDiploma()">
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
			<span class="badge badge-primary"><?= is_array($data_formDiploma) ? count($data_formDiploma) : 0 ?> Live Exam</span>
			<span class="badge badge-success"><?= is_array($data_formDiploma_digital) ? count($data_formDiploma_digital) : 0 ?> Digital Exam</span>
		</p>
	</div>
	<?php endif; ?>

	<h4>Exam Type : Live</h4>

	<!-- RECORD TABLE -->
	<div class="table-responsive">
		<table id="formDiplomaTable" class="table table-bordered table-hover">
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

			<tbody id="tableFormDiplomaBody">
				<?php 
				$i = 1;
				if(is_array($data_formDiploma) && !empty($data_formDiploma))
				{
					foreach ($data_formDiploma as $row) {
						?>
						<tr style="cursor: pointer;">
							<td onclick="ViewDataFormDiploma('<?= $row["form_diploma_id"]?>')"><?= $i ?></td>
							<td title="Click to view more details" onclick="ViewDataFormDiploma('<?= $row["form_diploma_id"]?>')"><?= $row["form_diploma_id"]?></td>
							<td title="Click to view more details" onclick="ViewDataFormDiploma('<?= $row["form_diploma_id"]?>')">
								<?= date('d/m/Y H:i', strtotime($row["form_submitted_time"])) ?>
							</td>
							<td title="Click to view more details" onclick="ViewDataFormDiploma('<?= $row["form_diploma_id"]?>')"><?= $row["applicant_name"]?></td>
							<td title="Click to view more details" onclick="ViewDataFormDiploma('<?= $row["form_diploma_id"]?>')"> <?= $row["applicant_email"]?></td>
							<td align="center">
								<?php if($row["uploaded_payment_proof"]) {?>
									<a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/upload_file/registrasi/proof_payment/".$row['uploaded_payment_proof'] ?>" download class="btn btn-primary action" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
								<?php } else { ?>
									<a target="_blank" download class="btn action" style="text-transform: uppercase; background-color: grey;" onclick="alert('Tidak ada file untuk diunduh')"><i class="fa fa-download"></i></a>
								<?php } ?>
							</td>	
							<td align="center"><button title="View Payment Summary" class="btn btn-info action" onclick="ViewDataFormDiplomaReceipt('<?= $row["form_diploma_id"]?>')"><i class="fas fa-file-alt"></i></button></td>
							<td align="center"><button title="View Entry Detail" class="btn btn-info action" onclick="ViewDataFormDiploma('<?= $row["form_diploma_id"]?>')"><i class="fas fa-info-circle"></i></button></td>		
							<td formDiploma_id="<?= $row["form_diploma_id"]?>" bgcolor="<?= $secondarycolor ?>" align="center">
								<select class="browser-default custom-select formDiploma_status_select" onchange="ChangeFormDiplomaStatus('<?= $row["form_diploma_id"]?>', this)">
									<option formDiploma_status_color="#d3d3d3" style="background-color: #d3d3d3" <?php if($row["payment_status"] == 'menunggu diproses') echo 'selected' ?> value="menunggu diproses">Menunggu Diproses</option>
									<option formDiploma_status_color="#ffff6a" style="background-color: #ffff6a" <?php if($row["payment_status"] == 'sedang diproses') echo 'selected' ?> value="sedang diproses">Sedang Diproses</option>
									<option formDiploma_status_color="#63f17b" style="background-color: #63f17b" <?php if($row["payment_status"] == 'selesai') echo 'selected' ?> value="selesai">Selesai Diproses</option>
									<option formDiploma_status_color="#ffbbbd" style="background-color: #ffbbbd" <?php if($row["payment_status"] == 'gagal') echo 'selected' ?> value="gagal">Proses Gagal / Dibatalkan</option>
								</select>
							</td>
							<td bgcolor="<?= $secondarycolor ?>" align="center" style="position: sticky; right: -1px;">
								<button class="btn btn-danger action" onclick="DeleteFormDiploma('<?= $row["form_diploma_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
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
		<table id="formDiplomaDigitalTable" class="table table-bordered table-hover">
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

			<tbody id="tableFormDiplomaDigitalBody">
				<?php 
				$i = 1;
				if(is_array($data_formDiploma_digital) && !empty($data_formDiploma_digital))
				{
					foreach ($data_formDiploma_digital as $row) {
						?>
						<tr style="cursor: pointer;">
							<td onclick="ViewDataFormDiploma('<?= $row["form_diploma_id"]?>')"><?= $i ?></td>
							<td title="Click to view more details" onclick="ViewDataFormDiploma('<?= $row["form_diploma_id"]?>')"><?= $row["form_diploma_id"]?></td>
							<td title="Click to view more details" onclick="ViewDataFormDiploma('<?= $row["form_diploma_id"]?>')">
								<?= date('d/m/Y H:i', strtotime($row["form_submitted_time"])) ?>
							</td>
							<td title="Click to view more details" onclick="ViewDataFormDiploma('<?= $row["form_diploma_id"]?>')"><?= $row["applicant_name"]?></td>
							<td title="Click to view more details" onclick="ViewDataFormDiploma('<?= $row["form_diploma_id"]?>')"> <?= $row["applicant_email"]?></td>
							<td align="center">
								<?php if($row["uploaded_payment_proof"]) {?>
									<a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/upload_file/registrasi/proof_payment/".$row['uploaded_payment_proof'] ?>" download class="btn btn-primary action" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
								<?php } else { ?>
									<a target="_blank" download class="btn action" style="text-transform: uppercase; background-color: grey;" onclick="alert('Tidak ada file untuk diunduh')"><i class="fa fa-download"></i></a>
								<?php } ?>
							</td>	
							<td align="center"><button title="View Payment Summary" class="btn btn-info action" onclick="ViewDataFormDiplomaReceipt('<?= $row["form_diploma_id"]?>')"><i class="fas fa-file-alt"></i></button></td>
							<td align="center"><button title="View Entry Detail" class="btn btn-info action" onclick="ViewDataFormDiploma('<?= $row["form_diploma_id"]?>')"><i class="fas fa-info-circle"></i></button></td>		
							<td formDiploma_id="<?= $row["form_diploma_id"]?>" bgcolor="<?= $secondarycolor ?>" align="center">
								<select class="browser-default custom-select formDiploma_status_select" onchange="ChangeFormDiplomaStatus('<?= $row["form_diploma_id"]?>', this)">
									<option formDiploma_status_color="#d3d3d3" style="background-color: #d3d3d3" <?php if($row["payment_status"] == 'menunggu diproses') echo 'selected' ?> value="menunggu diproses">Menunggu Diproses</option>
									<option formDiploma_status_color="#ffff6a" style="background-color: #ffff6a" <?php if($row["payment_status"] == 'sedang diproses') echo 'selected' ?> value="sedang diproses">Sedang Diproses</option>
									<option formDiploma_status_color="#63f17b" style="background-color: #63f17b" <?php if($row["payment_status"] == 'selesai') echo 'selected' ?> value="selesai">Selesai Diproses</option>
									<option formDiploma_status_color="#ffbbbd" style="background-color: #ffbbbd" <?php if($row["payment_status"] == 'gagal') echo 'selected' ?> value="gagal">Proses Gagal / Dibatalkan</option>
								</select>
							</td>
							<td bgcolor="<?= $secondarycolor ?>" align="center" style="position: sticky; right: -1px;">
								<button class="btn btn-danger action" onclick="DeleteFormDiploma('<?= $row["form_diploma_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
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

<script>$.getScript("../js/admin/pendaftaran/sertifikasi/formDiploma.js")</script>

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
		$(".formDiploma_status_select").each(function () {
			var selectedOption = $('option:selected', this);
			var color = selectedOption.attr('formDiploma_status_color'); 
			$(this).css('background-color', color);
		});
	});
</script>

<script type="text/javascript">
	// DATE FILTER FUNCTIONS FOR FORM DIPLOMA
	function applyDateFilterFormDiploma() {
		var startDate = $('#startDateFilter').val();
		var endDate = $('#endDateFilter').val();
		
		// Validate dates
		if (startDate && endDate && startDate > endDate) {
			alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir');
			return;
		}
		
		// Reload with filter parameters
		readRecordsFormDiplomaWithDateFilter(startDate, endDate);
	}

	function resetDateFilterFormDiploma() {
		$('#startDateFilter').val('');
		$('#endDateFilter').val('');
		readRecordsFormDiplomaWithDateFilter('', '');
	}

	function readRecordsFormDiplomaWithDateFilter(startDate, endDate) {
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
					readRecordsFormDiplomaWithDateFilter(startDate, endDate);
				}
			},
			fail: function(xhr, status, error){
				console.error('Error:', xhr.status);
			}
		});
	}
</script>