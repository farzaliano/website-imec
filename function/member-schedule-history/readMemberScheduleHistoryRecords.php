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

$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail";
$audit_id_max = query($query_audit);
$_SESSION['audit_id_max'] = $audit_id_max[0]['auditIdMax'];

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
	$columnName = "member_schedule_id";	
}

$keyword2 = '%'.$keyword.'%';
$selectedClm2 = mysqli_real_escape_string($dbconn, $selectedClm);





// QUERY COUNT RECORDS
if ($selectedClm == "all_data") {
	$query_data_count = "SELECT member_schedule_id FROM member_schedule m left join member a on(m.member_id = a.member_id) LEFT JOIN exam_schedule f ON(m.exam_schedule_id = f.exam_schedule_id) WHERE nama LIKE ? OR email LIKE ? OR exam_schedule_name LIKE ?";

	//create array for prepared statement's param
	$params = array("sss" , $keyword2, $keyword2, $keyword2);
	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);

}
else
{
	$query_data_count = "SELECT member_schedule_id FROM member_schedule m left join member a on(m.member_id = a.member_id) LEFT JOIN exam_schedule f ON(m.exam_schedule_id = f.exam_schedule_id)  WHERE $selectedClm2 LIKE ?";

	//create array for prepared statement's param
	$params = array("s", $keyword2);
	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);
}



// PAGINATION
// konfigurasi pagination.
$jumlahDataPerHalaman = $_GET["dataCount"];
$jumlahData = count($result);

$jumlahHalaman = ceil($jumlahData/$jumlahDataPerHalaman);

$halamanAktif = (isset($_GET["halaman"])) ? $_GET["halaman"] : 1;
$dataAwal = ($jumlahDataPerHalaman*$halamanAktif) - $jumlahDataPerHalaman;


