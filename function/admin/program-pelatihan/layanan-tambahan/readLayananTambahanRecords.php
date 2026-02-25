<?php 

session_start();
include '../../../query.php';
include '../../../dbc.php';

// LOGIN CHECK
if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../i-mec-org/signout-page.php");
	exit;
}

/*GET AUDIT TRAIL MAX ID*/
$audit_trail_data_name = 'Program Pelatihan';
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
	$columnName = "layanan_id";	
}

$keyword2 = '%'.$keyword.'%';
$selectedClm2 = mysqli_real_escape_string($dbconn, $selectedClm);





// QUERY COUNT RECORDS
if ($selectedClm == "all_data") {
	$query_data_count = "SELECT layanan_id FROM layanan_tambahan WHERE nama_layanan LIKE ? OR harga_layanan LIKE ? OR info_layanan LIKE ?";

	//create array for prepared statement's param
	$params = array("sss", $keyword2, $keyword2, $keyword2);
	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);

}
else
{
	$query_data_count = "SELECT layanan_id FROM layanan_tambahan WHERE $selectedClm2 LIKE ?";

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

	$query_data_all = "SELECT layanan_id, nama_layanan, harga_layanan, info_layanan FROM layanan_tambahan order by position asc";

	//create array for prepared statement's param
	$params = array("sssss" , $keyword2, $keyword2, $keyword2, $dataAwal, $jumlahDataPerHalaman);
	//call prepared statement function
	$data_layananTambahan = query($query_data_all);

}
else
{
	$query_data_all = "SELECT layanan_id, nama_layanan, harga_layanan, info_layanan FROM layanan_tambahan WHERE $selectedClm2 LIKE ? order by position asc LIMIT ?, ?";
	$params = array("sss" , $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_layananTambahan = queryReadAll($query_data_all,$params);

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

	#layananTambahanTable th
	{
		border-color: white;
		color: <?= $row['revenue_button_font_color'] ?>;
		background-color: <?= $row['revenue_button_background_color'] ?>;
	}
	#layananTambahanTable tr .sort:hover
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
	<h4>Daftar Layanan Tambahan :</h4>
</div>
<div class='my-3'></div>
<div class="text-right">
	<button class="btn btn-info" data-toggle="modal" data-target="#sort_modal_layananTambahan">Arrange Data Order</button>
	<button class="btn btn-success" data-toggle="modal" data-target="#add_modal_layananTambahan"><i class="fas fa-plus-circle"></i> Layanan Tambahan</button>
</div>

<!-- FILTER AND SEARCH -->
<!-- <div class="row no-gutters">
		<div class="col-lg-2 col-md-3 mb-3" >
			<label>Search : </label>
			<select class="form-control" id="layananTambahanFilter" value="<?= $selectedClm ?>">
				<option value="all_data">All Data</option>
				<option value="nama_layanan">Nama Layanan</option>
				<option value="info_layanan">Info Layanan</option>
				<option value="harga_layanan">Harga</option>
			</select>
					
		</div>
		<div class="col-lg-3 col-md-4 align-self-end mb-3">
			<input class="form-control" type="text" id="layananTambahanSearch" size="20" placeholder="Press enter to search" value="<?= $keyword ?>" autofocus/>
			<input type='hidden' id='sortLayananTambahan' value='asc'>			
		</div>

		<div class="col-lg-7 col-md-5 align-self-end mb-1 text-right"> 
			<label>Data per page : </label>
		<select class="custom-select form-control w-auto " id="layananTambahanDataCount">
			<option selected value="5">5</option>
			<option value="10">10</option>
			<option value="25">25</option>
			<option value="50">50</option>
		</select>
		</div>
</div> -->

<!-- RECORD TABLE -->
<div class="table-responsive">
<table id="layananTambahanTable" class="table table-bordered table-hover">
	<thead class="thead-dark">
		<tr>
			<th class="sort" onclick="sortLayananTambahan(0)">No.</th>
			<th class="sort" onclick="sortLayananTambahan(1)">Nama Layanan</th>
			<th class="sort" onclick="sortLayananTambahan(2)">Info Layanan</th>
			<th class="sort" onclick="sortLayananTambahan(3)">Harga</th>
			<th style="position: sticky; right: -1px;">Action</th>

		</tr>
	</thead>

	<tbody id="tableLayananTambahanBody">
		<?php 

		$i = 1;
		if(is_array($data_layananTambahan))
		{
			foreach ($data_layananTambahan as $row) {
				?>
				<tr style="cursor: pointer;">
					<td onclick="ViewDataLayananTambahan('<?= $row["layanan_id"]?>')"><?= $dataAwal + $i ?></td>
					

					<td title="Click to view more details" onclick="ViewDataLayananTambahan('<?= $row["layanan_id"]?>')"><?= $row["nama_layanan"]?></td>
					<td title="Click to view more details" onclick="ViewDataLayananTambahan('<?= $row["layanan_id"]?>')"><?= substr($row["info_layanan"],0, 70); if(strlen($row["info_layanan"]) > 50) {echo " .... ";} ?></td>
					<td title="Click to view more details" onclick="ViewDataLayananTambahan('<?= $row["layanan_id"]?>')"> <?= $row["harga_layanan"]?></td>		
					<td bgcolor="<?= $secondarycolor ?>" style="position: sticky; right: -1px;" align="center">
						<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataLayananTambahan('<?= $row["layanan_id"]?>')"><i class="fas fa-info-circle"></i></button>
						<button class="btn btn-warning action" onclick="GetLayananTambahanDetails('<?= $row["layanan_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
						<button class="btn btn-danger action" onclick="DeleteLayananTambahan('<?= $row["layanan_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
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
		echo "<center class='py-3'>(Tidak ada data yang tersedia)</center>";
	}
	?>
</div>


<!-- NAVTGATION -->
<!-- <nav>
	<ul class="pagination justify-content-start">

		<?php if($jumlahHalaman > 1) : ?>
			<li class="page-item">
				<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsLayananTambahan('<?= $id; ?>','1', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-double-left"></i></a>
			</li>

			<?php if($halamanAktif > 1) : ?>
				<li class="page-item">
					<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsLayananTambahan('<?= $id; ?>','<?= $halamanAktif-1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-left"></i></a>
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
							<a class="page-link" href="" style="color:<?= $secondarycolor ?>;background-color:<?= $primarycolor ?>" onclick="readRecordsLayananTambahan('<?= $id; ?>','<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a>
						</li>
						<?php else : ?>
							<li class="page-item"><a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsLayananTambahan('<?= $id; ?>','<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a></li>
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
						<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsLayananTambahan('<?= $id; ?>','<?= $halamanAktif+1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-right"></i></a>
					</li>	
				<?php endif; ?>
				
				<li class="page-item">
					<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsLayananTambahan('<?= $id; ?>','<?= $jumlahHalaman; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-double-right"></i></i></a>
				</li>
			<?php endif; ?> 
		</ul>
	</nav> -->



	<script>$.getScript("../js/admin/program-pelatihan/layananTambahan.js")</script>

		<script type="text/javascript">
		$('#layananTambahanTable').DataTable({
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
					if(response == "UNCHANGED")
					{
						return false;
					}
					else if(response == "CHANGED")
					{
						readRecordsLayananTambahan();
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