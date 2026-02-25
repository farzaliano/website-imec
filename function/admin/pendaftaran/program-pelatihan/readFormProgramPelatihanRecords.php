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
$audit_trail_data_name = 'Pendaftaran : Form Program Pelatihan';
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
	$columnName = "form_pelatihan_id";	
}

$keyword2 = '%'.$keyword.'%';
$selectedClm2 = mysqli_real_escape_string($dbconn, $selectedClm);





// QUERY COUNT RECORDS
if ($selectedClm == "all_data") {
	$query_data_count = "SELECT form_pelatihan_id FROM form_pelatihan WHERE form_pelatihan_id LIKE ? OR  no_telp LIKE ? OR tanggal_registrasi LIKE ? OR nama LIKE ? OR email LIKE ?";

	//create array for prepared statement's param
	$params = array("sssss" , $keyword2, $keyword2, $keyword2, $keyword2, $keyword2);
	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);

}
else
{
	$query_data_count = "SELECT form_pelatihan_id FROM form_pelatihan WHERE $selectedClm2 LIKE ?";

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

	$query_data_all = "SELECT form_pelatihan_id, side_menu_name, form_pelatihan_category, nama_layanan, payment_status, genre_name, instrument_name, exam_name, nama, email, no_telp, tanggal_registrasi FROM form_pelatihan f LEFT JOIN side_menu s ON(f.form_pelatihan_category = s.side_menu_id) LEFT JOIN genre g ON(f.genre = g.genre_id) LEFT JOIN instrument i ON(f.instrument = i.instrument_id) LEFT JOIN exam e ON(f.grade = e.exam_id) LEFT JOIN layanan_tambahan l ON(f.layanan = l.layanan_id) order by form_pelatihan_id desc";

	//create array for prepared statement's param
	$params = array("sssssss" ,$keyword2, $keyword2, $keyword2, $keyword2, $keyword2, $dataAwal,$jumlahDataPerHalaman);
	//call prepared statement function
	$data_formProgramPelatihan = query($query_data_all);

}
else
{
	$query_data_all = "SELECT form_pelatihan_id, side_menu_name, form_pelatihan_category, nama_layanan, payment_status, genre_name, instrument_name, exam_name, nama, email, no_telp, tanggal_registrasi FROM form_pelatihan f LEFT JOIN side_menu s ON(f.form_pelatihan_category = s.side_menu_id) LEFT JOIN genre g ON(f.genre = g.genre_id) LEFT JOIN instrument i ON(f.instrument = i.instrument_id) LEFT JOIN exam e ON(f.grade = e.exam_name) LEFT JOIN layanan_tambahan l ON(f.layanan = l.layanan_id) WHERE $selectedClm2 LIKE ? order by form_pelatihan_id desc LIMIT ?, ?";
	$params = array("sss" , $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_formProgramPelatihan = queryReadAll($query_data_all,$params);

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

		#formProgramPelatihanTable th
		{
			border-color: white;
			color: <?= $row['revenue_button_font_color'] ?>;
			background-color: <?= $row['revenue_button_background_color'] ?>;
		}
		#formProgramPelatihanTable tr .sort:hover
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
	<h4>Pendaftaran Program Pelatihan</h4>
</div>
<div class='my-5'></div>

<!-- FILTER AND SEARCH -->
<!-- <div class="row no-gutters">
	<div class="col-lg-2 col-md-3 mb-3" >
		<label>Search : </label>
		<select class="form-control" id="formProgramPelatihanFilter" value="<?= $selectedClm ?>">
			<option value="all_data">All Data</option>
			<option value="form_pelatihan_id">ID Pendaftaran</option> 
			<option value="nama">Nama</option>
			<option value="email">Alamat Email</option>
			<option value="no_telp">No.Telp</option>
			<option value="tanggal_registrasi">Tanggal Registrasi</option>
		</select>

	</div>
	<div class="col-lg-3 col-md-4 align-self-end mb-3">
		<input class="form-control" type="text" id="formProgramPelatihanSearch" size="20" placeholder="Press enter to search" value="<?= $keyword ?>" autofocus/>
		<input type='hidden' id='sortFormProgramPelatihan' value='asc'>			
	</div>

	<div class="col-lg-7 col-md-5 align-self-end mb-1 text-right"> 
		<label>Data per page : </label>
		<select class="custom-select form-control w-auto " id="formProgramPelatihanDataCount">
			<option selected value="5">5</option>
			<option value="10">10</option>
			<option value="25">25</option>
			<option value="50">50</option>
		</select>
	</div>
</div> -->

<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="formProgramPelatihanTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th class="sort" onclick="sortFormProgramPelatihan(0)">No.</th>
				<th class="sort" onclick="sortFormProgramPelatihan(1)">ID Pendaftaran</th>
				<th class="sort" onclick="sortFormProgramPelatihan(2)">Tanggal Submit</th>
				<th class="sort" onclick="sortFormProgramPelatihan(3)">Kategori Program Pelatihan</th>
				<th class="sort" onclick="sortFormProgramPelatihan(4)">Nama Pendaftar</th>
				<th class="sort" onclick="sortFormProgramPelatihan(5)">Email Pendaftar</th>
				<th class="sort" onclick="sortFormProgramPelatihan(6)">No Telp</th>
				<th class="sort" onclick="sortFormProgramPelatihan(7)">Status</th>
				<th style="position: sticky; right: -1px;;">Action</th>

			</tr>
		</thead>

		<tbody id="tableFormProgramPelatihanBody">
			<?php 

			$i = 1;
			if(is_array($data_formProgramPelatihan))
			{
				foreach ($data_formProgramPelatihan as $row) {
					?>
					<tr style="cursor: pointer;">
						<td onclick="ViewDataFormProgramPelatihan('<?= $row["form_pelatihan_id"]?>')"><?= $dataAwal + $i ?></td>

						<td title="Click to view more details" onclick="ViewDataFormProgramPelatihan('<?= $row["form_pelatihan_id"]?>','<?= $row["form_pelatihan_category"]?>')"><?= $row["form_pelatihan_id"]?></td>
						<td title="Click to view more details" onclick="ViewDataFormProgramPelatihan('<?= $row["form_pelatihan_id"]?>','<?= $row["form_pelatihan_category"]?>')"><?= $row["tanggal_registrasi"]?></td>
						<td title="Click to view more details" onclick="ViewDataFormProgramPelatihan('<?= $row["form_pelatihan_id"]?>','<?= $row["form_pelatihan_category"]?>')"><?= $row["side_menu_name"]?></td>

						<td title="Click to view more details" onclick="ViewDataFormProgramPelatihan('<?= $row["form_pelatihan_id"]?>','<?= $row["form_pelatihan_category"]?>')"><?= $row["nama"]?></td>
						<td title="Click to view more details" onclick="ViewDataFormProgramPelatihan('<?= $row["form_pelatihan_id"]?>','<?= $row["form_pelatihan_category"]?>')"> <?= $row["email"]?></td>		
						<td title="Click to view more details" onclick="ViewDataFormProgramPelatihan('<?= $row["form_pelatihan_id"]?>','<?= $row["form_pelatihan_category"]?>')"><?= $row["no_telp"]?></td>
						<td formProgramPelatihan_id="<?= $row["form_pelatihan_id"]?>" bgcolor="#f4f8ff" align="center">
							<select class="browser-default custom-select formProgramPelatihan_status_select" onchange="ChangeFormProgramPelatihanStatus(<?= $row["form_pelatihan_id"]?>, this)">
								<option formProgramPelatihan_status_color="#d3d3d3" style="background-color: #d3d3d3" <?php if($row["payment_status"] == 'menunggu diproses') echo 'selected' ?> value="menunggu diproses">Menunggu Diproses</option>
								<option formProgramPelatihan_status_color="#ffff6a" style="background-color: #ffff6a" <?php if($row["payment_status"] == 'sedang diproses') echo 'selected' ?> value="sedang diproses">Sedang Diproses</option>
								<option formProgramPelatihan_status_color="#63f17b" style="background-color: #63f17b" <?php if($row["payment_status"] == 'selesai') echo 'selected' ?> value="selesai">Selesai Diproses</option>
								<option formProgramPelatihan_status_color="#ffbbbd" style="background-color: #ffbbbd" <?php if($row["payment_status"] == 'gagal') echo 'selected' ?> value="gagal">Proses Gagal / Dibatalkan</option>
							</select>
						</td>
						<td bgcolor="<?= $secondarycolor ?>" style="position: sticky; right: -1px;" align="center">
							<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataFormProgramPelatihan('<?= $row["form_pelatihan_id"]?>','<?= $row["form_pelatihan_category"]?>');"><i class="fas fa-info-circle"></i></button>
							<button class="btn btn-danger action" onclick="DeleteFormProgramPelatihan('<?= $row["form_pelatihan_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>

						<!-- <button disabled class="btn btn-warning action" onclick="GetFormProgramPelatihanDetails('<?= $row["form_pelatihan_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
							<button class="btn btn-danger action" onclick="DeleteFormProgramPelatihan('<?= $row["form_pelatihan_id"]?>')"><i class="fas fa-trash-alt"> </i> </button> -->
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
<!-- <nav>
	<ul class="pagination justify-content-start">

		<?php if($jumlahHalaman > 1) : ?>
			<li class="page-item">
				<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsFormProgramPelatihan('<?= $id; ?>','1', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-double-left"></i></a>
			</li>

			<?php if($halamanAktif > 1) : ?>
				<li class="page-item">
					<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsFormProgramPelatihan('<?= $id; ?>','<?= $halamanAktif-1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-left"></i></a>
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
							<a class="page-link" href="" style="color:<?= $secondarycolor ?>;background-color:<?= $primarycolor ?>" onclick="readRecordsFormProgramPelatihan('<?= $id; ?>','<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a>
						</li>
						<?php else : ?>
							<li class="page-item"><a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsFormProgramPelatihan('<?= $id; ?>','<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a></li>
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
						<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsFormProgramPelatihan('<?= $id; ?>','<?= $halamanAktif+1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-right"></i></a>
					</li>	
				<?php endif; ?>
				
				<li class="page-item">
					<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsFormProgramPelatihan('<?= $id; ?>','<?= $jumlahHalaman; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-double-right"></i></i></a>
				</li>
			<?php endif; ?> 
		</ul>
	</nav> -->



	<script>$.getScript("../js/admin/pendaftaran/program-pelatihan/formProgramPelatihan.js")</script>

	<script type="text/javascript">
		$('#formProgramPelatihanTable').DataTable({
			"pageLength": 10,
			"bStateSave": true,
		});
	</script>

	<script type="text/javascript">

		$(document).ready(function()
		{
			$(".formProgramPelatihan_status_select").each(function () {
				var color = this.value;
				var id = $('option:selected', $(this)).attr('formProgramPelatihan_status_color'); 
				$(this).css('background-color', id);
			})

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
						readRecordsFormProgramPelatihan();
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