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
$audit_trail_data_name = 'Daftar File Upload Pengunjung';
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
	$columnName = "upload_file_id";	
}

$keyword2 = '%'.$keyword.'%';
$selectedClm2 = mysqli_real_escape_string($dbconn, $selectedClm);
	


// QUERY COUNT RECORDS
if ($selectedClm == "all_data") {
	// $query_data_count = "SELECT upload_file_id FROM upload_file WHERE upload_file_name LIKE '%$keyword%' OR active_date LIKE '%$keyword%' OR expire_date LIKE '%$keyword%' OR status LIKE '%$keyword%'";
	$query_data_count = "SELECT upload_file_id FROM upload_file p LEFT JOIN tipe_upload s on(p.tipe_upload_id = s.tipe_upload_id) WHERE upload_date LIKE ? OR nama LIKE ? OR tipe_upload_name LIKE ? OR informasi_file LIKE ?";

	//create array for prepared statement's param
	$params = array("ssss" , $keyword2,$keyword2, $keyword2, $keyword2);

	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);

}
else
{
	// $query_data_count = "SELECT upload_file_id FROM upload_file WHERE $selectedClm LIKE '%$keyword%' ORDER BY '$columnName' '$sort'";
	$query_data_count = "SELECT upload_file_id FROM upload_file p LEFT JOIN tipe_upload s on(p.tipe_upload_id = s.tipe_upload_id)  WHERE  $selectedClm2 LIKE ?";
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
$jumlahHalaman = ceil($jumlahData/$jumlahDataPerHalaman);

$halamanAktif = (isset($_GET["halaman"])) ? $_GET["halaman"] : 1;
$dataAwal = ($jumlahDataPerHalaman*$halamanAktif) - $jumlahDataPerHalaman;





// QUERY DATA
if ($selectedClm == "all_data") {

	$query_data_all = "SELECT * FROM upload_file p LEFT JOIN tipe_upload s ON(p.tipe_upload_id = s.tipe_upload_id)order by upload_date desc";
	//create array for prepared statement's param
	$params = array("ssssss" , $keyword2,$keyword2, $keyword2, $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_fileUpload = query($query_data_all);
	// $query_data_all = "SELECT upload_file_name, active_date, expire_date, status FROM upload_file WHERE upload_file_name LIKE ? OR active_date LIKE ? OR expire_date LIKE ? OR status LIKE ? ORDER BY '$columnName' '$sort' LIMIT $dataAwal, $jumlahDataPerHalaman";
}
else
{
	// $query_data_all = "SELECT upload_file_id, upload_file_name, fileUpload_image, fileUpload_info, active_date, expire_date, status, user_create, user_create_date, user_update, user_update_date FROM upload_file WHERE $selectedClm LIKE '%$keyword%' ORDER BY ".$columnName." ".$sort." LIMIT $dataAwal, $jumlahDataPerHalaman";
	
	$query_data_all = "SELECT * FROM upload_file p LEFT JOIN tipe_upload s ON(p.tipe_upload_id = s.tipe_upload_id)  WHERE $selectedClm2 LIKE ? order by upload_date desc LIMIT ?, ?";
	$params = array("sss" , $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_fileUpload = queryReadAll($query_data_all,$params);

}

// echo "SELECT upload_file_id, upload_file_name, tipe_upload_name, p.position FROM upload_file p LEFT JOIN tipe_upload s on(p.upload_file_category = s.tipe_upload_id) WHERE upload_file_category = '$upload_file_category' AND $selectedClm2 LIKE $keyword2";

?>

<!-- STYLE -->
<!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> -->

<style type="text/css">
#fileUploadTable th
	{
		border-color: white;
		color: white;
	}

	#fileUploadTable tr .sort:hover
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
	<h4>Daftar File Upload dari Pengunjung</h4>
</div>
<div class='my-5'></div>


	<!-- RECORD TABLE -->
	<div class="table-responsive">
		<table id="fileUploadTable" class="table table-bordered table-hover">
			<thead class="thead-dark">
				<tr>
					<th class="sort" onclick="sortUploadFile(0)">No.</th>
					<th class="sort" onclick="sortUploadFile(5)">Tanggal Upload</th>
					<th class="sort" onclick="sortUploadFile(1)">Nama</th>
					<th class="sort" onclick="sortUploadFile(2)">Uploaded File</th>
					<th class="sort" onclick="sortUploadFile(3)">Tipe Upload</th>
					<th class="sort" onclick="sortUploadFile(4)">Informasi File</th>
				<th style="position: sticky; right: -1px;">Action</th>

			</tr>
		</thead>

		<tbody id="tableUploadFileBody">
			<?php 

			$i = 1;

			foreach ($data_fileUpload as $row) {
				?>
				<tr style="cursor: pointer;">
					<td onclick="ViewDataUploadFile('<?= $row["upload_file_id"]?>')"><?= $dataAwal + $i ?></td>
					
					<td title="Click to view more details" onclick="ViewDataUploadFile('<?= $row["upload_file_id"]?>')"><?= $row["upload_date"]?></td>
					<td title="Click to view more details" onclick="ViewDataUploadFile('<?= $row["upload_file_id"]?>')"><?= $row["nama"]?></td>
					<td title="Click to view more details" onclick="ViewDataUploadFile('<?= $row["upload_file_id"]?>')"><?= $row["upload_file_name"]?></td>
					<td title="Click to view more details" onclick="ViewDataUploadFile('<?= $row["upload_file_id"]?>')"><?= $row["tipe_upload_name"]?></td>
					<td title="Click to view more details" onclick="ViewDataUploadFile('<?= $row["upload_file_id"]?>')"><?= $row["informasi_file"]?></td>
					<td bgcolor="#f4f8ff" style="position: sticky; right: -1px;" align="center">
                    	<a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/upload_file/upload_page/".$row['upload_file_name'] ?>" download class="btn btn-primary" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>
                    	<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataUploadFile('<?= $row["upload_file_id"]?>')"><i class="fas fa-info-circle"></i></button>
                        <button class="btn btn-danger action" onclick="DeleteUploadFile('<?= $row["upload_file_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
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
				<a class="page-link" href=""  onclick="readRecordsUploadFile('1', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-double-left"></i></a>
			</li>

			<?php if($halamanAktif > 1) : ?>
				<li class="page-item">
					<a class="page-link" href="" onclick="readRecordsUploadFile('<?= $halamanAktif-1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-left"></i></a>
				</li>
				<?php if($halamanAktif > 3) :?>
					<li class="page-item">
						<a class="page-link" href="" onclick="return false;">...</a>
					</li>
				<?php endif; ?>
				<?php else : ?>
					<li class="disabled page-item">
					<a class="page-link"><i class="fas fa-angle-left"></i></a>
				</li>
			<?php endif; ?>
			<?php for($i = 1; $i <= $jumlahHalaman; $i++) :?>
				<?php if($i <= $halamanAktif + 2 && $i >= $halamanAktif - 2) : ?>
					<?php if($i == $halamanAktif) : ?>
						<li class="page-item active">
							<a class="page-link" href="" style="color:white;" onclick="readRecordsUploadFile('<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a>
						</li>
						<?php else : ?>
							<li class="page-item"><a class="page-link" href=""  onclick="readRecordsUploadFile('<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a></li>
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
						<a class="page-link" href=""  onclick="readRecordsUploadFile('<?= $halamanAktif+1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-right"></i></a>
					</li>
					<?php else : ?>	
						<li class="page-item disabled">
						<a class="page-link" href=""  onclick="return false;"><i class="fas fa-angle-right"></i></a>
					</li>
				<?php endif; ?>	
				<li class="page-item">
					<a class="page-link" href=""  onclick="readRecordsUploadFile('<?= $jumlahHalaman; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-double-right"></i></i></a>
				</li>
			<?php endif; ?> 
		</ul>
</nav> -->

	<script>$.getScript("../js/admin/uploadFile.js")</script>

		<script type="text/javascript">
		$('#fileUploadTable').DataTable({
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
						readRecordsUploadFile();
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