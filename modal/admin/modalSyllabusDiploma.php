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
	<div class="modal fade" id="view_modal_syllabusDiploma" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Syllabus Diploma</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewSyllabusDiploma">
					<div class="modal-body">
						<div class="form-group">
							<label>Level :</label>
							<label name="view_syllabusDiploma_level_diploma" id="view_syllabusDiploma_level_diploma" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Genre :</label>
							<label name="view_syllabusDiploma_genre_name" id="view_syllabusDiploma_genre_name" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Instrumen :</label>
							<label name="view_syllabusDiploma_instrument_name" id="view_syllabusDiploma_instrument_name" class="form-control"></label>
						</div>
						
						
						<div class="form-group">
							<label>Judul Silabus :</label>
							<label name="view_syllabusDiploma_title" id="view_syllabusDiploma_title" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Sub-Judul Silabus :</label>
							<label name="view_syllabusDiploma_sub_title" id="view_syllabusDiploma_sub_title" class="form-control"></label>
						</div>

						<br><hr><br>
						<div class="form-group">
							<label for="view_syllabusDiploma_image">Gambar Silabus :</label><br>
							<center><img id="view_syllabusDiploma_image_img" src="" ></center>
							<textarea readonly  name="view_syllabusDiploma_image" id="view_syllabusDiploma_image" rows="2" class="form-control"></textarea>
						</div>
						<br><hr><br>
						<div class="form-group">
							<label for="view_syllabusDiploma_grade_exam_image">Gambar Mark Scheme :</label><br>
							<center><img id="view_syllabusDiploma_grade_exam_image_img" src="" ></center>
							<textarea readonly name="view_syllabusDiploma_grade_exam_image" id="view_syllabusDiploma_grade_exam_image" rows="2" class="form-control"></textarea>
						</div>
						<br><hr><br>
						
						<!-- PERFOM -->
						<hr class="my-5" style="background-color: #e5e5e5; height: 3px;">
						<div class="form-group">
							<!-- <input type="checkbox" value="" disabled id="view_syllabusDiploma_detail_1"> -->
							<h5><label id="view_syllabusDiploma_detail_1_title" for="view_syllabusDiploma_detail_1">Performance Diploma</label></h5>
						</div>
						<div id="view_syllabusDiploma_detail_1_detail">
							<div class="form-group">
								<label for="view_syllabusDiploma_detail_1_info">Info :</label>
								<textarea disabled name="view_syllabusDiploma_detail_1_info" id="view_syllabusDiploma_detail_1_info" rows="7" style="resize: none;" class="form-control"></textarea>
							</div>
							<div class="my-4"></div>
							<h5>Silabus</h5>
							<div style="background-color: #e9ebf0; padding: 25px 25px 25px 25px;">
				
								<div class="form-group">
									<label for="view_syllabusDiploma_detail_1_button">Ada Tombol Download Silabus? :</label><br>
									<label name="view_syllabusDiploma_detail_1_button" id="view_syllabusDiploma_detail_1_button" class="form-control"></label>
								</div>
								<div class="form-group" id="view_syllabusDiploma_detail_1_button_toggle" style="display: none;">
									<label>Caption pada Tombol :</label>
									<label id="view_syllabusDiploma_detail_1_button_title" class="form-control"></label>

									<label>Warna Tombol :</label>
									<div class="form-row">
										<div class="col-2">
											<input disabled class="form-control" type="color" id="view_syllabusDiploma_detail_1_button_background_color_picker"> 
										</div>
										<div class="col">
											<label name="view_syllabusDiploma_detail_1_button_background_color" id="view_syllabusDiploma_detail_1_button_background_color" class="form-control"></label>
										</div>							
									</div>
									<label>Warna Text Tombol :</label>
									<div class="form-row">
										<div class="col-2">
											<input disabled class="form-control" type="color" id="view_syllabusDiploma_detail_1_button_font_color_picker"> 
										</div>
										<div class="col">
											<label name="view_syllabusDiploma_detail_1_button_font_color" id="view_syllabusDiploma_detail_1_button_font_color" class="form-control"></label>
										</div>							
									</div>
									<label for="view_syllabusDiploma_detail_1_file">File Silabus :</label><br>
                  <textarea readonly name="view_syllabusDiploma_detail_1_file" id="view_syllabusDiploma_detail_1_file" rows="2" class="form-control"></textarea>                     
								</div>
							</div>
							
							<div class="my-4"></div>
							
							<!-- PERFORM DIGITAL SYLLABUS -->
							<h5>Silabus Digital</h5>
							<div style="background-color: #e9ebf0; padding: 25px 25px 25px 25px;">
								<div class="form-group">
									<label for="view_syllabusDiploma_digital_detail_1_button">Ada Tombol Download Silabus Digital? :</label><br>
									<label name="view_syllabusDiploma_digital_detail_1_button" id="view_syllabusDiploma_digital_detail_1_button" class="form-control"></label>
								</div>
								<div class="form-group" id="view_syllabusDiploma_digital_detail_1_button_toggle" style="display: none;">
									<label>Caption pada Tombol :</label>
									<label id="view_syllabusDiploma_digital_detail_1_button_title" class="form-control"></label>

									<label>Warna Tombol :</label>
									<div class="form-row">
										<div class="col-2">
											<input disabled class="form-control" type="color" id="view_syllabusDiploma_digital_detail_1_button_background_color_picker"> 
										</div>
										<div class="col">
											<label name="view_syllabusDiploma_digital_detail_1_button_background_color" id="view_syllabusDiploma_digital_detail_1_button_background_color" class="form-control"></label>
										</div>							
									</div>
									<label>Warna Text Tombol :</label>
									<div class="form-row">
										<div class="col-2">
											<input disabled class="form-control" type="color" id="view_syllabusDiploma_digital_detail_1_button_font_color_picker"> 
										</div>
										<div class="col">
											<label name="view_syllabusDiploma_digital_detail_1_button_font_color" id="view_syllabusDiploma_digital_detail_1_button_font_color" class="form-control"></label>
										</div>							
									</div>
									<label for="view_syllabusDiploma_digital_detail_1_file">File Silabus Digital :</label><br>
                  <textarea readonly name="view_syllabusDiploma_digital_detail_1_file" id="view_syllabusDiploma_digital_detail_1_file" rows="2" class="form-control"></textarea>
								</div>
							</div>
						</div>

						<!-- TEACHING -->
						<hr class="my-5" style="background-color: #e5e5e5; height: 3px;">
						<div class="form-group">
							<!-- <input type="checkbox" value="" disabled id="view_syllabusDiploma_detail_2"> -->
							<h5><label id="view_syllabusDiploma_detail_2_title" for="view_syllabusDiploma_detail_2">Teaching Diploma</label></h5>
						</div>

						<div id="view_syllabusDiploma_detail_2_detail">
							<div class="form-group">
								<label for="view_syllabusDiploma_detail_2_info">Info :</label>
								<textarea disabled name="view_syllabusDiploma_detail_2_info" id="view_syllabusDiploma_detail_2_info" rows="7" style="resize: none;" class="form-control"></textarea>
							</div>
							
							<div class="my-4"></div>
							<h5>Silabus</h5>
							<div style="background-color: #e9ebf0; padding: 25px 25px 25px 25px;">
								<div class="form-group">
									<label for="view_syllabusDiploma_detail_2_button">Ada Tombol Download? :</label><br>
									<label name="view_syllabusDiploma_detail_2_button" id="view_syllabusDiploma_detail_2_button" class="form-control"></label>
								</div>
								<div class="form-group" id="view_syllabusDiploma_detail_2_button_toggle" style="display: none;">
									<label>Caption pada Tombol :</label>
									<label id="view_syllabusDiploma_detail_2_button_title" class="form-control"></label>

									<label>Warna Tombol :</label>
									<div class="form-row">
										<div class="col-2">
											<input disabled class="form-control" type="color" id="view_syllabusDiploma_detail_2_button_background_color_picker"> 
										</div>
										<div class="col">
											<label name="view_syllabusDiploma_detail_2_button_background_color" id="view_syllabusDiploma_detail_2_button_background_color" class="form-control"></label>
										</div>							
									</div>


									<label>Warna Text Tombol :</label>
									<div class="form-row">
										<div class="col-2">
											<input disabled class="form-control" type="color" id="view_syllabusDiploma_detail_2_button_font_color_picker"> 
										</div>
										<div class="col">
											<label name="view_syllabusDiploma_detail_2_button_font_color" id="view_syllabusDiploma_detail_2_button_font_color" class="form-control"></label>
										</div>							
									</div>

									<label for="view_syllabusDiploma_detail_2_file">File Silabus :</label><br>
                  <textarea readonly name="view_syllabusDiploma_detail_2_file" id="view_syllabusDiploma_detail_2_file" rows="2" class="form-control"></textarea>
								</div>
							</div>
						</div>	

						<!-- THEORY -->
						<hr class="my-5" style="background-color: #e5e5e5; height: 3px;">
						<div class="form-group">
							<!-- <input type="checkbox" value=""  disabled id="view_syllabusDiploma_detail_3"> -->
							<h5><label id="view_syllabusDiploma_detail_3_title" for="view_syllabusDiploma_detail_3">Theory & Composition Diploma</label></h5>
						</div>
						<div id="view_syllabusDiploma_detail_3_detail">
							<div class="form-group">
								<label for="view_syllabusDiploma_detail_3_info">Info :</label>
								<textarea disabled name="view_syllabusDiploma_detail_3_info" id="view_syllabusDiploma_detail_3_info" rows="7" style="resize: none;" class="form-control"></textarea>
							</div>
							
							<div class="my-4">
							<h5>Silabus</h5>
							<div style="background-color: #e9ebf0; padding: 25px 25px 25px 25px;">
							
							<div class="form-group">
								<label for="view_syllabusDiploma_detail_3_button">Ada Tombol Download? :</label><br>
								<label name="view_syllabusDiploma_detail_3_button" id="view_syllabusDiploma_detail_3_button" class="form-control"></label>
							</div>
								<div class="form-group" id="view_syllabusDiploma_detail_3_button_toggle" style="display: none;">
									<label>Caption pada Tombol :</label>
									<label id="view_syllabusDiploma_detail_3_button_title" class="form-control"></label>

									<label>Warna Tombol :</label>
									<div class="form-row">
										<div class="col-2">
											<input disabled class="form-control" type="color" id="view_syllabusDiploma_detail_3_button_background_color_picker"> 
										</div>
										<div class="col">
											<label name="view_syllabusDiploma_detail_3_button_background_color" id="view_syllabusDiploma_detail_3_button_background_color" class="form-control"></label>
										</div>							
									</div>


									<label>Warna Text Tombol :</label>
									<div class="form-row">
										<div class="col-2">
											<input disabled class="form-control" type="color" id="view_syllabusDiploma_detail_3_button_font_color_picker"> 
										</div>
										<div class="col">
											<label name="view_syllabusDiploma_detail_3_button_font_color" id="view_syllabusDiploma_detail_3_button_font_color" class="form-control"></label>
										</div>							
									</div>
									
									<label for="view_syllabusDiploma_detail_3_file">File Silabus :</label><br>
                  <textarea readonly name="view_syllabusDiploma_detail_3_file" id="view_syllabusDiploma_detail_3_file" rows="2" class="form-control"></textarea>
								</div>
							</div>
						</div>	
						<hr class="my-5" style="background-color: #e5e5e5; height: 3px;">
						<div class="form-group">
							<label for="view_syllabusDiploma_user_create">User Create : </label>
							<label name="view_syllabusDiploma_user_create" id="view_syllabusDiploma_user_create" class="form-control">-</label>
						</div>
						<div class="form-group">
							<label for="view_syllabusDiploma_user_create_date">User Create Date : </label>
							<label name="view_syllabusDiploma_user_create_date" id="view_syllabusDiploma_user_create_date" class="form-control">-</label>
						</div>
						<div class="form-group">	
							<label for="view_syllabusDiploma_user_update">User Update : </label>
							<label name="view_syllabusDiploma_user_update" id="view_syllabusDiploma_user_update" class="form-control">-</label>
						</div>
						<div class="form-group">	
							<label for="view_syllabusDiploma_user_update_date">User Update Date : </label>
							<!-- <input type="text" disabled name="view_syllabusDiploma_user_update_date" id="view_syllabusDiploma_user_update_date" class="form-control" value="-"> -->
							<label name="view_syllabusDiploma_user_update_date" id="view_syllabusDiploma_user_update_date" class="form-control">-</label>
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
	<div class="modal fade" id="update_modal_syllabusDiploma" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Update Syllabus Diploma</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="POST" id="modalFormUpdateSyllabusDiploma">
					<div class="modal-body">
						<div class="form-group">
							<div class="form-group">
								<label for="update_syllabusDiploma_level_diploma">Level : </label>
								<input type="text" name="update_syllabusDiploma_level_diploma" id="update_syllabusDiploma_level_diploma" class="form-control" readonly></input>
							</div>
