<?php 
session_start();
include '../../function/query.php';
include '../../function/dbc.php';

// LOGIN CHECK
if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../admin/login.php");
	exit;
}

$genre_data = query("SELECT * FROM genre ORDER BY position");
$exam_data = query("SELECT * FROM exam ORDER BY exam_id");
?>

<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_gradeMap" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Grade Map</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewGradeMap">
					<div class="modal-body">
						<div class="form-group">
							<label for="view_grade_map_genre_id">Genre : </label>

							<label name="view_grade_map_genre_id" id="view_grade_map_genre_id" class="form-control"></label>
							<center><img id="view_grade_map_genre_id_img" src="" ></center>
						</div>
						<div class="form-group">
							<label for="view_grade_map_exam_id">Grade : </label>
							<label name="view_grade_map_exam_id" id="view_grade_map_exam_id" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_grade_map_coords">Koordinat : </label>
							<label name="view_grade_map_coords" id="view_grade_map_coords" class="form-control"></label>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					</div></div>
				</form>
			</div>
		</div>
	</div>

	<!-- MODAL - UPDATE -->
	<div class="modal fade" id="update_modal_gradeMap" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Update Grade Map</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="POST" id="modalFormUpdateGradeMap">
					<div class="modal-body">
						<div class="form-group">
							<label for="update_grade_map_genre_id">Genre :</label>
							<input readonly type="text" name="update_grade_map_genre_id" id="update_grade_map_genre_id" class="form-control">
							<center><img class="mt-2" id="update_grade_map_genre_id_img" src="" ></center>
						</div>
						<div class="form-group">
							<label for="update_grade_map_exam_id">Grade :</label>
							<input  readonly type="text" name="update_grade_map_exam_id" id="update_grade_map_exam_id" class="form-control">

						</div>
						<div class="form-group">
							<label for="update_grade_map_coords">Koordinat :</label>
							<input class="form-control" type="text" id="update_grade_map_coords" name="update_grade_map_coords" placeholder="Masukkan koordinat map level" maxlength="200" required>
						</div>
						<div class="form-group">
							<input type="hidden" name="update_grade_map_id" id="update_grade_map_id" class="form-control">
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="UpdateGradeMapDetails()">Save Changes</button>
					</div>
				</form>
			</div>
		</div>
	</div>


	<!-- MODAL ADD -->
	<div class="modal fade" id="add_modal_gradeMap" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Tambah Grade Map</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddGradeMap">
					<div class="modal-body">
						<div class="form-group">
							<label for="grade_map_genre_id">Genre :</label>
							<select class="form-control" name="grade_map_genre_id" id="grade_map_genre_id" onchange="SetGradeMapImagePreview(this)">
								<option hidden value = "">-- PILIH GENRE --</option>
								<?php foreach ($genre_data as $row): ?>
									<option value = "<?=  $row['genre_id'] ?>"><?=  $row['genre_name'] ?></option>
								<?php endforeach ?>
							</select>
							<center><img class="mt-2" id="grade_map_genre_id_img" src="" ></center>
						</div>
						<div class="form-group">
							<label for="grade_map_exam_id">Grade :</label>
							<select class="form-control" name="grade_map_exam_id" id="grade_map_exam_id">
								<option hidden value = "">-- PILIH GRADE --</option>
								<?php foreach ($exam_data as $row): ?>
									<option value = "<?=  $row['exam_id'] ?>"><?=  $row['exam_name'] ?></option>
								<?php endforeach ?>
							</select>
						</div>
						<div class="form-group">
							<label for="grade_map_coords">Koordinat :</label>
							<input class="form-control" type="text" id="grade_map_coords" name="grade_map_coords" placeholder="Masukkan koordinat map level" maxlength="200" required>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="AddRecordGradeMap()">Submit</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
