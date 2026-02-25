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
	<div class="modal fade" id="view_modal_syllabusCertificate" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Syllabus Certificate</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewSyllabusCertificate">
					<div class="modal-body">
						<div class="form-group">
							<label>Level :</label>
							<label name="view_syllabusCertificate_level_certificate" id="view_syllabusCertificate_level_certificate" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Genre :</label>
							<label name="view_syllabusCertificate_genre_name" id="view_syllabusCertificate_genre_name" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Instrumen :</label>
							<label name="view_syllabusCertificate_instrument_name" id="view_syllabusCertificate_instrument_name" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>File Silabus :</label>
							<label name="view_syllabusCertificate_file" id="view_syllabusCertificate_file" class="form-control"></label>
						</div>
						<div class="form-group">
							<label for="view_syllabusCertificate_image">Gambar Silabus :</label><br>
							<center><img id="imgSyllabusCertificateView" src="" ></center>
							<textarea disabled name="view_syllabusCertificate_image" id="view_syllabusCertificate_image" rows="2" class="form-control"></textarea>
						</div><br><hr>
						<div class="form-group">
							<label for="view_syllabusCertificate_grade_exam_image">Gambar Mark Scheme :</label><br>
							<center><img id="imgCertificateExamSyllabusCertificateView" src="" ></center>
							<textarea disabled name="view_syllabusCertificate_grade_exam_image" id="view_syllabusCertificate_grade_exam_image" rows="2" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label for="view_syllabusCertificate_user_create">User Create : </label>
							<label name="view_syllabusCertificate_user_create" id="view_syllabusCertificate_user_create" class="form-control">-</label>
						</div>
						<div class="form-group">
							<label for="view_syllabusCertificate_user_create_date">User Create Date : </label>
							<label name="view_syllabusCertificate_user_create_date" id="view_syllabusCertificate_user_create_date" class="form-control">-</label>
						</div>
						<div class="form-group">	
							<label for="view_syllabusCertificate_user_update">User Update : </label>
							<label name="view_syllabusCertificate_user_update" id="view_syllabusCertificate_user_update" class="form-control">-</label>
						</div>
						<div class="form-group">	
							<label for="view_syllabusCertificate_user_update_date">User Update Date : </label>
							<label name="view_syllabusCertificate_user_update_date" id="view_syllabusCertificate_user_update_date" class="form-control">-</label>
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
	<div class="modal fade" id="update_modal_syllabusCertificate" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Update Syllabus Certificate</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="POST" id="modalFormUpdateSyllabusCertificate">
					<div class="modal-body">
						<div class="form-group">
							<label for="update_syllabusCertificate_level_certificate">Level : </label>
							<select disabled class="form-control" name="update_syllabusCertificate_level_certificate" id="update_syllabusCertificate_level_certificate">
								<?php 
								$sql = "select exam_id, level_certificate from level_pathway l join exam e on(l.level_id = e.level_id) where level_certificate is not null and exam_category = 'certificate'";
								$result = mysqli_query($dbconn,$sql);
								$resultCheck = mysqli_num_rows($result);

								if($resultCheck>0){
									while($row = mysqli_fetch_assoc($result)){ ?>
										<option value="<?php echo $row["exam_id"]; ?>"><?php echo $row["level_certificate"]; ?> </option>
										<?php  
									}
								}
								?>
							</select> 
						</div>

						<div class="form-group">
							<label for="update_syllabusCertificate_genre_name">Genre : </label>
							<select disabled class="form-control" name="update_syllabusCertificate_genre_name" id="update_syllabusCertificate_genre_name">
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
							<label for="update_syllabusCertificate_instrument_name">Instrumen : </label>
							<select disabled class="form-control" name="update_syllabusCertificate_instrument_name" id="update_syllabusCertificate_instrument_name">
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
							<label for="update_syllabusCertificate_file">File Silabus :</label>
							<select class="form-control file-select" name="update_syllabusCertificate_file" id="update_syllabusCertificate_file">
								<!-- <option hidden value = "">-- Pilih FILE --</option> -->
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
						<hr><br>
						<div class="form-group">
							<label for="update_syllabusCertificate_image">Gambar Silabus :</label><input type="file" style="margin-bottom: 15px" name="update_syllabusCertificate_image" id="update_syllabusCertificate_image" class="form-control-file update-image" onchange="readURL(this,'imgSyllabusCertificateUpdate');"><br>
							<label for="current_syllabusCertificate_image">Gambar yang digunakan saat ini :</label>
							<textarea readonly name="current_syllabusCertificate_image" id="current_syllabusCertificate_image" row=2 style="resize: vertical;" class="form-control"></textarea>
							<textarea hidden readonly name="current_syllabusCertificate_image2" id="current_syllabusCertificate_image2" row=2 style="resize: vertical;" class="form-control"></textarea>
							<center><img id="imgSyllabusCertificateUpdate" src="" ></center>
							<div class="text-right" style="margin : 5px 0px;"> 
								<button class="btn btn-danger" onclick=" clearInput2('imgSyllabusCertificateUpdate','current_syllabusCertificate_image','update_syllabusCertificate_image');return false;">Hapus gambar</button> 
							 </div> 
						</div><hr><br>
						<div class="form-group">
							<label for="update_syllabusCertificate_grade_exam_image">Gambar Mark Scheme :</label><input type="file" style="margin-bottom: 15px" name="update_syllabusCertificate_grade_exam_image" id="update_syllabusCertificate_grade_exam_image" class="form-control-file update-image" onchange="readURL(this,'imgCertificateExamSyllabusCertificateUpdate');"><br>
							<label for="current_syllabusCertificate_grade_exam_image">Gambar yang digunakan saat ini :</label>
							<textarea readonly name="current_syllabusCertificate_grade_exam_image" id="current_syllabusCertificate_grade_exam_image" row=2 style="resize: vertical;" class="form-control"></textarea>
							<textarea hidden readonly name="current_syllabusCertificate_grade_exam_image2" id="current_syllabusCertificate_grade_exam_image2" row=2 style="resize: vertical;" class="form-control"></textarea>
							<center><img id="imgCertificateExamSyllabusCertificateUpdate" src="" ></center>
						</div>
						<br>
						<br>
						<div class="form-group">
							<input type="hidden" name="update_syllabusCertificate_id" id="update_syllabusCertificate_id" class="form-control">
						</div>
					</div>	</form>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="UpdateSyllabusCertificateDetails(id)">Save Changes</button>
					</div>

				</div>
			</div>
		</div>


		<!-- MODAL ADD -->
		<div class="modal fade" id="add_modal_syllabusCertificate" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<!-- MODAL DIALOG -->
			<div class="modal-dialog" role="document">
				<!-- MODAL CONTENT -->
				<div class="modal-content">
					<!-- MODAL HEADER -->
					<div class="modal-header">
						<h4 class="modal-title" id="myModalLabel">Tambah Syllabus Certificate</h4>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
					</div>
					<!-- MODAL BODY -->
					<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddSyllabusCertificate">
						<div class="modal-body">
							<div class="form-group">
								<div class="form-group">
									<label for="syllabusCertificate_level_certificate">Level :</label>
									<select class="form-control" name="syllabusCertificate_level_certificate" id="syllabusCertificate_level_certificate">
										<option value="" hidden>-- PILIH LEVEL --</option>
										<?php 
										$sql = "select  exam_id, level_certificate from level_pathway l join exam e on(l.level_id = e.level_id) where level_certificate is not null and exam_category = 'certificate'";
										$result = mysqli_query($dbconn,$sql);
										$resultCheck = mysqli_num_rows($result);

										if($resultCheck>0){
											while($row = mysqli_fetch_assoc($result)){ ?>
												<option value="<?php echo $row["exam_id"]; ?>"><?php echo $row["level_certificate"]; ?> </option>
												<?php  
											}
										}
										?>
									</select>
								</div>
								<label for="syllabusCertificate_genre_name">Genre :</label>
								<select class="form-control" name="syllabusCertificate_genre_name" id="syllabusCertificate_genre_name">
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
								<label for="syllabusCertificate_instrument_name">Instrumen :</label>

								<select class="form-control dynamic-data" name="syllabusCertificate_instrument_name" id="syllabusCertificate_instrument_name">
									<option value="" hidden>-- (pilih genre terlebih dahulu) --</option>
								</select>
							</div>
							<div class="form-group">
								<label for="syllabusCertificate_file">File Silabus :</label>
								<select class="form-control file-select" name="syllabusCertificate_file" id="syllabusCertificate_file">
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
							<hr><br>
							<div class="form-group">
								<label for="syllabusCertificate_image">Gambar Silabus :</label><div id="syllabusCertificate_image_box"><input type="file" style="margin-bottom: 15px" name="syllabusCertificate_image" id="syllabusCertificate_image" class="form-control-file add-image" onchange="readURL(this,'imgSyllabusCertificate');"></div><br>
								<center><img id="imgSyllabusCertificate" src="" ></center>
							</div><br>
							<div class="form-group">
								<label for="syllabusCertificate_grade_exam_image">Gambar Mark Scheme :</label><div id="syllabusCertificate_grade_exam_image_box"><input type="file" style="margin-bottom: 15px" name="syllabusCertificate_grade_exam_image" id="syllabusCertificate_grade_exam_image" class="form-control-file add-image" onchange="readURL(this,'imgCertificateExamSyllabusCertificate');"></div><br>
								<center><img id="imgCertificateExamSyllabusCertificate" src="" ></center>

							</div><hr><br>
						<!-- <div class="form-group">
							<label for="syllabusCertificate_file">Syllabus File :</label><input type="file" style="margin-bottom: 15px" name="syllabusCertificate_file" id="syllabusCertificate_file" class="form-control-file"><br>


						</div> -->
						<br>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
						<button type="button" class="btn btn-primary" onclick="AddRecordSyllabusCertificate()">Submit</button>
					</div>
				</form>
			</div>
		</div>
	</div>


	<script type="text/javascript">




	</script>

	<script type="text/javascript">
		$(document).ready(function()
		{
			$('#tbodySyllabusCertificate').sortable({
				update: function(event, ui){

					$(this).children().each(function(index){
						if($(this).attr('data-position') != (index+1)) {
							$(this).attr('data-position', (index+1)).addClass('updated');

						}
					});
					saveNewPositionsSyllabusCertificate();
					// saveNewPositionsInstrument();
				}
			}); 
			$(".add-image").filestyle({text: 'Unggah Gambar'});
			$(".update-image").filestyle({text: 'Ubah Gambar'});
		}); 

		function saveNewPositionsSyllabusCertificate(){
			var table_name = 'syllabusCertificate';
			var column_id = 'syllabusCertificate_id';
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
