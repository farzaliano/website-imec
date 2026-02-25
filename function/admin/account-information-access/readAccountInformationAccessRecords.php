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

$audit_trail_data_name = 'Hak Akses Informasi Akun';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name = '$audit_trail_data_name'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

$audit_trail_data_name_2 = 'Tipe Membership';
$query_audit_2 = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name = '$audit_trail_data_name_2'";
$audit_id_max_2 = query($query_audit_2);
$audit_id_max_data_2 = $audit_id_max_2[0]['auditIdMax'];
// $_SESSION['audit_id_max'] = $audit_id_max[0]['auditIdMax'];
// if(!$audit_id_max[0]['auditIdMax'])
// {
// $audit_id_max_data = null;
// }
// else
// {
	
// }


// SEARCH KEYWORD CHECK
if(isset($_GET["keyword"]))
{
	if($_GET["keyword"] != "")
	{
		$_SESSION["keyword"] = $_GET["keyword"];
		$keyword = $_SESSION["keyword"];
	}
	else
	{
		$keyword = "";
	}
}
else
{
	$keyword = "";
}


// COLUMN FILTER CHECK 
if(isset($_GET["selectedClm"]))
{
	if($_GET["selectedClm"] != "")
	{
		$_SESSION["selectedClm"] = $_GET["selectedClm"];
		$selectedClm = $_SESSION["selectedClm"];
	}
	else
	{
		$selectedClm = "all_data";
	}
}
else
{
	$selectedClm = "all_data";
}

// SORT CHECK 
if(isset($_GET["sort"]) && isset($_GET["columnName"]))
{
	$_SESSION["sort"] = $_GET["sort"];
	$_SESSION["columnName"] = $_GET["columnName"];
	$sort = $_SESSION["sort"];
	$columnName = $_SESSION["columnName"];
}
else
{
	$sort = "asc";
	$columnName = "membership_id";	
}

$keyword2 = '%'.$keyword.'%';
$selectedClm2 = mysqli_real_escape_string($dbconn, $selectedClm);


// QUERY COUNT RECORDS
if ($selectedClm == "all_data") {
	// $query_data_count = "SELECT membership_id FROM account_information_access WHERE membership_name LIKE '%$keyword%' OR active_date LIKE '%$keyword%' OR expire_date LIKE '%$keyword%' OR status LIKE '%$keyword%'";
	$query_data_count = "SELECT i.membership_id FROM account_information_access i join membership g on(i.membership_id = g.membership_id) WHERE membership_name LIKE ?";

	//create array for prepared statement's param
	$params = array("s" , $keyword2);

	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);

}
else
{
	// $query_data_count = "SELECT membership_id FROM account_information_access WHERE $selectedClm LIKE '%$keyword%' ORDER BY '$columnName' '$sort'";
	$query_data_count = "SELECT membership_id FROM account_information_access i join membership g on(i.membership_id = g.membership_id) WHERE $selectedClm2 LIKE ?";
	//create array for prepared statement's param
	$params = array("s", $keyword2);

	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);
}



// PAGINATION
// konfigurasi pagination.
if(isset($_GET["dataCount"]))
{
	$jumlahDataPerHalaman = $_GET["dataCount"];
}
else
{
	$jumlahDataPerHalaman = 5;
}

$jumlahData = count($result);

$jumlahHalaman = ceil($jumlahData/$jumlahDataPerHalaman);

$halamanAktif = (isset($_GET["halaman"])) ? $_GET["halaman"] : 1;
$dataAwal = ($jumlahDataPerHalaman*$halamanAktif) - $jumlahDataPerHalaman;


