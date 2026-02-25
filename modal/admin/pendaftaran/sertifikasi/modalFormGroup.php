<?php  
session_start();
include '../../../../function/query.php';
include '../../../../function/dbc.php';

// LOGIN CHECK
if( !isset($_SESSION["bypass"]))
{
	header("Location: ../../../../admin/login.php");
	exit;
}

$query_content_title = "SELECT content_name FROM content WHERE category = 'form_group'";
$content_title = query($query_content_title);

?>



<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_formGroup" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog modal-lg" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Data Form Group</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewFormGroup">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="p-2" style="background-color: lightgrey">
							<div class="form-group">
								<label>ID Pendaftaran :</label>
								<label name="view_formGroup_id" id="view_formGroup_id" class="form-control"></label>
							</div>
							<div class="form-group">
								<label>Tipe Ujian :</label>
								<label name="view_formGroup_exam_type" id="view_formGroup_exam_type" class="form-control"></label>
							</div>
							<div class="form-group">
								<label>Tanggal/Waktu Submit :</label>
								<label name="view_formGroup_submitted_time" id="view_formGroup_submitted_time" class="form-control"></label>
							</div>
							<hr>
							<div class="form-group">
								<label for="view_formGroup_payment_status">Status Pendaftaran: </label>
								<label name="view_formGroup_payment_status" id="view_formGroup_payment_status" class="form-control"></label>
							</div>
							<div class="form-group">
								<label for="view_formGroup_genre_form">Genre: </label>
								<label name="view_formGroup_genre_form" id="view_formGroup_genre_form" class="form-control"></label>
							</div>
						</div>
						<!-- A. RINCIAN PEMOHON -->
						<h5 class="modal-title mt-5"><?= $content_title[1]['content_name'] ?></h5>
						<hr>
						<div class="form-group">
							<label><?= $content_title[2]['content_name'] ?></label>
							<textarea disabled name="view_formGroup_applicant_name" id="view_formGroup_applicant_name" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label><?= $content_title[3]['content_name'] ?></label>
							<textarea disabled name="view_formGroup_applicant_address" id="view_formGroup_applicant_address" rows="2" cols="50" style="resize: vertical;" class="form-control"></textarea>
						</div>

						<div class="row">
							<div class="form-group col-sm-12 col-md-6 col-lg-6">
								<label><?= $content_title[4]['content_name'] ?></label>
								<textarea disabled name="view_formGroup_applicant_city" id="view_formGroup_applicant_city" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-sm-12 col-md-6 col-lg-6">
								<label><?= $content_title[5]['content_name'] ?></label>
								<textarea disabled name="view_formGroup_applicant_region" id="view_formGroup_applicant_region" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
						</div>
						<div class="row">
							<div class="form-group col-sm-12 col-md-6 col-lg-6">
								<label><?= $content_title[6]['content_name'] ?></label>
								<textarea disabled name="view_formGroup_applicant_postcode" id="view_formGroup_applicant_postcode" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-sm-12 col-md-6 col-lg-6">
								<label><?= $content_title[7]['content_name'] ?></label>
								<textarea disabled name="view_formGroup_applicant_country" id="view_formGroup_applicant_country" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
						</div>
						<div class="row">
							<div class="form-group col-sm-12 col-md-6 col-lg-6">
								<label><?= $content_title[8]['content_name'] ?></label>
								<textarea disabled name="view_formGroup_applicant_phone" id="view_formGroup_applicant_phone" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-sm-12 col-md-6 col-lg-6">
								<label><?= $content_title[9]['content_name'] ?></label>
								<textarea disabled name="view_formGroup_applicant_email" id="view_formGroup_applicant_email" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
						</div>
						<div class="row">
							<div class="form-group col-sm-12 col-md-6 col-lg-6">
								<label><?= $content_title[10]['content_name'] ?></label>
								<textarea disabled name="view_formGroup_centre_name" id="view_formGroup_centre_name" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-sm-12 col-md-6 col-lg-6">
								<label><?= $content_title[11]['content_name'] ?></label>
								<label name="view_formGroup_show_exam_centre_name_status" id="view_formGroup_show_exam_centre_name_status" class="form-control"></label>
							</div>
						</div>
						<div class="form-group">
							<label><?= $content_title[12]['content_name'] ?></label>
							<label name="view_formGroup_first_time_status" id="view_formGroup_first_time_status" class="form-control"></label>
						</div>

						<!-- B. TENTANG UJIAN -->
						<h5 class="modal-title mt-5"><?= $content_title[13]['content_name'] ?></h5>
						<hr>
						<div class="form-group">
							<label><?= $content_title[14]['content_name'] ?></label>
							<textarea disabled name="view_formGroup_exam_location" id="view_formGroup_exam_location" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label><?= $content_title[61]['content_name'] ?></label>
							<textarea disabled name="view_formGroup_preferred_date" id="view_formGroup_preferred_date" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label><?= $content_title[16]['content_name'] ?> <?= $content_title[17]['content_name'] ?></label>
							<label name="view_formGroup_agreement" id="view_formGroup_agreement" class="form-control"></label>
						</div>

						<!-- C. DETAIL GROUP -->
						<h5 class="modal-title mt-5"><?= $content_title[49]['content_name'] ?></h5>
						<hr>
						<div class="form-group">
							<label><?= $content_title[53]['content_name'] ?></label>
							<textarea disabled name="view_formGroup_group_name" id="view_formGroup_group_name" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<div class="row">
							<div class="form-group col-4 pr-1">
								<label><?= $content_title[30]['content_name'] ?></label>
								<textarea disabled name="view_formGroup_subject" id="view_formGroup_subject" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-2 pr-1 pl-0">
								<label><?= $content_title[50]['content_name'] ?></label>
								<textarea disabled name="view_formGroup_grade" id="view_formGroup_grade" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-3 pr-1 pl-0">
								<label><?= $content_title[51]['content_name'] ?></label>
								<textarea disabled name="view_formGroup_conductor" id="view_formGroup_conductor" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-3 pl-0">
								<label><?= $content_title[52]['content_name'] ?></label>
								<textarea disabled name="view_formGroup_accompanist" id="view_formGroup_accompanist" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
						</div>
						<div class="form-group">
							<label><?= $content_title[31]['content_name'] ?></label>
							<textarea disabled name="view_formGroup_grade_and_price" id="view_formGroup_grade_and_price" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
						</div>

						<!-- D. DETAIL PESERTA -->
						<h5 class="modal-title mt-5"><?= $content_title[23]['content_name'] ?></h5>
						<hr>
						<div class="form-group" id="view_candidate_list_formGroup"></div>
						
						
						<!-- E. PESERTA DENGAN KEBUTUHAN KHUSUS -->
						<h5 class="modal-title mt-5"><?= $content_title[18]['content_name'] ?></h5>
						<hr>
						<div class="row">
							<div class="form-group col-sm">
								<label><?= $content_title[19]['content_name'] ?></label>
								<textarea disabled name="view_formGroup_special_need_candidate_first_name" id="view_formGroup_special_need_candidate_first_name" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-sm">
								<label><?= $content_title[20]['content_name'] ?></label>
								<textarea disabled name="view_formGroup_special_need_candidate_middle_name" id="view_formGroup_special_need_candidate_middle_name" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-sm">
								<label><?= $content_title[40]['content_name'] ?></label>
								<textarea disabled name="view_formGroup_special_need_candidate_last_name" id="view_formGroup_special_need_candidate_last_name" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
						</div>
						<div class="row">
							<div class="form-group col-sm-12 col-md-6 col-lg-6">
								<label><?= $content_title[21]['content_name'] ?></label>
								<textarea disabled name="view_formGroup_special_need_info" id="view_formGroup_special_need_info" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-sm-12 col-md-6 col-lg-6">
								<label><?= $content_title[22]['content_name'] ?></label>
								<textarea disabled name="view_formGroup_special_need_requirement" id="view_formGroup_special_need_requirement" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
						</div>

					</div>
				</form>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				</div>
			</div>

		</div>
	</div>
