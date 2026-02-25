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

// $audit_trail_data_name = 'Berita Baru';

// $_SESSION["audit_trail_data_name"] = $audit_trail_data_name;
// $_SESSION["audit_trail_status"] = '1';

// $query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name = '$audit_trail_data_name'";
$audit_trail_data_name = 'Berita Baru';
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
	$columnName = "id";	
}

$keyword2 = '%'.$keyword.'%';
$selectedClm2 = mysqli_real_escape_string($dbconn, $selectedClm);

// QUERY COUNT RECORDS
if ($selectedClm == "all_data") {

	$query_data_count = "SELECT latest_news_id FROM latest_news WHERE latest_news_title LIKE ? OR latest_news_post_date LIKE ?";

	//create array for prepared statement's param
	$params = array("ss" , $keyword2, $keyword2);

	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);

}
else
{
	$query_data_count = "SELECT latest_news_id FROM latest_news WHERE $selectedClm2 LIKE ?";
	//create array for prepared statement's param
	$params = array("s", $keyword2);

	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);
}



// PAGINATION
// konfigurasi pagination.
// if(isset($_GET["dataCount"]))
// {
// 	$jumlahDataPerHalaman = $_GET["dataCount"];
// }
// else
// {
// 	$jumlahDataPerHalaman = 5;
// }
// $jumlahData = count($result);
// $jumlahHalaman = ceil($jumlahData/$jumlahDataPerHalaman);

// $halamanAktif = (isset($_GET["halaman"])) ? $_GET["halaman"] : 1;
// $dataAwal = ($jumlahDataPerHalaman*$halamanAktif) - $jumlahDataPerHalaman;

$dataAwal = 0; 
$jumlahDataPerHalaman = 10; // Untuk jaga-jaga jika variabel ini dipanggil di tempat lain

// QUERY DATA (Cukup satu kali saja)
$query_data_all = "SELECT latest_news_id, latest_news_title, latest_news_post_date, status FROM latest_news";

// Jalankan query
$data_latestNews = query($query_data_all);

// QUERY DATA
// if ($selectedClm == "all_data") {

	$query_data_all = "SELECT latest_news_id, latest_news_title, latest_news_post_date, status FROM latest_news";
	//create array for prepared statement's param
	// $params = array("ssss" , $keyword2, $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_latestNews = query($query_data_all);
// }
// else
// {
	
// 	$query_data_all = "SELECT latest_news_id, latest_news_title, latest_news_post_date, status FROM latest_news WHERE $selectedClm2 LIKE ? LIMIT ?, ?";
// 	$params = array("sss" , $keyword2, $dataAwal,$jumlahDataPerHalaman);

// 	//call prepared statement function
// 	$data_latestNews = queryReadAll($query_data_all,$params);

// }

?>

<!-- STYLE -->
<!-- <latestNews_url rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> -->

<style type="text/css">
	#latestNewsTable th
	{
		border-color: white;
		color: white;
	}

	#latestNewsTable tr .sort:hover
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


</style>


<div>
	<h4>Data Berita Baru :</h4>
</div>
<!-- <div class='my-3'></div> -->
<div class="text-right my-1">
	<!-- <button class="btn btn-info" data-toggle="modal" data-target="#sort_modal_latestNews">Arrange Data Order</button> -->
	<button class="btn btn-success" data-toggle="modal" onclick="setDateTimeLatestNews()" data-target="#add_modal_latestNews"><i class="fas fa-plus-circle"></i> Berita Baru</button>
</div>

<!-- FILTER AND SEARCH -->
<!-- <div class="row no-gutters">
	<div class="col-lg-2 col-md-3 mb-3">
		<label>Search : </label>
		<select class="form-control" id="latestNewsFilter" value="<?= $selectedClm ?>">
			<option value="all_data">All Data</option>
			<option value="latest_news_post_date">Tanggal/Waktu</option>
			<option value="latest_news_title">Judul Berita</option>
		</select>
	</div>
	<div class="col-lg-3 col-md-4 align-self-end mb-3">
		<input class="form-control" type="text" id="latestNewsSearch" size="20" placeholder="Press enter to search" value="<?= $keyword ?>" autofocus/>
		<input type='hidden' id='sortLatestNews' value='asc'>	
	</div>
	<div class="col-lg-7 col-md-5 align-self-end mb-1 text-right">
		<label>Data per page : </label>
		<select class="custom-select form-control w-auto" id="latestNewsDataCount">
			<option value="5">5</option>
			<option value="10">10</option>
			<option value="25">25</option>
			<option value="50">50</option>
		</select>
	</div>
