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
$audit_trail_data_name = 'Penjualan Belanja Online';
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

	$query_data_count = "SELECT cart_id FROM cart WHERE cart_id LIKE ? OR nama_pemesan LIKE ? OR email LIKE ? OR status LIKE ? OR tanggal_pesanan LIKE ?";

	//create array for prepared statement's param
	$params = array("sssss" , $keyword2, $keyword2, $keyword2, $keyword2, $keyword2);

	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);

}
else
{
	$query_data_count = "SELECT cart_id FROM cart WHERE $selectedClm2 LIKE ?";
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
// if($jumlahData==0)
// {
// 	echo "no data";
// 	// return false;
// }
$jumlahHalaman = ceil($jumlahData/$jumlahDataPerHalaman);

$halamanAktif = (isset($_GET["halaman"])) ? $_GET["halaman"] : 1;
$dataAwal = ($jumlahDataPerHalaman*$halamanAktif) - $jumlahDataPerHalaman;


// QUERY DATA
if ($selectedClm == "all_data") {

	$query_data_all = "SELECT cart_id, nama_pemesan, email, status, tanggal_pesanan FROM cart ORDER BY tanggal_pesanan DESC";
	//create array for prepared statement's param
	$params = array("sssssss" , $keyword2, $keyword2, $keyword2, $keyword2, $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_cart = query($query_data_all);
}
else
{
	
	$query_data_all = "SELECT cart_id, nama_pemesan, email, status, tanggal_pesanan FROM cart WHERE $selectedClm2 LIKE ? ORDER BY tanggal_pesanan DESC LIMIT ?, ?";
	$params = array("sss" , $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_cart = queryReadAll($query_data_all,$params);

}

?>

<!-- STYLE -->
<!-- <cart_url rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> -->

<style type="text/css">
#cartTable th
{
	border-color: white;
	color: white;
}

#cartTable tr .sort:hover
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
}


</style>


<div>
	<h4>Daftar Penjualan [Belanja Online] :</h4>
</div>
<div class='my-5'></div>
<!-- FILTER AND SEARCH -->
<!-- <div class="row no-gutters">
	<div class="col-lg-2 col-md-3 mb-3">
		<label>Search : </label>
		<select class="form-control" id="cartFilter" value="<?= $selectedClm ?>">
			<option value="all_data">All Data</option>
            <option value="cart_id">ID Pesanan</option>
			<option value="tanggal_pesanan">Tanggal Pesanan</option>
			<option value="nama_pemesan">Nama Pemesan</option>
			<option value="email">Email Pemesan</option>
			<option value="status">Status Pesanan</option>
		</select>
	</div>
	<div class="col-lg-3 col-md-4 align-self-end mb-3">
		<input class="form-control" type="text" id="cartSearch" size="20" placeholder="Press enter to search" value="<?= $keyword ?>" autofocus/>
		<input type='hidden' id='sortCart' value='asc'>	
	</div>
	<div class="col-lg-7 col-md-5 align-self-end mb-1 text-right">
		<label>Data per page : </label>
		<select class="custom-select form-control w-auto" id="cartDataCount">
			<option value="5">5</option>
			<option value="10">10</option>
			<option value="25">25</option>
			<option value="50">50</option>
		</select>
	</div>
</div> -->


<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="cartTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th class="sort" onclick="sortCart(0)">No.</th>
                <th class="sort" onclick="sortCart(1)">ID Pesanan</th>
				<th class="sort" onclick="sortCart(1)">Tanggal Pesanan</th>
				<th class="sort" onclick="sortCart(2)">Nama Pemesan</th>
				<th class="sort" onclick="sortCart(3)">Email Pemesan</th>
				<th class="sort" onclick="sortCart(4)">Status Pesanan</th>
				<th style="position: sticky; right: -1px;;">Action</th>

			</tr>
		</thead>

		<tbody id="tableCartBody">
			<?php 

			$i = 1;

			foreach ($data_cart as $row) {
				?>
				<tr style="cursor: pointer;">
					<td onclick="ViewDataCart('<?= $row["cart_id"]?>')"><?= $dataAwal + $i ?></td>
					<td title="Click to view more details" onclick="ViewDataCart('<?= $row["cart_id"]?>')"><?= $row["cart_id"]?></td>
					<td title="Click to view more details" onclick="ViewDataCart('<?= $row["cart_id"]?>')"><?= $row["tanggal_pesanan"]?></td>
					<td title="Click to view more details" onclick="ViewDataCart('<?= $row["cart_id"]?>')"><?= $row["nama_pemesan"]?></td>
					<td title="Click to view more details" onclick="ViewDataCart('<?= $row["cart_id"]?>')"><?= $row["email"]?></td>
					<!-- <td title="Click to view more details" onclick="ViewDataCart('<?= $row["cart_id"]?>')"><?= $row["status"]?></td> -->
					<td cart_id="<?= $row["cart_id"]?>" bgcolor="#f4f8ff" align="center">
						<select class="browser-default custom-select cart_status_select" onchange="ChangeCartStatus(<?= $row["cart_id"]?>, this)">
							<option cart_status_color="#d3d3d3" style="background-color: #d3d3d3" <?php if($row["status"] == 'menunggu diproses') echo 'selected' ?> value="menunggu diproses">Menunggu Diproses</option>
							<option cart_status_color="#ffff6a" style="background-color: #ffff6a" <?php if($row["status"] == 'sedang diproses') echo 'selected' ?> value="sedang diproses">Sedang Diproses</option>
							<option cart_status_color="#63f17b" style="background-color: #63f17b" <?php if($row["status"] == 'selesai') echo 'selected' ?> value="selesai">Selesai Diproses</option>
							<option cart_status_color="#ffbbbd" style="background-color: #ffbbbd" <?php if($row["status"] == 'gagal') echo 'selected' ?> value="gagal">Proses Gagal / Dibatalkan</option>
						</select>
					</td>
					<td bgcolor="#f4f8ff" style="position: sticky; right: -1px;" align="center">
						 <button title="Click to view more details" class="btn btn-info action" onclick="ViewDataCart('<?= $row["cart_id"]?>')"><i class="fas fa-info-circle"></i></button>
						<button class="btn btn-warning action" onclick="GetCartDetails('<?= $row["cart_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
						<!-- <button class="btn btn-warning action" onclick="GetCartDetailsItem('<?= $row["cart_id"]?>')"><i class="fas fa-pencil-alt"></i>Barang</button> -->
						<button class="btn btn-danger action" onclick="DeleteCart('<?= $row["cart_id"]?>')"><i class="fas fa-trash-alt"> </i></button>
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
<!-- pindah ke halaman yang sama ditambahkan ?halaman -->
<!-- <nav>
	<ul class="pagination justify-content-start">

		<?php if($jumlahHalaman > 1) : ?>
			<li class="page-item">
				<a class="page-link" href=""  onclick="readRecordsCart('1', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-double-left"></i></a>
			</li>

			<?php if($halamanAktif > 1) : ?>
				<li class="page-item">
					<a class="page-link" href="" onclick="readRecordsCart('<?= $halamanAktif-1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-left"></i></a>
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
							<a class="page-link" href="" style="color:white;" onclick="readRecordsCart('<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a>
						</li>
						<?php else : ?>
							<li class="page-item"><a class="page-link" href=""  onclick="readRecordsCart('<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a></li>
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
						<a class="page-link" href=""  onclick="readRecordsCart('<?= $halamanAktif+1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-right"></i></a>
					</li>	
				<?php endif; ?>
				
				<li class="page-item">
					<a class="page-link" href=""  onclick="readRecordsCart('<?= $jumlahHalaman; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-double-right"></i></i></a>
				</li>
			<?php endif; ?> 
		</ul>
	</nav> -->


	<script>$.getScript("../js/admin/cart.js")</script>

		<script type="text/javascript">
		$('#cartTable').DataTable({
			"pageLength": 10,
			"bStateSave": true,
		});
	</script>

	<script type="text/javascript">

		$(document).ready(function()
		{
			$(".cart_status_select").each(function () {
				var color = this.value;
				var id = $('option:selected', $(this)).attr('cart_status_color'); 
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
						readRecordsCart();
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