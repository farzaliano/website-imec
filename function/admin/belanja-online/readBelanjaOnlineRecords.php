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
$audit_trail_data_name = 'Belanja Online';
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
	$columnName = "item_id";	
}

$keyword2 = '%'.$keyword.'%';
$selectedClm2 = mysqli_real_escape_string($dbconn, $selectedClm);


/* ITEM CATEGORY (BASED ON SIDE MENU ID)*/
$item_category = $_GET["category"];
$buku_ujian_category = '38';
$buku_suplemen_ujian_category = '39';
$buku_lainnya_category = '40';
$video_category = '48';


// QUERY COUNT RECORDS
if ($selectedClm == "all_data") {
	// $query_data_count = "SELECT item_id FROM item WHERE item_name LIKE '%$keyword%' OR active_date LIKE '%$keyword%' OR expire_date LIKE '%$keyword%' OR status LIKE '%$keyword%'";
	$query_data_count = "SELECT item_id FROM item p LEFT JOIN side_menu s on(p.item_category = s.side_menu_id) LEFT JOIN genre g ON(p.genre_id = g.genre_id) LEFT JOIN instrument i ON(p.instrument_id = i.instrument_id) WHERE item_category = '$item_category' AND (item_name LIKE ? OR genre_name LIKE ? OR instrument_name LIKE ?)";

	//create array for prepared statement's param
	$params = array("sss" , $keyword2, $keyword2, $keyword2);

	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);

}
else
{
	// $query_data_count = "SELECT item_id FROM item WHERE $selectedClm LIKE '%$keyword%' ORDER BY '$columnName' '$sort'";
	$query_data_count = "SELECT item_id FROM item p LEFT JOIN side_menu s on(p.item_category = s.side_menu_id) LEFT JOIN genre g ON(p.genre_id = g.genre_id) LEFT JOIN instrument i ON(p.instrument_id = i.instrument_id) WHERE item_category = '$item_category' AND $selectedClm2 LIKE ?";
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

	$query_data_all = "SELECT item_id, item_name, item_price, item_image, genre_name, instrument_name, instrument_belanja_online_name, side_menu_name, category_belanja_online_name, p.position FROM item p LEFT JOIN side_menu s ON(p.item_category = s.side_menu_id) LEFT JOIN genre g ON(p.genre_id = g.genre_id) LEFT JOIN instrument i ON(p.instrument_id = i.instrument_id) LEFT JOIN instrument_belanja_online o ON(p.instrument_belanja_online_id = o.instrument_belanja_online_id) LEFT JOIN category_belanja_online c ON(p.category_belanja_online_id = c.category_belanja_online_id) WHERE item_category = '$item_category' order by p.position asc";
	//create array for prepared statement's param
	$params = array("ssssss" , $keyword2, $keyword2, $keyword2, $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_belanjaOnline = query($query_data_all);
	// $query_data_all = "SELECT item_name, active_date, expire_date, status FROM item WHERE item_name LIKE ? OR active_date LIKE ? OR expire_date LIKE ? OR status LIKE ? ORDER BY '$columnName' '$sort' LIMIT $dataAwal, $jumlahDataPerHalaman";
}
else
{
	// $query_data_all = "SELECT item_id, item_name, belanjaOnline_image, belanjaOnline_info, active_date, expire_date, status, user_create, user_create_date, user_update, user_update_date FROM item WHERE $selectedClm LIKE '%$keyword%' ORDER BY ".$columnName." ".$sort." LIMIT $dataAwal, $jumlahDataPerHalaman";
	
	$query_data_all = "SELECT item_id, item_name, item_price, item_image, genre_name, instrument_name, side_menu_name, p.position FROM item p LEFT JOIN side_menu s ON(p.item_category = s.side_menu_id) LEFT JOIN genre g ON(p.genre_id = g.genre_id) LEFT JOIN instrument i ON(p.instrument_id = i.instrument_id) WHERE item_category = '$item_category' AND $selectedClm2 LIKE ? order by p.position asc LIMIT ?, ?";
	$params = array("sss" , $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_belanjaOnline = queryReadAll($query_data_all,$params);

}

// echo "SELECT item_id, item_name, side_menu_name, p.position FROM item p LEFT JOIN side_menu s on(p.item_category = s.side_menu_id) WHERE item_category = '$item_category' AND $selectedClm2 LIKE $keyword2";

/* GET ITEM NAME*/
$query_data_title = "SELECT side_menu_name FROM side_menu WHERE side_menu_id = '$item_category'";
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

		#belanjaOnlineTable th
		{
			border-color: white;
			color: <?= $row['revenue_button_font_color'] ?>;
			background-color: <?= $row['revenue_button_background_color'] ?>;
		}
		#belanjaOnlineTable tr .sort:hover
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
	<h4>Belanja Online <i class="fas fa-angle-double-right"></i> <?= $data_title[0]['side_menu_name'] ?></h4>
</div>

<!-- <div class='my-3'></div> -->
<div class="text-right my-1">
	<button class="btn btn-info" data-toggle="modal" data-target="#sort_modal_belanjaOnline"><i class="fas fa-arrows-alt-v"></i> Arrange Data Order</button>
	<button class="btn btn-success" onclick="$('#belanjaOnline_category').val(<?= $item_category ?>) " data-toggle="modal" data-target="#add_modal_belanjaOnline"><i class="fas fa-plus-circle"></i> Item</button>
</div>
<!-- <div class='my-3'></div> -->

<!-- FILTER AND SEARCH -->
<!-- <div class="row no-gutters">
	<div class="col-lg-2 col-md-3 mb-3">
		<label>Search : </label>
		<select class="form-control" id="belanjaOnlineFilter" value="<?= $selectedClm ?>">
			<option value="all_data">All Data</option>
			<option value="item_name">Nama Produk</option>
			<option value="item_price">Harga Produk</option>
			<?php 
			if($item_category == $buku_ujian_category || $item_category == $buku_suplemen_ujian_category)
			{
				echo "<option value='genre_name'>Genre</option>";
			}
			if($item_category == $buku_ujian_category || $item_category == $buku_lainnya_category)
			{
				echo "<option value='instrument_name'>Instrumen</option>";
			}
			?>			



			</select>

		</div>
		<div class="col-lg-3 col-md-4 align-self-end mb-3">
			<input class="form-control" type="text" id="belanjaOnlineSearch" size="20" placeholder="Press enter to search" value="<?= $keyword ?>" autofocus/>
			<input type='hidden' id='sortBelanjaOnline' value='asc'>	
		</div>

		<div class="col-lg-7 col-md-5 align-self-end mb-1 text-right"> 
			<label>Data per page : </label>
			<select class="custom-select form-control w-auto " id="belanjaOnlineDataCount">
				<option selected value="5">5</option>
				<option value="10">10</option>
				<option value="25">25</option>
				<option value="50">50</option>
			</select>
		</div>

	</div> -->


	<input type='hidden' id='categoryBelanjaOnline' value=<?= $item_category ?>	>



	<!-- RECORD TABLE -->
	<div class="table-responsive">
		<table id="belanjaOnlineTable" class="table table-bordered table-hover">
			<thead class="thead-dark">
				<tr>
					<th class="sort" onclick="sortBelanjaOnline(0)">No.</th>
					<th class="sort" onclick="sortBelanjaOnline(1)">Nama Produk</th>
					<th class="sort" onclick="sortBelanjaOnline(2)">Harga Produk</th>
					<?php 
					if($item_category == $buku_ujian_category || $item_category == $buku_suplemen_ujian_category)
					{
						echo "<th class='sort' onclick='sortBelanjaOnline(3)'>Genre</th>";
					}
					if($item_category == $buku_ujian_category || $item_category == $buku_lainnya_category)
					{
						echo "<th class='sort' onclick='sortBelanjaOnline(4)'>Instrumen</th>";
					}
					if($item_category == $video_category)
					{
						echo "<th class='sort' onclick='sortBelanjaOnline(5)'>Kategori</th>";
					}
					?>
					<th style="position: sticky; right: -1px;">Action</th>

				</tr>
			</thead>

			<tbody id="tableBelanjaOnlineBody">
				<?php 

				$i = 1;

				foreach ($data_belanjaOnline as $row) {
					?>
					<tr style="cursor: pointer;">
						<td onclick="ViewDataBelanjaOnline('<?= $row["item_id"]?>')"><?= $dataAwal + $i ?></td>


						<td title="Click to view more details" onclick="ViewDataBelanjaOnline('<?= $row["item_id"]?>')"><?= $row["item_name"]?></td>
						<td title="Click to view more details" onclick="ViewDataBelanjaOnline('<?= $row["item_id"]?>')"><?= rupiah($row["item_price"])?></td>
						<?php if($item_category == $buku_ujian_category || $item_category == $buku_suplemen_ujian_category) { ?>
							<td title="Click to view more details" onclick="ViewDataBelanjaOnline('<?= $row["item_id"]?>')"><?= $row["genre_name"]?></td>
						<?php } ?>
						<?php if($item_category == $buku_ujian_category) { ?>
							<td title="Click to view more details" onclick="ViewDataBelanjaOnline('<?= $row["item_id"]?>')"><?= $row["instrument_name"]?></td>
						<?php } ?>
						<?php if($item_category == $buku_lainnya_category) { ?>
							<td title="Click to view more details" onclick="ViewDataBelanjaOnline('<?= $row["item_id"]?>')"><?= $row["instrument_belanja_online_name"]?></td>
						<?php } ?>
						<?php if($item_category == $video_category) { ?>
							<td title="Click to view more details" onclick="ViewDataBelanjaOnline('<?= $row["item_id"]?>')"><?= $row["category_belanja_online_name"]?></td>
						<?php } ?>
			
					<td bgcolor="<?= $secondarycolor ?>" style="position: sticky; right: -1px;" align="center">
						<!--<a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/img/belanja-online/".$row['item_image'] ?>" download class="btn btn-primary" style="text-transform: uppercase;"><i class="fa fa-download"></i></a>-->
						<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataBelanjaOnline('<?= $row["item_id"]?>')"><i class="fas fa-info-circle"></i></button>
						<button class="btn btn-warning action" onclick="GetBelanjaOnlineDetails('<?= $row["item_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
						<button class="btn btn-danger action" onclick="DeleteBelanjaOnline('<?= $row["item_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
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
				<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsBelanjaOnline('<?= $item_category; ?>','1', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-double-left"></i></a>
			</li>

			<?php if($halamanAktif > 1) : ?>
				<li class="page-item">
					<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsBelanjaOnline('<?= $item_category; ?>','<?= $halamanAktif-1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-left"></i></a>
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
							<a class="page-link" href="" style="color:<?= $secondarycolor ?>;background-color:<?= $primarycolor ?>" onclick="readRecordsBelanjaOnline('<?= $item_category; ?>','<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a>
						</li>
						<?php else : ?>
							<li class="page-item"><a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsBelanjaOnline('<?= $item_category; ?>','<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a></li>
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
						<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsBelanjaOnline('<?= $item_category; ?>','<?= $halamanAktif+1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-right"></i></a>
					</li>	
				<?php endif; ?>
				
				<li class="page-item">
					<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsBelanjaOnline('<?= $item_category; ?>','<?= $jumlahHalaman; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-double-right"></i></i></a>
				</li>
			<?php endif; ?> 
		</ul>
	</nav> -->



	<script>$.getScript("../js/admin/belanjaOnline.js")</script>

		<script type="text/javascript">
		$('#belanjaOnlineTable').DataTable({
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
			var item_category = '<?= $item_category ?>';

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
						readRecordsBelanjaOnline(item_category);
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