</div>

<!-- MODAL VIEW RECEIPT-->
<div class="modals">
	<div class="modal fade" id="view_modal_formGroup_receipt" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog custom_modal_large" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
			<!-- 	<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Payment Summary</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div> -->
				<!-- MODAL BODY -->
				<!-- <form action="" method="" id="modalFormViewFormGroupReceipt"> -->
					<form action="../function/admin/pendaftaran/sertifikasi/form-group/getFormGroupReceiptPDF.php" name="modalFormViewFormGroupReceipt" id="modalFormViewFormGroupReceipt" method="POST" target="_blank">
						<div class="modal-body">
							<div class="mt-3"></div>
							<div class="row">
								<div class="col">
									<div class="form-group">
										<b class="text-muted">ID Pendaftaran :</b>
										<label name="view_formGroup_id_receipt" id="view_formGroup_id_receipt"></label>
									</div>
								</div>
								<div class="col">
									<div class="form-group">
										<b class="text-muted">Tanggal/Waktu Submit :</b>
										<label name="view_formGroup_submitted_time_receipt" id="view_formGroup_submitted_time_receipt" ></label>
									</div>
								</div>
							</div>
							<!-- <hr> -->
							<!-- <div class="mt-4"></div> -->
							<div class="row">
								<div class="col-sm">
									<hr>
									<h4 class="text-muted"><b>Payment Summary</b></h4>
									<div class="form-group mt-4">
										<b class="text-muted">Description :</b>
										Form Group Performance Certificate <i class="fas fa-angle-double-right"></i> Genre <label name="view_formGroup_genre_form_receipt" id="view_formGroup_genre_form_receipt" ></label>
									</div>

									<b class="text-muted">Uploaded Payment Proof :</b>
									<div class="form-group">
										<div class="form-group bg-light text-primary p-2">
											<a href='' target='_blank' id='view_formGroup_payment_proof_receipt_url'><u><h5 class="text-center" id="view_formGroup_payment_proof_receipt">-</h5></u></a>
										</div>
										<div class="form-group bg-secondary text-light p-2">
											<h1 class="text-center" id="view_formGroup_subtotal_receipt">-</h1>
										</div>
									</div>
								</div>
								<div class="col-sm">
									<hr>
									<h4 class="text-muted"><b>Transaction Summary</b></h4>
									<div class="p-2" id="view_candidate_list_formGroup_receipt" style="overflow-y:auto;overflow-x: hidden; height:250px">

									</div>

								</div>
							</div>




						</div>
					</form>
					<div class="modal-footer">
						<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
						<!-- <button type="button" class="btn btn-primary" data-dismiss="modal" onclick="GetFormGroupReceiptPDF();return false;"><i class="fa fa-download"></i> PDF</button> -->
						<a href="" class="btn btn-primary" id="btn_formGroup_download_pdf" download><i class="fa fa-download"></i> PDF</a>
					</div>
				</div>

			</div>
		</div>
	</div>



	<!-- MODAL - UPDATE -->
	<div class="modal fade" id="update_modal_formGroup" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog modal-lg" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Update Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="POST" id="modalFormUpdateFormGroup">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>ID Pendaftaran :</label>
							<input type="text" readonly name="update_formGroup_id" id="update_formGroup_id" maxlength="50" required class="form-control" >
						</div>
						<div class="form-group">
							<label>Tanggal/Waktu Submit :</label>
							<input type="text" readonly name="update_formGroup_submitted_time" id="update_formGroup_submitted_time" maxlength="50" required class="form-control" >
						</div>
						<hr>
						<div class="form-group">
							<label for="update_formGroup_payment_status">Status Pembayaran: </label>
							<select class="form-control" name="update_formGroup_payment_status" id="update_formGroup_payment_status">
								<option value = "" hidden> -- Status Pembayaran -- </option>
								<option value = "0">Belum Lunas</option>
								<option value = "1">Lunas</option>
							</select>
						</div>
						<div class="form-group">
							<label for="update_formGroup_genre_form">Genre: </label>
							<select class="form-control" name="update_formGroup_genre_form" id="update_formGroup_genre_form">
								<option value="" hidden>-- Pilih Genre --</option>
								<option value="classical">Classical</option>
								<option value="rock and pop">Rock Pop</option>
								<option value="theory">Theory</option>
							</select>
						</div>

						<hr class="mt-5">

						<!-- A. RINCIAN PEMOHON -->
						<h5 class="modal-title mt-5"><?= $content_title[1]['content_name'] ?></h5>
						<hr>
						<div class="form-group">
							<label for="update_formGroup_applicant_name"><?= $content_title[2]['content_name'] ?></label>
							<input type="text" name="update_formGroup_applicant_name" id="update_formGroup_applicant_name" placeholder="Masukkan nama pemohon" maxlength="50" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_formGroup_applicant_address"><?= $content_title[3]['content_name'] ?></label>
							<textarea name="update_formGroup_applicant_address" id="update_formGroup_applicant_address" rows="4" cols="50" placeholder="Masukkan alamat" maxlength="100" style="resize: none;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label for="update_formGroup_applicant_address"><?= $content_title[4]['content_name'] ?></label>
							<input name="update_formGroup_applicant_postcode" id="update_formGroup_applicant_postcode" placeholder="Masukkan kode pos" maxlength="25" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_formGroup_applicant_phone_day"><?= $content_title[5]['content_name'] ?></label>
							<input type="text" name="update_formGroup_applicant_phone_day" id="update_formGroup_applicant_phone_day" placeholder="Masukkan nomor telepon" maxlength="25" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_formGroup_applicant_phone_evening"><?= $content_title[6]['content_name'] ?></label>
							<input type="text" name="update_formGroup_applicant_phone_evening" id="update_formGroup_applicant_phone_evening" placeholder="Masukkan nomor telepon" maxlength="25" required class="form-control" >
						</div>
						<div class="form-group">
							<label for="update_formGroup_applicant_email"><?= $content_title[7]['content_name'] ?></label>
							<textarea name="update_formGroup_applicant_email" id="update_formGroup_applicant_email" rows="4" cols="50" placeholder="Masukkan alamat" maxlength="100" style="resize: none;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label for="update_formGroup_first_time_status"><?= $content_title[8]['content_name'] ?></label><br>
						<!-- <select class="form-control" name="update_formGroup_first_time_status" id="update_formGroup_first_time_status">
							<option value = "0">Belum Lunas</option>
							<option value = "1">Lunas</option>
						</select> -->
						<label class="radio-inline mr-5"><input type="radio" value="iya" name="update_formGroup_first_time_status">Iya</label>
						<label class="radio-inline mr-5"><input type="radio" value="tidak" name="update_formGroup_first_time_status">Tidak</label>
					</div>

					<!-- B. TENTANG UJIAN -->
					<h5 class="modal-title mt-5"><?= $content_title[9]['content_name'] ?></h5>
					<hr>
					<div class="form-group">
						<label for="update_formGroup_centre_name"><?= $content_title[11]['content_name'] ?></label>
						<input type="text" name="update_formGroup_centre_name" id="update_formGroup_centre_name" placeholder="Masukkan nama pusat" maxlength="50" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_formGroup_exam_date"><?= $content_title[12]['content_name'] ?></label>
						<input type="date" name="update_formGroup_exam_date" id="update_formGroup_exam_date" value="<?php echo date("Y-m-d"); ?>" class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_formGroup_exam_type"><?= $content_title[13]['content_name'] ?></label><br>
						<label class="radio-inline mr-5"><input type="radio" value="praktik" name="update_formGroup_exam_type">Praktik</label>
						<label class="radio-inline mr-5"><input type="radio" value="tertulis" name="update_formGroup_exam_type">Tertulis</label>
					</div>
					<div class="form-group">
						<label for="update_formGroup_unavailable_date"><?= $content_title[14]['content_name'] ?></label>
						<input type="date" name="update_formGroup_unavailable_date" id="update_formGroup_unavailable_date" value="<?php echo date("Y-m-d"); ?>" class="form-control" >
					</div>

					<!-- C. NAMA GURU ATAU SEKOLAH -->
					<h5 class="modal-title mt-5"><?= $content_title[15]['content_name'] ?></h5>
					<hr>
					<div class="form-group">
						<label for="update_formGroup_teacher_name"><?= $content_title[17]['content_name'] ?></label>
						<input type="text" name="update_formGroup_teacher_name" id="update_formGroup_teacher_name" placeholder="Masukkan nama guru" maxlength="100" class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_formGroup_teacher_qualification"><?= $content_title[18]['content_name'] ?></label>
						<input type="text" name="update_formGroup_teacher_qualification" id="update_formGroup_teacher_qualification" placeholder="Masukkan kualifikasi guru" maxlength="50" class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_formGroup_school_name"><?= $content_title[19]['content_name'] ?></label>
						<input type="text" name="update_formGroup_school_name" id="update_formGroup_school_name" placeholder="Masukkan nama sekolah" maxlength="100" class="form-control" >
					</div>

					<h5 class="modal-title mt-5"><?= $content_title[20]['content_name'] ?></h5>
					<hr>
					<div class="form-group">
						<label for="update_formGroup_total_fees"><?= $content_title[21]['content_name'] ?></label>
						<input type="number" name="update_formGroup_total_fees" id="update_formGroup_total_fees" onkeydown="javascript: return event.keyCode !== 69" placeholder="Masukkan total biaya" maxlength="15" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_formGroup_agreement_date"><?= $content_title[23]['content_name'] ?></label>
						<input type="date" name="update_formGroup_agreement_date" id="update_formGroup_agreement_date" class="form-control" >				
					</div>

					<h5 class="modal-title mt-5"><?= $content_title[24]['content_name'] ?></h5>
					<hr>
					<div class="form-group">
						<label for="update_formGroup_special_need_candidate_name"><?= $content_title[25]['content_name'] ?></label>
						<textarea name="update_formGroup_special_need_candidate_name" id="update_formGroup_special_need_candidate_name" rows="4" maxlength="10000" style="resize: none;" class="form-control"></textarea>
					</div>
					<div class="form-group">
						<label for="update_formGroup_special_need_info"><?= $content_title[26]['content_name'] ?></label>
						<textarea name="update_formGroup_special_need_info" id="update_formGroup_special_need_info" rows="4" maxlength="10000" style="resize: none;" class="form-control"></textarea>
					</div>
					<div class="form-group">
						<label for="update_formGroup_special_need_requirement"><?= $content_title[27]['content_name'] ?></label>
						<textarea name="update_formGroup_special_need_requirement" id="update_formGroup_special_need_requirement"  rows="4" maxlength="10000" style="resize: none;" class="form-control"></textarea>
					</div>
					<div class="form-group">
						<label for="update_formGroup_braille_certificate"><?= $content_title[28]['content_name'] ?></label><br>
						<label class="radio-inline mr-5"><input type="radio" value="iya" name="update_formGroup_braille_certificate">Iya</label>
						<label class="radio-inline mr-5"><input type="radio" value="tidak" name="update_formGroup_braille_certificate">Tidak</label>
					</div>

					<!-- CANDIDATE LIST -->
					<h5 class="modal-title mt-5"><?= $content_title[30]['content_name'] ?></h5>
					<hr>
					<div class="form-group" id="update_candidate_list_formGroup"></div>
					<div class="float-right" ><button type="button" class="btn" onclick="addNewCandidate(($('#update_formGroup_id').val()));"><i class="fas fa-plus"></i> Tambah Kandidat Peserta</button></div>
					<br><br>

				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
					<!-- <button type="submit" class="btn btn-primary" onclick="UpdateFormGroupDetails(id)">Save Changes</button> -->
					<button type="submit" class="btn btn-primary" onclick="UpdateFormGroupDetails();return false;">Save Changes</button>
				</div>
			</form>	
		</div>
	</div>
</div>
