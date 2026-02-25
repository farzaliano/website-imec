                <?php 

session_start();
require '../dbc.php';
require '../query.php';

if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../i-mec-org/signout-page.php");
	exit;
}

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
	$columnName = "username";	
}

$master_key_user = "root";
$deleted_user_status_id = "-2";

//set variabel values.
$id = mysqli_real_escape_string($dbconn, $_SESSION['id']);

//ambil username berdasarkan id
$query1 = "SELECT level_admin, a.username FROM admin a join detail_admin d on a.username = d.username WHERE id = $id";
$result = mysqli_query($dbconn, $query1);

$row = mysqli_fetch_assoc($result);

$username = $row['username'];
$level_admin = $row['level_admin'];

// TWOFA add twofa_status and twofa_token
if ($selectedClm == "all_data") {

	// Display All data - Condition
	if ($username == $master_key_user && $level_admin == 0) {
		$query_data_count = "SELECT a.username, status_id, user_create, user_create_date, user_update, user_update_date, level_admin, first_name, last_name, gender, birthplace, birthdate, address, phone_number, email, twofa_status, twofa_token FROM admin a join detail_admin d on a.username = d.username WHERE a.username LIKE '%$keyword%' OR first_name LIKE '%$keyword%' OR last_name LIKE '%$keyword%' ORDER BY ".$columnName." ".$sort."";

	}
	elseif($username != $master_key_user && $level_admin == 0) {
		$query_data_count = "SELECT a.username, status_id, user_create, user_create_date, user_update, user_update_date, level_admin, first_name, last_name, gender, birthplace, birthdate, address, phone_number, email, twofa_status, twofa_token FROM admin a join detail_admin d on a.username = d.username WHERE (a.username = '$username' OR level_admin != 0) AND (a.username LIKE '%$keyword%' OR first_name LIKE '%$keyword%' OR last_name LIKE '%$keyword%') ORDER BY ".$columnName." ".$sort."";
	}
}
else
{
		// Display All data - Condition
	if ($username == $master_key_user && $level_admin == 0) {
		$query_data_count = "SELECT a.username, status_id, user_create, user_create_date, user_update, user_update_date, level_admin, first_name, last_name, gender, birthplace, birthdate, address, phone_number, email, twofa_status, twofa_token FROM admin a join detail_admin d on a.username = d.username WHERE $selectedClm LIKE '%$keyword%' ORDER BY ".$columnName." ".$sort."";
	}
	elseif($username != $master_key_user && $level_admin == 0) {
		$query_data_count = "SELECT a.username, status_id, user_create, user_create_date, user_update, user_update_date, level_admin, first_name, last_name, gender, birthplace, birthdate, address, phone_number, email, twofa_status, twofa_token FROM admin a join detail_admin d on a.username = d.username WHERE (a.username = '$username' OR level_admin != 0) AND $selectedClm LIKE '%$keyword%'ORDER BY ".$columnName." ".$sort."";
	}
}

//pagination
//konfigurasi pagination.
$jumlahDataPerHalaman = 100;
$jumlahData = count(queryReadRecords($query_data_count));
$jumlahHalaman = ceil($jumlahData/$jumlahDataPerHalaman);

$halamanAktif = (isset($_GET["halaman"])) ? $_GET["halaman"] : 1;
$dataAwal = ($jumlahDataPerHalaman*$halamanAktif) - $jumlahDataPerHalaman;

