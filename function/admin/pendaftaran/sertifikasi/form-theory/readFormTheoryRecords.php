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
$audit_trail_data_name = 'Pendaftaran : Sertifikasi : Form Theory';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name = '$audit_trail_data_name'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

// Ambil parameter filter tanggal
$start_date = $_POST['start_date'] ?? $_GET['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? $_GET['end_date'] ?? '';

// QUERY DATA - DENGAN FILTER TANGGAL
$query_data_all = "SELECT * FROM form_theory WHERE 1=1";

// Tambahkan kondisi WHERE untuk rentang tanggal jika ada
if (!empty($start_date) && !empty($end_date)) {
    $query_data_all .= " AND DATE(form_submitted_time) BETWEEN '$start_date' AND '$end_date'";
} elseif (!empty($start_date)) {
    $query_data_all .= " AND DATE(form_submitted_time) >= '$start_date'";
} elseif (!empty($end_date)) {
    $query_data_all .= " AND DATE(form_submitted_time) <= '$end_date'";
}

$query_data_all .= " ORDER BY form_submitted_time DESC";
$data_formTheory = query($query_data_all);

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

		#formTheoryTable th
		{
			border-color: white;
			color: <?= $row['revenue_button_font_color'] ?>;
			background-color: <?= $row['revenue_button_background_color'] ?>;
		}
		#formTheoryTable tr .sort:hover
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

<div>
	<h4>Pendaftaran Sertifikasi <i class="fas fa-angle-double-right"></i> Form Theory </h4>
</div>

<div class='my-3'></div>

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
			<button class="btn btn-primary" onclick="applyDateFilterFormTheory()">
				<i class="fas fa-filter"></i> Terapkan Filter
			</button>
			<button class="btn btn-secondary ml-2" onclick="resetDateFilterFormTheory()">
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
		<span class="badge badge-primary"><?= is_array($data_formTheory) ? count($data_formTheory) : 0 ?> Data</span>
	</p>
</div>
<?php endif; ?>

<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="formTheoryTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th rowspan="2" class="text-center align-middle sort">No.</th>
				<th rowspan="2" class="text-center align-middle sort">ID Pendaftaran</th>
				<th rowspan="2" class="text-center align-middle sort">Tanggal Submit</th>
				<th rowspan="2" class="text-center align-middle sort">Nama Pendaftar</th>
				<th rowspan="2" class="text-center align-middle sort">Email Pendaftar</th>
				<th colspan="2" class="text-center align-middle">Uploaded File</th>
				<th rowspan="2" class="text-center align-middle">Payment Summary</th>
				<th rowspan="2" class="text-center align-middle">Entry Detail</th>
				<th rowspan="2" class="text-center align-middle">Status Pendaftaran</th>
				<th class="text-center align-middle" style="position: sticky; right: -1px;border-bottom-style: none;"></th>
			</tr>
			<tr>
				<th>Payment Proof</th>
				<th>Candidate List</th>
				<th class="text-center align-top" style="position: sticky; right: -1px;border-top-style: none;">Action</th>
			</tr>
		</thead>

		<tbody id="tableFormTheoryBody">
			<?php 
			$i = 1;
			if(is_array($data_formTheory) && !empty($data_formTheory))
			{
				foreach ($data_formTheory as $row) {
					?>
					<tr style="cursor: pointer;">
						<td onclick="ViewDataFormTheory('<?= $row["form_theory_id"]?>')"><?= $i ?></td>
						
						<td title="Click to view more details" onclick="ViewDataFormTheory('<?= $row["form_theory_id"]?>')"><?= $row["form_theory_id"]?></td>
						<td title="Click to view more details" onclick="ViewDataFormTheory('<?= $row["form_theory_id"]?>')">
							<?= date('d/m/Y H:i', strtotime($row["form_submitted_time"])) ?>
						</td>

						<td title="Click to view more details" onclick="ViewDataFormTheory('<?= $row["form_theory_id"]?>')"><?= $row["applicant_name"]?></td>
						<td title="Click to view more details" onclick="ViewDataFormTheory('<?= $row["form_theory_id"]?>')"> <?= $row["applicant_email"]?></td>
						<td align="center">
							<?php if($row["uploaded_payment_proof"]) {?>
								<a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/upload_file/registrasi/proof_payment/".$row['uploaded_payment_proof'] ?>" download class="btn btn-primary action" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
							<?php } else { ?>
								<a target="_blank" download class="btn action" style="text-transform: uppercase; background-color: grey;" onclick="alert('Tidak ada file untuk diunduh')"><i class="fa fa-download"></i></a>
							<?php } ?>
						</td>	
						<td align="center">
							<?php if($row["uploaded_form"]) {?>
								<a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/upload_file/registrasi/daftar_kandidat/".$row['uploaded_form'] ?>" download class="btn btn-primary action" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
							<?php } else { ?>
							    <a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/function/admin/pendaftaran/sertifikasi/form-theory/getFormTheoryCandidate.php"?>?id=<?= base64_encode($row['form_theory_id']);?>" download class="btn btn-primary action" title="Download Candidate List" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
							<?php } ?>
						</td>
						<td align="center"><button title="View Payment Summary" class="btn btn-info action" onclick="ViewDataFormTheoryReceipt('<?= $row["form_theory_id"]?>')"><i class="fas fa-file-alt"></i></button></td>
						<td align="center"><button title="View Entry Detail" class="btn btn-info action" onclick="ViewDataFormTheory('<?= $row["form_theory_id"]?>')"><i class="fas fa-info-circle"></i></button></td>		
						
						<td formTheory_id="<?= $row["form_theory_id"]?>" bgcolor="<?= $secondarycolor ?>" align="center">
							<select class="browser-default custom-select formTheory_status_select" onchange="ChangeFormTheoryStatus('<?= $row["form_theory_id"]?>', this)">
								<option formTheory_status_color="#d3d3d3" style="background-color: #d3d3d3" <?php if($row["payment_status"] == 'menunggu diproses') echo 'selected' ?> value="menunggu diproses">Menunggu Diproses</option>
								<option formTheory_status_color="#ffff6a" style="background-color: #ffff6a" <?php if($row["payment_status"] == 'sedang diproses') echo 'selected' ?> value="sedang diproses">Sedang Diproses</option>
								<option formTheory_status_color="#63f17b" style="background-color: #63f17b" <?php if($row["payment_status"] == 'selesai') echo 'selected' ?> value="selesai">Selesai Diproses</option>
								<option formTheory_status_color="#ffbbbd" style="background-color: #ffbbbd" <?php if($row["payment_status"] == 'gagal') echo 'selected' ?> value="gagal">Proses Gagal / Dibatalkan</option>
							</select>
						</td>
						<td bgcolor="<?= $secondarycolor ?>" align="center" style="position: sticky; right: -1px;">
							<button class="btn btn-danger action" onclick="DeleteFormTheory('<?= $row["form_theory_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
						</td> 
					</tr>
					<?php 
					$i++;
				}
			} else {
				?>
				<tr>
					<td colspan="12" class="text-center">Tidak ada data ditemukan</td>
				</tr>
				<?php
			}
			?>
		</tbody>
	</table>
</div>

<script>$.getScript("../js/admin/pendaftaran/sertifikasi/formTheory.js")</script>

<script type="text/javascript">
	$('#formTheoryTable').DataTable({
		"pageLength": 10,
		"bStateSave": true,
		"dom": '<"top"lf>rt<"bottom"ip><"clear">',
		"language": {
			"search": "Cari:",
			"lengthMenu": "Tampilkan _MENU_ data per halaman",
			"zeroRecords": "Tidak ada data yang ditemukan",
			"info": "Menampilkan halaman _PAGE_ dari _PAGES_",
			"infoEmpty": "Tidak ada data tersedia",
			"infoFiltered": "(disaring dari _MAX_ total data)"
		}
	});
</script>

<script type="text/javascript">
	$(document).ready(function()
	{
		$(".formTheory_status_select").each(function () {
			var selectedOption = $('option:selected', this);
			var color = selectedOption.attr('formTheory_status_color'); 
			$(this).css('background-color', color);
		});
	});

	// DATE FILTER FUNCTIONS FOR FORM THEORY
	function applyDateFilterFormTheory() {
		var startDate = $('#startDateFilter').val();
		var endDate = $('#endDateFilter').val();
		
		// Validate dates
		if (startDate && endDate && startDate > endDate) {
			alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir');
			return;
		}
		
		// Reload with filter parameters
		readRecordsFormTheoryWithDateFilter(startDate, endDate);
	}

	function resetDateFilterFormTheory() {
		$('#startDateFilter').val('');
		$('#endDateFilter').val('');
		readRecordsFormTheoryWithDateFilter('', '');
	}

	function readRecordsFormTheoryWithDateFilter(startDate, endDate) {
		var revenueId = '<?= $_GET["revenueId"] ?? $_POST["revenueId"] ?? "" ?>';
		
		// Show loading
		$('.records_content').html('<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i><br>Memuat data...</div>');
		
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
</script>

<script type="text/javascript">
	// RESET TIMER
	clearInterval(checkChangesTimer);
	var checkChangesTimer = setInterval(ReloadRecordsChange,10000);

	function ReloadRecordsChange()
	{
		var audit_id_max = '<?= $audit_id_max_data ?>';
		var audit_trail_data_name = '<?= $audit_trail_data_name ?>';
		var startDate = $('#startDateFilter').val();
		var endDate = $('#endDateFilter').val();

		$.ajax({
			url: base_url_audit_trail + "checkAuditTraill.php",
			data: {
				audit_trail_data_name : audit_trail_data_name,
				audit_id_max : audit_id_max
			},
			method: 'POST',
			success: function(response){
				if(response == "CHANGED") {
					// Get current filter values and reload with same filters
					readRecordsFormTheoryWithDateFilter(startDate, endDate);
				}
			},fail: function(xhr, status, error){
				console.error('Error:', xhr.status);
			}
		});
	}
</script>