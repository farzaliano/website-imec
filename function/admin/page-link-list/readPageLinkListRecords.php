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
	$columnName = "page_link_list_id";	
}

$keyword2 = '%'.$keyword.'%';
$selectedClm2 = mysqli_real_escape_string($dbconn, $selectedClm);


// QUERY COUNT RECORDS
if ($selectedClm == "all_data") {
	// $query_data_count = "SELECT page_link_list_id FROM page_link_list WHERE page_link_list_name LIKE '%$keyword%' OR active_date LIKE '%$keyword%' OR expire_date LIKE '%$keyword%' OR page_link_list_url LIKE '%$keyword%'";
	$query_data_count = "SELECT page_link_list_id FROM page_link_list WHERE page_link_list_name LIKE ?";

	//create array for prepared statement's param
	$params = array("s" , $keyword2);

	//call prepared statement function
	$result = queryReadAll($query_data_count,$params);

}
else
{
	// $query_data_count = "SELECT page_link_list_id FROM page_link_list WHERE $selectedClm LIKE '%$keyword%' ORDER BY '$columnName' '$sort'";
	$query_data_count = "SELECT page_link_list_id FROM page_link_list WHERE $selectedClm2 LIKE ?";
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
	$jumlahDataPerHalaman = 10;
}

// $jumlahDataPerHalaman = 1;
$jumlahData = count($result);
$jumlahHalaman = ceil($jumlahData/$jumlahDataPerHalaman);

$halamanAktif = (isset($_GET["halaman"])) ? $_GET["halaman"] : 1;
$dataAwal = ($jumlahDataPerHalaman*$halamanAktif) - $jumlahDataPerHalaman;





if ($selectedClm == "all_data") {
    // Tambahkan WHERE agar filter pencarian bekerja pada data utama
    $query_data_all = "SELECT page_link_list_id, page_link_list_name, page_link_list_url 
                       FROM page_link_list 
                       WHERE page_link_list_name LIKE ? 
                       ORDER BY $columnName $sort 
                       LIMIT ?, ?";
    
    // Siapkan parameter: string, integer, integer
    $params_data = array("sii", $keyword2, (int)$dataAwal, (int)$jumlahDataPerHalaman);
    $data_pageLinkList = queryReadAll($query_data_all, $params_data);
}
else
{
    // Tambahkan 'FROM page_link_list' yang hilang pada kode sebelumnya
    $query_data_all = "SELECT page_link_list_id, page_link_list_name, page_link_list_url 
                       FROM page_link_list 
                       WHERE $selectedClm2 LIKE ? 
                       ORDER BY $columnName $sort 
                       LIMIT ?, ?";
                       
    $params_data = array("sii", $keyword2, (int)$dataAwal, (int)$jumlahDataPerHalaman);
    $data_pageLinkList = queryReadAll($query_data_all, $params_data);
}

// PENGAMAN: Jika query gagal atau data kosong, ubah null menjadi array kosong agar foreach tidak error
if (!$data_pageLinkList) {
    $data_pageLinkList = [];
}

// echo "SELECT page_link_list_id, page_link_list_name, side_menu_name, p.position FROM page_link_list p LEFT JOIN side_menu s on(p.page_link_list_category = s.side_menu_id) WHERE page_link_list_category = '$page_link_list_category' AND $selectedClm2 LIKE $keyword2";

/* GET ITEM NAME*/
$query_data_title = "SELECT side_menu_name FROM side_menu WHERE side_menu_id = '40'";
$data_title = query($query_data_title);

?>

<!-- STYLE -->
<!-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> -->

<?php
if(isset($_GET["revenueId"]))
{
    $id = mysqli_real_escape_string($dbconn, $_GET['revenueId']);
    $sql = "SELECT revenue_button_background_color, revenue_button_font_color FROM revenue WHERE revenue_id = '$id'";

    $result_color = mysqli_query($dbconn, $sql);
    $row_color = mysqli_fetch_assoc($result_color);

    // KUNCI PERBAIKAN: Cek apakah data warna benar-benar ada
    if($row_color) {
        $primarycolor = $row_color['revenue_button_background_color'];
        $secondarycolor = $row_color['revenue_button_font_color'];
    ?>
        <style type="text/css">
            #pageLinkListTable th {
                border-color: white;
                color: <?= $secondarycolor ?>;
                background-color: <?= $primarycolor ?>;
            }
            #pageLinkListTable tr .sort:hover {
                cursor: pointer;
                color: <?= $primarycolor ?>;
                background-color: <?= $secondarycolor ?>;
            }
            .action {
                margin: 2px;
                border: 2px solid <?= $primarycolor ?>;
            }
        </style>
    <?php 
    } 
} ?>


