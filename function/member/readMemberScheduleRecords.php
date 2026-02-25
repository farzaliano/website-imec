<?php 

session_start();
include '../query.php';
include '../dbc.php';

// LOGIN CHECK
if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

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
	$columnName = "member_id";	
}

$keyword2 = '%'.$keyword.'%';
$selectedClm2 = mysqli_real_escape_string($dbconn, $selectedClm);





// QUERY COUNT RECORDS
if ($selectedClm == "all_data") {
	$query_data_count = "SELECT member_id FROM member WHERE nama LIKE ? OR email LIKE ? OR member_tipe LIKE ? OR active_date LIKE ? OR expire_date LIKE ?";

	//create array for prepared statement's param
	$params = array("sssss", $keyword2, $keyword2, $keyword2, $keyword2, $keyword2);
	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);

}
else
{
	$query_data_count = "SELECT member_id FROM member WHERE $selectedClm2 LIKE ?";

	//create array for prepared statement's param
	$params = array("s", $keyword2);
	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);
}



// PAGINATION
// konfigurasi pagination.
$jumlahDataPerHalaman = $_GET["dataCount"];
$jumlahData = count($result);
if($jumlahData==0)
{
	echo "no data";
	// return false;
}
$jumlahHalaman = ceil($jumlahData/$jumlahDataPerHalaman);

$halamanAktif = (isset($_GET["halaman"])) ? $_GET["halaman"] : 1;
$dataAwal = ($jumlahDataPerHalaman*$halamanAktif) - $jumlahDataPerHalaman;


