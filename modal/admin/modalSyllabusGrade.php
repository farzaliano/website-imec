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
	<div class="modal fade" id="view_modal_syllabusGrade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Syllabus Grade</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewSyllabusGrade">
					<div class="modal-body">
						<div class="form-group">
							<label>Genre :</label>
							<label name="view_syllabusGrade_genre_name" id="view_syllabusGrade_genre_name" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Instrumen :</label>
							<label name="view_syllabusGrade_instrument_name" id="view_syllabusGrade_instrument_name" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>File Silabus :</label>
							<label name="view_syllabusGrade_file" id="view_syllabusGrade_file" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>File Silabus Digital :</label>
							<label name="view_syllabusGradeDigital_file" id="view_syllabusGradeDigital_file" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_syllabusGrade_image">Gambar Silabus :</label><br>
							<center><img id="imgSyllabusGradeView" src="" ></center>
							<textarea disabled name="view_syllabusGrade_image" id="view_syllabusGrade_image" rows="2" class="form-control"></textarea>
						</div><br><hr>
						<div class="form-group">
							<label for="view_syllabusGrade_grade_exam_image">Gambar Mark Scheme :</label><br>
							<center><img id="imgGradeExamSyllabusGradeView" src="" ></center>
							<textarea disabled name="view_syllabusGrade_grade_exam_image" id="view_syllabusGrade_grade_exam_image" rows="2" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label for="view_syllabusGrade_user_create">User Create : </label>
							<label name="view_syllabusGrade_user_create" id="view_syllabusGrade_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_syllabusGrade_user_create_date">User Create Date : </label>
							<label name="view_syllabusGrade_user_create_date" id="view_syllabusGrade_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_syllabusGrade_user_update">User Update : </label>
							<label name="view_syllabusGrade_user_update" id="view_syllabusGrade_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label for="view_syllabusGrade_user_update_date">User Update Date : </label>
							<label name="view_syllabusGrade_user_update_date" id="view_syllabusGrade_user_update_date" class="form-control"></label>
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
	<div class="modal fade" id="update_modal_syllabusGrade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Update Syllabus Grade</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="POST" id="modalFormUpdateSyllabusGrade">
					<div class="modal-body">

						<div class="form-group">
							<label for="update_syllabusGrade_genre_name">Genre : </label>
							<select disabled class="form-control" name="update_syllabusGrade_genre_name" id="update_syllabusGrade_genre_name">
								<?php 
								$sql = "select distinct genre_id, genre_name from genre";
								$result = mysqli_query($dbconn,$sql);
								$resultCheck = mysqli_num_rows($result);

								if($resultCheck>0){
									while($row = mysqli_fetch_assoc($result)){ ?>
										<option value="<?php echo $row["genre_id"]; ?>"><?php echo $row["genre_name"]; ?> </option>
										<?php  
									}
								}
								?>
							</select>
						</div>
						<div class="form-group">
							<label for="update_syllabusGrade_instrument_name">Instrumen : </label>
							<select disabled class="form-control" name="update_syllabusGrade_instrument_name" id="update_syllabusGrade_instrument_name">
								<?php 
								$sql = "select distinct instrument_id, instrument_name from instrument";
								$result = mysqli_query($dbconn,$sql);
								$resultCheck = mysqli_num_rows($result);

								if($resultCheck>0){
									while($row = mysqli_fetch_assoc($result)){ ?>
										<option value="<?php echo $row["instrument_id"]; ?>"><?php echo $row["instrument_name"]; ?> </option>
										<?php  
									}
								}
								?>
							</select>
						</div>
						<div class="form-group">
							<label for="update_syllabusGrade_file">File Silabus :</label>
							<!-- <input type="file" style="margin-bottom: 15px" name="update_syllabusDiploma_detail_3_file" id="update_syllabusDiploma_detail_3_file" class="form-control-file"><br> -->
							<select class="form-control file-select" name="update_syllabusGrade_file" id="update_syllabusGrade_file">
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
							<label for="update_syllabusGradeDigital_file">File Silabus Digital :</label>
							<!-- <input type="file" style="margin-bottom: 15px" name="update_syllabusDiploma_detail_3_file" id="update_syllabusDiploma_detail_3_file" class="form-control-file"><br> -->
							<select class="form-control file-select" name="update_syllabusGradeDigital_file" id="update_syllabusGradeDigital_file">
								<option value = "">-- NO FILE --</option>
								<?php 
								$sql = "select file_id, file_name from file where file_category = 'digital syllabus' order by file_name";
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
						<hr><br>
						<div class="form-group">
							<label for="update_syllabusGrade_image">Gambar Silabus :</label><input type="file" style="margin-bottom: 15px" name="update_syllabusGrade_image" id="update_syllabusGrade_image" class="form-control-file update-image" onchange="readURL(this,'imgSyllabusGradeUpdate');"><br>
							<label for="current_syllabusGrade_image">Gambar yang digunakan saat ini :</label>
							<textarea readonly name="current_syllabusGrade_image" id="current_syllabusGrade_image" rows="2" style="resize: vertical;" class="form-control"></textarea>
							<textarea hidden readonly name="current_syllabusGrade_image2" id="current_syllabusGrade_image2" rows="1" style="resize: vertical;" class="form-control"></textarea>	
							<center><img id="imgSyllabusGradeUpdate" src="" ></center>
							<div class="text-right" style="margin : 5px 0px;"> 
								<button class="btn btn-danger" onclick=" clearInput2('imgSyllabusGradeUpdate','current_syllabusGrade_image','update_syllabusGrade_image');return false;">Hapus gambar</button> 
							 </div> 
						</div><hr><br>
						<div class="form-group">
							<label for="update_syllabusGrade_grade_exam_image">Gambar Mark Scheme :</label><input type="file" style="margin-bottom: 15px" name="update_syllabusGrade_grade_exam_image" id="update_syllabusGrade_grade_exam_image" class="form-control-file update-image" onchange="readURL(this,'imgGradeExamSyllabusGradeUpdate');"><br>
							<label for="current_syllabusGrade_grade_exam_image">Gambar yang digunakan saat ini :</label>
							<textarea readonly name="current_syllabusGrade_grade_exam_image" id="current_syllabusGrade_grade_exam_image" rows="2" style="resize: vertical;" class="form-control"></textarea>
							<textarea hidden readonly name="current_syllabusGrade_grade_exam_image2" id="current_syllabusGrade_grade_exam_image2" rows="1" style="resize: vertical;" class="form-control"></textarea>	
							<center><img id="imgGradeExamSyllabusGradeUpdate" src="" ></center>
						</div><br>
						<div class="form-group">
							<input type="hidden" name="update_syllabusGrade_id" id="update_syllabusGrade_id" class="form-control">
						</div>
					</div>	</form>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="UpdateSyllabusGradeDetails(id)">Save Changes</button>
					</div>

				</div>
			</div>
		</div>


		<!-- MODAL ADD -->
		<div class="modal fade" id="add_modal_syllabusGrade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<!-- MODAL DIALOG -->
			<div class="modal-dialog" role="document">
				<!-- MODAL CONTENT -->
				<div class="modal-content">
					<!-- MODAL HEADER -->
					<div class="modal-header">
						<h4 class="modal-title" id="myModalLabel">Tambah Syllabus Grade</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
					</div>
					<!-- MODAL BODY -->
					<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddSyllabusGrade">
						<div class="modal-body">
							<div class="form-group">
								<label for="syllabusGrade_genre_name">Genre :</label>
								<select class="form-control" name="syllabusGrade_genre_name" id="syllabusGrade_genre_name">
									<option value="" hidden>-- PILIH GENRE --</option>
									<?php 
									$sql = "select distinct genre_id, genre_name from genre";
									$result = mysqli_query($dbconn,$sql);
									$resultCheck = mysqli_num_rows($result);
									if($resultCheck>0){
										while($row = mysqli_fetch_assoc($result)){ ?>
											<option value="<?php echo $row["genre_id"]; ?>"><?php echo $row["genre_name"]; ?> </option>
											<?php  
										}
									}
									?>
								</select>
							</div>

							<div class="form-group">
								<label for="syllabusGrade_instrument_name">Instrumen :</label>
								<select class="form-control dynamic-data" name="syllabusGrade_instrument_name" id="syllabusGrade_instrument_name">
									<option value="" hidden>-- pilih  genre dahulu --</option>
								</select>
							</div>
							<div class="form-group">
								<label for="syllabusGrade_file">File Silabus :</label>
								<select class="form-control file-select" name="syllabusGrade_file" id="syllabusGrade_file">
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
								<label for="syllabusGradeDigital_file">File Silabus Digital:</label>
								<select class="form-control file-select" name="syllabusGradeDigital_file" id="syllabusGradeDigital_file">
									<option hidden value = "">-- PILIH FILE --</option>
									<option value = "">-- NO FILE --</option>
									<?php 
									$sql = "select file_id, file_name from file where file_category = 'digital syllabus' order by file_name";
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
							<hr><br>
							<div class="form-group">
								<label for="syllabusGrade_image">Gambar Silabus :</label><div id="syllabusGrade_image_box"><input type="file" style="margin-bottom: 15px" name="syllabusGrade_image" id="syllabusGrade_image" class="form-control-file add-image" onchange="readURL(this,'imgSyllabusGrade');"></div><br>
								<center><img id="imgSyllabusGrade" src="" ></center>


							</div><br>
							<div class="form-group">
								<label for="syllabusGrade_grade_exam_image">Gambar Mark Scheme :</label><div id="syllabusGrade_grade_exam_image_box"><input type="file" style="margin-bottom: 15px" name="syllabusGrade_grade_exam_image" id="syllabusGrade_grade_exam_image" class="form-control-file add-image" onchange="readURL(this,'imgGradeExamSyllabusGrade');"></div><br>
								<center><img id="imgGradeExamSyllabusGrade" src="" ></center>

							</div>
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
							<button type="button" class="btn btn-primary" onclick="AddRecordSyllabusGrade()">Submit</button>
						</div>
					</form>
				</div>
			</div>
		</div>


		<script type="text/javascript">




			$('#update_modal_syllabusGrade').on('hidden.bs.modal', function () {
				clearRecordsSyllabusGrade();
			})

			$('#view_modal_syllabusGrade').on('hidden.bs.modal', function () {
				clearRecordsSyllabusGrade();

			})

			$('#sort_modal_syllabusGrade').on('hidden.bs.modal', function () {
				readRecordsSyllabusGrade();

			})





		</script>

		<script type="text/javascript">
			$(document).ready(function(){
				$('#tbodySyllabusGrade').sortable({
					update: function(event, ui){

						$(this).children().each(function(index){
							if($(this).attr('data-position') != (index+1)) {
								$(this).attr('data-position', (index+1)).addClass('updated');

							}
						});
						saveNewPositionsSyllabusGrade();
					// saveNewPositionsInstrument();
				}
			}); 

				$(".add-image").filestyle({text: 'Unggah Gambar'});
				$(".update-image").filestyle({text: 'Ubah Gambar'});
			}); 

			function saveNewPositionsSyllabusGrade(){
				var table_name = 'syllabusGrade';
				var column_id = 'syllabusGrade_id';
				var positions = [];
				$('.updated').each(function(){
					positions.push([$(this).attr('data-index'), $(this).attr('data-position')]);
					$(this).removeClass('updated');
				});

				$.ajax({
					url: '../function/recordOrder.php',
					method: 'POST',
					dataType: 'text',
					data: {
						update: 1,
						positions: positions,
						table_name: table_name,
						column_id: column_id
					}, success: function(response){
					}
				})
			}


		</script>
