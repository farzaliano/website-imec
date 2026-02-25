<?php 

session_start();
include '../../../../query.php';
include '../../../../dbc.php';

// LOGIN CHECK
if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../../i-mec-org/signout-page.php");
	exit;
}

/*GET AUDIT TRAIL MAX ID*/
$audit_trail_data_name = 'Pendaftaran : Sertifikasi : Member Fee';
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
	$columnName = "member_fee_id";	
}

$keyword2 = '%'.$keyword.'%';
$selectedClm2 = mysqli_real_escape_string($dbconn, $selectedClm);


// QUERY COUNT RECORDS
if ($selectedClm == "all_data") {
	// $query_data_count = "SELECT member_fee_id FROM member_fee WHERE member_fee_member_fee LIKE '%$keyword%' OR active_date LIKE '%$keyword%' OR expire_date LIKE '%$keyword%' OR status LIKE '%$keyword%'";
	$query_data_count = "SELECT member_fee_id FROM member_fee WHERE member_fee_price LIKE ?";

	//create array for prepared statement's param
	$params = array("s" , $keyword2);

	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);

}
else
{
	// $query_data_count = "SELECT member_fee_id FROM member_fee WHERE $selectedClm LIKE '%$keyword%' ORDER BY '$columnName' '$sort'";
	$query_data_count = "SELECT member_fee_id FROM member_fee WHERE $selectedClm2 LIKE ?";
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

	$query_data_all = "SELECT member_fee_id, member_fee_price FROM member_fee WHERE member_fee_price LIKE ? order by member_fee_price asc LIMIT ?, ?";
	//create array for prepared statement's param
	$params = array("sss" , $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_formMemberFee = queryReadAll($query_data_all,$params);
	// $query_data_all = "SELECT member_fee_member_fee, active_date, expire_date, status FROM member_fee WHERE member_fee_member_fee LIKE ? OR active_date LIKE ? OR expire_date LIKE ? OR status LIKE ? ORDER BY '$columnName' '$sort' LIMIT $dataAwal, $jumlahDataPerHalaman";
}
// else
// {
// 	// $query_data_all = "SELECT member_fee_id, member_fee_member_fee, formMemberFee_image, formMemberFee_info, active_date, expire_date, status, user_create, user_create_date, user_update, user_update_date FROM member_fee WHERE $selectedClm LIKE '%$keyword%' ORDER BY ".$columnName." ".$sort." LIMIT $dataAwal, $jumlahDataPerHalaman";

// 	$query_data_all = "SELECT member_fee_id, member_fee_member_fee, status WHERE $selectedClm2 LIKE ? order by member_fee_member_fee asc LIMIT ?, ?";
// 	$params = array("sss" , $keyword2, $dataAwal,$jumlahDataPerHalaman);

// 	//call prepared statement function
// 	$data_formMemberFee = queryReadAll($query_data_all,$params);

// }

// echo "SELECT member_fee_id, member_fee_member_fee, side_menu_name, p.member_fee_member_fee FROM member_fee p LEFT JOIN side_menu s on(p.member_fee_category = s.side_menu_id) WHERE member_fee_category = '$member_fee_category' AND $selectedClm2 LIKE $keyword2";

/* GET ITEM NAME*/
// $query_data_title = "SELECT side_menu_name FROM side_menu WHERE side_menu_id = '40'";
// $data_title = query($query_data_title);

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

		#formMemberFeeTable th
		{
			border-color: white;
			color: <?= $row['revenue_button_font_color'] ?>;
			background-color: <?= $row['revenue_button_background_color'] ?>;
		}
		#formMemberFeeTable tr .sort:hover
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

		/*IMG TUTORIAL STYLE*/
		#tutorial {
			position: fixed;
			bottom: 20px;
			right: 20px;
		}

		#tutorial ul {
			display: flex;
		}

		#tutorial li {
			list-style-type: none;
			padding: 10px;
			position: relative;
		}
		#tutorial .large {
			position: absolute;
			left: -9999px;
		}
		#tutorial li:hover .large {
			left: -200px;
			top: -150px;
		}

	</style>
<?php } ?>


<div>
	<h4>Sertifikasi <i class="fas fa-angle-double-right"></i> Form Pendaftaran <i class="fas fa-angle-double-right"></i> Member Fee</h4>
</div>
<div class='my-5'></div>
<!-- <div class="text-right">
	<button class="btn btn-info" data-toggle="modal" data-target="#sort_modal_formMemberFee"><i class="fas fa-arrows-alt-v"></i> Arrange Data Order</button>

	<button class="btn btn-success" data-toggle="modal" data-target="#add_modal_formMemberFee"><i class="fas fa-plus-circle"></i> Harga</button>
</div> -->


