<?php 
session_start();
include '../../../../query.php';
include '../../../../dbc.php';

// LOGIN CHECK
if (!isset($_SESSION["bypass"])) {
    header("Location: ../../../../../i-mec-org/signout-page.php");
    exit;
}

/* GET AUDIT TRAIL MAX ID */
$audit_trail_data_name = 'Pendaftaran : Sertifikasi : Form Solo';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name = '$audit_trail_data_name'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

/* GET CATEGORY */
$get_form_solo_genre = $_POST["genre"] ?? $_GET["genre"] ?? '';
$get_form_solo_form_type = $_POST["form"] ?? $_GET["form"] ?? '';

$digital_type = "Digital Exam";
$live_type = "Live Exam";

switch ($get_form_solo_genre) {
    case "CL": $genre_name = 'Classical'; break;
    case "RP": $genre_name = 'Rock and Pop'; break;
    case "TH": $genre_name = 'Theory'; break;
    case "DP": $genre_name = 'Diploma'; break;
    default: $genre_name = '-';
}

switch ($get_form_solo_form_type) {
    case "SGE": $form_type = 'Solo Grade Exam'; break;
    case "SPC": $form_type = 'Solo Performance Certificate'; break;
    case "DCC": $form_type = 'Duet & Choral Certificate'; break;
    case "GRC": $form_type = 'Group Performance Certificate'; break;
    case "TGE": $form_type = 'Music Theory'; break;
    case "MDP": $form_type = 'Music Diploma'; break;
    default: $form_type = '-';
}

// Ambil parameter filter tanggal
$start_date = $_POST['start_date'] ?? $_GET['start_date'] ?? '';
$end_date = $_POST['end_date'] ?? $_GET['end_date'] ?? '';

// QUERY DATA LIVE - DENGAN FILTER TANGGAL
$query_data_all = "SELECT * FROM form_solo WHERE genre_name = '$genre_name' AND exam_type = '$live_type'";

// Tambahkan kondisi WHERE untuk rentang tanggal jika ada
if (!empty($start_date) && !empty($end_date)) {
    $query_data_all .= " AND DATE(form_submitted_time) BETWEEN '$start_date' AND '$end_date'";
} elseif (!empty($start_date)) {
    $query_data_all .= " AND DATE(form_submitted_time) >= '$start_date'";
} elseif (!empty($end_date)) {
    $query_data_all .= " AND DATE(form_submitted_time) <= '$end_date'";
}

$query_data_all .= " ORDER BY form_submitted_time DESC";
$data_formSolo = query($query_data_all);

// QUERY DATA DIGITAL - DENGAN FILTER TANGGAL
$query_data_all_digital = "SELECT * FROM form_solo WHERE genre_name = '$genre_name' AND exam_type = '$digital_type'";

// Tambahkan kondisi WHERE untuk rentang tanggal jika ada
if (!empty($start_date) && !empty($end_date)) {
    $query_data_all_digital .= " AND DATE(form_submitted_time) BETWEEN '$start_date' AND '$end_date'";
} elseif (!empty($start_date)) {
    $query_data_all_digital .= " AND DATE(form_submitted_time) >= '$start_date'";
} elseif (!empty($end_date)) {
    $query_data_all_digital .= " AND DATE(form_submitted_time) <= '$end_date'";
}

$query_data_all_digital .= " ORDER BY form_submitted_time DESC";
$data_formSolo_digital = query($query_data_all_digital);

?>