// QUERY DATA
if ($selectedClm == "all_data") {

	$query_data_all = "SELECT i.membership_id, membership_name, daftar_jadwal_ujian, exam_result, exam_schedule, exam_reports, appointment_detail, ubah_data_akun, reward_points, voucher FROM account_information_access i join membership g on(i.membership_id = g.membership_id) order by position";
	//create array for prepared statement's param
	// $params = array("s" , $keyword2);

	//call prepared statement function
	// $data_accountInformationAccess = queryReadAll($query_data_all,$params);
	$data_accountInformationAccess = query($query_data_all,$params);
	// $query_data_all = "SELECT membership_name, active_date, expire_date, status FROM account_information_access WHERE membership_name LIKE ? OR active_date LIKE ? OR expire_date LIKE ? OR status LIKE ? ORDER BY '$columnName' '$sort' LIMIT $dataAwal, $jumlahDataPerHalaman";
}
else
{
	// $query_data_all = "SELECT membership_id, membership_name, accountInformationAccess_image, accountInformationAccess_info, active_date, expire_date, status, user_create, user_create_date, user_update, user_update_date FROM account_information_access WHERE $selectedClm LIKE '%$keyword%' ORDER BY ".$columnName." ".$sort." LIMIT $dataAwal, $jumlahDataPerHalaman";
	
	$query_data_all = "SELECT membership_id, membership_name, membership_name, i.status FROM account_information_access i join membership g on(i.membership_id = g.membership_id) WHERE $selectedClm2 LIKE ? order by i.membership_id, i.position LIMIT ?, ?";
	$params = array("sss" , $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_accountInformationAccess = queryReadAll($query_data_all,$params);

}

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

		#accountInformationAccessTable th
		{
			border-color: white;
			color: <?= $row['revenue_button_font_color'] ?>;
			background-color: <?= $row['revenue_button_background_color'] ?>;
		}
		#accountInformationAccessTable tr .sort:hover
		{
			/*opacity: 0.75;*/
			cursor: pointer;
			color: <?= $row['revenue_button_background_color'] ?>;
			background-color: <?= $row['revenue_button_font_color'] ?>;

		}

		.action
		{
			margin: 2px;
			border: 2px solid <?= $primarycolor ?>;
			/*box-shadow: 2px 2px <?= $secondarycolor ?>;*/
		}

	</style>
<?php } ?>

<div>
	<h4>Hal Akses Informasi Akun:</h4>
</div>
<div class='my-5'></div>
<!-- <div class="text-right">
	<button class="btn btn-info" data-toggle="modal" data-target="#sort_modal_accountInformationAccess">Arrange Data Order</button>
	<button class="btn btn-success" data-toggle="modal" onclick="setGenreSelect()" data-target="#add_modal_accountInformationAccess"><i class="fas fa-plus-circle"></i> AccountInformationAccess</button>
</div> -->

<!-- FILTER AND SEARCH -->
<!-- <div class="row no-gutters">
		<div class="col-lg-2 col-md-3 mb-3">
			<label>Search : </label>
			<select class="form-control" id="accountInformationAccessFilter" value="<?= $selectedClm ?>">
				<option value="all_data">All Data</option>
				<option value="membership_name">Genre Name</option> 
				<option value="membership_name">AccountInformationAccess Name</option>
			</select>
						
		</div>
		<div class="col-lg-3 col-md-4 align-self-end mb-3">
			<input class="form-control" type="text" id="accountInformationAccessSearch" size="20" placeholder="Press enter to search" value="<?= $keyword ?>" autofocus/>
			<input type='hidden' id='sortAccountInformationAccess' value='asc'>		
		</div>

		<div class="col-lg-7 col-md-5 align-self-end mb-1 text-right"> 
			<label>Data per page : </label>
		<select class="custom-select form-control w-auto " id="accountInformationAccessDataCount">
			<option selected value="5">5</option>
			<option value="10">10</option>
			<option value="25">25</option>
			<option value="50">50</option>
		</select>
		</div>

	</div> -->


	<!-- RECORD TABLE -->
	<div class="table-responsive">
		<table id="accountInformationAccessTable" class="table table-bordered table-hover">
			<thead class="thead-dark">
				<tr>
					<th class="sort" onclick="sortAccountInformationAccess(0)">No.</th>
					<th class="sort" onclick="sortAccountInformationAccess(1)">Membership Name</th>
