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
?>

<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_syllabusTheory" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Syllabus Theory</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewSyllabusTheory">
					<div class="modal-body">
						<div class="form-group">
							<label for="view_syllabusTheory_level_theory">Level :</label>
							<label name="view_syllabusTheory_level_theory" id="view_syllabusTheory_level_theory" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_syllabusTheory_file">File Syllabus :</label><br>
							<label name="view_syllabusTheory_file" id="view_syllabusTheory_file" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_syllabusTheory_image">Gambar Silabus :</label><br>
							<center><img id="imgSyllabusTheoryView" src="" ></center>
							<textarea disabled name="view_syllabusTheory_image" id="view_syllabusTheory_image" rows="2" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label for="view_syllabusTheory_theory_exam_image">Gambar Mark Scheme :</label><br>
							<center><img id="imgTheoryExamSyllabusTheoryView" src="" ></center>
							<textarea disabled name="view_syllabusTheory_theory_exam_image" id="view_syllabusTheory_theory_exam_image" rows="2" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label for="view_syllabusTheory_user_create">User Create : </label>
							<label name="view_syllabusTheory_user_create" id="view_syllabusTheory_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_syllabusTheory_user_create_date">User Create Date : </label>
							<label name="view_syllabusTheory_user_create_date" id="view_syllabusTheory_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_syllabusTheory_user_update">User Update : </label>
							<label name="view_syllabusTheory_user_update" id="view_syllabusTheory_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_syllabusTheory_user_update_date">User Update Date : </label>
							<label name="view_syllabusTheory_user_update_date" id="view_syllabusTheory_user_update_date" class="form-control"></label>
						</div>

					</div></form>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					</div>
				</div>

			</div>
		</div>
	</div>

	<!-- MODAL - UPDATE -->
	<div class="modal fade" id="update_modal_syllabusTheory" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Update Syllabus Theory</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="POST" id="modalFormUpdateSyllabusTheory">
					<div class="modal-body">

						<div class="form-group">
							<label for="update_syllabusTheory_level_theory">Level : </label>
							<select disabled class="form-control" name="update_syllabusTheory_level_theory" id="update_syllabusTheory_level_theory">
								<?php 
								$sql = "select level_id, level_theory from level_pathway where level_theory is not null";
								$result = mysqli_query($dbconn,$sql);
								$resultCheck = mysqli_num_rows($result);

								if($resultCheck>0){
									while($row = mysqli_fetch_assoc($result)){ ?>
										<option value="<?php echo $row["level_id"]; ?>"><?php echo $row["level_theory"]; ?> </option>
										<?php  
									}
								}
								?>
							</select>
						</div>
						<div class="form-group">
							<label for="update_syllabusTheory_file">File Syllabus :</label>
							<!-- <input type="file" style="margin-bottom: 15px" name="update_syllabusDiploma_detail_3_file" id="update_syllabusDiploma_detail_3_file" class="form-control-file"><br> -->
							<select class="form-control file-select" name="update_syllabusTheory_file" id="update_syllabusTheory_file">
								<option value = "">-- NO FILE --</option>
								<?php 
								$sql = "select file_id, file_name from file where file_category = 'syllabus' order by file_name";
								$result = mysqli_query($dbconn,$sql);
								$resultCheck = mysqli_num_rows($result);

								if($resultCheck>0){
									while($row = mysqli_fetch_assoc($result)){ ?>
										<option value="<?php echo $row["file_id"]; ?>"><?php echo $row["file_name"]; ?> </option>
										<?php  
									}
								}
								?>
							</select>

						</div>
						<br><br>
						<div class="form-group">
							<label for="update_syllabusTheory_image">Gambar Silabus :</label>
							<input type="file" style="margin-bottom: 15px" name="update_syllabusTheory_image" id="update_syllabusTheory_image" class="form-control-file update-image" onchange="readURL(this,'imgSyllabusTheoryUpdate');"><br> 
							<label for="current_syllabusTheory_image">Gambar yang digunakan saat ini :</label>
							<textarea readonly name="current_syllabusTheory_image" id="current_syllabusTheory_image" row=2 style="resize: vertical;" class="form-control"></textarea>
							<textarea readonly hidden name="current_syllabusTheory_image2" id="current_syllabusTheory_image2" row=2 class="form-control"></textarea>
							<center><img id="imgSyllabusTheoryUpdate" src="" ></center>
							

							<div class="text-right" style="margin : 5px 0px;"> 
								<button class="btn btn-danger" onclick=" clearInput2('imgSyllabusTheoryUpdate','current_syllabusTheory_image','update_syllabusTheory_image');return false;">Hapus gambar</button> 
							</div> 
						</div>
						<br><br>
						<div class="form-group">
							<label for="update_syllabusTheory_theory_exam_image">Gambar Mark Scheme :</label>
							<input type="file" style="margin-bottom: 15px" name="update_syllabusTheory_theory_exam_image" id="update_syllabusTheory_theory_exam_image" class="form-control-file update-image" onchange="readURL(this,'imgTheoryExamSyllabusTheoryUpdate');"><br>
							
							<label for="current_syllabusTheory_theory_exam_image">Gambar yang digunakan saat ini :</label>
							<textarea readonly name="current_syllabusTheory_theory_exam_image" id="current_syllabusTheory_theory_exam_image" row=2 class="form-control"></textarea>
							<center><img id="imgTheoryExamSyllabusTheoryUpdate" src="" ></center>
							
							<br><br>
						</div>
					
						<div class="form-group">
							<input type="hidden" name="update_syllabusTheory_id" id="update_syllabusTheory_id" class="form-control">
						</div>
					</div>	</form>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="UpdateSyllabusTheoryDetails(id)">Save Changes</button>
					</div>

				</div>
			</div>
		</div>


		<!-- MODAL ADD -->
		<div class="modal fade" id="add_modal_syllabusTheory" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<!-- MODAL DIALOG -->
			<div class="modal-dialog" role="document">
				<!-- MODAL CONTENT -->
				<div class="modal-content">
					<!-- MODAL HEADER -->
					<div class="modal-header">
						<h4 class="modal-title" id="myModalLabel">Tambah Syllabus Theory</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
					</div>
					<!-- MODAL BODY -->
					<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddSyllabusTheory">
						<div class="modal-body">
							<div class="form-group">
								<label for="syllabusTheory_level_theory">Level :</label>
								<select class="form-control" name="syllabusTheory_level_theory" id="syllabusTheory_level_theory">
									<option value="" hidden>-- PILIH LEVEL --</option>
									<?php 
									$sql = "select level_id, level_theory from level_pathway where level_theory is not null";
									$result = mysqli_query($dbconn,$sql);
									$resultCheck = mysqli_num_rows($result);

									if($resultCheck>0){
										while($row = mysqli_fetch_assoc($result)){ ?>
											<option value="<?php echo $row["level_id"]; ?>"><?php echo $row["level_theory"]; ?> </option>
											<?php  
										}
									}
									?>
								</select>
							</div>
							<div class="form-group">
								<label for="syllabusTheory_file">File Silabus :</label>
								<select class="form-control file-select" name="syllabusTheory_file" id="syllabusTheory_file">
									<option hidden value = "">-- PILIH FILE --</option>
									<option value = "">-- NO FILE --</option>
									<?php 
									$sql = "select file_id, file_name from file where file_category = 'syllabus' order by file_name";
									$result = mysqli_query($dbconn,$sql);
									$resultCheck = mysqli_num_rows($result);

									if($resultCheck>0){
										while($row = mysqli_fetch_assoc($result)){ ?>
											<option value="<?php echo $row["file_id"]; ?>"><?php echo $row["file_name"]; ?> </option>
											<?php  
										}
									}
									?>
								</select>

							</div>
							<div class="form-group">
								<label for="syllabusTheory_image">Gambar Silabus :</label><div id="syllabusTheory_image_box"><input type="file" style="margin-bottom: 15px" name="syllabusTheory_image" id="syllabusTheory_image" class="form-control-file add-image" onchange="readURL(this,'imgSyllabusTheory');"></div><br>
								<center><img id="imgSyllabusTheory" src="" ></center>


							</div><br>
							<div class="form-group">
								<label for="syllabusTheory_theory_exam_image">Gambar Mark Scheme :</label><div id="syllabusTheory_theory_exam_image_box"><input type="file" style="margin-bottom: 15px" name="syllabusTheory_theory_exam_image" id="syllabusTheory_theory_exam_image" class="form-control-file add-image" onchange="readURL(this,'imgTheoryExamSyllabusTheory');"></div><br>
								<center><img id="imgTheoryExamSyllabusTheory" src="" ></center>

							</div><hr><br>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-primary" onclick="AddRecordSyllabusTheory()">Submit</button>
						</div>
					</form>
				</div>
			</div>
		</div>


		<script type="text/javascript">
			$(document).ready(function(){
				$(".add-image").filestyle({text: 'Unggah Gambar'});
				$(".update-image").filestyle({text: 'Ubah Gambar'});
			}); 
		</script>