// QUERY DATA
if ($selectedClm == "all_data") {

	$query_data_all = "SELECT member_schedule_id, nama, email, exam_schedule_name, r.user_create, r.user_create_date, r.user_update, r.user_update_date FROM member_schedule r left join member a on(r.member_id = a.member_id) LEFT JOIN exam_schedule f ON(r.exam_schedule_id = f.exam_schedule_id)  WHERE  nama LIKE ? OR email LIKE ? OR exam_schedule_name LIKE ? LIMIT ?, ?";
	//create array for prepared statement's param
	$params = array("sssss" , $keyword2, $keyword2, $keyword2, $dataAwal,$jumlahDataPerHalaman);
	//call prepared statement function
	$data_memberExamReportHistory = queryReadAll($query_data_all,$params);
}
else
{
	$query_data_all = "SELECT member_schedule_id,  nama, email, exam_schedule_name, r.user_create, r.user_create_date, r.user_update, r.user_update_date FROM member_schedule r left join member a on(r.member_id = a.member_id) LEFT JOIN exam_schedule f ON(r.exam_schedule_id = f.exam_schedule_id)  WHERE $selectedClm2 LIKE ? LIMIT ?, ?";
	$params = array("sss" , $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_memberExamReportHistory = queryReadAll($query_data_all,$params);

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

	#memberExamReportHistoryTable th
	{
		border-color: white;
		color: <?= $row['revenue_button_font_color'] ?>;
		background-color: <?= $row['revenue_button_background_color'] ?>;
	}
	#memberExamReportHistoryTable tr .sort:hover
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
	<h4>Riwayat Pemberian Jadwal Ujian <small>(Trinity)</small> :</h4>
</div>

<!-- <div class="float-right">
	<button class="btn btn-info" data-toggle="modal" data-target="#sort_modal_memberExamReportHistory">Arrange Data Order</button>
	<button class="btn btn-success" data-toggle="modal" data-target="#add_modal_memberExamReportHistory">Add MemberExamReportHistory +</button>
</div>
<br><br>  -->

<!-- FILTER AND SEARCH -->
<div class="row no-gutters">
		<div class="col-auto mb-3" >
			<label>Search : </label>
			<select class="form-control" id="memberExamReportHistoryFilter" value="<?= $selectedClm ?>">
				<option value="all_data">All Data</option>
				<option value="exam_schedule_name">Nama File</option>
				<option value="nama">Nama Member</option>
				<option value="email">Email Member</option>
			</select>
					
		</div>
		<div class="col-auto mr-auto align-self-end mb-3">
			<input class="form-control" type="text" id="memberExamReportHistorySearch" size="20" placeholder="Press enter to search" value="<?= $keyword ?>" autofocus/>
			<input type='hidden' id='sortMemberExamReportHistory' value='asc'>			
		</div>

		<div class="col-auto align-self-end mb-1"> 
			<label>Data per page : </label>
		<select class="custom-select form-control w-auto " id="memberExamReportHistoryDataCount">
			<option selected value="5">5</option>
			<option value="10">10</option>
			<option value="25">25</option>
			<option value="50">50</option>
		</select>
		</div>
</div>

<!-- RECORD TABLE -->
<div class="table-responsive">
<table id="memberExamReportHistoryTable" class="table table-bordered table-hover">
	<thead class="thead-dark">
		<tr>
			<th class="sort" onclick="sortMemberExamReportHistory(0)">No.</th>			
			<th class="sort" onclick="sortMemberExamReportHistory(1)">Nama Member</th>
			<th class="sort" onclick="sortMemberExamReportHistory(2)">Email Member</th>
			<th class="sort" onclick="sortMemberExamReportHistory(3)">Nama File</th>
			<th class="sort" onclick="sortMemberExamReportHistory(4)">User Create </th>
			<th class="sort" onclick="sortMemberExamReportHistory(5)">User Create Date</th>
<!-- 			<th class="sort" onclick="sortMemberExamReportHistory(6)">User Update </th>
			<th class="sort" onclick="sortMemberExamReportHistory(7)">User Update Date </th> -->
			
			<!--<th style="position: sticky; right: -1px;;">Action</th>-->
		</tr>
	</thead>

	<tbody id="tableMemberExamReportHistoryBody">
		<?php 

		$i = 1;
		if(is_array($data_memberExamReportHistory))
		{
			foreach ($data_memberExamReportHistory as $row) {
				?>
				<tr>
					<td><?= $dataAwal + $i ?></td>
					<td><?= $row["nama"]?></td>
					<td><?= $row["email"]?></td>
					<td><?= $row["exam_schedule_name"]?></td>
					<td><?= $row["user_create"]?></td>
					<td><?= $row["user_create_date"]?></td>
<!-- 					<td><?= $row["user_update"]?></td>
					<td><?= $row["user_update_date"]?></td> -->
			

				</tr>
				<?php 
				$i++;
			}
		}
		

		?>
	</tbody>
</table>
</div>

<?php 
if($jumlahData==0)
{
	echo "<center>(Tidak ada data yang tersedia)</center>";
	// return false;
}
?>

<!-- NAVTGATION -->
<nav>
	<ul class="pagination justify-content-start">

		<?php if($jumlahHalaman > 1) : ?>
			<li class="page-item">
				<a class="page-link" href="" style="color:<?= $primarycolor ?>;background-color:<?= $secondarycolor ?>" onclick="readRecordsMemberExamReportHistory('<?= $id; ?>','1', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-double-left"></i></a>
			</li>

			<?php if($halamanAktif > 1) : ?>
				<li class="page-item">
					<a class="page-link" href="" style="color:<?= $primarycolor ?>;background-color:<?= $secondarycolor ?>" onclick="readRecordsMemberExamReportHistory('<?= $id; ?>','<?= $halamanAktif-1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-left"></i></a>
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
							<a class="page-link" href="" style="color:<?= $secondarycolor ?>;background-color:<?= $primarycolor ?>" onclick="readRecordsMemberExamReportHistory('<?= $id; ?>','<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a>
						</li>
						<?php else : ?>
							<li class="page-item"><a class="page-link" href="" style="color:<?= $primarycolor ?>;background-color:<?= $secondarycolor ?>" onclick="readRecordsMemberExamReportHistory('<?= $id; ?>','<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a></li>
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
						<a class="page-link" href="" style="color:<?= $primarycolor ?>;background-color:<?= $secondarycolor ?>" onclick="readRecordsMemberExamReportHistory('<?= $id; ?>','<?= $halamanAktif+1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-right"></i></a>
					</li>	
				<?php endif; ?>
				
				<li class="page-item">
					<a class="page-link" href="" style="color:<?= $primarycolor ?>;background-color:<?= $secondarycolor ?>" onclick="readRecordsMemberExamReportHistory('<?= $id; ?>','<?= $jumlahHalaman; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-double-right"></i></i></a>
				</li>
			<?php endif; ?> 
		</ul>
	</nav>



	<script>$.getScript("../js/admin/memberExamReportHistory.js")</script>

	<script type="text/javascript">
		// RESET TIMER
		clearInterval(checkChangesTimer);
		var checkChangesTimer = setInterval(ReloadRecordsChange,10000);

		function ReloadRecordsChange()
		{
			$.ajax({
				url: base_url_audit_trail + "checkAuditTraill.php",
				method: 'POST',
				success: function(response){
					if(response == "UNCHANGED")
					{
						return false;
					}
					else if(response == "CHANGED")
					{
						readRecordsMemberExamReportHistory('<?= $id; ?>','<?= $halamanAktif; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');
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