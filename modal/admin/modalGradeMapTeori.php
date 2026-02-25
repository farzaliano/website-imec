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

/*IF THEORY SYLLABUS ONLY HAVE 1 IMAGE (STATIC) */
$grade_map_data = query("SELECT teori_musik_image FROM teori_musik_grade_map WHERE teori_musik_id = '1'"); 
$url_image = "../img/grade/".$grade_map_data[0]['teori_musik_image'];


?>

<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_gradeMapTeori" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Grade Map Teori Musik</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewGradeMapTeori">
					<div class="modal-body">
						<div class="form-group">
							<label>Gambar Grade Map :</label><br>
							<center><img id="view_grade_map_teori_image_img" src="" ></center>
							<label hidden name="view_grade_map_teori_image" id="view_grade_map_teori_image" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_grade_map_teori_exam_id">Grade : </label>
							<label name="view_grade_map_teori_exam_id" id="view_grade_map_teori_exam_id" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_grade_map_teori_coords">Koordinat : </label>
							<label name="view_grade_map_teori_coords" id="view_grade_map_teori_coords" class="form-control"></label>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					</div></div>
				</form>
			</div>
		</div>
	</div>

	<div class="modals">
	<div class="modal fade" id="view_modal_gradeMapTeoriImage" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog modal-lg" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Gambar Grade Map Teori Musik</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewGradeMapTeoriImage">
					<div class="modal-body">
						<div class="form-group">
							<center><img id="view_grade_map_teori_image_2_img" src="" ></center>
							<label name="view_grade_map_teori_image_2" id="view_grade_map_teori_image_2" class="form-control"></label>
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
	<div class="modal fade" id="update_modal_gradeMapTeori" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Update Grade Map Teori Musik</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="POST" id="modalFormUpdateGradeMapTeori">
					<div class="modal-body">
						<div class="form-group">
							<label>Gambar Grade Map :</label><br>
							<center><img id="update_grade_map_teori_image_img" src="" ></center>
							<label hidden name="update_grade_map_teori_image" id="update_grade_map_teori_image" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="update_grade_map_teori_exam_id">Grade :</label>
							<input type="text" readonly name="update_grade_map_teori_exam_name" id="update_grade_map_teori_exam_name" class="form-control">
							<input type="text" hidden readonly name="update_grade_map_teori_exam_id" id="update_grade_map_teori_exam_id" class="form-control">
						</div>
						<div class="form-group">
							<label for="update_grade_map_teori_coords">Koordinat :</label>
							<input class="form-control" type="text" id="update_grade_map_teori_coords" name="update_grade_map_teori_coords" placeholder="Masukkan koordinat level map Teori Musik" maxlength="150" required>
						</div>
						<div class="form-group">
							<input type="hidden" name="update_grade_map_teori_id" id="update_grade_map_teori_id" class="form-control">
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="UpdateGradeMapTeoriDetails()">Save Changes</button>
					</div>
				</form>
			</div>
		</div>
	</div>


		<!-- MODAL - UPDATE -->
	<div class="modal fade" id="update_modal_gradeMapTeoriImage" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Update Grade Map Teori Musik</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="POST" id="modalFormUpdateGradeMapTeoriImage">
					<div class="modal-body">
						<div class="form-group bg-info p-2">
						<label for="update_grade_map_teori_image_2">Gambar Grade Map :</label>
						<br>
						<input type="file" style="margin-bottom: 15px" name="update_grade_map_teori_image_2" id="update_grade_map_teori_image_2" onchange="readURL(this,'update_grade_map_teori_image_img_new_2');" class="form-control-file filestyle update-image" button-text="Ubah File" data-btnClass="btn-primary">
						<center><img id="update_grade_map_teori_image_img_new_2" src="" ></center>
						<hr>
						<label for="current_grade_map_teori_image_2">Gambar yang digunakan saat ini:</label>
						<center><img id="update_grade_map_teori_image_img_2" src="" ></center>
						<textarea readonly name="current_grade_map_teori_image_2" id="current_grade_map_teori_image_2" rows="1" style="resize: vertical;" class="form-control"></textarea>
						<textarea hidden readonly name="current_grade_map_teori_image2_2" id="current_grade_map_teori_image2_2" rows="1" style="resize: vertical;" class="form-control"></textarea>						
					</div>
						<div class="form-group">
							<input type="hidden" name="update_teori_musik_id" id="update_teori_musik_id" class="form-control">
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="UpdateGradeMapTeoriImageDetails()">Save Changes</button>
					</div>
				</form>
			</div>
		</div>
	</div>


	<!-- MODAL ADD -->
	<div class="modal fade" id="add_modal_gradeMapTeori" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Tambah Grade Map Teori Musik</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddGradeMapTeori">
					<div class="modal-body">
						<div class="form-group">
							<label>Gambar Grade Map :</label><br>
							<center><img id="grade_map_teori_image_img" src="<?= $url_image ?>"></center>
							<label hidden name="grade_map_teori_image" id="grade_map_teori_image" class="form-control"><?= $grade_map_data[0]['teori_musik_image'] ?></label>
						</div>
						<div class="form-group">
							<label for="grade_map_teori_exam_id">Grade :</label>
							<select class="form-control" name="grade_map_teori_exam_id" id="grade_map_teori_exam_id">
								<option hidden value = "">-- PILIH GRADE --</option>
								<?php foreach ($exam_data as $row): ?>
									<option value = "<?=  $row['exam_id'] ?>"><?=  $row['exam_name'] ?></option>
								<?php endforeach ?>
							</select>
						</div>
						<div class="form-group">
							<label for="grade_map_teori_coords">Koordinat :</label>
							<input class="form-control" type="text" id="grade_map_teori_coords" name="grade_map_teori_coords" placeholder="Masukkan koordinat level map Teori Musik" maxlength="150" required>
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="AddRecordGradeMapTeori()">Submit</button>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">

	$(document).ready(function()
	{ 
		$(".add-image").filestyle({text: 'Unggah Gambar'});
		$(".update-image").filestyle({text: 'Ubah Gambar'});
	});

</script>