<div>
	<h4>Daftar URL Halaman Website</h4>
</div>
<div class='my-5'></div>

<!-- <div class="row no-gutters">

	<div class="col-lg-3 col-md-4 align-self-end mb-3">
		<label>Search :</label> 
		<input class="form-control" type="text" id="pageLinkListSearch" size="20" placeholder="Press enter to search" value="<?= $keyword ?>" autofocus/>
		<input type='hidden' id='sortPageLinkList' value='asc'>	
	</div>
	<div class="col-lg-9 col-md-8 align-self-end mb-1 text-right">
		<label>Data per page : </label>
		<select class="custom-select form-control w-auto" id="pageLinkListDataCount">
			<option value="5">5</option>
			<option value="10">10</option>
			<option value="25">25</option>
			<option value="50">50</option>
		</select>
	</div>
</div> -->




<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="pageLinkListTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th class="sort" onclick="sortPageLinkList(0)">No.</th>
				<th class="sort" onclick="sortPageLinkList(1)">Nama Page</th>
				<th class="sort" onclick="sortPageLinkList(2)">URL</th>
			</tr>
		</thead>

<tbody>
            <?php 
            $i = 1;
            if (is_array($data_pageLinkList) && count($data_pageLinkList) > 0) {
                foreach ($data_pageLinkList as $row) {
                    $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
                    $url_lengkap = $protocol . "://" . $_SERVER['HTTP_HOST'] . "/" . $row['page_link_list_url'];
                    echo "<tr>";
                    echo "<td>" . ($dataAwal + $i) . "</td>";
                    echo "<td>" . htmlspecialchars($row["page_link_list_name"]) . "</td>";
                    echo "<td>" . htmlspecialchars($url_lengkap) . "</td>";
                    echo "</tr>";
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
<!-- <nav>
	<ul class="pagination justify-content-start">

		<?php if($jumlahHalaman > 1) : ?>
			<li class="page-page_link_list">
				<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsPageLinkList('1', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-double-left"></i></a>
			</li>

			<?php if($halamanAktif > 1) : ?>
				<li class="page-page_link_list">
					<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsPageLinkList('<?= $halamanAktif-1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><i class="fas fa-angle-left"></i></a>
				</li>
				<?php if($halamanAktif > 3) :?>
					<li class="page-page_link_list">
						<a class="page-link" href="" onclick="return false;" style="color:<?= $primarycolor ?>">...</a>
					</li>
				<?php endif; ?>
			<?php endif; ?>
			<?php for($i = 1; $i <= $jumlahHalaman; $i++) :?>
				<?php if($i <= $halamanAktif + 2 && $i >= $halamanAktif - 2) : ?>
					<?php if($i == $halamanAktif) : ?>
						<li class="page-page_link_list active">
							<a class="page-link" href="" style="color:<?= $secondarycolor ?>;background-color:<?= $primarycolor ?>" onclick="readRecordsPageLinkList('<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a>
						</li>
						<?php else : ?>
							<li class="page-page_link_list"><a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsPageLinkList('<?= $i; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>'); return false;"><?= $i; ?></a></li>
						<?php endif; ?>
					<?php endif; ?>
				<?php endfor; ?>

				<?php if($halamanAktif < $jumlahHalaman) : ?>
					<?php if($halamanAktif <= $jumlahHalaman - 3) :?>
						<li class="page-page_link_list">
							<a class="page-link" href="" onclick="return false;" style="color:<?= $primarycolor ?>">...</a>
						</li>
					<?php endif; ?>
					<li class="page-page_link_list">
						<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsPageLinkList('<?= $halamanAktif+1; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-right"></i></a>
					</li>	
				<?php endif; ?>
				
				<li class="page-page_link_list">
					<a class="page-link" href="" style="color:<?= $primarycolor ?>" onclick="readRecordsPageLinkList('<?= $jumlahHalaman; ?>', '<?= $keyword; ?>', '<?= $selectedClm; ?>', '<?= $sort; ?>', '<?= $columnName; ?>', '<?= $jumlahDataPerHalaman; ?>');return false;"><i class="fas fa-angle-double-right"></i></i></a>
				</li>
			<?php endif; ?> 
		</ul>
	</nav> -->



	<script>$.getScript("../js/admin/pageLinkList.js")</script>

	<script type="text/javascript">
		$('#pageLinkListTable').DataTable({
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
			/*STATIC DATA, NO CHANGE CHECKS*/
			return false;
		}
	</script>