// QUERY DATA
if ($selectedClm == "all_data") {

	$query_data_all = "SELECT member_id, nama, email, member_tipe, active_date, expire_date, member_status FROM member WHERE nama LIKE ? OR email LIKE ? OR member_tipe LIKE ? OR active_date LIKE ? OR expire_date LIKE ? LIMIT ?, ?";

	//create array for prepared statement's param
	$params = array("sssssss" , $keyword2, $keyword2, $keyword2, $keyword2, $keyword2, $dataAwal,$jumlahDataPerHalaman);
	//call prepared statement function
	$data_member = queryReadAll($query_data_all,$params);

}
else
{
	$query_data_all = "SELECT member_id, nama, email, member_tipe, active_date, expire_date, member_status FROM member WHERE $selectedClm2 LIKE ? LIMIT ?, ?";
	$params = array("sss" , $keyword2, $dataAwal,$jumlahDataPerHalaman);

	//call prepared statement function
	$data_member = queryReadAll($query_data_all,$params);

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

	#memberTable th
	{
		border-color: <?= $row['revenue_button_font_color'] ?>;
		color: <?= $row['revenue_button_font_color'] ?>;
		background-color: <?= $row['revenue_button_background_color'] ?>;
	}
	#memberTable tr .sort:hover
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



<div class="mb-3">
	<h4>Data Member :</h4>
</div>

<!-- <div class="float-right">
	<button class="btn btn-info" data-toggle="modal" data-target="#view_modal_voucher_temp">Add Reward</button>
	<button class="btn btn-success" data-toggle="modal" data-target="#add_modal_genre">Add Genre +</button>
</div>
<br><br>  -->


<!-- FILTER AND SEARCH -->
<div class="row no-gutters">
		<div class="col-auto mb-3" >
			<label>Search : </label>
			<select class="form-control" id="memberFilter" value="<?= $selectedClm ?>">
				<option value="all_data">All Data</option>
				<option value="nama">Nama</option>
				<option value="member_tipe">Tipe Member</option>
				<option value="email">Email</option>
				<option value="active_date">Active Date</option>
				<option value="expire_date">Expire Date</option>
			</select>
					
		</div>
		<div class="col-auto mr-auto align-self-end mb-3">
			<input class="form-control" type="text" id="memberSearch" size="20" placeholder="Press enter to search" value="<?= $keyword ?>" autofocus/>
			<input type='hidden' id='sortMember' value='asc'>			
		</div>

		<div class="col-auto align-self-end mb-1"> 
			<label>Data per page : </label>
		<select class="custom-select form-control w-auto " id="memberDataCount">
			<option selected value="5">5</option>
			<option value="10">10</option>
			<option value="25">25</option>
			<option value="50">50</option>
		</select>
		</div>
</div>

<!-- RECORD TABLE -->
<div class="table-responsive">
<table id="memberTable" class="table table-bordered table-hover">
	<thead class="thead-dark">
		<tr>
			<th class="sort" onclick="sortMember(0)">No.</th>
			<th class="sort" onclick="sortMember(1)">Nama</th>
			<th class="sort" onclick="sortMember(2)">Tipe Member</th>
			<th class="sort" onclick="sortMember(3)">Email</th>
			<th class="sort" onclick="sortMember(4)">Active Date</th>
			<th class="sort" onclick="sortMember(5)">Expire Date</th>
			<th class="sort" onclick="sortMember(6)">Status</th>
			<th style="position: sticky; right: -1px;;">Action</th>

		</tr>
	</thead>

	<tbody id="tableMemberBody">
		<?php 

		$i = 1;
		if(is_array($data_member))
		{
			foreach ($data_member as $row) {
				?>
				<tr>
					<td onclick="ViewDataMember('<?= $row["member_id"]?>')"><?= $dataAwal + $i ?></td>
					<td title="Click to view more details" onclick="ViewDataMember('<?= $row["member_id"]?>')"><?= $row["nama"]?></td>
					<td title="Click to view more details" onclick="ViewDataMember('<?= $row["member_id"]?>')"><?= $row["member_tipe"]?></td>
					<td title="Click to view more details" onclick="ViewDataMember('<?= $row["member_id"]?>')"><?= $row["email"]?></td>
					<td title="Click to view more details" onclick="ViewDataMember('<?= $row["member_id"]?>')"><?= $row["active_date"]?></td>
					<td title="Click to view more details" onclick="ViewDataMember('<?= $row["member_id"]?>')"> <?= $row["expire_date"]?></td>		
					<td title="Click to view more details" onclick="ViewDataMember('<?= $row["member_id"]?>')"><?= ($row["member_status"] == 0)?'Tidak Aktif':'Aktif' ?></td>
					<td bgcolor="<?= $secondarycolor ?>" style="position: sticky; right: -1px;" align="center">
						<button class="btn btn-warning action" onclick="GetMemberDetails('<?= $row["member_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
						<button class="btn btn-danger action" onclick="DeleteMember('<?= $row["member_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
					</td> 

				</tr>
				<?php 
				$i++;
			}
		}
		else{
			echo $data_member;
		}

		?>
	</tbody>
</table>
</div>


<!-- NAVTGATION -->
<nav>
	<ul class="pagination justify-content-start">

		<?php if($jumlahHalaman > 1) : ?>
			<li class="page-item">
				<a class="page-link" href="" style="color:<?= $primarycolor ?>;background-color:<?= $secondarycolor ?>" onclick="readRecordsMember('<?= $id; ?>','1', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-double-left"></i></a>
			</li>

			<?php if($halamanAktif > 1) : ?>
				<li class="page-item">
					<a class="page-link" href="" style="color:<?= $primarycolor ?>;background-color:<?= $secondarycolor ?>" onclick="readRecordsMember('<?= $id; ?>','<?= $halamanAktif-1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-left"></i></a>
				</li>
				<?php if($halamanAktif > 3) :?>
					<li class="page-item">
						<a class="page-link" href="" onclick="return false;" style="color:<?= $primarycolor ?>;background-color:<?= $secondarycolor ?>">...</a>
					</li>
				<?php endif; ?>
			<?php endif; ?>
			<?php for($i = 1; $i <= $jumlahHalaman; $i++) :?>
				<?php if($i <= $halamanAktif + 2 && $i >= $halamanAktif - 2) : ?>
					<?php if($i == $halamanAktif) : ?>
						<li class="page-item active">
							<a class="page-link" href="" style="color:<?= $secondarycolor ?>;background-color:<?= $primarycolor ?>" onclick="readRecordsMember('<?= $id; ?>','<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a>
						</li>
						<?php else : ?>
							<li class="page-item"><a class="page-link" href="" style="color:<?= $primarycolor ?>;background-color:<?= $secondarycolor ?>" onclick="readRecordsMember('<?= $id; ?>','<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a></li>
						<?php endif; ?>
					<?php endif; ?>
				<?php endfor; ?>

				<?php if($halamanAktif < $jumlahHalaman) : ?>
					<?php if($halamanAktif <= $jumlahHalaman - 3) :?>
						<li class="page-item">
							<a class="page-link" href="" onclick="return false;" style="color:<?= $primarycolor ?>;background-color:<?= $secondarycolor ?>">...</a>
						</li>
					<?php endif; ?>
					<li class="page-item">
						<a class="page-link" href="" style="color:<?= $primarycolor ?>;background-color:<?= $secondarycolor ?>" onclick="readRecordsMember('<?= $id; ?>','<?= $halamanAktif+1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-right"></i></a>
					</li>	
				<?php endif; ?>
				
				<li class="page-item">
					<a class="page-link" href="" style="color:<?= $primarycolor ?>;background-color:<?= $secondarycolor ?>" onclick="readRecordsMember('<?= $id; ?>','<?= $jumlahHalaman; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-double-right"></i></i></a>
				</li>
			<?php endif; ?> 
		</ul>
	</nav>



	<script>$.getScript("../js/admin/member.js")</script>

