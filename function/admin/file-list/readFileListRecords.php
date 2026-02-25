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
$audit_trail_data_name = 'Gambar dan File';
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
if(isset($_GET["selectedClm"]) && isset($_GET["keyword"]))
{
	if($_GET["selectedClm"] != "" && $_GET["keyword"] != "")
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
	$columnName = "file_id";	
}

$keyword2 = '%'.$keyword.'%';
$selectedClm2 = mysqli_real_escape_string($dbconn, $selectedClm);


// QUERY COUNT RECORDS
if ($selectedClm == "all_data") {
	$query_data_count = "SELECT file_id FROM file WHERE file_category LIKE ? OR file_name LIKE ? OR file_info LIKE ?";

	//create array for prepared statement's param
	$params = array("sss", $keyword2, $keyword2, $keyword2);

	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);

}
else
{
	$query_data_count = "SELECT file_id FROM file WHERE $selectedClm2 LIKE ?";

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

	$query_data_all = "SELECT file_id, file_name, file_category, file_info, file_url FROM file WHERE file_category NOT LIKE 'form pendaftaran%' ORDER BY file_category asc, file_id desc";
	
	//create array for prepared statement's param
	$params = array("sssss" ,$keyword2, $keyword2, $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_fileList = query($query_data_all);
}
else
{
	$query_data_all = "SELECT file_id, file_name, file_category, file_info, file_url FROM file WHERE $selectedClm2 LIKE ? ORDER BY file_category  LIMIT ?, ?";

	//create array for prepared statement's param
	$params = array("sss" , $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_fileList = queryReadAll($query_data_all,$params);

}


// $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."files/uploaded_images_and_files/".$data_fileList['file_url'];
// echo $actual_link;
?>


<style type="text/css">

#fileListTable tr .sort
{
	cursor: pointer;
	color: white;
}
#fileListTable tr .sort:hover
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
	<h4>List Gambar dan File : </h4>
</div>

<!-- <div class='my-3'></div> -->
<div class="text-right my-1">
	<button class="btn btn-success" data-toggle="modal" data-target="#add_modal_fileList"><i class="fas fa-plus-circle"></i> Gambar / File</button>
</div>

<!-- FILTER AND SEARCH -->
<!-- <div class="row no-gutters">
		<div class="col-lg-2 col-md-3 mb-3">
			<label>Search : </label>
			<select class="form-control" id="fileListFilter" value="<?= $selectedClm ?>">
				<option value="all_data">All Data</option>
				<option value="file_category">File Category</option>
				<option value="file_name">File Name</option>
				<option value="file_info">File Info</option>

			</select>
				
			
		</div>
		<div class="col-lg-3 col-md-4 align-self-end mb-3">
			<input class="form-control" type="text" id="fileListSearch" size="20" placeholder="Press enter to search" value="<?= $keyword ?>" autofocus/>
			<input type='hidden' id='sortFileList' value='asc'>	
		</div>
		<div class="col-lg-7 col-md-5 align-self-end mb-1 text-right">
			<label>Data per page : </label>
		<select class="custom-select form-control w-auto" id="fileListDataCount">
			<option selected value="5">5</option>
			<option value="10">10</option>
			<option value="25">25</option>
			<option value="50">50</option>
			<option value="100">100</option>
		</select>
		</div>
</div> -->


<!-- RECORD TABLE -->
<div class="table-responsive ">
	<table id="fileListTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th class="sort" onclick="sortFileList(0)">No.</th>
				<th class="sort" onclick="sortFileList(1)">File Category</th>
				<th class="sort" onclick="sortFileList(2)">File Name</th>
				<!-- <th class="sort" onclick="sortFileList(3)">File Info</th> -->
				<th class="sort" onclick="sortFileList(4)">File URL</th>
				<!-- <th >Update</th> -->
				<th style="position: sticky; right: -1px;;">Action</th>
			</tr>
		</thead>

		<tbody id="tableFileListBody">
			<?php 

			$i = 1;

			foreach ($data_fileList as $row) {
				if($row["file_id"] != '0')
					{
				?>
				<tr style="cursor: pointer;">
					<td onclick="ViewDataFileList('<?= $row["file_id"]?>')"><?= $dataAwal + $i ?></td>
					<td title="Click to view more details" onclick="ViewDataFileList('<?= $row["file_id"]?>')"><?= ucwords($row["file_category"])?></td>
					<td title="Click to view more details" onclick="ViewDataFileList('<?= $row["file_id"]?>')"><?= $row["file_name"]?></td>
					<!-- <td title="Click to view more details" onclick="ViewDataFileList('<?= $row["file_id"]?>')"><?= substr($row["file_info"],0, 50); if(strlen($row["file_info"]) > 50) {echo " .... ";}?></td> -->
					<td><u><a class="text-primary" target="_blank" href="../files/uploaded_images_and_files/<?= $row["file_url"] ?>"><?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/". $row["file_url"]?></a></u></td>
					<td bgcolor="#f4f8ff" style="position: sticky; right: -1px;" align="center">
						<a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/".$row['file_url'] ?>" download class="btn btn-primary" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
						<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataFileList('<?= $row["file_id"]?>')"><i class="fas fa-info-circle"></i></button>
						<button class="btn btn-warning action" onclick="GetFileListDetails('<?= $row["file_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
						<button class="btn btn-danger action" onclick="DeleteFileList('<?= $row["file_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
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
<!-- pindah ke halaman yang sama ditambahkan ?halaman -->
<!-- <nav>
	<ul class="pagination justify-content-start">

		<?php if($jumlahHalaman > 1) : ?>
			<li class="page-item">
				<a class="page-link" href=""  onclick="readRecordsFileList('1', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-double-left"></i></a>
			</li>

			<?php if($halamanAktif > 1) : ?>
				<li class="page-item">
					<a class="page-link" href="" onclick="readRecordsFileList('<?= $halamanAktif-1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-left"></i></a>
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
							<a class="page-link" href="" style="color:white;" onclick="readRecordsFileList('<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a>
						</li>
						<?php else : ?>
							<li class="page-item"><a class="page-link" href=""  onclick="readRecordsFileList('<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a></li>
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
						<a class="page-link" href=""  onclick="readRecordsFileList('<?= $halamanAktif+1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-right"></i></a>
					</li>	
				<?php endif; ?>
				
				<li class="page-item">
					<a class="page-link" href=""  onclick="readRecordsFileList('<?= $jumlahHalaman; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-double-right"></i></i></a>
				</li>
			<?php endif; ?> 
		</ul>
	</nav> -->


	<script>$.getScript("../js/admin/fileList.js")</script>

		<script type="text/javascript">
		$('#fileListTable').DataTable({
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
						readRecordsFileList();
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