<!-- 				<th class="sort" onclick="sortAccountInformationAccess(2)">daftar_jadwal_ujian</th>
				<th class="sort" onclick="sortAccountInformationAccess(3)">exam_result</th>
				<th class="sort" onclick="sortAccountInformationAccess(4)">exam_schedule</th>
				<th class="sort" onclick="sortAccountInformationAccess(5)">exam_reports</th>
				<th class="sort" onclick="sortAccountInformationAccess(6)">appointment_detail</th>
				<th class="sort" onclick="sortAccountInformationAccess(7)">ubah_data_akun</th>
				<th class="sort" onclick="sortAccountInformationAccess(8)">reward_points</th>
				<th class="sort" onclick="sortAccountInformationAccess(9)">voucher</th> -->

				<th style="position: sticky; right: -1px;">Action</th>

			</tr>
		</thead>

		<tbody id="tableAccountInformationAccessBody">
			<?php 

			$i = 1;
			if(is_array($data_accountInformationAccess))
			{
				foreach ($data_accountInformationAccess as $row) {
					?>
					<tr class="TableRow" style="cursor: pointer;">
						<td onclick="ViewDataAccountInformationAccess('<?= $row["membership_id"]?>')"><?= $dataAwal + $i ?></td>
						<td title="Click to view more details" onclick="ViewDataAccountInformationAccess('<?= $row["membership_id"]?>')"><?= $row["membership_name"]?></td>
		<!-- 				<td title="Click to view more details" onclick="ViewDataAccountInformationAccess('<?= $row["membership_id"]?>')"><?= ($row["daftar_jadwal_ujian"] == 0)? 'Hide':'Show' ?></td>
						<td title="Click to view more details" onclick="ViewDataAccountInformationAccess('<?= $row["membership_id"]?>')"><?= ($row["exam_result"] == 0)? 'Hide':'Show' ?></td>
						<td title="Click to view more details" onclick="ViewDataAccountInformationAccess('<?= $row["membership_id"]?>')"><?= ($row["exam_schedule"] == 0)? 'Hide':'Show' ?></td>
						<td title="Click to view more details" onclick="ViewDataAccountInformationAccess('<?= $row["membership_id"]?>')"><?= ($row["exam_reports"] == 0)? 'Hide':'Show' ?></td>
						<td title="Click to view more details" onclick="ViewDataAccountInformationAccess('<?= $row["membership_id"]?>')"><?= ($row["appointment_detail"] == 0)? 'Hide':'Show' ?></td>
						<td title="Click to view more details" onclick="ViewDataAccountInformationAccess('<?= $row["membership_id"]?>')"><?= ($row["ubah_data_akun"] == 0)? 'Hide':'Show' ?></td>
						<td title="Click to view more details" onclick="ViewDataAccountInformationAccess('<?= $row["membership_id"]?>')"><?= ($row["reward_points"] == 0)? 'Hide':'Show' ?></td>
						<td title="Click to view more details" onclick="ViewDataAccountInformationAccess('<?= $row["membership_id"]?>')"><?= ($row["voucher"] == 0)? 'Hide':'Show' ?></td> -->
						<td bgcolor="<?= $secondarycolor ?>" style="position: sticky; right: -1px;" align="center">
							<button class="btn btn-info action" onclick="ViewDataAccountInformationAccess('<?= $row["membership_id"]?>')"><i class="fas fa-info-circle"></i></button>
							<button class="btn btn-warning action" onclick="setGenreSelect();GetAccountInformationAccessDetails('<?= $row["membership_id"]?>');"><i class="fas fa-pencil-alt"></i></button>
							<!-- <button class="btn btn-danger action" onclick="DeleteAccountInformationAccess('<?= $row["membership_id"]?>')"><i class="fas fa-trash-alt"> </i> </button> -->
						</td> 

					</tr>
					<?php 
					$i++;
				}
			}

			?>
		</tbody>
	</table>
	<?php 
	if($jumlahData==0)
	{
		// echo "<center class='py-3'>(Tidak ada data yang tersedia)</center>";
	}
	?>
</div>




