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
$audit_trail_data_name = 'Event';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name = '$audit_trail_data_name'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];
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
	$columnName = "seminar_dan_konser_id";	
}

$keyword2 = '%'.$keyword.'%';
$selectedClm2 = mysqli_real_escape_string($dbconn, $selectedClm);


/* SEMINAR DAN KONSER CATEGORY (BASED ON SIDE MENU ID)*/
$seminar_dan_konser_category = $_GET["category"];


// QUERY COUNT RECORDS
if ($selectedClm == "all_data") {
	// $query_data_count = "SELECT seminar_dan_konser_id FROM seminar_dan_konser WHERE seminar_dan_konser_title LIKE '%$keyword%' OR active_date LIKE '%$keyword%' OR expire_date LIKE '%$keyword%' OR status LIKE '%$keyword%'";
	$query_data_count = "SELECT seminar_dan_konser_id FROM seminar_dan_konser p LEFT JOIN side_menu s on(p.seminar_dan_konser_category = s.side_menu_id) WHERE seminar_dan_konser_category = '$seminar_dan_konser_category' AND (seminar_dan_konser_title LIKE ? OR p.active_date LIKE ? OR p.expire_date LIKE ?)";

	//create array for prepared statement's param
	$params = array("sss" , $keyword2, $keyword2, $keyword2);

	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);

}
else
{
	// $query_data_count = "SELECT seminar_dan_konser_id FROM seminar_dan_konser WHERE $selectedClm LIKE '%$keyword%' ORDER BY '$columnName' '$sort'";
	$query_data_count = "SELECT seminar_dan_konser_id FROM seminar_dan_konser p LEFT JOIN side_menu s on(p.seminar_dan_konser_category = s.side_menu_id) WHERE seminar_dan_konser_category = '$seminar_dan_konser_category' AND $selectedClm2 LIKE ?";
	//create array for prepared statement's param
	$params = array("s", $keyword2);

	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);
}


// echo "SELECT seminar_dan_konser_id FROM seminar_dan_konser WHERE seminar_dan_konser_category = '$seminar_dan_konser_category' AND $selectedClm2 LIKE $keyword2";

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

// $jumlahDataPerHalaman = 1;
$jumlahData = count($result);
$jumlahHalaman = ceil($jumlahData/$jumlahDataPerHalaman);

$halamanAktif = (isset($_GET["halaman"])) ? $_GET["halaman"] : 1;
$dataAwal = ($jumlahDataPerHalaman*$halamanAktif) - $jumlahDataPerHalaman;





