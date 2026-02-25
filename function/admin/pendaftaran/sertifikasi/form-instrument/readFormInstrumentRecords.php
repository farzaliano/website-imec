<?php 

session_start();
include '../../../../query.php';
include '../../../../dbc.php';

// LOGIN CHECK
if( !isset($_SESSION["bypass"]))
{
	echo $_SESSION["bypass"];
	header("Location: ../../../../../i-mec-org/signout-page.php");
	exit;
}

/*GET AUDIT TRAIL MAX ID*/
$audit_trail_data_name = 'Pendaftaran : Sertifikasi : Daftar Instrumen';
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
	$columnName = "instrument_code";	
}

$keyword2 = '%'.$keyword.'%';
$selectedClm2 = mysqli_real_escape_string($dbconn, $selectedClm);





// QUERY COUNT RECORDS
if ($selectedClm == "all_data") {
	$query_data_count = "SELECT instrument_code FROM instrument_pendaftaran WHERE instrument_code LIKE ? OR instrument_name LIKE ?";

	//create array for prepared statement's param
	$params = array("ss" , $keyword2, $keyword2);
	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);

}
else
{
	$query_data_count = "SELECT instrument_code FROM instrument_pendaftaran WHERE $selectedClm2 LIKE ?";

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

	$query_data_all = "SELECT instrument_code, instrument_name FROM instrument_pendaftaran WHERE instrument_name LIKE ? OR instrument_code LIKE ? order by position asc LIMIT ?, ?";

	//create array for prepared statement's param
	$params = array("ssss" , $keyword2, $keyword2, $dataAwal,$jumlahDataPerHalaman);
	//call prepared statement function
	$data_formInstrument = queryReadAll($query_data_all,$params);

}
else
{
	$query_data_all = "SELECT instrument_code, instrument_name FROM instrument_pendaftaran WHERE $selectedClm2	 LIKE ? order by position asc LIMIT ?, ?";
	$params = array("sss" , $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_formInstrument = queryReadAll($query_data_all,$params);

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

	#formInstrumentTable th
	{
		border-color: white;
		color: <?= $row['revenue_button_font_color'] ?>;
		background-color: <?= $row['revenue_button_background_color'] ?>;
	}
	#formInstrumentTable tr .sort:hover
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
	<h4>Sertifikasi <i class="fas fa-angle-double-right"></i> Form Pendaftaran <i class="fas fa-angle-double-right"></i> Daftar Instrumen</h4>
</div>
<div class='my-3'></div>
<div class="text-right">
	<button class="btn btn-info" data-toggle="modal" data-target="#sort_modal_formInstrument">Arrange Data Order</button>
	<button class="btn btn-success" data-toggle="modal" data-target="#add_modal_formInstrument"><i class="fas fa-plus-circle"></i> Instrumen</button>
</div>

<!-- FILTER AND SEARCH -->
<div class="row no-gutters">
		<div class="col-lg-2 col-md-3 mb-3" >
			<label>Search : </label>
			<select class="form-control" id="formInstrumentFilter" value="<?= $selectedClm ?>">
				<option value="all_data">All Data</option>
				<option value="instrument_code">Kode Instrument</option>
				<option value="instrument_name">Nama Instrument</option>
			</select>
					
		</div>
		<div class="col-lg-3 col-md-4 align-self-end mb-3">
			<input class="form-control" type="text" id="formInstrumentSearch" size="20" placeholder="Press enter to search" value="<?= $keyword ?>" autofocus/>
			<input type='hidden' id='sortFormInstrument' value='asc'>			
		</div>

		<div class="col-lg-7 col-md-5 align-self-end mb-1 text-right"> 
			<label>Data per page : </label>
		<select class="custom-select form-control w-auto " id="formInstrumentDataCount">
			<option selected value="5">5</option>
			<option value="10">10</option>
			<option value="25">25</option>
			<option value="50">50</option>
		</select>
		</div>
</div>

<!-- RECORD TABLE -->
<div class="table-responsive">
<table id="formInstrumentTable" class="table table-bordered table-hover">
	<thead class="thead-dark">
		<tr>
			<th class="sort" onclick="sortFormInstrument(0)">No.</th>
			<th class="sort" onclick="sortFormInstrument(1)">Kode Instrumen</th>
			<th class="sort" onclick="sortFormInstrument(2)">Nama Instrumen</th>
			<th style="position: sticky; right: -1px;;">Action</th>

		</tr>
	</thead>

	<tbody id="tableFormInstrumentBody">
		<?php 

		$i = 1;
		if(is_array($data_formInstrument))
		{
			foreach ($data_formInstrument as $row) {
				?>
				<tr style="cursor: pointer;">
					<td onclick="ViewDataFormInstrument('<?= $row["instrument_code"]?>')"><?= $dataAwal + $i ?></td>
					<td title="Click to view more details" onclick="ViewDataFormInstrument('<?= $row["instrument_code"]?>')"><?= $row["instrument_code"]?></td>

					<td title="Click to view more details" onclick="ViewDataFormInstrument('<?= $row["instrument_code"]?>')"><?= $row["instrument_name"]?></td>
					<td bgcolor="<?= $secondarycolor ?>" style="position: sticky; right: -1px;" align="center">
						<button class="btn btn-warning action" onclick="GetFormInstrumentDetails('<?= $row["instrument_code"]?>')"><i class="fas fa-pencil-alt"></i></button>
						<button class="btn btn-danger action" onclick="DeleteFormInstrument('<?= $row["instrument_code"]?>')"><i class="fas fa-trash-alt"> </i> </button>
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
<nav>
	<ul class="pagination justify-content-start">

		<?php if($jumlahHalaman > 1) : ?>
			<li class="page-item">
				<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsFormInstrument('<?= $id; ?>','1', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-double-left"></i></a>
			</li>

			<?php if($halamanAktif > 1) : ?>
				<li class="page-item">
					<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsFormInstrument('<?= $id; ?>','<?= $halamanAktif-1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-left"></i></a>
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
							<a class="page-link" href="" style="color:<?= $secondarycolor ?>;background-color:<?= $primarycolor ?>" onclick="readRecordsFormInstrument('<?= $id; ?>','<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a>
						</li>
						<?php else : ?>
							<li class="page-item"><a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsFormInstrument('<?= $id; ?>','<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a></li>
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
						<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsFormInstrument('<?= $id; ?>','<?= $halamanAktif+1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-right"></i></a>
					</li>	
				<?php endif; ?>
				
				<li class="page-item">
					<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsFormInstrument('<?= $id; ?>','<?= $jumlahHalaman; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-double-right"></i></i></a>
				</li>
			<?php endif; ?> 
		</ul>
	</nav>



	<script>$.getScript("../js/admin/pendaftaran/sertifikasi/formInstrument.js")</script>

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
					console.log(response);
					if(response == "UNCHANGED")
					{
						return false;
					}
					else if(response == "CHANGED")
					{
						readRecordsFormInstrument();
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