<!-- NAVTGATION -->
<!-- pindah ke halaman yang sama ditambahkan ?halaman -->
<!-- <nav>
	<ul class="pagination justify-content-start">

		<?php if($jumlahHalaman > 1) : ?>
			<li class="page-item">
				<a class="page-link" href="" style="color:<?= $primarycolor ?>;background-color:<?= $secondarycolor ?>" onclick="readRecordsAccountInformationAccess('<?= $id; ?>','1', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-double-left"></i></a>
			</li>

			<?php if($halamanAktif > 1) : ?>
				<li class="page-item">
					<a class="page-link" href="" style="color:<?= $primarycolor ?>;background-color:<?= $secondarycolor ?>" onclick="readRecordsAccountInformationAccess('<?= $id; ?>','<?= $halamanAktif-1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-left"></i></a>
				</li>
				<?php if($halamanAktif > 3) :?>
					<li class="page-item">
						<a class="page-link" href="" onclick="return false;" style="color:<?= $primarycolor ?>;background-color:<?= $secondarycolor ?>">...</a>
					</li>
				<?php endif; ?>
			<?php endif; ?>
			<?php for($i = 1; $i <= $jumlahHalaman; $i++) :?>
				<?php if($i <= $halamanAktif + 2 && $i >= $halamanAktif - 2) : ?>
					<?php if($i == $halamanAktif) : ?>
						<li class="page-item active">
							<a class="page-link" href="" style="color:<?= $secondarycolor ?>;background-color:<?= $primarycolor ?>" onclick="readRecordsAccountInformationAccess('<?= $id; ?>','<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a>
						</li>
						<?php else : ?>
							<li class="page-item"><a class="page-link" href="" style="color:<?= $primarycolor ?>;background-color:<?= $secondarycolor ?>" onclick="readRecordsAccountInformationAccess('<?= $id; ?>','<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a></li>
						<?php endif; ?>
					<?php endif; ?>
				<?php endfor; ?>

				<?php if($halamanAktif < $jumlahHalaman) : ?>
					<?php if($halamanAktif <= $jumlahHalaman - 3) :?>
						<li class="page-item">
							<a class="page-link" href="" onclick="return false;" style="color:<?= $primarycolor ?>;background-color:<?= $secondarycolor ?>">...</a>
						</li>
					<?php endif; ?>
					<li class="page-item">
						<a class="page-link" href="" style="color:<?= $primarycolor ?>;background-color:<?= $secondarycolor ?>" onclick="readRecordsAccountInformationAccess('<?= $id; ?>','<?= $halamanAktif+1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-right"></i></a>
					</li>	
				<?php endif; ?>
				
				<li class="page-item">
					<a class="page-link" href="" style="color:<?= $primarycolor ?>;background-color:<?= $secondarycolor ?>" onclick="readRecordsAccountInformationAccess('<?= $id; ?>','<?= $jumlahHalaman; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-double-right"></i></i></a>
				</li>
			<?php endif; ?> 
		</ul>
	</nav> -->


	<script>$.getScript("../js/admin/accountInformationAccess.js")</script>

	<script type="text/javascript">
	/*	<?php if($_GET['dataCount']) { ?>
		var table = $('#accountInformationAccessTable').DataTable({
			"pageLength": <?= $jumlahDataPerHalaman ?>,
			"search": {
    "search": "<?= $keyword ?>"
  },
  "bStateSave": true

		});
	<?php } else { ?>
		var table = $('#accountInformationAccessTable').DataTable({
			"pageLength": 5,
			"search": {
    "search": "<?= $keyword ?>"
  },
  "bStateSave": true
	
		});
		<?php } ?>*/

		var table = $('#accountInformationAccessTable').DataTable({
			"pageLength": 5,
			"bStateSave": true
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
			var audit_id_max_2 = '<?= $audit_id_max_data_2 ?>';
			var audit_trail_data_name_2 = '<?= $audit_trail_data_name_2 ?>';
			// var info = table.page.info();
			// var order = table.order();
			// var value = $('.dataTables_filter input').val();
			// console.log("-------------------");
			// console.log('');
			// console.log('SEARCH : '+ value);
			// console.log('ORDER : '+order[0][0] );
			// console.log('CURRENT PAGE : '+(info.page+1));
			// console.log('CURRENT DATA LENGTH : '+(info.length));
			// console.log('');
			// console.log("-------------------");
			
			$.ajax({
				url: base_url_audit_trail + "checkAuditTraill.php",
				data: {
					audit_trail_data_name : audit_trail_data_name,
					audit_id_max : audit_id_max
				},
				method: 'POST',
				success: function(response){
					// console.log('1: ' + response);
					if(response == "UNCHANGED")
					{
						return false;
					}
					else if(response == "CHANGED")
					{
						readRecordsAccountInformationAccess();
					}
					else
					{
						alert('Terjadi kesalahan, harap untuk Reload halaman.')
					}
				},fail: function(xhr, status, error){
					alert('Error : ' + xhr.status + ", Harap Refresh website atau hubungi pihak yang bersangkutan.");
				}
			});

			$.ajax({
				url: base_url_audit_trail + "checkAuditTraill.php",
				data: {
					audit_trail_data_name : audit_trail_data_name_2,
					audit_id_max : audit_id_max_2
				},
				method: 'POST',
				success: function(response){
					if(response == "UNCHANGED")
					{
						return false;
					}
					else if(response == "CHANGED")
					{
						readRecordsAccountInformationAccess();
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