if ($selectedClm == "all_data") {

	// Display All data - Condition
	if ($username == $master_key_user && $level_admin == 0) {
		// $query_data_all = "SELECT a.username, status_id, user_create, user_create_date, user_update, user_update_date, level_admin, first_name, last_name, gender, birthplace, birthdate, address, phone_number, email, last_active_time FROM admin a join detail_admin d on a.username = d.username WHERE a.username LIKE '%$keyword%' OR first_name LIKE '%$keyword%' OR last_name LIKE '%$keyword%' ORDER BY last_active_time desc, ".$columnName." ".$sort." LIMIT $dataAwal, $jumlahDataPerHalaman ";
		$query_data_all = "SELECT a.username, status_id, user_create, user_create_date, user_update, user_update_date, level_admin, first_name, last_name, gender, birthplace, birthdate, address, phone_number, email, last_active_time, twofa_status, twofa_token FROM admin a join detail_admin d on a.username = d.username WHERE status_id != '$deleted_user_status_id' ORDER BY last_active_time desc";

	}
	elseif($username != $master_key_user && $level_admin == 0) {
		// $query_data_all = "SELECT a.username, status_id, user_create, user_create_date, user_update, user_update_date, level_admin, first_name, last_name, gender, birthplace, birthdate, address, phone_number, email, last_active_time FROM admin a join detail_admin d on a.username = d.username WHERE (a.username = '$username' OR level_admin != 0) AND (a.username LIKE '%$keyword%' OR first_name LIKE '%$keyword%' OR last_name LIKE '%$keyword%') ORDER BY last_active_time desc, ".$columnName." ".$sort." LIMIT $dataAwal, $jumlahDataPerHalaman ";
		// $query_data_all = "SELECT a.username, status_id, user_create, user_create_date, user_update, user_update_date, level_admin, first_name, last_name, gender, birthplace, birthdate, address, phone_number, email, last_active_time FROM admin a join detail_admin d on a.username = d.username WHERE (a.username = '$username' OR level_admin != 0) ORDER BY last_active_time desc";
		$query_data_all = "SELECT a.username, status_id, user_create, user_create_date, user_update, user_update_date, level_admin, first_name, last_name, gender, birthplace, birthdate, address, phone_number, email, last_active_time, twofa_status, twofa_token FROM admin a join detail_admin d on a.username = d.username WHERE a.username != '$master_key_user' AND status_id != '$deleted_user_status_id' ORDER BY last_active_time desc";
	}
}
else
{
		// Display All data - Condition
	if ($username == $master_key_user && $level_admin == 0) {
		$query_data_all = "SELECT a.username, status_id, user_create, user_create_date, user_update, user_update_date, level_admin, first_name, last_name, gender, birthplace, birthdate, address, phone_number, email, last_active_time, twofa_status, twofa_token FROM admin a join detail_admin d on a.username = d.username WHERE $selectedClm LIKE '%$keyword%' ORDER BY last_active_time desc, ".$columnName." ".$sort." LIMIT $dataAwal, $jumlahDataPerHalaman ";
	}
	elseif($username != $master_key_user && $level_admin == 0) {
		$query_data_all = "SELECT a.username, status_id, user_create, user_create_date, user_update, user_update_date, level_admin, first_name, last_name, gender, birthplace, birthdate, address, phone_number, email, last_active_time, twofa_status, twofa_token FROM admin a join detail_admin d on a.username = d.username WHERE (a.username = '$username' OR level_admin != 0) AND $selectedClm LIKE '%$keyword%'ORDER BY last_active_time desc, ".$columnName." ".$sort." LIMIT $dataAwal, $jumlahDataPerHalaman ";
	}
}

// $data_admins = queryReadRecords($query_data_all);
$data_admin = queryReadRecords($query_data_all);
// echo $data_admins["username"];
// echo $data_admin["username"];

function time_elapsed_string($datetime) {
	if(!$datetime)
	{
		return 'Belum ada status aktif';
	}
	$now = new DateTime;
	$ago = new DateTime($datetime);
	$diff = $now->diff($ago);

	$diff->w = floor($diff->d / 7);
	$diff->d -= $diff->w * 7;
	$string = array(
		'y' => 'tahun',
		'm' => 'bulan',
		'w' => 'minggu',
		'd' => 'hari',
		'h' => 'jam',
		'i' => 'menit',
		's' => 'detik',
	);

	foreach ($string as $k => &$v) {
		if ($diff->$k) {
			$v = $diff->$k . ' ' . $v;
		} else {
			unset($string[$k]);
		}
	}

	$string = array_slice($string, 0, 1);
// echo "j=".$string['i'];
// 	if($string['y'] == '' && $string['m'] == '' && $string['w'] == '' && $string['d'] == '' && $string['h'] == '' && $string['i'] == '')
	if(!isset($string['y']) && !isset($string['m']) && !isset($string['w']) && !isset($string['d']) && !isset($string['h']) && !isset($string['i']))

	{
		return 'Online';
	}
	else
	{
		return $string ? implode(', ', $string) . ' yang lalu' : '-';
	}
    // return $string ? implode(', ', $string) . ' ago' : 'just now';
}
?>