<!-- 							<label for="update_syllabusDiploma_level_diploma">Level : </label>
							<select disabled class="form-control" name="update_syllabusDiploma_level_diploma" id="update_syllabusDiploma_level_diploma">
								<?php 
								$sql = "select exam_id, exam_name from exam where exam_category = 'diploma'";
								$result = mysqli_query($dbconn,$sql);
								$resultCheck = mysqli_num_rows($result);

								if($resultCheck>0){
									while($row = mysqli_fetch_assoc($result)){ ?>
										<option value="<?php echo $row["exam_id"]; ?>"><?php echo $row["exam_name"]; ?> </option>
										<?php  
									}
								}
								?>
							</select>  -->
						</div>
						<div class="form-group">
							<label>Genre :</label>
							<input type="text" name="update_syllabusDiploma_genre_name" id="update_syllabusDiploma_genre_name" class="form-control" readonly></input>
						</div>
						<div class="form-group">
							<label>Instrumen :</label>
							<input type="text" name="update_syllabusDiploma_instrument_name" id="update_syllabusDiploma_instrument_name" class="form-control" readonly></input>
						</div>
						<div class="form-group">
							<label for="update_syllabusDiploma_title">Judul Silabus :</label>
							<input type="text" name="update_syllabusDiploma_title" id="update_syllabusDiploma_title" placeholder="Masukkan judul silabus" maxlength="150" required class="form-control">
						</div>
						<div class="form-group">
							<label for="update_syllabusDiploma_sub_title">Sub-Judul Silabus :</label>
							<input type="text" name="update_syllabusDiploma_sub_title" id="update_syllabusDiploma_sub_title" placeholder="Masukkan sub judul silabus" maxlength="150" required class="form-control">
						</div>
						<br><br>
						<div class="form-group">
							<label for="update_syllabusDiploma_image">Gambar Silabus :</label>
							<input type="file" style="margin-bottom: 15px" name="update_syllabusDiploma_image" id="update_syllabusDiploma_image" class="form-control-file update-image" onchange="readURL(this,'update_syllabusDiploma_image_img');"> 
							<br>
							<label  for="current_syllabusDiploma_image">Gambar yang digunakan saat ini :</label>
							<textarea readonly name="current_syllabusDiploma_image" id="current_syllabusDiploma_image"  style="resize: vertical;" rows="2" class="form-control"></textarea>
							<textarea hidden readonly name="current_syllabusDiploma_image2" id="current_syllabusDiploma_image2" rows="1" style="resize: vertical;" class="form-control"></textarea>	
							<center><img id="update_syllabusDiploma_image_img" src="" ></center>
							

							<div class="float-right">
								<button class="btn btn-danger" onclick=" clearInput2('update_syllabusDiploma_image_img','current_syllabusDiploma_image','update_syllabusDiploma_image');return false;">Hapus gambar</button>
								<!-- <button class="btn btn-warning"  onclick="document.getElementById('update_syllabusDiploma_image').click();return false;">Ubah gambar</button>  -->
							</div>
							<br><br>
						</div>
						<br><hr><br>
						<div class="form-group">
							<label for="update_syllabusDiploma_grade_exam_image">Gambar Mark Scheme :</label>
							<input type="file" style="margin-bottom: 15px" name="update_syllabusDiploma_grade_exam_image" id="update_syllabusDiploma_grade_exam_image" class="form-control-file update-image" onchange="readURL(this,'update_syllabusDiploma_grade_exam_image_img');">
							<br>
							<label for="current_syllabusDiploma_grade_exam_image">Gambar yang digunakan saat ini :</label>
							<textarea readonly name="current_syllabusDiploma_grade_exam_image" id="current_syllabusDiploma_grade_exam_image" rows="2" class="form-control"></textarea>
							<textarea hidden readonly name="current_syllabusDiploma_grade_exam_image2" id="current_syllabusDiploma_grade_exam_image2" rows="1" style="resize: vertical;" class="form-control"></textarea>	
							<center><img id="update_syllabusDiploma_grade_exam_image_img" src="" ></center>
							
							<div class="float-right" style="margin : 25px 0px;"> 
								<button class="btn btn-danger" onclick=" clearInput2('update_syllabusDiploma_grade_exam_image_img','current_syllabusDiploma_grade_exam_image','update_syllabusDiploma_grade_exam_image');return false;">Hapus gambar</button> 
								<!-- <button class="btn btn-warning"  onclick="document.getElementById('update_syllabusDiploma_grade_exam_image').click();return false;">Ubah gambar</button>  -->
							 </div> 
							<br><br>
						</div>
						<!-- <br><br> -->


						<!-- PERFOM -->
						<hr class="my-5" style="background-color: #e5e5e5; height: 3px;">
						<div class="form-group">
							<!-- <input type="checkbox" value="" disabled id="update_syllabusDiploma_detail_1"> -->
							<h5><label id="update_syllabusDiploma_detail_1_title" for="update_syllabusDiploma_detail_1">Performance Diploma</label></h5>
						</div>
						<div id="update_syllabusDiploma_detail_1_detail">
							<div class="form-group">
								<label for="update_syllabusDiploma_detail_1_info">Info :</label>
								<textarea maxlength="500" name="update_syllabusDiploma_detail_1_info" id="update_syllabusDiploma_detail_1_info" rows="7" style="resize: none;"  class="form-control"></textarea>
							</div>
							
							<div class="my-4"></div>
							<h5>Silabus</h5>
							<div id="update_syllabusDiploma_detail_1_button_box" style="background-color: #e9ebf0; padding: 25px 25px 25px 25px;">
								<div class="form-group">
									<label for="update_syllabusDiploma_detail_1_button">Ada tombol download silabus ? :</label>
									<select class="form-control" name="update_syllabusDiploma_detail_1_button" id="update_syllabusDiploma_detail_1_button">
										<option value = "0">False</option>
										<option value = "1">True</option>
									</select>
								</div>

								<div class="form-group" id="update_syllabusDiploma_detail_1_button_toggle" style="display: none;">
									<div class="form-group">
										<label for="update_syllabusDiploma_detail_1_button_title">Caption pada Tombol :</label>
										<input type="text" maxlength="150"  name="update_syllabusDiploma_detail_1_button_title" id="update_syllabusDiploma_detail_1_button_title" class="form-control">
									</div>
									<div class="form-group">
										<label for="update_syllabusDiploma_detail_1_button_background_color">Warna Tombol :</label>
										<small class="text-muted">(Pick a color or input a hex color)</small>
										<div class="form-row">
											<div class="col-2">
												<input class="form-control " type="color" id="update_syllabusDiploma_detail_1_button_background_color_picker"value="#000000" onchange="readColor(this,'update_syllabusDiploma_detail_1_button_background_color');"> 
											</div>
											<div class="col">
												<input class="form-control color-input" type="text" name="update_syllabusDiploma_detail_1_button_background_color" id="update_syllabusDiploma_detail_1_button_background_color" placeholder="#" maxlength="25" required onchange="readColor(this,'update_syllabusDiploma_detail_1_button_background_color_picker');">
											</div>
										</div>
									</div>

									<div class="form-group">
										<label for="update_syllabusDiploma_detail_1_font_button_color">Warna Text Tombol :</label>
										<small class="text-muted">(Pick a color or input a hex color)</small>
										<div class="form-row">
											<div class="col-2">
												<input class="form-control" type="color" id="update_syllabusDiploma_detail_1_button_font_color_picker"value="#000000" onchange="readColor(this,'update_syllabusDiploma_detail_1_button_font_color');"> 
											</div>
											<div class="col">
												<input class="form-control color-input" type="text" name="update_syllabusDiploma_detail_1_button_font_color" id="update_syllabusDiploma_detail_1_button_font_color" placeholder="#" maxlength="25" required onchange="readColor(this,'update_syllabusDiploma_detail_1_button_font_color_picker');">
											</div>
										</div>
									</div>
									<div class="form-group">
										<label for="update_syllabusDiploma_detail_1_file">File Silabus :</label>
										<select class="form-control file-select" name="update_syllabusDiploma_detail_1_file" id="update_syllabusDiploma_detail_1_file">
											<option hidden value = "">-- Pilih FILE --</option>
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
								</div>
							</div>
							<!-- PERFORM DIGITAL SYLLABUS -->
							<div class="my-4"></div>
							<h5>Silabus Digital</h5>
							<div id="update_syllabusDiploma_digital_detail_1_button_box" style="background-color: #e9ebf0; padding: 25px 25px 25px 25px;">
								<div class="form-group">
									<label for="update_syllabusDiploma_digital_detail_1_button">Ada tombol download silabus digital ? :</label>
									<select class="form-control" name="update_syllabusDiploma_digital_detail_1_button" id="update_syllabusDiploma_digital_detail_1_button">
										<option value = "0">False</option>
										<option value = "1">True</option>
									</select>
								</div>

								<div class="form-group" id="update_syllabusDiploma_digital_detail_1_button_toggle" style="display: none;">
									<div class="form-group">
										<label for="update_syllabusDiploma_digital_detail_1_button_title">Caption pada Tombol :</label>
										<input type="text" maxlength="150"  name="update_syllabusDiploma_digital_detail_1_button_title" id="update_syllabusDiploma_digital_detail_1_button_title" class="form-control">
									</div>
									<div class="form-group">
										<label for="update_syllabusDiploma_digital_detail_1_button_background_color">Warna Tombol :</label>
										<small class="text-muted">(Pick a color or input a hex color)</small>
										<div class="form-row">
											<div class="col-2">
												<input class="form-control " type="color" id="update_syllabusDiploma_digital_detail_1_button_background_color_picker"value="#000000" onchange="readColor(this,'update_syllabusDiploma_digital_detail_1_button_background_color');"> 
											</div>
											<div class="col">
												<input class="form-control color-input" type="text" name="update_syllabusDiploma_digital_detail_1_button_background_color" id="update_syllabusDiploma_digital_detail_1_button_background_color" placeholder="#" maxlength="25" required onchange="readColor(this,'update_syllabusDiploma_digital_detail_1_button_background_color_picker');">
											</div>
										</div>
									</div>

									<div class="form-group">
										<label for="update_syllabusDiploma_digital_detail_1_font_button_color">Warna Text Tombol :</label>
										<small class="text-muted">(Pick a color or input a hex color)</small>
										<div class="form-row">
											<div class="col-2">
												<input class="form-control" type="color" id="update_syllabusDiploma_digital_detail_1_button_font_color_picker"value="#000000" onchange="readColor(this,'update_syllabusDiploma_digital_detail_1_button_font_color');"> 
											</div>
											<div class="col">
												<input class="form-control color-input" type="text" name="update_syllabusDiploma_digital_detail_1_button_font_color" id="update_syllabusDiploma_digital_detail_1_button_font_color" placeholder="#" maxlength="25" required onchange="readColor(this,'update_syllabusDiploma_digital_detail_1_button_font_color_picker');">
											</div>
										</div>
									</div>
									<div class="form-group">
										<label for="update_syllabusDiploma_digital_detail_1_file">File Silabus Digital :</label>
										<select class="form-control file-select" name="update_syllabusDiploma_digital_detail_1_file" id="update_syllabusDiploma_digital_detail_1_file">
											<option hidden value = "">-- Pilih FILE --</option>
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
									<!-- <label for="current_syllabusDiploma_detail_1_file">Current File Silabus :</label>
										<label name="current_syllabusDiploma_detail_1_file" id="current_syllabusDiploma_detail_1_file" class="form-control"></label> -->
									</div>
								</div>
							</div>
						</div>
						
						<!-- TEACHING -->
						<hr class="my-5" style="background-color: #e5e5e5; height: 3px;">
						<div class="form-group">
							<!-- <input type="checkbox" value="" disabled id="update_syllabusDiploma_detail_2"> -->
							<h5><label id="update_syllabusDiploma_detail_2_title" for="update_syllabusDiploma_detail_2">Teaching Diploma</label></h5>
						</div>
						<div id="update_syllabusDiploma_detail_2_detail">
							<div class="form-group">
								<label for="update_syllabusDiploma_detail_2_info">Info :</label>
								<textarea maxlength="500" name="update_syllabusDiploma_detail_2_info" id="update_syllabusDiploma_detail_2_info" rows="7" style="resize: none;" class="form-control"></textarea>
							</div>
							
							<div class="my-4"></div>
							<h5>Silabus</h5>
							<div id="update_syllabusDiploma_detail_2_button_box" style="background-color: #e9ebf0; padding: 25px 25px 25px 25px;">
								<div class="form-group">
									<label for="update_syllabusDiploma_detail_2_button">Ada tombol download silabus ? :</label>
									<select class="form-control" name="update_syllabusDiploma_detail_2_button" id="update_syllabusDiploma_detail_2_button">
										<option value = "0">False</option>
										<option value = "1">True</option>
									</select>
								</div>

								<div class="form-group" id="update_syllabusDiploma_detail_2_button_toggle" style="display: none;">
									<div class="form-group">
										<label for="update_syllabusDiploma_detail_2_button_title">Caption pada Tombol :</label>
										<input type="text" maxlength="150"  name="update_syllabusDiploma_detail_2_button_title" id="update_syllabusDiploma_detail_2_button_title" class="form-control">
									</div>
									<div class="form-group">
										<label for="update_syllabusDiploma_detail_2_button_background_color">Warna Tombol :</label>
										<small class="text-muted">(Pick a color or input a hex color)</small>
										<div class="form-row">
											<div class="col-2">
												<input class="form-control " type="color" id="update_syllabusDiploma_detail_2_button_background_color_picker"value="#000000" onchange="readColor(this,'update_syllabusDiploma_detail_2_button_background_color');"> 
											</div>
											<div class="col">
												<input class="form-control color-input" type="text" name="update_syllabusDiploma_detail_2_button_background_color" id="update_syllabusDiploma_detail_2_button_background_color" placeholder="#" maxlength="25" required onchange="readColor(this,'update_syllabusDiploma_detail_2_button_background_color_picker');">
											</div>
										</div>
									</div>

									<div class="form-group">
										<label for="update_syllabusDiploma_detail_2_font_button_color">Warna Text Tombol :</label>
										<small class="text-muted">(Pick a color or input a hex color)</small>
										<div class="form-row">
											<div class="col-2">
												<input class="form-control" type="color" id="update_syllabusDiploma_detail_2_button_font_color_picker"value="#000000" onchange="readColor(this,'update_syllabusDiploma_detail_2_button_font_color');"> 
											</div>
											<div class="col">
												<input class="form-control color-input" type="text" name="update_syllabusDiploma_detail_2_button_font_color" id="update_syllabusDiploma_detail_2_button_font_color" placeholder="#" maxlength="25" required onchange="readColor(this,'update_syllabusDiploma_detail_2_button_font_color_picker');">
											</div>
										</div>
									</div>
									<div class="form-group">
										<label for="update_syllabusDiploma_detail_2_file">File Silabus :</label>
										<select class="form-control file-select" name="update_syllabusDiploma_detail_2_file" id="update_syllabusDiploma_detail_2_file">
											<option hidden value = "">-- Pilih FILE --</option>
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
									<!-- <label for="current_syllabusDiploma_detail_2_file">Current File Silabus :</label>
										<label name="current_syllabusDiploma_detail_2_file" id="current_syllabusDiploma_detail_2_file" class="form-control"></label> -->
									</div><br>

								</div>
							</div>
						</div>

						<!-- THEORY -->
						<hr class="my-5" style="background-color: #e5e5e5; height: 3px;">
						<div class="form-group">
							<!-- <input type="checkbox" value="" disabled id="update_syllabusDiploma_detail_3"> -->
							<h5><label id="update_syllabusDiploma_detail_3_title" for="update_syllabusDiploma_detail_3">Theory Diploma</label></h5>
						</div>
						<div id="update_syllabusDiploma_detail_3_detail">
							<div class="form-group">
								<label for="update_syllabusDiploma_detail_3_info">Info :</label>
								<textarea maxlength="500" name="update_syllabusDiploma_detail_3_info" id="update_syllabusDiploma_detail_3_info" rows="7" style="resize: none;" class="form-control"></textarea>
							</div>
							
							<div class="my-4"></div>
							<h5>Silabus</h5>
							<div id="update_syllabusDiploma_detail_3_button_box" style="background-color: #e9ebf0; padding: 25px 25px 25px 25px;">
								<div class="form-group">
									<label for="update_syllabusDiploma_detail_3_button">Ada tombol download silabus? :</label>
									<select class="form-control" name="update_syllabusDiploma_detail_3_button" id="update_syllabusDiploma_detail_3_button">
										<option value = "0">False</option>
										<option value = "1">True</option>
									</select>
								</div>

								<div class="form-group" id="update_syllabusDiploma_detail_3_button_toggle" style="display: none;">
									<div class="form-group">
										<label for="update_syllabusDiploma_detail_3_button_title">Caption pada Tombol :</label>
										<input type="text" maxlength="150"  name="update_syllabusDiploma_detail_3_button_title" id="update_syllabusDiploma_detail_3_button_title" class="form-control">
									</div>
									<div class="form-group">
										<label for="update_syllabusDiploma_detail_3_button_background_color">Warna Tombol :</label>
										<small class="text-muted">(Pick a color or input a hex color)</small>
										<div class="form-row">
											<div class="col-2">
												<input class="form-control " type="color" id="update_syllabusDiploma_detail_3_button_background_color_picker"value="#000000" onchange="readColor(this,'update_syllabusDiploma_detail_3_button_background_color');"> 
											</div>
											<div class="col">
												<input class="form-control color-input" type="text" name="update_syllabusDiploma_detail_3_button_background_color" id="update_syllabusDiploma_detail_3_button_background_color" placeholder="#" maxlength="25" required onchange="readColor(this,'update_syllabusDiploma_detail_3_button_background_color_picker');">
											</div>
										</div>
									</div>

									<div class="form-group">
										<label for="update_syllabusDiploma_detail_3_font_button_color">Warna Text Tombol :</label>
										<small class="text-muted">(Pick a color or input a hex color)</small>
										<div class="form-row">
											<div class="col-2">
												<input class="form-control" type="color" id="update_syllabusDiploma_detail_3_button_font_color_picker"value="#000000" onchange="readColor(this,'update_syllabusDiploma_detail_3_button_font_color');"> 
											</div>
											<div class="col">
												<input class="form-control color-input" type="text" name="update_syllabusDiploma_detail_3_button_font_color" id="update_syllabusDiploma_detail_3_button_font_color" placeholder="#" maxlength="25" required onchange="readColor(this,'update_syllabusDiploma_detail_3_button_font_color_picker');">
											</div>
										</div>
									</div>
									<div class="form-group">
										<label for="update_syllabusDiploma_detail_3_file">File Silabus :</label>
										<!-- <input type="file" style="margin-bottom: 15px" name="update_syllabusDiploma_detail_3_file" id="update_syllabusDiploma_detail_3_file" class="form-control-file"><br> -->
										<select class="form-control file-select" name="update_syllabusDiploma_detail_3_file" id="update_syllabusDiploma_detail_3_file">
											<option hidden value = "">-- Pilih FILE --</option>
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
										<!-- <label for="current_syllabusDiploma_detail_3_file">Current File Silabus :</label> -->
										<!-- <label name="current_syllabusDiploma_detail_3_file" id="current_syllabusDiploma_detail_3_file" class="form-control"></label> -->
									</div><br>
								</div>
							</div>
						</div>

					<div class="form-group">
						<input type="hidden" name="update_syllabusDiploma_id" id="update_syllabusDiploma_id" class="form-control">
					</div>
				</form>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
					<button type="button" class="btn btn-primary" onclick="UpdateSyllabusDiplomaDetails(id)">Save Changes</button>
				</div>

			</div>
		</div>
	</div>
