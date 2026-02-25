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
$audit_trail_data_name = 'Silabus Diploma';
$query_audit = "SELECT max(audit_trail_id) as auditIdMax FROM audit_trail WHERE audit_trail_data_name = '$audit_trail_data_name'";
$audit_id_max = query($query_audit);
$audit_id_max_data = $audit_id_max[0]['auditIdMax'];

// QUERY DATA
	$query_data_all = "SELECT syllabus_diploma_id, genre_name, instrument_name, exam_name FROM syllabus_diploma s join genre g on(s.genre_id=g.genre_id) join instrument i on(s.instrument_id = i.instrument_id) join exam e on(s.exam_id = e.exam_id) ORDER BY exam_name, g.position, i.position";
	$data_syllabusDiploma = query($query_data_all);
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

			#syllabusDiplomaTable th
			{
				border-color: white;
				color: <?= $row['revenue_button_font_color'] ?>;
				background-color: <?= $row['revenue_button_background_color'] ?>;
			}
			#syllabusDiplomaTable tr .sort:hover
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

		</style>
	<?php } ?>

	<div>
		<h4>Informasi Ujian <i class="fas fa-angle-double-right"></i> Data Silabus <i class="fas fa-angle-double-right"></i> Diploma :</h4>
	</div>
	<div class='my-3'></div>
	<div class="text-right">
		<button class="btn btn-success" onclick="setGenreSelect();setInstrumentSelect();setFileSelect('syllabus');" data-toggle="modal" data-target="#add_modal_syllabusDiploma"><i class="fas fa-plus-circle"></i> Silabus</button>
	</div>

	<!-- RECORD TABLE -->
	<div class="table-responsive ">
		<table id="syllabusDiplomaTable" class="table table-bordered table-hover">
			<thead class="thead-dark">
				<tr>
					<th rowspan="2" class="text-center align-middle sort">No.</th>
					<th rowspan="2" class="text-center align-middle sort">Diploma Level</th>
					<th rowspan="2" class="text-center align-middle sort">Genre Name</th>
					<th rowspan="2" class="text-center align-middle sort">Instrument Name</th>
					<th colspan="3" class="text-center">Syllabus File</th>
					<th rowspan="2" class="text-center align-middle" style="position: sticky; right: -1px;">Action</th>
				</tr>
				<tr>
					<th class="text-center align-middle">Performance</th>
					<!--<th class="text-center align-middle">Performance Digital</th>-->
					<th class="text-center align-middle">Teaching</th>
					<th class="text-center align-middle">Theory<br>&<br>Composition</th>
				</tr>
			</thead>

			<tbody id="tableSyllabusDiplomaBody">
				<?php 

				$i = 1;
                $title_1 = "PERFORMANCE DIPLOMA";
	            $title_2 = "TEACHING DIPLOMA";
	            $title_3 = "THEORY AND COMPOSITITION DIPLOMA";
	            
				foreach ($data_syllabusDiploma as $row) {
					$query_data_file = "SELECT button, button_digital, detail_title, file_url, (SELECT file_url from file WHERE file_id = s.file_id_digital) as file_url_digital FROM syllabus_diploma_detail s LEFT JOIN file f ON(s.file_id = f.file_id) WHERE syllabus_diploma_id = ? ORDER BY detail_title= ?, detail_title= ?, detail_title= ?";
					$params = array("ssss" , $row['syllabus_diploma_id'], $title_3, $title_2, $title_1);
					$data_file = queryReadAll($query_data_file,$params);			

					?>
					<tr style="cursor: pointer;">
						<td onclick="ViewDataSyllabusDiploma('<?= $row["syllabus_diploma_id"]?>')"><?= $i ?></td>

						<td title="Click to view more details" onclick="ViewDataSyllabusDiploma('<?= $row["syllabus_diploma_id"]?>')"><?= $row["exam_name"]?></td>
						<td title="Click to view more details" onclick="ViewDataSyllabusDiploma('<?= $row["syllabus_diploma_id"]?>')"><?= $row["genre_name"]?></td>
						<td title="Click to view more details" onclick="ViewDataSyllabusDiploma('<?= $row["syllabus_diploma_id"]?>')"><?= $row["instrument_name"]?></td>

						<?php  
						foreach ($data_file as $row_detail) {?>
							<td align="center">
							<?php if($row_detail["file_url"] && $row_detail["button"]) {?>
								
								    <a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/".$row_detail['file_url'] ?>" download class="btn btn-primary m-1" style="text-transform: uppercase;"><i class="fa fa-download"></i> Regular</a>
							<?php } else { ?>
									<a target="_blank" download class="btn m-1" style="text-transform: uppercase; background-color: grey;" onclick="alert('Tidak ada file untuk diunduh')"><i class="fa fa-download"></i> Regular</a>
							<?php } ?>
							
							<?php if($row_detail["detail_title"] == "PERFORMANCE DIPLOMA") {?>
							
								<?php if($row_detail["file_url_digital"] && $row_detail["button_digital"]) {?>
									<a target="_blank" href="<?= (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]"."/files/uploaded_images_and_files/".$row_detail['file_url_digital'] ?>" download class="btn btn-primary m-1" style="text-transform: uppercase;"><i class="fa fa-download"></i> Digital</a>
								<?php } else { ?>
									<a target="_blank" download class="btn m-1" style="text-transform: uppercase; background-color: grey;" onclick="alert('Tidak ada file untuk diunduh')"><i class="fa fa-download"></i> Digital</a>
								<?php } ?>
								
							<?php } ?>
							</td>

						<?php } ?>

						<td bgcolor="<?= $secondarycolor ?>" style="position: sticky; right: -1px;" align="center">

							<button title="Click to view more details" class="btn btn-info action" onclick="ViewDataSyllabusDiploma('<?= $row["syllabus_diploma_id"]?>')"><i class="fas fa-info-circle"></i></button>
							<button class="btn btn-warning action" onclick="setGenreSelect();setInstrumentSelect();setFileSelect('syllabus');GetSyllabusDiplomaDetails('<?= $row["syllabus_diploma_id"]?>')"><i class="fas fa-pencil-alt"></i></button>
							<button class="btn btn-danger action" onclick="DeleteSyllabusDiploma('<?= $row["syllabus_diploma_id"]?>')"><i class="fas fa-trash-alt"></i> </button>
						</td> 
					</tr>
					<?php 
					$i++;
				}
				?>
			</tbody>
		</table>
	</div>

	<script>$.getScript("../js/admin/syllabusDiploma.js")</script>

	<script type="text/javascript">
		$('#syllabusDiplomaTable').DataTable({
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
						readRecordsSyllabusDiploma();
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