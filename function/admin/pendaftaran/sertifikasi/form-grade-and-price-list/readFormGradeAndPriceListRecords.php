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
$audit_trail_data_name = 'Pendaftaran : Sertifikasi : Daftar Grade dan Harga';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name LIKE '%$audit_trail_data_name%'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];


/* GET CATEGORY*/
$grade_and_price_genre = $_GET["genre"];
$grade_and_price_form = $_GET["form"];

switch ($grade_and_price_genre) {
	case "CL":
	$genre_name = 'Classical';
	break;
	case "RP":
	$genre_name = 'Rock and Pop';
	break;
	case "TH":
	$genre_name = 'Theory';
	break;
	case "DP":
	$genre_name = 'Diploma';
	break;
	default:
	$genre_name = '-';
}

switch ($grade_and_price_form) {
	case "SGE":
	$form_type = 'Solo Grade Exam';
	break;
	case "SPC":
	$form_type = 'Solo Performance Certificate';
	break;
	case "DCC":
	$form_type = 'Duet & Choral Certificate';
	break;
	case "GRC":
	$form_type = 'Group Performance Certificate';
	break;
	case "TGE":
	$form_type = 'Music Theory';
	break;
	case "MDP":
	$form_type = 'Music Diploma';
	break;
	default:
	$form_type = '-';
}


// QUERY DATA
$query_data_all = "SELECT grade_and_price_id, kategori, kode_genre, kode_form, grade, price, price_digital FROM grade_and_price WHERE kode_genre LIKE ? AND kode_form LIKE ? order by kategori, price asc";
// create array for prepared statement's param
$params = array("ss" , $grade_and_price_genre, $grade_and_price_form);
// call prepared statement function
$data_formGradeAndPriceList = queryReadAll($query_data_all,$params);


?>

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

		#formGradeAndPriceListTable th
	{
		border-color: white;
		color: <?= $row['revenue_button_font_color'] ?>;
		background-color: <?= $row['revenue_button_background_color'] ?>;
	}
		#formGradeAndPriceListTable tr .sort:hover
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

	<input type='hidden' id='grade_and_price_genre' value=<?= $grade_and_price_genre ?>>	
	<input type='hidden' id='grade_and_price_form' value=<?= $grade_and_price_form ?>>	

	<div>
	<h4>Sertifikasi <i class="fas fa-angle-double-right"></i> Form Pendaftaran <i class="fas fa-angle-double-right"></i> Daftar Grade & Harga</h4> 
	<h5><?= $genre_name ?> <i class="fas fa-angle-right"></i> <?= $form_type ?></h5>
	</div>
	<div class='my-3'></div>
	<div class="text-right">
	<!-- <button class="btn btn-info" data-toggle="modal" data-target="#sort_modal_formGradeAndPriceList"><i class="fas fa-arrows-alt-v"></i> Arrange Data Order</button> -->
	<button class="btn btn-success" onclick="$('#formGradeAndPriceList_genre').val('<?= $grade_and_price_genre ?>'); $('#formGradeAndPriceList_form').val('<?= $grade_and_price_form ?>');" data-toggle="modal" data-target="#add_modal_formGradeAndPriceList"><i class="fas fa-plus-circle"></i> Grade & Harga</button>
</div>


<!-- RECORD TABLE -->
<div class="table-responsive">
	<table id="formGradeAndPriceListTable" class="table table-bordered table-hover">
		<thead class="thead-dark">
			<tr style="cursor: pointer;">
				<th class="sort">No.</th>
				<?php if($grade_and_price_form == "MDP" || $grade_and_price_form == "DCC") : ?>
					<th class="sort">Kategori</th>
				<?php endif; ?>
				<th class="sort">Grade</th>
				<th class="sort">Harga</th>
				<?php if($grade_and_price_form != "TGE") : ?>
				<th class="sort">Harga Digital</th>
				<?php endif; ?>
				<th style="position: sticky; right: -1px;">Action</th>

			</tr>
		</thead>

		<tbody id="tableFormGradeAndPriceListBody">
			<?php 

			$i = 1;

			foreach ($data_formGradeAndPriceList as $row) {
				?>
				<tr>
					<td onclick="ViewDataFormGradeAndPriceList('<?= $row["grade_and_price_id"]?>')"><?= $i ?></td>
					<?php if($grade_and_price_form == "MDP" || $grade_and_price_form == "DCC") : ?>
						<td title="Click to view more details" onclick="ViewDataFormGradeAndPriceList('<?= $row["grade_and_price_id"]?>')"><?= $row["kategori"] ?></td>	
					<?php endif; ?>
					<td title="Click to view more details" onclick="ViewDataFormGradeAndPriceList('<?= $row["grade_and_price_id"]?>')"><?= $row["grade"]?></td>	
					<td title="Click to view more details" onclick="ViewDataFormGradeAndPriceList('<?= $row["grade_and_price_id"]?>')"><?= rupiah($row["price"])?></td>		
                    <?php if($grade_and_price_form != "TGE") : ?>
					<td title="Click to view more details" onclick="ViewDataFormGradeAndPriceList('<?= $row["grade_and_price_id"]?>')"><?= rupiah($row["price_digital"])?></td>
                    <?php endif; ?>
					<td bgcolor="<?= $secondarycolor ?>" style="position: sticky; right: -1px;" align="center">
						<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataFormGradeAndPriceList('<?= $row["grade_and_price_id"]?>')"><i class="fas fa-info-circle"></i></button>
						<button class="btn btn-warning action" onclick="GetFormGradeAndPriceListDetails('<?= $row["grade_and_price_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
						<button class="btn btn-danger action" onclick="DeleteFormGradeAndPriceList('<?= $row["grade_and_price_id"]?>')"><i class="fas fa-trash-alt"> </i> </button>
					</td> 

				</tr>
				<?php 
				$i++;
			}

			?>
		</tbody>
	</table>
</div>

<script>$.getScript("../js/admin/pendaftaran/sertifikasi/formGradeAndPriceList.js")</script>

<script type="text/javascript">
	$('#formGradeAndPriceListTable').DataTable({
		"pageLength": 10,
			// "scrollX": true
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
			var grade_and_price_genre = '<?= $grade_and_price_genre ?>';
			var grade_and_price_form = '<?= $grade_and_price_form ?>';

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
						readRecordsFormGradeAndPriceList(grade_and_price_genre, grade_and_price_form);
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