<style type="text/css">

	#adminTable th
	{
		border-color: white;
		color: white;
	}

	#adminTable tr .sort:hover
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


	.admin-online 
	{
		height: 25px;
		width: 25px;
		background-color: green;
		border-radius: 50%;
		display: inline-block;
	}

	.admin-offline 
	{
		height: 25px;
		width: 25px;
		background-color: red;
		border-radius: 50%;
		display: inline-block;
	}

	@media only screen and (max-width: 1200px) 
	{
		.admin-online 
		{
			height: 25px;
			width: 25px;
		}

		.admin-offline 
		{
			height: 25px;
			width: 25px;
		}
	}  

	

	@media only screen and (max-width: 768px) 
	{
		.admin-online 
		{
			height: 20px;
			width: 20px;
		}

		.admin-offline 
		{
			height: 20px;
			width: 20px;
		}
	}


	@media only screen and (max-width: 600px) 
	{
		.admin-online 
		{
			height: 15px;
			width: 15px;

		}

		.admin-offline 
		{
			height: 15px;
			width: 15px;
		}
	}

</style>


<?php if ($level_admin == 0): ?>
	<div>
		<h4>Record Data Admin:</h4>
	</div>

	<div class="text-right my-1">
		<button class="btn btn-success" data-toggle="modal" data-target="#add_modal"><i class="fas fa-plus-circle"></i> Admin</button>
	</div>
	<div>
	<?php endif; ?>

	<!-- FILTER AND SEARCH -->
<!-- 	<div>
		<div>
			<label>Filter : </label>
			<select class="form-control" id="adminFilter" value="<?= $selectedClm ?>">
				<option value="all_data">All Data</option>
				<option value="a.username">Username</option>
				<option value="first_name">First Name</option>
				<option value="last_name">Last Name</option>
			</select>
			<label style="margin-top:15px;">Search : </label>
			<input class="form-control" type="text" id="adminSearch" size="20" placeholder="Press enter to search" value="<?= $keyword ?>" autofocus/>
			<input type='hidden' id='sortAdmin' value='asc'>
		</div>
	</div> -->

	<?php if ($level_admin == 0 ): ?>
		<div class="table-responsive">
			<table id="adminTable" style="margin-top: 25px;" class="table table-bordered table-hover">
				<thead class="thead-dark">
					<tr>
						<!-- <th class="sort" onclick="sortAdmin(0)">No.</th> -->
						<th class="sort" onclick="sortAdmin(0)"></th>
						
						<!-- <th class="sort" onclick="sortAdmin(0)">No.</th> -->
