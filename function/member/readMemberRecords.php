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
$audit_trail_data_name = 'Kandidat Peserta';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name LIKE '%$audit_trail_data_name%'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

// GET DATE FILTER PARAMETERS
$startDate = isset($_POST['startDate']) ? $_POST['startDate'] : '';
$endDate = isset($_POST['endDate']) ? $_POST['endDate'] : '';

// BUILD QUERY WITH DATE FILTER
$query_data_all = "SELECT m.password, member_id, m.create_date, m.update_date, a.nama as applicant_name, m.applicant_id, m.nama as member_name, m.email, membership_name, m.active_date, m.expire_date, member_status, kategori_member FROM member m LEFT JOIN applicant a ON(m.applicant_id = a.applicant_id) LEFT JOIN membership s ON(m.member_membership = s.membership_id) WHERE 1=1";

// Add date filter conditions
if (!empty($startDate) && !empty($endDate)) {
    $query_data_all .= " AND m.create_date BETWEEN '$startDate 00:00:00' AND '$endDate 23:59:59'";
} elseif (!empty($startDate)) {
    $query_data_all .= " AND m.create_date >= '$startDate 00:00:00'";
} elseif (!empty($endDate)) {
    $query_data_all .= " AND m.create_date <= '$endDate 23:59:59'";
}

$query_data_all .= " ORDER BY a.applicant_id, member_id";

$data_member = query($query_data_all);

// COUNT INDIVIDUAL MEMBERS WITH DATE FILTER
$query_member_individual = "SELECT member_id FROM member WHERE applicant_id IS NULL";

if (!empty($startDate) && !empty($endDate)) {
    $query_member_individual .= " AND create_date BETWEEN '$startDate 00:00:00' AND '$endDate 23:59:59'";
} elseif (!empty($startDate)) {
    $query_member_individual .= " AND create_date >= '$startDate 00:00:00'";
} elseif (!empty($endDate)) {
    $query_member_individual .= " AND create_date <= '$endDate 23:59:59'";
}

$member_individual = query($query_member_individual);

// COUNT MEMBERS WITH APPLICANT WITH DATE FILTER
$query_member_with_applicant = "SELECT COUNT(*) as count FROM member WHERE applicant_id IS NOT NULL";

if (!empty($startDate) && !empty($endDate)) {
    $query_member_with_applicant .= " AND create_date BETWEEN '$startDate 00:00:00' AND '$endDate 23:59:59'";
} elseif (!empty($startDate)) {
    $query_member_with_applicant .= " AND create_date >= '$startDate 00:00:00'";
} elseif (!empty($endDate)) {
    $query_member_with_applicant .= " AND create_date <= '$endDate 23:59:59'";
}

$member_with_applicant_result = query($query_member_with_applicant);
$member_with_applicant_count = $member_with_applicant_result[0]['count'];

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

        #memberTable th
        {
            border-color: <?= $row['revenue_button_font_color'] ?>;
            color: <?= $row['revenue_button_font_color'] ?>;
            background-color: <?= $row['revenue_button_background_color'] ?>;
        }
        #memberTable tr .sort:hover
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
    <h4>Daftar Member <i class="fas fa-angle-double-right"></i> Kandidat :</h4>
</div>

<!-- DATE FILTER SECTION -->
<div class="date-filter-container">
    <h5>Filter Berdasarkan Tanggal Daftar</h5>
    <div class="row">
        <div class="col-md-3">
            <label for="startDateFilter">Tanggal Mulai</label>
            <input type="date" id="startDateFilter" class="form-control" value="<?= $startDate ?>">
        </div>
        <div class="col-md-3">
            <label for="endDateFilter">Tanggal Akhir</label>
            <input type="date" id="endDateFilter" class="form-control" value="<?= $endDate ?>">
        </div>
        <div class="col-md-3">
            <label>&nbsp;</label><br>
            <button class="btn btn-primary" onclick="applyDateFilter()">
                <i class="fas fa-filter"></i> Terapkan Filter
            </button>
            <button class="btn btn-secondary ml-2" onclick="resetDateFilter()">
                <i class="fas fa-times"></i> Reset
            </button>
        </div>
        <div class="col-md-3">
            <label>&nbsp;</label><br>
            <div class="text-right">
                <span class="badge badge-info">
                    Data ditampilkan: <?= count($data_member) ?> records
                </span>
            </div>
        </div>
    </div>