</div>

</div>


<!-- MODAL ADD -->
<div class="modal fade" id="add_modal_syllabusDiploma" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah Syllabus Diploma</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddSyllabusDiploma">
				<div class="modal-body">
					<div class="form-group">
						<div class="form-group">
							<label for="syllabusDiploma_level_diploma">Level :</label>
							<select class="form-control" name="syllabusDiploma_level_diploma" id="syllabusDiploma_level_diploma">
								<?php 
								$sql = "select exam_id, exam_name from exam where exam_category = 'diploma'";
								$result = mysqli_query($dbconn,$sql);
								$resultCheck = mysqli_num_rows($result);

								if($resultCheck>0){
									while($row = mysqli_fetch_assoc($result)){ ?>
										<option value="<?php echo $row["exam_id"]; ?>"><?php echo $row["exam_name"]; ?> </option>
										<?php  
									}
								}
								?>
							</select> 
						</div>
						<label for="syllabusDiploma_genre_name">Genre :</label>
						<select class="form-control genre-select" name="syllabusDiploma_genre_name" id="syllabusDiploma_genre_name">

						</select>
					</div>

					<div class="form-group">
						<label for="syllabusDiploma_instrument_name">Instrumen :</label>
						<select class="form-control dynamic-data" name="syllabusDiploma_instrument_name" id="syllabusDiploma_instrument_name">

						</select>
					</div>
					<div class="form-group">
						<label for="syllabusDiploma_title">Judul Silabus :</label>
						<input type="text" name="syllabusDiploma_title" id="syllabusDiploma_title" placeholder="Masukkan judul silabus" maxlength="150" required class="form-control">
					</div>
					<div class="form-group">
						<label for="syllabusDiploma_sub_title">Sub-Judul Silabus :</label>
						<input type="text" name="syllabusDiploma_sub_title" id="syllabusDiploma_sub_title" placeholder="Masukkan sub judul silabus" maxlength="150" required class="form-control">
					</div>
					<hr><br>
					<div class="form-group">
						<label for="syllabusDiploma_image">Gambar Silabus :</label><input type="file" style="margin-bottom: 15px" name="syllabusDiploma_image" id="syllabusDiploma_image" class="form-control-file add-image" onchange="readURL(this,'syllabusDiploma_image_img');"><br>
						<center><img id="syllabusDiploma_image_img" src="" ></center>


					</div><br>
					<div class="form-group">
						<label for="syllabusDiploma_grade_exam_image">Gambar Mark Scheme :</label><div id="syllabusDiploma_grade_exam_image_box"><input type="file" style="margin-bottom: 15px" name="syllabusDiploma_grade_exam_image" id="syllabusDiploma_grade_exam_image" class="form-control-file add-image" onchange="readURL(this,'syllabusDiploma_grade_exam_image_img');"></div><br>
						<center><img id="syllabusDiploma_grade_exam_image_img" src="" ></center>

					</div><hr><br>

					<!-- PERFOM -->
					<hr class="my-5" style="background-color: #e5e5e5; height: 3px;">
					<div class="form-group">
						<!-- <input type="checkbox" value="" disabled id="syllabusDiploma_detail_1"> -->
						<h5><label id="syllabusDiploma_detail_1_title" for="syllabusDiploma_detail_1">Performance Diploma</label></h5>
					</div>
					<div id="syllabusDiploma_detail_1_detail">
						<div class="form-group">
							<label for="syllabusDiploma_detail_1_info">Info :</label>
							<textarea maxlength="500" name="syllabusDiploma_detail_1_info" id="syllabusDiploma_detail_1_info" rows="7" style="resize: none;" class="form-control"></textarea>
						</div>
						
						<div class="my-4"></div>
						<h5>Silabus</h5>
						<div id="syllabusDiploma_detail_1_button_box" style="background-color: #e9ebf0; padding: 25px 25px 25px 25px;">
							<div class="form-group">
								<label for="syllabusDiploma_detail_1_button">Ada tombol download silabus ? :</label>
								<select class="form-control" name="syllabusDiploma_detail_1_button" id="syllabusDiploma_detail_1_button">
									<option value = "0">False</option>
									<option value = "1">True</option>
								</select>
							</div>

							<div class="form-group" id="syllabusDiploma_detail_1_button_toggle" style="display: none;">
								<div class="form-group">
									<label for="syllabusDiploma_detail_1_button_title">Caption pada Tombol :</label>
									<input type="text" maxlength="150" name="syllabusDiploma_detail_1_button_title" id="syllabusDiploma_detail_1_button_title" class="form-control">
								</div>
								<div class="form-group">
									<label for="syllabusDiploma_detail_1_button_background_color">Warna Tombol :</label>
									<small class="text-muted">(Pick a color or input a hex color)</small>
									<div class="form-row">
										<div class="col-2">
											<input class="form-control " type="color" id="syllabusDiploma_detail_1_button_background_color_picker"value="#000000" onchange="readColor(this,'syllabusDiploma_detail_1_button_background_color');"> 
										</div>
										<div class="col">
											<input class="form-control color-input" type="text" name="syllabusDiploma_detail_1_button_background_color" id="syllabusDiploma_detail_1_button_background_color" placeholder="#" maxlength="25" required onchange="readColor(this,'syllabusDiploma_detail_1_button_background_color_picker');">
										</div>
									</div>
								</div>

								<div class="form-group">
									<label for="syllabusDiploma_detail_1_font_button_color">Warna Text Tombol :</label>
									<small class="text-muted">(Pick a color or input a hex color)</small>
									<div class="form-row">
										<div class="col-2">
											<input class="form-control" type="color" id="syllabusDiploma_detail_1_button_font_color_picker"value="#000000" onchange="readColor(this,'syllabusDiploma_detail_1_button_font_color');"> 
										</div>
										<div class="col">
											<input class="form-control color-input" type="text" name="syllabusDiploma_detail_1_button_font_color" id="syllabusDiploma_detail_1_button_font_color" placeholder="#" maxlength="25" required onchange="readColor(this,'syllabusDiploma_detail_1_button_font_color_picker');">
										</div>
									</div>
								</div>
								<div class="form-group">
									<label for="syllabusDiploma_detail_1_file">File Silabus :</label>
									<select class="form-control file-select" name="syllabusDiploma_detail_1_file" id="syllabusDiploma_detail_1_file">
										<option hidden value = "">-- Pilih FILE --</option>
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
								</div><br>
							</div>
						</div>

						<!-- PERFORM DIGITAL SYLLABUS -->
						<div class="my-4"></div>
						<h5>Silabus Digital</h5>
						<div id="syllabusDiploma_digital_detail_1_button_box" style="background-color: #e9ebf0; padding: 25px 25px 25px 25px;">
							<div class="form-group">
								<label for="syllabusDiploma_digital_detail_1_button">Ada tombol download silabus digital ? :</label>
								<select class="form-control" name="syllabusDiploma_digital_detail_1_button" id="syllabusDiploma_digital_detail_1_button">
									<option value = "0">False</option>
									<option value = "1">True</option>
								</select>
							</div>

							<div class="form-group" id="syllabusDiploma_digital_detail_1_button_toggle" style="display: none;">
								<div class="form-group">
									<label for="syllabusDiploma_digital_detail_1_button_title">Caption pada Tombol :</label>
									<input type="text" maxlength="150" name="syllabusDiploma_digital_detail_1_button_title" id="syllabusDiploma_digital_detail_1_button_title" class="form-control">
								</div>
								<div class="form-group">
									<label for="syllabusDiploma_digital_detail_1_button_background_color">Warna Tombol :</label>
									<small class="text-muted">(Pick a color or input a hex color)</small>
									<div class="form-row">
										<div class="col-2">
											<input class="form-control " type="color" id="syllabusDiploma_digital_detail_1_button_background_color_picker"value="#000000" onchange="readColor(this,'syllabusDiploma_digital_detail_1_button_background_color');"> 
										</div>
										<div class="col">
											<input class="form-control color-input" type="text" name="syllabusDiploma_digital_detail_1_button_background_color" id="syllabusDiploma_digital_detail_1_button_background_color" placeholder="#" maxlength="25" required onchange="readColor(this,'syllabusDiploma_digital_detail_1_button_background_color_picker');">
										</div>
									</div>
								</div>

								<div class="form-group">
									<label for="syllabusDiploma_digital_detail_1_font_button_color">Warna Text Tombol :</label>
									<small class="text-muted">(Pick a color or input a hex color)</small>
									<div class="form-row">
										<div class="col-2">
											<input class="form-control" type="color" id="syllabusDiploma_digital_detail_1_button_font_color_picker"value="#000000" onchange="readColor(this,'syllabusDiploma_digital_detail_1_button_font_color');"> 
										</div>
										<div class="col">
											<input class="form-control color-input" type="text" name="syllabusDiploma_digital_detail_1_button_font_color" id="syllabusDiploma_digital_detail_1_button_font_color" placeholder="#" maxlength="25" required onchange="readColor(this,'syllabusDiploma_digital_detail_1_button_font_color_picker');">
										</div>
									</div>
								</div>
								<div class="form-group">
									<label for="syllabusDiploma_digital_detail_1_file">File Silabus Digital :</label>
									<select class="form-control file-select" name="syllabusDiploma_digital_detail_1_file" id="syllabusDiploma_digital_detail_1_file">
										<option hidden value = "">-- Pilih FILE --</option>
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
								</div><br>
							</div>
						</div>
					</div>

					<!-- TEACHING -->
					<hr class="my-5" style="background-color: #e5e5e5; height: 3px;">
					<div class="form-group">
						<!-- <input type="checkbox" value="" disabled id="syllabusDiploma_detail_2"> -->
						<h5><label id="syllabusDiploma_detail_2_title" for="syllabusDiploma_detail_2">Teaching Diploma</label></h5>
					</div>
					<div id="syllabusDiploma_detail_2_detail">
						<div class="form-group">
							<label for="syllabusDiploma_detail_2_info">Info :</label>
							<textarea maxlength="500" name="syllabusDiploma_detail_2_info" id="syllabusDiploma_detail_2_info" rows="7" style="resize: none;" class="form-control"></textarea>
						</div>
						
						<div class="my-4"></div>
						<h5>Silabus</h5>
						<div id="syllabusDiploma_detail_2_button_box" style="background-color: #e9ebf0; padding: 25px 25px 25px 25px;">
							<div class="form-group">
								<label for="syllabusDiploma_detail_2_button">Ada tombol download silabus ? :</label>
								<select class="form-control" name="syllabusDiploma_detail_2_button" id="syllabusDiploma_detail_2_button">
									<option value = "0">False</option>
									<option value = "1">True</option>
								</select>
							</div>

							<div class="form-group" id="syllabusDiploma_detail_2_button_toggle" style="display: none;">
								<div class="form-group">
									<label for="syllabusDiploma_detail_2_button_title">Caption pada Tombol :</label>
									<input type="text" maxlength="150" name="syllabusDiploma_detail_2_button_title" id="syllabusDiploma_detail_2_button_title" class="form-control">
								</div>
								<div class="form-group">
									<label for="syllabusDiploma_detail_2_button_background_color">Warna Tombol :</label>
									<small class="text-muted">(Pick a color or input a hex color)</small>
									<div class="form-row">
										<div class="col-2">
											<input class="form-control " type="color" id="syllabusDiploma_detail_2_button_background_color_picker"value="#000000" onchange="readColor(this,'syllabusDiploma_detail_2_button_background_color');"> 
										</div>
										<div class="col">
											<input class="form-control color-input" type="text" name="syllabusDiploma_detail_2_button_background_color" id="syllabusDiploma_detail_2_button_background_color" placeholder="#" maxlength="25" required onchange="readColor(this,'syllabusDiploma_detail_2_button_background_color_picker');">
										</div>
									</div>
								</div>

								<div class="form-group">
									<label for="syllabusDiploma_detail_2_font_button_color">Warna Text Tombol :</label>
									<small class="text-muted">(Pick a color or input a hex color)</small>
									<div class="form-row">
										<div class="col-2">
											<input class="form-control" type="color" id="syllabusDiploma_detail_2_button_font_color_picker"value="#000000" onchange="readColor(this,'syllabusDiploma_detail_2_button_font_color');"> 
										</div>
										<div class="col">
											<input class="form-control color-input" type="text" name="syllabusDiploma_detail_2_button_font_color" id="syllabusDiploma_detail_2_button_font_color" placeholder="#" maxlength="25" required onchange="readColor(this,'syllabusDiploma_detail_2_button_font_color_picker');">
										</div>
									</div>
								</div>
								<div class="form-group">
									<label for="syllabusDiploma_detail_2_file">File Silabus :</label>
									<select class="form-control file-select" name="syllabusDiploma_detail_2_file" id="syllabusDiploma_detail_2_file">
										<option hidden value = "">-- Pilih FILE --</option>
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
								</div><br>
							</div>
						</div>
					</div>

					<!-- THEORY -->
					<hr class="my-5" style="background-color: #e5e5e5; height: 3px;">
					<div class="form-group">
						<!-- <input type="checkbox" value="" disabled id="syllabusDiploma_detail_3"> -->
						<h5><label id="syllabusDiploma_detail_3_title" for="syllabusDiploma_detail_3">Theory Diploma</label></h5>
					</div>
					<div id="syllabusDiploma_detail_3_detail">
						<div class="form-group">
							<label for="syllabusDiploma_detail_3_info">Info :</label>
							<textarea maxlength="500" name="syllabusDiploma_detail_3_info" id="syllabusDiploma_detail_3_info" rows="7" style="resize: none;" class="form-control"></textarea>
						</div>
						
						<div class="my-4"></div>
						<h5>Silabus</h5>
						<div id="syllabusDiploma_detail_3_button_box" style="background-color: #e9ebf0; padding: 25px 25px 25px 25px;">
							<div class="form-group">
								<label for="syllabusDiploma_detail_3_button">Ada tombol download silabus? :</label>
								<select class="form-control" name="syllabusDiploma_detail_3_button" id="syllabusDiploma_detail_3_button">
									<option value = "0">False</option>
									<option value = "1">True</option>
								</select>
							</div>

							<div class="form-group" id="syllabusDiploma_detail_3_button_toggle" style="display: none;">
								<div class="form-group">
									<label for="syllabusDiploma_detail_3_button_title">Caption pada Tombol :</label>
									<input type="text" maxlength="150" name="syllabusDiploma_detail_3_button_title" id="syllabusDiploma_detail_3_button_title" class="form-control">
								</div>
								<div class="form-group">
									<label for="syllabusDiploma_detail_3_button_background_color">Warna Tombol :</label>
									<small class="text-muted">(Pick a color or input a hex color)</small>
									<div class="form-row">
										<div class="col-2">
											<input class="form-control " type="color" id="syllabusDiploma_detail_3_button_background_color_picker"value="#000000" onchange="readColor(this,'syllabusDiploma_detail_3_button_background_color');"> 
										</div>
										<div class="col">
											<input class="form-control color-input" type="text" name="syllabusDiploma_detail_3_button_background_color" id="syllabusDiploma_detail_3_button_background_color" placeholder="#" maxlength="25" required onchange="readColor(this,'syllabusDiploma_detail_3_button_background_color_picker');">
										</div>
									</div>
								</div>

								<div class="form-group">
									<label for="syllabusDiploma_detail_3_font_button_color">Warna Text Tombol :</label>
									<small class="text-muted">(Pick a color or input a hex color)</small>
									<div class="form-row">
										<div class="col-2">
											<input class="form-control" type="color" id="syllabusDiploma_detail_3_button_font_color_picker"value="#000000" onchange="readColor(this,'syllabusDiploma_detail_3_button_font_color');"> 
										</div>
										<div class="col">
											<input class="form-control color-input" type="text" name="syllabusDiploma_detail_3_button_font_color" id="syllabusDiploma_detail_3_button_font_color" placeholder="#" maxlength="25" required onchange="readColor(this,'syllabusDiploma_detail_3_button_font_color_picker');">
										</div>
									</div>
								</div>
								<div class="form-group">
									<label for="syllabusDiploma_detail_3_file">File Silabus :</label>
									<!-- <input type="file" style="margin-bottom: 15px" name="syllabusDiploma_detail_1_file" id="syllabusDiploma_detail_1_file" class="form-control-file"><br>	 -->
									<select class="form-control file-select" name="syllabusDiploma_detail_3_file" id="syllabusDiploma_detail_3_file">
										<option hidden value = "">-- Pilih FILE --</option>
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
								</div><br>
							</div>
						</div>
					</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
					<button type="button" class="btn btn-primary" onclick="AddRecordSyllabusDiploma()">Submit</button>
				</div>
			</form>
		</div>
	</div>
</div>




<script type="text/javascript">

	$('.color-input').on('keydown keyup change',function(e){
		var val_color = $(this).val();
			// if(val_color.charAt(0) != '#')
			// {
			// 	var newVal = $(this).val().replace(/[^0-9a-f]/g,'');
			// 	$(this).val('#'+newVal);
			// }
			if((val_color.match(/#/g)||[]).length != 1)
			{
				var newVal = $(this).val().replace(/[^0-9a-f]/g,'');
				$(this).val('#'+newVal);
			}

		});

	$(document).ready(function()
	{
		$('#tbodySyllabusDiploma').sortable({
			update: function(event, ui){

				$(this).children().each(function(index){
					if($(this).attr('data-position') != (index+1)) {
						$(this).attr('data-position', (index+1)).addClass('updated');

					}
				});
				saveNewPositionsSyllabusDiploma();
				}
			}); 

		$(".add-image").filestyle({text: 'Unggah Gambar'});
		$(".update-image").filestyle({text: 'Ubah Gambar'});
	}); 

	function saveNewPositionsSyllabusDiploma(){
		var table_name = 'syllabusDiploma';
		var column_id = 'syllabusDiploma_id';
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
