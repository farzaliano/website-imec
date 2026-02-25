<?php 

session_start();
include '../../query.php';
include '../../dbc.php';

// LOGIN CHECK
if( !isset($_SESSION["bypass"]))
{
	echo $_SESSION["bypass"];
	header("Location: ../../../i-mec-org/signout-page.php");
	exit;
}

/*GET AUDIT TRAIL MAX ID*/
$audit_trail_data_name = 'Grade Map Teori Musik';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name = '$audit_trail_data_name'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

// 	QUERY DATA IMAGE
$query_data_all = "SELECT teori_musik_id, teori_musik_image FROM teori_musik_grade_map ORDER BY teori_musik_id";
$data_gradeMapTeori_image = query($query_data_all);

// QUERY DATA
$query_data_all = "SELECT teori_musik_grade_map_id, d.exam_id, exam_name, coords FROM teori_musik_grade_map_detail d LEFT JOIN exam e ON(d.exam_id = e.exam_id) ORDER BY e.exam_id";
$data_gradeMapTeori = query($query_data_all);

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

		#gradeMapTeoriTable  th, #gradeMapTeoriImageTable  th
		{
			border-color: white;
			color: <?= $row['revenue_button_font_color'] ?>;
			background-color: <?= $row['revenue_button_background_color'] ?>;
		}
		#gradeMapTeoriTable tr .sort:hover, #gradeMapTeoriImageTable tr .sort:hover
		{
			cursor: pointer;
			color: <?= $row['revenue_button_background_color'] ?>;
			background-color: <?= $row['revenue_button_font_color'] ?>;
		}

		.action
		{
			margin: 2px;
			border: 2px solid <?= $primarycolor ?>;
		}

		.grade_map_teori_image{
			max-height:150px;
			max-width:150px;
			height:auto;
			width:auto;
		}


	</style>
<?php } ?>


<div>
	<h4>Informasi Ujian <i class="fas fa-angle-double-right"></i> Grade Map Teori Musik :</h4>
</div>
<div class="my-5"></div>


<div class="table-responsive">
	<table id="gradeMapTeoriImageTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th class="sort"></th>
				<th class="sort" >Gambar Grade Map</th>
				<th style="position: sticky; right: -1px;;">Action</th>

			</tr>
		</thead>

		<tbody id="tableGradeMapTeoriBody">
			<?php 
			$i = 1;
			foreach ($data_gradeMapTeori_image as $row) {
				?>
				<tr>
					<td><center><img class="grade_map_teori_image" onclick="ViewDataGradeMapTeoriImage('<?= $row["teori_musik_id"]?>')" src="../img/grade/<?= $row["teori_musik_image"] ?>"></center></td>
					<td title="Click to view more details" onclick="ViewDataGradeMapTeoriImage('<?= $row["teori_musik_id"]?>')"><?= $row["teori_musik_image"]?></td>
					<td bgcolor="#f4f8ff" style="position: sticky; right: -1px;" align="center">
						<button class="btn btn-warning action" onclick="GetGradeMapTeoriImageDetails('<?= $row["teori_musik_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
					</td> 
				</tr>
				<?php 
				$i++;
			}
			?>
		</tbody>
	</table>
</div>

<div class="py-5"></div>

<div class="text-right">
	<button class="btn btn-success" data-toggle="modal" data-target="#add_modal_gradeMapTeori"><i class="fas fa-plus-circle"></i> Koordinat Map</button>
</div>

<div class="py-2"></div>

<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="gradeMapTeoriTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr>
				<th class="sort">No.</th>
				<th class="sort">Level</th>
				<th class="sort">Koordinat</th>
				<th style="position: sticky; right: -1px;">Action</th>
			</tr>
		</thead>

		<tbody id="tableGradeMapTeoriBody">
			<?php 
			$i = 1;
			foreach ($data_gradeMapTeori as $row) {
				?>
				<tr style="cursor: pointer;">
					<td onclick="ViewDataGradeMapTeori('<?= $row["teori_musik_grade_map_id"]?>','<?= $row["exam_id"]?>')"><?= $i ?></td>
					<td title="Click to view more details" onclick="ViewDataGradeMapTeori('<?= $row["teori_musik_grade_map_id"]?>','<?= $row["exam_id"]?>')"><?= $row["exam_name"]?></td>
					<td title="Click to view more details" onclick="ViewDataGradeMapTeori('<?= $row["teori_musik_grade_map_id"]?>','<?= $row["exam_id"]?>')"><?= $row["coords"]?></td>
					<td bgcolor="#f4f8ff" style="position: sticky; right: -1px;" align="center">
						<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataGradeMapTeori('<?= $row["teori_musik_grade_map_id"]?>','<?= $row["exam_id"]?>')"><i class="fas fa-info-circle"></i></button>
						<button class="btn btn-warning action" onclick="GetGradeMapTeoriDetails('<?= $row["teori_musik_grade_map_id"]?>','<?= $row["exam_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
						<button class="btn btn-danger action" onclick="DeleteGradeMapTeori('<?= $row["teori_musik_grade_map_id"]?>','<?= $row["exam_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
					</td> 
				</tr>
				<?php 
				$i++;
			}
			?>
		</tbody>
	</table>
</div>

<script>$.getScript("../js/admin/gradeMapTeori.js")</script>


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
					if(response == "UNCHANGED")
					{
						return false;
					}
					else if(response == "CHANGED")
					{
						readRecordsGradeMapTeori();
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