<!-- STYLE -->
<?php
if (isset($_GET["revenueId"]) || isset($_POST["revenueId"])) {
    $id = $_GET["revenueId"] ?? $_POST["revenueId"] ?? '';
    $sql = "SELECT revenue_button_background_color, revenue_button_font_color FROM revenue WHERE revenue_id = '$id'";
    $result = mysqli_query($dbconn, $sql);
    $row = mysqli_fetch_assoc($result);
    $primarycolor = $row['revenue_button_background_color'];
    $secondarycolor = $row['revenue_button_font_color'];
    ?>
    <style type="text/css">
        #formSoloTable th, #formSoloDigitalTable th {
            border-color: white;
            color: <?= $row['revenue_button_font_color'] ?>;
            background-color: <?= $row['revenue_button_background_color'] ?>;
        }
        #formSoloTable tr .sort:hover, #formSoloDigitalTable tr .sort:hover {
            cursor: pointer;
            color: <?= $row['revenue_button_background_color'] ?>;
            background-color: <?= $row['revenue_button_font_color'] ?>;
        }
        .action {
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
    <h4>Pendaftaran Sertifikasi <i class="fas fa-angle-double-right"></i> <?= htmlspecialchars($genre_name) ?> <i class="fas fa-angle-double-right"></i> <?= htmlspecialchars($form_type) ?> </h4>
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
            <button class="btn btn-primary" onclick="applyDateFilterFormSolo()">
                <i class="fas fa-filter"></i> Terapkan Filter
            </button>
            <button class="btn btn-secondary ml-2" onclick="resetDateFilterFormSolo()">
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
        <span class="badge badge-primary"><?= is_array($data_formSolo) ? count($data_formSolo) : 0 ?> Live Exam</span>
        <span class="badge badge-success"><?= is_array($data_formSolo_digital) ? count($data_formSolo_digital) : 0 ?> Digital Exam</span>
    </p>
</div>
<?php endif; ?>

<h4><i class="fas fa-desktop"></i> Exam Type : Live</h4>

<!-- RECORD TABLE -->
<div class="table-responsive">
    <table id="formSoloTable" class="table table-bordered table-hover">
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
        <tbody id="tableFormSoloBody">
            <?php 
            if (is_array($data_formSolo) && !empty($data_formSolo)) {
                $i = 1;
                foreach ($data_formSolo as $row) {
                    ?>
                    <tr style="cursor: pointer;">
                        <td onclick="ViewDataFormSolo('<?= htmlspecialchars($row["form_solo_id"])?>')"><?= $i ?></td>
                        <td title="Click to view more details" onclick="ViewDataFormSolo('<?= htmlspecialchars($row["form_solo_id"])?>')"><?= htmlspecialchars($row["form_solo_id"])?></td>
                        <td title="Click to view more details" onclick="ViewDataFormSolo('<?= htmlspecialchars($row["form_solo_id"])?>')">
                            <?= date('d/m/Y H:i', strtotime($row["form_submitted_time"])) ?>
                        </td>
                        <td title="Click to view more details" onclick="ViewDataFormSolo('<?= htmlspecialchars($row["form_solo_id"])?>')"><?= htmlspecialchars($row["applicant_name"])?></td>
                        <td title="Click to view more details" onclick="ViewDataFormSolo('<?= htmlspecialchars($row["form_solo_id"])?>')"> <?= htmlspecialchars($row["applicant_email"])?></td>
                        <td align="center">
                            <?php if($row["uploaded_payment_proof"]): ?>
                                <a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/upload_file/registrasi/proof_payment/".$row['uploaded_payment_proof'] ?>" download class="btn btn-primary action" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
                            <?php else: ?>
                                <a target="_blank" download class="btn action" style="text-transform: uppercase; background-color: grey;" onclick="alert('Tidak ada file untuk diunduh')"><i class="fa fa-download"></i></a>
                            <?php endif; ?>
                        </td>	
                        <td align="center">
                            <?php if($row["uploaded_form"]): ?>
                                <a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/upload_file/registrasi/daftar_kandidat/".$row['uploaded_form'] ?>" download class="btn btn-primary action" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
                            <?php else: ?>
                                <a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/function/admin/pendaftaran/sertifikasi/form-solo/getFormSoloCandidate.php"?>?id=<?= base64_encode($row['form_solo_id']);?>" download class="btn btn-primary action" title="Download Candidate List" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
                            <?php endif; ?>
                        </td>
                        <td align="center"><button title="View Payment Summary" class="btn btn-info action" onclick="ViewDataFormSoloReceipt('<?= htmlspecialchars($row["form_solo_id"])?>')"><i class="fas fa-file-alt"></i></button></td>
                        <td align="center"><button title="View Entry Detail" class="btn btn-info action" onclick="ViewDataFormSolo('<?= htmlspecialchars($row["form_solo_id"])?>')"><i class="fas fa-info-circle"></i></button></td>		
                        <td formSolo_id="<?= htmlspecialchars($row["form_solo_id"])?>" bgcolor="<?= $secondarycolor ?>" align="center">
                            <select class="browser-default custom-select formSolo_status_select" onchange="ChangeFormSoloStatus('<?= htmlspecialchars($row["form_solo_id"])?>', this,'<?= htmlspecialchars($get_form_solo_genre) ?>','<?= htmlspecialchars($get_form_solo_form_type) ?>')">
                                <option formSolo_status_color="#d3d3d3" style="background-color: #d3d3d3" <?= $row["payment_status"] == 'menunggu diproses' ? 'selected' : '' ?> value="menunggu diproses">Menunggu Diproses</option>
                                <option formSolo_status_color="#ffff6a" style="background-color: #ffff6a" <?= $row["payment_status"] == 'sedang diproses' ? 'selected' : '' ?> value="sedang diproses">Sedang Diproses</option>
                                <option formSolo_status_color="#63f17b" style="background-color: #63f17b" <?= $row["payment_status"] == 'selesai' ? 'selected' : '' ?> value="selesai">Selesai Diproses</option>
                                <option formSolo_status_color="#ffbbbd" style="background-color: #ffbbbd" <?= $row["payment_status"] == 'gagal' ? 'selected' : '' ?> value="gagal">Proses Gagal / Dibatalkan</option>
                            </select>
                        </td>
                        <td bgcolor="<?= $secondarycolor ?>" align="center" style="position: sticky; right: -1px;">
                            <button class="btn btn-danger action" onclick="DeleteFormSolo('<?= htmlspecialchars($row["form_solo_id"])?>','<?= htmlspecialchars($get_form_solo_genre) ?>','<?= htmlspecialchars($get_form_solo_form_type) ?>')"><i class="fas fa-trash-alt"> </i> </button>
                        </td> 
                    </tr>
                    <?php 
                    $i++;
                }
            } else {
                echo '<tr><td colspan="11" class="text-center">Tidak ada data ditemukan.</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>

<div class='my-5'></div>
<h4><i class="fas fa-laptop-code"></i> Exam Type : Digital</h4>

<div class="table-responsive">
    <table id="formSoloDigitalTable" class="table table-bordered table-hover">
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
        <tbody id="tableFormSoloDigitalBody">
            <?php 
            if (is_array($data_formSolo_digital) && !empty($data_formSolo_digital)) {
                $i = 1;
                foreach ($data_formSolo_digital as $row) {
                    ?>
                    <tr style="cursor: pointer;">
                        <td onclick="ViewDataFormSolo('<?= htmlspecialchars($row["form_solo_id"])?>')"><?= $i ?></td>
                        <td title="Click to view more details" onclick="ViewDataFormSolo('<?= htmlspecialchars($row["form_solo_id"])?>')"><?= htmlspecialchars($row["form_solo_id"])?></td>
                        <td title="Click to view more details" onclick="ViewDataFormSolo('<?= htmlspecialchars($row["form_solo_id"])?>')">
                            <?= date('d/m/Y H:i', strtotime($row["form_submitted_time"])) ?>
                        </td>
                        <td title="Click to view more details" onclick="ViewDataFormSolo('<?= htmlspecialchars($row["form_solo_id"])?>')"><?= htmlspecialchars($row["applicant_name"])?></td>
                        <td title="Click to view more details" onclick="ViewDataFormSolo('<?= htmlspecialchars($row["form_solo_id"])?>')"> <?= htmlspecialchars($row["applicant_email"])?></td>
                        <td align="center">
                            <?php if($row["uploaded_payment_proof"]): ?>
                                <a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/upload_file/registrasi/proof_payment/".$row['uploaded_payment_proof'] ?>" download class="btn btn-primary action" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
                            <?php else: ?>
                                <a target="_blank" download class="btn action" style="text-transform: uppercase; background-color: grey;" onclick="alert('Tidak ada file untuk diunduh')"><i class="fa fa-download"></i></a>
                            <?php endif; ?>
                        </td>	
                        <td align="center">
                            <?php if($row["uploaded_form"]): ?>
                                <a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/upload_file/registrasi/daftar_kandidat/".$row['uploaded_form'] ?>" download class="btn btn-primary action" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
                            <?php else: ?>
                                <a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/function/admin/pendaftaran/sertifikasi/form-solo/getFormSoloCandidate.php"?>?id=<?= base64_encode($row['form_solo_id']);?>" download class="btn btn-primary action" title="Download Candidate List" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
                            <?php endif; ?>
                        </td>
                        <td align="center"><button title="View Payment Summary" class="btn btn-info action" onclick="ViewDataFormSoloReceipt('<?= htmlspecialchars($row["form_solo_id"])?>')"><i class="fas fa-file-alt"></i></button></td>
                        <td align="center"><button title="View Entry Detail" class="btn btn-info action" onclick="ViewDataFormSolo('<?= htmlspecialchars($row["form_solo_id"])?>')"><i class="fas fa-info-circle"></i></button></td>		
                        <td formSolo_id="<?= htmlspecialchars($row["form_solo_id"])?>" bgcolor="<?= $secondarycolor ?>" align="center">
                            <select class="browser-default custom-select formSolo_status_select" onchange="ChangeFormSoloStatus('<?= htmlspecialchars($row["form_solo_id"])?>', this,'<?= htmlspecialchars($get_form_solo_genre) ?>','<?= htmlspecialchars($get_form_solo_form_type) ?>')">
                                <option formSolo_status_color="#d3d3d3" style="background-color: #d3d3d3" <?= $row["payment_status"] == 'menunggu diproses' ? 'selected' : '' ?> value="menunggu diproses">Menunggu Diproses</option>
                                <option formSolo_status_color="#ffff6a" style="background-color: #ffff6a" <?= $row["payment_status"] == 'sedang diproses' ? 'selected' : '' ?> value="sedang diproses">Sedang Diproses</option>
                                <option formSolo_status_color="#63f17b" style="background-color: #63f17b" <?= $row["payment_status"] == 'selesai' ? 'selected' : '' ?> value="selesai">Selesai Diproses</option>
                                <option formSolo_status_color="#ffbbbd" style="background-color: #ffbbbd" <?= $row["payment_status"] == 'gagal' ? 'selected' : '' ?> value="gagal">Proses Gagal / Dibatalkan</option>
                            </select>
                        </td>
                        <td bgcolor="<?= $secondarycolor ?>" align="center" style="position: sticky; right: -1px;">
                            <button class="btn btn-danger action" onclick="DeleteFormSolo('<?= htmlspecialchars($row["form_solo_id"])?>','<?= htmlspecialchars($get_form_solo_genre) ?>','<?= htmlspecialchars($get_form_solo_form_type) ?>')"><i class="fas fa-trash-alt"> </i> </button>
                        </td> 
                    </tr>
                    <?php 
                    $i++;
                }
            } else {
                echo '<tr><td colspan="11" class="text-center">Tidak ada data ditemukan.</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>

<script>$.getScript("../js/admin/pendaftaran/sertifikasi/formSolo.js")</script>

<script type="text/javascript">
    $('.table').DataTable({
        "pageLength": 5,
        "bStateSave": true,
        "ordering": false,
        "searching": true,
        "paging": true
    });
</script>

<script type="text/javascript">
    $(document).ready(function() {
        $(".formSolo_status_select").each(function () {
            var selectedOption = $('option:selected', this);
            var color = selectedOption.attr('formSolo_status_color'); 
            $(this).css('background-color', color);
        });
    });
</script>

<script type="text/javascript">
    // DATE FILTER FUNCTIONS FOR FORM SOLO
    function applyDateFilterFormSolo() {
        var startDate = $('#startDateFilter').val();
        var endDate = $('#endDateFilter').val();
        
        // Validate dates
        if (startDate && endDate && startDate > endDate) {
            alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir');
            return;
        }
        
        // Reload with filter parameters
        readRecordsFormSoloWithDateFilter(startDate, endDate);
    }

    function resetDateFilterFormSolo() {
        $('#startDateFilter').val('');
        $('#endDateFilter').val('');
        readRecordsFormSoloWithDateFilter('', '');
    }

    function readRecordsFormSoloWithDateFilter(startDate, endDate) {
        var genre = '<?= $get_form_solo_genre ?>';
        var form = '<?= $get_form_solo_form_type ?>';
        var revenueId = '<?= $_GET["revenueId"] ?? $_POST["revenueId"] ?? "" ?>';
        
        // Show loading
        $('.records_content').html('<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i><br>Memuat data...</div>');
        
        $.post("<?= $_SERVER['PHP_SELF'] ?>", {
            start_date: startDate,
            end_date: endDate,
            genre: genre,
            form: form,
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
                    readRecordsFormSoloWithDateFilter(startDate, endDate);
                }
            },
            fail: function(xhr, status, error){
                console.error('Error:', xhr.status);
            }
        });
    }
</script>