// QUERY DATA
if ($selectedClm == "all_data") {

	$query_data_all = "SELECT seminar_dan_konser_id, seminar_dan_konser_title, side_menu_name, p.active_date, p.expire_date, p.status, p.position FROM seminar_dan_konser p LEFT JOIN side_menu s on(p.seminar_dan_konser_category = s.side_menu_id) WHERE seminar_dan_konser_category = '$seminar_dan_konser_category' order by p.position asc ";
	//create array for prepared statement's param
	// $params = array("sssss" , $keyword2, $keyword2, $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_seminarDanKonser = query($query_data_all);
	// $query_data_all = "SELECT seminar_dan_konser_title, active_date, expire_date, status FROM seminar_dan_konser WHERE seminar_dan_konser_title LIKE ? OR active_date LIKE ? OR expire_date LIKE ? OR status LIKE ? ORDER BY '$columnName' '$sort' LIMIT $dataAwal, $jumlahDataPerHalaman";
}
else
{
	// $query_data_all = "SELECT seminar_dan_konser_id, seminar_dan_konser_title, seminarDanKonser_image, seminarDanKonser_info, active_date, expire_date, status, user_create, user_create_date, user_update, user_update_date FROM seminar_dan_konser WHERE $selectedClm LIKE '%$keyword%' ORDER BY ".$columnName." ".$sort." LIMIT $dataAwal, $jumlahDataPerHalaman";
	
	$query_data_all = "SELECT seminar_dan_konser_id, seminar_dan_konser_title, side_menu_name, p.active_date, p.expire_date, p.status, p.position FROM seminar_dan_konser p LEFT JOIN side_menu s on(p.seminar_dan_konser_category = s.side_menu_id) WHERE seminar_dan_konser_category = '$seminar_dan_konser_category' AND $selectedClm2 LIKE ? order by p.position asc LIMIT ?, ?";
	$params = array("sss" , $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_seminarDanKonser = queryReadAll($query_data_all,$params);

}

// echo "SELECT seminar_dan_konser_id, seminar_dan_konser_title, side_menu_name, p.active_date, p.expire_date, p.status, p.position FROM seminar_dan_konser p LEFT JOIN side_menu s on(p.seminar_dan_konser_category = s.side_menu_id) WHERE seminar_dan_konser_category = '$seminar_dan_konser_category' AND $selectedClm2 LIKE $keyword2";

/* GET PROGRAM PELATIHAN TITLE*/
$query_data_title = "SELECT side_menu_name FROM seminar_dan_konser p LEFT JOIN side_menu s on(p.seminar_dan_konser_category = s.side_menu_id)  WHERE seminar_dan_konser_category = '$seminar_dan_konser_category'";
$data_title = query($query_data_title);

?>

<!-- STYLE -->
<!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> -->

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

	#seminarDanKonserTable th
	{
		border-color: white;
		color: <?= $row['revenue_button_font_color'] ?>;
		background-color: <?= $row['revenue_button_background_color'] ?>;
	}
	#seminarDanKonserTable tr .sort:hover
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
	<h4>Event Special <i class="fas fa-angle-double-right"></i> <?= $data_title[0]['side_menu_name'] ?></h4>
</div>

<div class="text-right my-1">
	<button class="btn btn-info" data-toggle="modal" data-target="#sort_modal_seminarDanKonser"><i class="fas fa-arrows-alt-v"></i> Arrange Data Order</button>
	<button class="btn btn-success" onclick="$('#seminarDanKonser_category').val(<?= $seminar_dan_konser_category ?>) " data-toggle="modal" data-target="#add_modal_seminarDanKonser"><i class="fas fa-plus-circle"></i> Event</button>
</div>

<!-- FILTER AND SEARCH -->
<!-- <div class="row no-gutters">
	<div class="col-lg-2 col-md-3 mb-3">
		<label>Search : </label>
		<select class="form-control" id="seminarDanKonserFilter" value="<?= $selectedClm ?>">
			<option value="all_data">All Data</option>
			<option value="seminar_dan_konser_title">Judul</option>
			<option value="p.active_date">Active Date</option>
			<option value="p.expire_date">Expire Date</option>


		</select>

	</div>
	<div class="col-lg-3 col-md-4 align-self-end mb-3">
		<input class="form-control" type="text" id="seminarDanKonserSearch" size="20" placeholder="Press enter to search" value="<?= $keyword ?>" autofocus/>
		<input type='hidden' id='sortSeminarDanKonser' value='asc'>	
	</div>

	<div class="col-lg-7 col-md-5 align-self-end mb-1 text-right"> 
		<label>Data per page : </label>
		<select class="custom-select form-control w-auto " id="seminarDanKonserDataCount">
			<option selected value="5">5</option>
			<option value="10">10</option>
			<option value="25">25</option>
			<option value="50">50</option>
		</select>
	</div>

</div> -->


<input type='hidden' id='categorySeminarDanKonser' value=<?= $seminar_dan_konser_category ?>>	



<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="seminarDanKonserTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th class="sort" onclick="sortSeminarDanKonser(0)">No.</th>
				<th class="sort" onclick="sortSeminarDanKonser(1)">Judul</th>
				<th class="sort" onclick="sortSeminarDanKonser(2)">Active Date</th>
				<th class="sort" onclick="sortSeminarDanKonser(3)">Expire Date</th>
				<th class="sort" onclick="sortSeminarDanKonser(4)">Status</th>
				<th style="position: sticky; right: -1px;;">Action</th>

			</tr>
		</thead>

		<tbody id="tableSeminarDanKonserBody">
			<?php 

			$i = 1;

			foreach ($data_seminarDanKonser as $row) {
				?>
				<tr style="cursor: pointer;">
					<td onclick="ViewDataSeminarDanKonser('<?= $row["seminar_dan_konser_id"]?>')"><?= $dataAwal + $i ?></td>
					

					<td title="Click to view more details" onclick="ViewDataSeminarDanKonser('<?= $row["seminar_dan_konser_id"]?>')"><?= $row["seminar_dan_konser_title"]?></td>

					<td title="Click to view more details" onclick="ViewDataSeminarDanKonser('<?= $row["seminar_dan_konser_id"]?>')"><?= $row["active_date"]?></td>
					<td title="Click to view more details" onclick="ViewDataSeminarDanKonser('<?= $row["seminar_dan_konser_id"]?>')"> <?= $row["expire_date"]?></td>		
					<td title="Click to view more details" onclick="ViewDataSeminarDanKonser('<?= $row["seminar_dan_konser_id"]?>')"><?= ($row["status"] == 0)?'Tidak Aktif':'Aktif' ?></td>
					<td bgcolor="<?= $secondarycolor ?>" style="position: sticky; right: -1px;" align="center">
						<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataSeminarDanKonser('<?= $row["seminar_dan_konser_id"]?>')"><i class="fas fa-info-circle"></i></button>
						<button class="btn btn-warning action" onclick="GetSeminarDanKonserDetails('<?= $row["seminar_dan_konser_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
						<button class="btn btn-danger action" onclick="DeleteSeminarDanKonser('<?= $row["seminar_dan_konser_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
					</td> 

				</tr>
				<?php 
				$i++;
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
<!-- <nav>
	<ul class="pagination justify-content-start">

		<?php if($jumlahHalaman > 1) : ?>
			<li class="page-item">
				<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsSeminarDanKonser('<?= $seminar_dan_konser_category; ?>','1', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-double-left"></i></a>
			</li>

			<?php if($halamanAktif > 1) : ?>
				<li class="page-item">
					<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsSeminarDanKonser('<?= $seminar_dan_konser_category; ?>','<?= $halamanAktif-1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-left"></i></a>
				</li>
				<?php if($halamanAktif > 3) :?>
					<li class="page-item">
						<a class="page-link" href="" onclick="return false;" style="color:<?= $primarycolor ?>">...</a>
					</li>
				<?php endif; ?>
			<?php endif; ?>
			<?php for($i = 1; $i <= $jumlahHalaman; $i++) :?>
				<?php if($i <= $halamanAktif + 2 && $i >= $halamanAktif - 2) : ?>
					<?php if($i == $halamanAktif) : ?>
						<li class="page-item active">
							<a class="page-link" href="" style="color:<?= $secondarycolor ?>;background-color:<?= $primarycolor ?>" onclick="readRecordsSeminarDanKonser('<?= $seminar_dan_konser_category; ?>','<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a>
						</li>
						<?php else : ?>
							<li class="page-item"><a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsSeminarDanKonser('<?= $seminar_dan_konser_category; ?>','<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a></li>
						<?php endif; ?>
					<?php endif; ?>
				<?php endfor; ?>

				<?php if($halamanAktif < $jumlahHalaman) : ?>
					<?php if($halamanAktif <= $jumlahHalaman - 3) :?>
						<li class="page-item">
							<a class="page-link" href="" onclick="return false;" style="color:<?= $primarycolor ?>">...</a>
						</li>
					<?php endif; ?>
					<li class="page-item">
						<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsSeminarDanKonser('<?= $seminar_dan_konser_category; ?>','<?= $halamanAktif+1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-right"></i></a>
					</li>	
				<?php endif; ?>
				
				<li class="page-item">
					<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsSeminarDanKonser('<?= $seminar_dan_konser_category; ?>','<?= $jumlahHalaman; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-double-right"></i></i></a>
				</li>
			<?php endif; ?> 
		</ul>
	</nav> -->



	<script>$.getScript("../js/admin/seminarDanKonser.js")</script>

		<script type="text/javascript">
		$('#seminarDanKonserTable').DataTable({
			"pageLength": 10,
			"bStateSave": true,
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
			var seminar_dan_konser_category = '<?= $seminar_dan_konser_category ?>';

			$.ajax({
				url: base_url_audit_trail + "checkAuditTraill.php",
				data: {
					audit_trail_data_name : audit_trail_data_name,
					audit_id_max : audit_id_max
				},
				method: 'POST',
				success: function(response){
					// console.log(response);
					if(response == "UNCHANGED")
					{
						return false;
					}
					else if(response == "CHANGED")
					{
						readRecordsSeminarDanKonser(seminar_dan_konser_category);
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