<!-- 				<th class="sort" onclick="sortAdmin('username', '<?= $halamanAktif ?>')">Username</th>
				<th class="sort" onclick="sortAdmin('first_name', '<?= $halamanAktif ?>')">First Name</th>
				<th class="sort" onclick="sortAdmin('last_name', '<?= $halamanAktif ?>')">Last Name</th> -->
				<th class="sort" onclick="sortAdmin(1)">Username</th>
				<th class="sort" onclick="sortAdmin(2)">Nama</th>
				<th class="sort" onclick="sortAdmin(3)">Waktu Aktif Terakhir</th>
				<th class="sort" onclick="sortAdmin(4)">Level</th>
				<th>Resend Activation</th>
                <!-- TWOFA -->
                <th>2FA Status</th>
				<th>Activate 2FA</th>
				<th style="position: sticky; right: -1px;">Action</th>
			</tr>
		</thead>

		<tbody>
			<?php 
			$i = 1;
			foreach ($data_admin as $row) :
				?>
				<tr>
					<td align="center" onclick="ViewData('<?= $row["username"]?>')" title="Click to view more details" style="cursor:pointer"><span class="<?php if(time_elapsed_string($row['last_active_time']) == 'Online') { echo 'admin-online';} else {echo 'admin-offline';} ?>"></span></td>
					
					<!-- <td><?= $dataAwal + $i ?></td> -->
					<td onclick="ViewData('<?= $row["username"]?>')" title="Click to view more details" style="cursor:pointer"><?= $row["username"]?></td>
					<td onclick="ViewData('<?= $row["username"]?>')" title="Click to view more details" style="cursor:pointer"><?= $row["first_name"]." ".$row["last_name"]?></td>
					<td onclick="ViewData('<?= $row["username"]?>')" title="Click to view more details" style="cursor:pointer">
						<?php 
						if(time_elapsed_string($row['last_active_time']) != 'Online') 
						{ 
							if($row['last_active_time']) 
								{ echo $row['last_active_time'];} else {echo "-";} echo "<br>";
						} 
						echo"["; echo time_elapsed_string($row['last_active_time']); echo "]"; 
						?>
					</td>
					<td onclick="ViewData('<?= $row["username"]?>')" title="Click to view more details" style="cursor:pointer"><?= ($row["level_admin"] == 0)?'Root':'Admin' ?></td>
					<td align="center"><button class="btn btn-primary" onclick="ReSendEmail('<?= $row["username"]?>', '<?= $row["first_name"]?>', '<?= $row["last_name"]?>', '<?= $row["email"]?>')">Resend Code</button></td>
                    <!-- TWOFA -->
					<td onclick="ViewData('<?= $row["username"]?>')" title="Click to view more details" style="cursor:pointer">
						<?php 
						if($row["twofa_status"] == 1) 
						{ 
							echo "Active";
						} 
						else
						{
							echo "Not Active";
						}
						?>	
					</td>
					<td align="center">
					<?php if ($username == $master_key_user): ?>
						<?php if ($row["username"] != $master_key_user): ?>
							<button class="btn btn-danger" onclick="ViewTwofa('<?= $row["username"]?>')">Disable 2FA</button>
						<?php else: ?>
							-
						<?php endif ?>
					<?php elseif($level_admin=="0" && $username != $master_key_user) : ?>
						<?php if ($row["username"] == $username): ?>
							<?php if ($row["twofa_status"] == 1): ?>
								<button class="btn btn-danger" onclick="ViewTwofa('<?= $row["username"]?>')">Disable 2FA</button>
							<?php else: ?>
								<button class="btn btn-primary" onclick="ViewTwofa('<?= $row["username"]?>')">Activate 2FA</button>
							<?php endif ?>
						<?php elseif($row["level_admin"]=="1"): ?>
							-
						<?php else: ?>
							-
						<?php endif ?>
					<?php else: ?>
						<?php if ($row["twofa_status"] == 1): ?>
							<button class="btn btn-danger" onclick="ViewTwofa('<?= $row["username"]?>')">Disable 2FA</button>
						<?php else: ?>
							<button class="btn btn-primary" onclick="ViewTwofa('<?= $row["username"]?>')">Activate 2FA</button>
						<?php endif ?>
					<?php endif ?>
					</td>
					<td bgcolor="#f4f8ff" style="position: sticky; right: -1px;" align="center">
						<?php if($username == $master_key_user || $row["username"] == $username || $row["level_admin"]=="1") { ?> 
							<button title="Click to view more details" class="btn btn-info action" onclick="ViewData('<?= $row["username"]?>')"><i class="fas fa-info-circle"></i></button>

							<button class="btn btn-warning action" onclick="GetUserDetails('<?= $row["username"]?>')"><i class="fas fa-pencil-alt"></i></button>
							<?php if($row["username"]!="root" && $row["username"] != $username) : ?><button class="btn btn-danger action" onclick="DeleteUser('<?= $row["username"]?>')"><i class="fas fa-trash-alt"> </i> </button><?php endif; ?>
						<?php } else { echo "-"; } ?>
					</td> 


				</tr>
				<?php 
				$i++;
			endforeach;
			?>
		</tbody>
	</table>
</div>
<?php endif; ?>

<!-- Navigasi -->
<!-- pindah ke halaman yang sama ditambahkan ?halaman -->
<!-- <nav>
	<ul class="pagination justify-content-start">
		<?php if($jumlahHalaman > 1) : ?>
			<?php if($halamanAktif > 1) : ?>
				<li class="page-item">
					<a class="page-link" href="" onclick="readRecords('<?= $halamanAktif-1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>'); return false;">Previous</a>
				</li>
			<?php endif; ?>

			<?php for($i = 1; $i <= $jumlahHalaman; $i++) :?>
				<?php if($i == $halamanAktif) : ?>
					<li class="page-item active">
						<a class="page-link" href="" style="color:white" onclick="readRecords('<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>'); return false;"><?= $i; ?></a>
					</li>
					<?php else : ?>
						<li class="page-item"><a class="page-link" href="" onclick="readRecords('<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>'); return false;"><?= $i; ?></a></li>
					<?php endif; ?>
				<?php endfor; ?>

				<?php if($halamanAktif < $jumlahHalaman) : ?>
					<li class="page-item">
						<a class="page-link" href="" onclick="readRecords('<?= $halamanAktif+1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>');return false;">Next</a>
					</li>
				<?php endif; ?>
			<?php endif; ?>
		</ul>
	</nav> -->

	<script>
		$.getScript("../js/admin/admin.js");
	</script>

	<script type="text/javascript">
		$('#adminTable').DataTable({
			"pageLength": 10,
			"bStateSave": true,
		});
	</script>


	<script type="text/javascript">
		clearInterval(checkChangesTimer);
		var checkChangesTimer = setInterval(ReloadRecordAdmin,30000);

		function ReloadRecordAdmin()
		{
			readRecordsTimer('<?= $halamanAktif; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>');
		}
	</script>
