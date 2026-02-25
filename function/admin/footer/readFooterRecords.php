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
$audit_trail_data_name = 'Footer';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name LIKE '%$audit_trail_data_name%'";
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

	$query_data_count = "SELECT footer_id FROM footer_feature WHERE footer_name LIKE ? OR footer_url LIKE ? OR footer_category LIKE ?";

	//create array for prepared statement's param
	$params = array("sss" , $keyword2, $keyword2, $keyword2);

	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);

}
else
{
	$query_data_count = "SELECT footer_id FROM footer_feature WHERE $selectedClm2 LIKE ?";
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

	$query_data_all = "SELECT footer_id, footer_name, footer_url, footer_category, status FROM footer_feature";
	//create array for prepared statement's param
	$params = array("ssssss" , $keyword2, $keyword2, $keyword2, $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_footer = query($query_data_all);
}
else
{
	
	$query_data_all = "SELECT footer_id, footer_name, footer_url, footer_category, status FROM footer_feature WHERE $selectedClm2 LIKE ? LIMIT ?, ?";
	$params = array("ssss" , $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_footer = queryReadAll($query_data_all,$params);

}

?>

<!-- STYLE -->
<!-- <footer_url rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> -->

<style type="text/css">
#footerTable th
	{
		border-color: white;
		color: white;
	}

	#footerTable tr .sort:hover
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
	<h4>Data Footer :</h4>
</div>
<!-- <div class='my-3'></div> -->
<div class="text-right my-1">
	<button class="btn btn-info" data-toggle="modal" data-target="#sort_modal_footer">Arrange Data Order</button>
	<button class="btn btn-success" data-toggle="modal" data-target="#add_modal_footer"><i class="fas fa-plus-circle"></i> Footer</button>
</div>



<!-- RECORD TABLE -->
<div class="table-responsive">
<table id="footerTable" class="table table-bordered table-hover">
	<thead class="thead-dark">
		<tr>
			<th class="sort" onclick="sortFooter(0)">No.</th>
			<th class="sort" onclick="sortFooter(1)">Footer Title</th>
			<th class="sort" onclick="sortFooter(2)">Category</th>
			<th class="sort" onclick="sortFooter(3)">URL/Link</th>
			<th class="sort" onclick="sortFooter(6)">Status</th> 
			<th style="position: sticky; right: -1px;;">Action</th>

		</tr>
	</thead>

	<tbody id="tableFooterBody">
		<?php 

		$i = 1;
		
			foreach ($data_footer as $row) {
				?>
				<tr style="cursor: pointer;">
					<td onclick="ViewDataFooter('<?= $row["footer_id"]?>')"><?= $dataAwal + $i ?></td>
					

					<td title="Click to view more details" onclick="ViewDataFooter('<?= $row["footer_id"]?>')"><?= $row["footer_name"]?></td>
					<td title="Click to view more details" onclick="ViewDataFooter('<?= $row["footer_id"]?>')"><?= $row["footer_category"]?></td>
					<td title="Click to view more details" onclick="ViewDataFooter('<?= $row["footer_id"]?>')"><?= $row["footer_url"]?></td>
					<td title="Click to view more details" onclick="ViewDataFooter('<?= $row["footer_id"]?>')"><?= ($row["status"] == 0)?'Tidak Aktif':'Aktif' ?></td> 
					<td bgcolor="#f4f8ff" style="position: sticky; right: -1px;" align="center">
						<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataFooter('<?= $row["footer_id"]?>')"><i class="fas fa-info-circle"></i></button>
						<button class="btn btn-warning action" onclick="GetFooterDetails('<?= $row["footer_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
						<button class="btn btn-danger action" onclick="DeleteFooter('<?= $row["footer_id"]?>','<?= $row["footer_category"]?>')"><i class="fas fa-trash-alt"> </i> </button>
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
		echo "<center class='py-3'>(Tidak ada data yang tersedia)</center>";
	}
	?>
</div>


<!-- NAVTGATION -->
<!-- pindah ke halaman yang sama ditambahkan ?halaman -->
<!-- <nav>
	<ul class="pagination justify-content-start">

		<?php if($jumlahHalaman > 1) : ?>
			<li class="page-item">
				<a class="page-link" href=""  onclick="readRecordsFooter('1', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-double-left"></i></a>
			</li>

			<?php if($halamanAktif > 1) : ?>
				<li class="page-item">
					<a class="page-link" href="" onclick="readRecordsFooter('<?= $halamanAktif-1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-left"></i></a>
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
							<a class="page-link" href="" style="color:white;" onclick="readRecordsFooter('<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a>
						</li>
						<?php else : ?>
							<li class="page-item"><a class="page-link" href=""  onclick="readRecordsFooter('<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a></li>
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
						<a class="page-link" href=""  onclick="readRecordsFooter('<?= $halamanAktif+1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-right"></i></a>
					</li>	
				<?php endif; ?>
				
				<li class="page-item">
					<a class="page-link" href=""  onclick="readRecordsFooter('<?= $jumlahHalaman; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-double-right"></i></i></a>
				</li>
			<?php endif; ?> 
		</ul>
	</nav> -->


	<script>$.getScript("../js/admin/footer.js")</script>

		<script type="text/javascript">
		$('#footerTable').DataTable({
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
						readRecordsFooter();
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