<!-- FILTER AND SEARCH -->
<!-- 	<div class="row no-gutters">
	<div class="col-lg-3 col-md-4 align-self-end mb-3">
		<label> Search :</label> 
		<input class="form-control" type="text" id="formMemberFeeSearch" size="20" placeholder="Press enter to search" value="<?= $keyword ?>" autofocus/>
	<input type='hidden' id='sortFormMemberFee' value='asc'>	
	</div>
	<div class="col-lg-9 col-md-8 align-self-end mb-1 text-right">
		<label>Data per page : </label>
		<select class="custom-select form-control w-auto" id="formMemberFeeDataCount">
			<option value="5">5</option>
			<option value="10">10</option>
			<option value="25">25</option>
			<option value="50">50</option>
			<option value="100">100</option>
		</select>
	</div>
</div> -->


<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="formMemberFeeTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr style="cursor: pointer;">
				<!-- <th class="sort" onclick="sortFormMemberFee(0)">No.</th> -->
				<th class="sort" onclick="sortFormMemberFee(1)">Member Fee</th>
				<!-- <th class="sort" onclick="sortFormMemberFee(2)">Status</th> -->
				<th class="text-center" style="position: sticky; right: -1px;">Update</th>

			</tr>
		</thead>

		<tbody id="tableFormMemberFeeBody">
			<?php 

			$i = 1;

			foreach ($data_formMemberFee as $row) {
				?>
				<tr>
					<!-- <td onclick="ViewDataFormMemberFee('<?= $row["member_fee_id"]?>')"><?= $dataAwal + $i ?></td> -->
					

					<td title="Click to view more details" onclick="ViewDataFormMemberFee('<?= $row["member_fee_id"]?>')"><?= rupiah($row["member_fee_price"])?></td>	
					<td bgcolor="<?= $secondarycolor ?>" style="position: sticky; right: -1px;" align="center">
						<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataFormMemberFee('<?= $row["member_fee_id"]?>')"><i class="fas fa-info-circle"></i></button>
						<button class="btn btn-warning action" onclick="GetFormMemberFeeDetails('<?= $row["member_fee_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
						<!-- <button class="btn btn-danger action" onclick="DeleteFormMemberFee('<?= $row["member_fee_id"]?>')"><i class="fas fa-trash-alt"> </i> </button> -->
					</td> 

				</tr>
				<?php 
				$i++;
			}


			?>
		</tbody>
	</table>
<!--     	<?php 
	if($jumlahData==0)
	{
		echo "<center class='py-3'>(Tidak ada data yang tersedia)</center>";
	}
	?> -->
</div>


<!-- NAVTGATION -->
<!-- <nav>
	<ul class="pagination justify-content-start">

		<?php if($jumlahHalaman > 1) : ?>
			<li class="page-member_fee">
				<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsFormMemberFee('1', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-double-left"></i></a>
			</li>

			<?php if($halamanAktif > 1) : ?>
				<li class="page-member_fee">
					<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsFormMemberFee('<?= $halamanAktif-1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-left"></i></a>
				</li>
				<?php if($halamanAktif > 3) :?>
					<li class="page-member_fee">
						<a class="page-link" href="" onclick="return false;" style="color:<?= $primarycolor ?>">...</a>
					</li>
				<?php endif; ?>
			<?php endif; ?>
			<?php for($i = 1; $i <= $jumlahHalaman; $i++) :?>
				<?php if($i <= $halamanAktif + 2 && $i >= $halamanAktif - 2) : ?>
					<?php if($i == $halamanAktif) : ?>
						<li class="page-member_fee active">
							<a class="page-link" href="" style="color:<?= $secondarycolor ?>;background-color:<?= $primarycolor ?>" onclick="readRecordsFormMemberFee('<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a>
						</li>
						<?php else : ?>
							<li class="page-member_fee"><a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsFormMemberFee('<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a></li>
						<?php endif; ?>
					<?php endif; ?>
				<?php endfor; ?>

				<?php if($halamanAktif < $jumlahHalaman) : ?>
					<?php if($halamanAktif <= $jumlahHalaman - 3) :?>
						<li class="page-member_fee">
							<a class="page-link" href="" onclick="return false;" style="color:<?= $primarycolor ?>">...</a>
						</li>
					<?php endif; ?>
					<li class="page-member_fee">
						<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsFormMemberFee('<?= $halamanAktif+1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-right"></i></a>
					</li>	
				<?php endif; ?>
				
				<li class="page-member_fee">
					<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsFormMemberFee('<?= $jumlahHalaman; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-double-right"></i></i></a>
				</li>
			<?php endif; ?> 
		</ul>
	</nav> -->


<!-- 	<div id="tutorial">
		<ul>
			<li>
				<h1><i class="fa fa-question-circle" aria-hidden="true"></i></h1>
				<span class="large">
					<img src="../img/i-mec.jpg" alt="adventure" >
					this is tesxt
				</span>
			</li>
		</ul>
	</div>
 -->
	<script>$.getScript("../js/admin/pendaftaran/sertifikasi/formMemberFee.js")</script>

<!-- 	<script type="text/javascript">
		$('#formMemberFeeTable').DataTable({
			"pageLength": 10,
			"scrollX": true
		});
	</script> -->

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
						readRecordsFormMemberFee();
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