</div> -->


<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="latestNewsTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th class="sort" onclick="sortLatestNews(0)">No.</th>
				<th class="sort" onclick="sortLatestNews(1)">Tanggal/Waktu</th>
				<th class="sort" onclick="sortLatestNews(2)">Judul Berita</th>
				<th class="sort" onclick="sortLatestNews(3)">Status</th>
				<th style="position: sticky; right: -1px;;">Action</th>

			</tr>
		</thead>

		<tbody id="tableLatestNewsBody">
			<?php 

			$i = 1;

			foreach ($data_latestNews as $row) {
				?>
				<tr style="cursor: pointer;">
					<td onclick="ViewDataLatestNews('<?= $row["latest_news_id"]?>')"><?= $dataAwal + $i ?></td>
					

					<td title="Click to view more details" onclick="ViewDataLatestNews('<?= $row["latest_news_id"]?>')"><?= $row["latest_news_post_date"]?></td>
					<td title="Click to view more details" onclick="ViewDataLatestNews('<?= $row["latest_news_id"]?>')"><?= $row["latest_news_title"]?></td>
					<td title="Click to view more details" onclick="ViewDataLatestNews('<?= $row["latest_news_id"]?>')"><?= ($row["status"] == 0)?'Tidak Aktif':'Aktif' ?></td>
					<td bgcolor="#f4f8ff" style="position: sticky; right: -1px;" align="center">
						<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataLatestNews('<?= $row["latest_news_id"]?>')"><i class="fas fa-info-circle"></i></button>
						<button class="btn btn-warning action" onclick="GetLatestNewsDetails('<?= $row["latest_news_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
						<button class="btn btn-danger action" onclick="DeleteLatestNews('<?= $row["latest_news_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
					</td> 

				</tr>
				<?php 
				$i++;
			}


			?>
		</tbody>
	</table>

</div>


<!-- NAVTGATION -->
<!-- pindah ke halaman yang sama ditambahkan ?halaman -->
<!-- <nav>
	<ul class="pagination justify-content-start">

		<?php if($jumlahHalaman > 1) : ?>
			<li class="page-item">
				<a class="page-link" href=""  onclick="readRecordsLatestNews('1', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-double-left"></i></a>
			</li>

			<?php if($halamanAktif > 1) : ?>
				<li class="page-item">
					<a class="page-link" href="" onclick="readRecordsLatestNews('<?= $halamanAktif-1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-left"></i></a>
				</li>
				<?php if($halamanAktif > 3) :?>
					<li class="page-item">
						<a class="page-link" href="" onclick="return false;">...</a>
					</li>
				<?php endif; ?>
			<?php endif; ?>
			<?php for($i = 1; $i <= $jumlahHalaman; $i++) :?>
				<?php if($i <= $halamanAktif + 2 && $i >= $halamanAktif - 2) : ?>
					<?php if($i == $halamanAktif) : ?>
						<li class="page-item active">
							<a class="page-link" href="" style="color:white;" onclick="readRecordsLatestNews('<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a>
						</li>
						<?php else : ?>
							<li class="page-item"><a class="page-link" href=""  onclick="readRecordsLatestNews('<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a></li>
						<?php endif; ?>
					<?php endif; ?>
				<?php endfor; ?>

				<?php if($halamanAktif < $jumlahHalaman) : ?>
					<?php if($halamanAktif <= $jumlahHalaman - 3) :?>
						<li class="page-item">
							<a class="page-link" href="" onclick="return false;" >...</a>
						</li>
					<?php endif; ?>
					<li class="page-item">
						<a class="page-link" href=""  onclick="readRecordsLatestNews('<?= $halamanAktif+1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-right"></i></a>
					</li>	
				<?php endif; ?>
				
				<li class="page-item">
					<a class="page-link" href=""  onclick="readRecordsLatestNews('<?= $jumlahHalaman; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-double-right"></i></i></a>
				</li>
			<?php endif; ?> 
		</ul>
	</nav> -->


	<script>$.getScript("../js/admin/latestNews.js")</script>

	<script type="text/javascript">
		$('#latestNewsTable').DataTable({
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
						readRecordsLatestNews();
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