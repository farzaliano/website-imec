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
$audit_trail_data_name = 'Belanja Online : Kategori';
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
	$columnName = "category_belanja_online_id";	
}

$keyword2 = '%'.$keyword.'%';
$selectedClm = mysqli_real_escape_string($dbconn, $selectedClm);
	

// QUERY COUNT RECORDS
if ($selectedClm == "all_data") {
	// $query_data_count = "SELECT category_belanja_online_id FROM category_belanja_online WHERE category_belanja_online_name LIKE '%$keyword%' OR active_date LIKE '%$keyword%' OR expire_date LIKE '%$keyword%' OR status LIKE '%$keyword%'";
	$query_data_count = "SELECT category_belanja_online_id FROM category_belanja_online WHERE category_belanja_online_name LIKE ?";

	//create array for prepared statement's param
	$params = array("s" , $keyword2);

	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);

}
else
{
	// $query_data_count = "SELECT category_belanja_online_id FROM category_belanja_online WHERE $selectedClm LIKE '%$keyword%' ORDER BY '$columnName' '$sort'";
	$query_data_count = "SELECT category_belanja_online_id FROM category_belanja_online WHERE $selectedClm LIKE ?";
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

// $jumlahDataPerHalaman = 1;
$jumlahData = count($result);
if($jumlahData==0)
{
	// echo $keyword2;
	echo "no data";
	// return false;
}
$jumlahHalaman = ceil($jumlahData/$jumlahDataPerHalaman);

$halamanAktif = (isset($_GET["halaman"])) ? $_GET["halaman"] : 1;
$dataAwal = ($jumlahDataPerHalaman*$halamanAktif) - $jumlahDataPerHalaman;





// QUERY DATA
if ($selectedClm == "all_data") {

	$query_data_all = "SELECT category_belanja_online_id, category_belanja_online_name, status FROM category_belanja_online order by position asc";
	//create array for prepared statement's param
	$params = array("sss" , $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_belanjaOnlineCategory = query($query_data_all);
}
else
{
	
	$query_data_all = "SELECT category_belanja_online_id, category_belanja_online_name, status WHERE $selectedClm2 LIKE ? order by position asc LIMIT ?, ?";
	$params = array("sss" , $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_belanjaOnlineCategory = queryReadAll($query_data_all,$params);

}


/* GET ITEM NAME*/
$query_data_title = "SELECT side_menu_name FROM side_menu WHERE side_menu_id = '48'";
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

	#belanjaOnlineCategoryTable th
	{
		border-color: white;
		color: <?= $row['revenue_button_font_color'] ?>;
		background-color: <?= $row['revenue_button_background_color'] ?>;
	}
	#belanjaOnlineCategoryTable tr .sort:hover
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
	<h4>Belanja Online <i class="fas fa-angle-double-right"></i> <?= $data_title[0]['side_menu_name'] ?> <i class="fas fa-angle-double-right"></i> Daftar Kategori</h4>
</div>

<div class="text-right my-1">
	<button class="btn btn-info" data-toggle="modal" data-target="#sort_modal_belanjaOnlineCategory"><i class="fas fa-arrows-alt-v"></i> Arrange Data Order</button>
	<button class="btn btn-success" data-toggle="modal" data-target="#add_modal_belanjaOnlineCategory"><i class="fas fa-plus-circle"></i> Kategori</button>
</div>

	<!-- RECORD TABLE -->
	<div class="table-responsive">
		<table id="belanjaOnlineCategoryTable" class="table table-bordered table-hover">
			<thead class="thead-dark">
				<tr>
					<th class="sort" onclick="sortBelanjaOnlineCategory(0)">No.</th>
					<th class="sort" onclick="sortBelanjaOnlineCategory(1)">Nama Kategori</th>
					<th class="sort" onclick="sortBelanjaOnlineCategory(2)">Status</th>
				<th style="position: sticky; right: -1px;">Action</th>

			</tr>
		</thead>

		<tbody id="tableBelanjaOnlineCategoryBody">
			<?php 

			$i = 1;

			foreach ($data_belanjaOnlineCategory as $row) {
				?>
				<tr style="cursor: pointer;">
					<td onclick="ViewDataBelanjaOnlineCategory('<?= $row["category_belanja_online_id"]?>')"><?= $dataAwal + $i ?></td>
					

					<td title="Click to view more details" onclick="ViewDataBelanjaOnlineCategory('<?= $row["category_belanja_online_id"]?>')"><?= $row["category_belanja_online_name"]?></td>	
					<td title="Click to view more details" onclick="ViewDataBelanjaOnlineCategory('<?= $row["category_belanja_online_id"]?>')"><?= ($row["status"] == 0)?'Tidak Aktif':'Aktif' ?></td> 
					<td bgcolor="<?= $secondarycolor ?>" style="position: sticky; right: -1px;" align="center">
						<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataBelanjaOnlineCategory('<?= $row["category_belanja_online_id"]?>')"><i class="fas fa-info-circle"></i></button>
						<button class="btn btn-warning action" onclick="GetBelanjaOnlineCategoryDetails('<?= $row["category_belanja_online_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
						<button class="btn btn-danger action" onclick="DeleteBelanjaOnlineCategory('<?= $row["category_belanja_online_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
					</td> 

				</tr>
				<?php 
				$i++;
			}


			?>
		</tbody>
	</table>
</div>

	<script>$.getScript("../js/admin/belanjaOnlineCategory.js")</script>

		<script type="text/javascript">
		$('#belanjaOnlineCategoryTable').DataTable({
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
						readRecordsBelanjaOnlineCategory();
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