</div>

<div class="my-4"></div>

<label for="applicant_member_count" class="form-control font-weight-bold" style="color:<?= $row['revenue_button_font_color'] ?>; background-color: <?= $row['revenue_button_background_color'] ?>">Total Kandidat yang memiliki Penanggung Jawab : <span><?= $member_with_applicant_count ?></span></label>
<label for="applicant_member_count" class="form-control font-weight-bold" style="color:<?= $row['revenue_button_font_color'] ?>; background-color: <?= $row['revenue_button_background_color'] ?>">Total Kandidat Individual : <span><?= count($member_individual) ?></span></label>

<div class="my-3"></div>

<!-- RECORD TABLE -->
<div class="table-responsive">
    <table id="memberTable" class="table table-bordered table-hover ">
        <thead class="thead-light">
            <tr>
                <th rowspan="2" class="text-center align-middle sort">No.</th>
                <th rowspan="2" class="text-center align-middle sort">ID Kandidat</th>
                <th rowspan="2" class="text-center align-middle sort">Resend Email</th>
                <th rowspan="2" class="text-center align-middle sort">Registered Date</th>
                <th rowspan="2" class="text-center align-middle sort">Nama Pendaftar / Penanggung Jawab</th>
                <th rowspan="2" class="text-center align-middle sort">Nama Kandidat</th>
                <th rowspan="2" class="text-center align-middle sort">Kategori Kandidat</th>
                <th rowspan="2" class="text-center align-middle sort">Status</th>
                <th rowspan="2" class="text-center align-middle sort">Tipe Kandidat</th>
                <th rowspan="2" class="text-center align-middle sort">Active Date</th>
                <th rowspan="2" class="text-center align-middle sort">Expire Date</th>
                
                <th rowspan="2" class="text-center align-middle sort">Email</th>
                <th rowspan="2" class="text-center align-middle sort">Last Update by User</th>
                
                <th rowspan="2" class="text-center align-middle">Reward</th>
                <th rowspan="2" class="text-center align-middle">Voucher</th>
                <th colspan="3" class="text-center">Tentang Ujian</th>
                <th class="text-center align-middle" style="position: sticky; right: -1px;border-bottom-style: none;"></th>
            </tr>
            <tr>
                <th>Individual Timetable</th>
                <th>Exam Appointment Detail</th>
                <th>Examiner Materials</th>

                <th class="text-center align-top" style="position: sticky; right: -1px;border-top-style: none;">Action</th>
            </tr>
        </thead>

        <tbody id="tableMemberBody">
            <?php 

            $i = 1;
            if(is_array($data_member))
            {
                foreach ($data_member as $row) {
                    ?>
                    <tr style="cursor: pointer;">
                        <td onclick="ViewDataMember('<?= $row["member_id"]?>')"><?= $i ?></td>
                        <td title="Click to view more details" onclick="ViewDataMember('<?= $row["member_id"]?>')"><?= $row["member_id"]?></td>
                        <td align="center">
                            <?php if ($row["password"] == ''): ?>
                                <small>(Belum terdaftar)</small>
                            <?php else: ?>
                                <button class="btn btn-warning action" onclick="resendEmail('<?= $row["member_id"]?>');"><i class="fas fa-paper-plane"></i></button>
                            <?php endif ?>
                        </td>
                        <td title="Click to view more details" onclick="ViewDataMember('<?= $row["member_id"]?>')"><?= ($row["create_date"])? $row["create_date"]:'-' ?></td>
                        <td title="Click to view more details" onclick="ViewDataMember('<?= $row["member_id"]?>')"><?= ($row["applicant_name"])? $row["applicant_name"].' ['.$row['applicant_id'].']' :'<small>(Tidak ada pendaftar)</small>' ?></td>
                    
                        <td title="Click to view more details" onclick="ViewDataMember('<?= $row["member_id"]?>')"><?= ($row["member_name"])? $row["member_name"]:'-' ?></td>
                        <td title="Click to view more details" onclick="ViewDataMember('<?= $row["member_id"]?>')"><?= ($row["kategori_member"])? $row["kategori_member"] : '-' ?></td>
                        
                        <td title="Click to view more details" onclick="ViewDataMember('<?= $row["member_id"]?>')"><?= ($row["member_status"] == 0)?'Tidak Aktif':'Aktif' ?></td>
                        <td title="Click to view more details" onclick="ViewDataMember('<?= $row["member_id"]?>')"><?= ($row["membership_name"])? $row["membership_name"]:'-' ?></td>
                        <td title="Click to view more details" onclick="ViewDataMember('<?= $row["member_id"]?>')"><?= ($row["active_date"])? $row["active_date"]:'-' ?></td>
                        <td title="Click to view more details" onclick="ViewDataMember('<?= $row["member_id"]?>')"> <?= ($row["expire_date"])? $row["expire_date"]:'-' ?></td>    

                        <td title="Click to view more details" onclick="ViewDataMember('<?= $row["member_id"]?>')"><?= ($row["email"])? $row["email"]:'-' ?></td>
                        <td title="Click to view more details" onclick="ViewDataMember('<?= $row["member_id"]?>')"><?= ($row["update_date"])? $row["update_date"]:'-' ?></td>

                        <td align="center">
                            <button class="btn btn-info action" onclick="GetMemberDetailsReward('<?= $row["member_id"]?>');"><i class="fas fa-wrench"></i></button>
                        </td>    
                        <td align="center">
                            <button class="btn btn-info action" onclick="GetMemberDetailsVoucher('<?= $row["member_id"]?>')"><i class="fas fa-wrench"></i></button>
                        </td>
                        <td align="center">
                            <button class="btn btn-info action" onclick="GetMemberDetailsSchedule('<?= $row["member_id"]?>')"><i class="fas fa-wrench"></i></button>
                        </td>
                        <td align="center">
                            <button class="btn btn-info action" onclick="GetMemberDetailsAppointmentDetail('<?= $row["member_id"]?>')"><i class="fas fa-wrench"></i></button>
                        </td>    
                        <td align="center">
                            <button class="btn btn-info action" onclick="GetMemberDetailsExamReport('<?= $row["member_id"]?>')"><i class="fas fa-wrench"></i></button>
                        </td>    

                        <td bgcolor="<?= $secondarycolor ?>" align="center" style="position: sticky; right: -1px;">
                            <button title="Click to view more details" class="btn btn-info action" onclick="ViewDataMember('<?= $row["member_id"]?>')"><i class="fas fa-info-circle"></i></button>
                            <button class="btn btn-warning action" onclick="GetMemberDetails('<?= $row["member_id"]?>')"><i class="fas fa-user-edit"></i></button>
                            <?php 
                            $enableStat = true;
                            if(!$enableStat){?>
                            <button class="btn btn-danger action" onclick="DeleteMember('<?= $row["member_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
                            <?php } ?>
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

<script>$.getScript("../js/admin/member.js")</script>

<script type="text/javascript">
    $('#memberTable').DataTable({
        "pageLength": 5,
        "bStateSave": true,
        "language": {
            "search": "Cari:",
            "lengthMenu": "Tampilkan _MENU_ records per halaman",
            "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ records",
            "infoEmpty": "Menampilkan 0 sampai 0 dari 0 records",
            "infoFiltered": "(disaring dari _MAX_ total records)",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir",
                "next": "Selanjutnya",
                "previous": "Sebelumnya"
            }
        }
    });

    // DATE FILTER FUNCTIONS
    function applyDateFilter() {
        var startDate = $('#startDateFilter').val();
        var endDate = $('#endDateFilter').val();
        
        // Validate dates
        if (startDate && endDate && startDate > endDate) {
            alert('Tanggal mulai tidak boleh lebih besar dari tanggal akhir');
            return;
        }
        
        // Reload with filter parameters
        readRecordsMemberWithDateFilter(startDate, endDate);
    }

    function resetDateFilter() {
        $('#startDateFilter').val('');
        $('#endDateFilter').val('');
        readRecordsMemberWithDateFilter('', '');
    }

    function readRecordsMemberWithDateFilter(startDate, endDate) {
        $.post("../function/member/readMemberRecords.php", {
            startDate: startDate,
            endDate: endDate
        },
        function (data, status) {
            $('.records_content').html(data);
        });
    }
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
                        // Get current filter values and reload with same filters
                        var startDate = $('#startDateFilter').val();
                        var endDate = $('#endDateFilter').val();
                        readRecordsMemberWithDateFilter(startDate, endDate);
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