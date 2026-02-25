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


$query_content_title = "SELECT content_name FROM content WHERE category = 'form_diploma'";
$content_title = query($query_content_title);

?>



<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_formDiploma" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog modal-lg" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Data Form Diploma</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewFormDiploma">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="p-2" style="background-color: lightgrey">
							<div class="form-group">
								<label>ID Pendaftaran :</label>
								<label name="view_formDiploma_id" id="view_formDiploma_id" class="form-control"></label>
							</div>
							<div class="form-group">
								<label>Tipe Ujian :</label>
								<label name="view_formDiploma_exam_type" id="view_formDiploma_exam_type" class="form-control"></label>
							</div>
							<div class="form-group">
								<label>Tanggal/Waktu Submit :</label>
								<label name="view_formDiploma_submitted_time" id="view_formDiploma_submitted_time" class="form-control"></label>
							</div>
							<hr>
							<div class="form-group">
								<label for="view_formDiploma_payment_status">Status Pendaftaran: </label>
								<label name="view_formDiploma_payment_status" id="view_formDiploma_payment_status" class="form-control"></label>
							</div>
							<div class="form-group">
								<label for="view_formDiploma_genre_form">Genre: </label>
								<label name="view_formDiploma_genre_form" id="view_formDiploma_genre_form" class="form-control"></label>
							</div>
						</div>
						<!-- A. RINCIAN PEMOHON -->
						<h5 class="modal-title mt-5"><?= $content_title[1]['content_name'] ?></h5>
						<hr>
						<div class="form-group">
							<label><?= $content_title[2]['content_name'] ?></label>
							<textarea disabled name="view_formDiploma_applicant_name" id="view_formDiploma_applicant_name" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label><?= $content_title[3]['content_name'] ?></label>
							<textarea disabled name="view_formDiploma_applicant_address" id="view_formDiploma_applicant_address" rows="2" cols="50" style="resize: vertical;" class="form-control"></textarea>
						</div>

						<div class="row">
							<div class="form-group col-sm-12 col-md-6 col-lg-6">
								<label><?= $content_title[4]['content_name'] ?></label>
								<textarea disabled name="view_formDiploma_applicant_city" id="view_formDiploma_applicant_city" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-sm-12 col-md-6 col-lg-6">
								<label><?= $content_title[5]['content_name'] ?></label>
								<textarea disabled name="view_formDiploma_applicant_region" id="view_formDiploma_applicant_region" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
						</div>
						<div class="row">
							<div class="form-group col-sm-12 col-md-6 col-lg-6">
								<label><?= $content_title[6]['content_name'] ?></label>
								<textarea disabled name="view_formDiploma_applicant_postcode" id="view_formDiploma_applicant_postcode" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-sm-12 col-md-6 col-lg-6">
								<label><?= $content_title[7]['content_name'] ?></label>
								<textarea disabled name="view_formDiploma_applicant_country" id="view_formDiploma_applicant_country" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
						</div>
						<div class="row">
							<div class="form-group col-sm-12 col-md-6 col-lg-6">
								<label><?= $content_title[8]['content_name'] ?></label>
								<textarea disabled name="view_formDiploma_applicant_phone" id="view_formDiploma_applicant_phone" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-sm-12 col-md-6 col-lg-6">
								<label><?= $content_title[9]['content_name'] ?></label>
								<textarea disabled name="view_formDiploma_applicant_email" id="view_formDiploma_applicant_email" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
						</div>
						<div class="row">
							<div class="form-group col-sm-12 col-md-6 col-lg-6">
								<label><?= $content_title[10]['content_name'] ?></label>
								<textarea disabled name="view_formDiploma_centre_name" id="view_formDiploma_centre_name" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-sm-12 col-md-6 col-lg-6">
								<label><?= $content_title[11]['content_name'] ?></label>
								<label name="view_formDiploma_show_exam_centre_name_status" id="view_formDiploma_show_exam_centre_name_status" class="form-control"></label>
							</div>
						</div>
						<div class="form-group">
							<label><?= $content_title[12]['content_name'] ?></label>
							<label name="view_formDiploma_first_time_status" id="view_formDiploma_first_time_status" class="form-control"></label>
						</div>

						<!-- B. DETAIL CALON PESERTA -->
						<h5 class="modal-title mt-5"><?= $content_title[32]['content_name'] ?></h5>
						<hr>
						<div class="row">
							<div class="form-group col-sm">
								<label><?= $content_title[24]['content_name'] ?></label>
								<textarea disabled name="view_formDiploma_candidate_first_name" id="view_formDiploma_candidate_first_name" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-sm">
								<label><?= $content_title[25]['content_name'] ?></label>
								<textarea disabled name="view_formDiploma_candidate_middle_name" id="view_formDiploma_candidate_middle_name" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-sm">
								<label><?= $content_title[26]['content_name'] ?></label>
								<textarea disabled name="view_formDiploma_candidate_last_name" id="view_formDiploma_candidate_last_name" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
						</div>
						<div class="row">
							<div class="form-group col-sm">
								<label><?= $content_title[27]['content_name'] ?></label>
								<textarea disabled name="view_formDiploma_candidate_birthdate" id="view_formDiploma_candidate_birthdate" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-sm">
								<label><?= $content_title[28]['content_name'] ?></label>
								<textarea disabled name="view_formDiploma_candidate_gender" id="view_formDiploma_candidate_gender" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-sm">
								<label><?= $content_title[29]['content_name'] ?></label>
								<textarea disabled name="view_formDiploma_candidate_email" id="view_formDiploma_candidate_email" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
						</div>

						<!-- C. UJIAN DIPLOMA YANG DIINGINKAN -->
						<h5 class="modal-title mt-5"><?= $content_title[41]['content_name'] ?></h5>
						<hr>
						<div class="form-group">
							<!-- <label><?= $content_title[3]['content_name'] ?></label> -->
							<textarea disabled name="view_formDiploma_diploma_exam" id="view_formDiploma_diploma_exam" rows="2" cols="50" style="resize: vertical;" class="form-control"></textarea>
						</div>

						<div class="row">
							<div class="form-group col-sm">
								<label><?= $content_title[42]['content_name'] ?></label>
								<textarea disabled name="view_formDiploma_candidate_subject" id="view_formDiploma_candidate_subject" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-sm">
								<label><?= $content_title[43]['content_name'] ?></label>
								<textarea disabled name="view_formDiploma_candidate_price" id="view_formDiploma_candidate_price" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>							
						</div>

						<!-- D. TENTANG UJIAN -->
						<h5 class="modal-title mt-5"><?= $content_title[13]['content_name'] ?></h5>
						<hr>
						<div class="form-group">
							<label><?= $content_title[14]['content_name'] ?></label>
							<textarea disabled name="view_formDiploma_exam_location" id="view_formDiploma_exam_location" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label><?= $content_title[70]['content_name'] ?></label>
							<textarea disabled name="view_formDiploma_preferred_date" id="view_formDiploma_preferred_date" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label><?= $content_title[16]['content_name'] ?></label>
							<label name="view_formDiploma_agreement" id="view_formDiploma_agreement" class="form-control"></label>
						</div>

						<!-- E. CALON DENGAN KEBUTUHAN KHUSUS -->
						<h5 class="modal-title mt-5"><?= $content_title[18]['content_name'] ?></h5>
						<hr>
						<div class="row">
							<div class="form-group col-sm">
								<label><?= $content_title[19]['content_name'] ?></label>
								<textarea disabled name="view_formDiploma_special_need_candidate_first_name" id="view_formDiploma_special_need_candidate_first_name" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-sm">
								<label><?= $content_title[20]['content_name'] ?></label>
								<textarea disabled name="view_formDiploma_special_need_candidate_middle_name" id="view_formDiploma_special_need_candidate_middle_name" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-sm">
								<label><?= $content_title[40]['content_name'] ?></label>
								<textarea disabled name="view_formDiploma_special_need_candidate_last_name" id="view_formDiploma_special_need_candidate_last_name" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
						</div>
						<div class="row">
							<div class="form-group col-sm-12 col-md-6 col-lg-6">
								<label><?= $content_title[21]['content_name'] ?></label>
								<textarea disabled name="view_formDiploma_special_need_info" id="view_formDiploma_special_need_info" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
							</div>
							<div class="form-group col-sm-12 col-md-6 col-lg-6">
								<label><?= $content_title[22]['content_name'] ?></label>
								<textarea disabled name="view_formDiploma_special_need_requirement" id="view_formDiploma_special_need_requirement" rows="1" cols="50" style="resize: vertical;" class="form-control"></textarea>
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
		<div class="modal fade" id="view_modal_formDiploma_receipt" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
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
				<!-- <form action="" method="" id="modalFormViewFormDiplomaReceipt"> -->
					<form action="../function/admin/pendaftaran/sertifikasi/form-diploma/getFormDiplomaReceiptPDF.php" name="modalFormViewFormDiplomaReceipt" id="modalFormViewFormDiplomaReceipt" method="POST" target="_blank">
						<div class="modal-body">
							<div class="mt-3"></div>
							<div class="row">
								<div class="col">
									<div class="form-group">
										<b class="text-muted">ID Pendaftaran :</b>
										<label name="view_formDiploma_id_receipt" id="view_formDiploma_id_receipt"></label>
									</div>
								</div>
								<div class="col">
									<div class="form-group">
										<b class="text-muted">Tanggal/Waktu Submit :</b>
										<label name="view_formDiploma_submitted_time_receipt" id="view_formDiploma_submitted_time_receipt" ></label>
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
										Form Diploma <i class="fas fa-angle-double-right"></i> Genre <label name="view_formDiploma_genre_form_receipt" id="view_formDiploma_genre_form_receipt" ></label>
									</div>

									<b class="text-muted">Uploaded Payment Proof :</b>
									<div class="form-group">
										<div class="form-group bg-light text-primary p-2">
											<a href='' target='_blank' id='view_formDiploma_payment_proof_receipt_url'><u><h5 class="text-center" id="view_formDiploma_payment_proof_receipt">-</h5></u></a>
										</div>
										<div class="form-group bg-secondary text-light p-2">
											<h1 class="text-center" id="view_formDiploma_subtotal_receipt">-</h1>
										</div>
									</div>
								</div>
								<div class="col-sm">
									<hr>
									<h4 class="text-muted"><b>Transaction Summary</b></h4>
								<!-- <div class="p-2" id="view_candidate_list_formDiploma_receipt" style="overflow-y:auto;overflow-x: hidden; height:250px">
									
								</div> -->
								<div class='row'> 
									<div class='col'>
										<div>Grade & Fee - <span id='view_formDiploma_candidate_grade_receipt'></span></div>
										<div>Administration Fee</div>
									</div>
									<div class='col text-right pr-5'>
										<div id='view_formDiploma_candidate_price_receipt'></div>
										<div id='view_formDiploma_candidate_admin_fee_receipt'></div>
									</div>
								</div>
								<hr>
								<div class='row'>
									<div class='col-sm font-weight-bold'>
										<div>Subtotal:</div>
									</div>
									<div class='col-sm font-weight-bold text-right pr-5'>
										<div id='view_formDiploma_transaction_subtotal_receipt'></div>
									</div>
								</div>
								<hr>
								<div class='row'>
									<div class='col-sm text-muted'>
										<h4><b>Order Total:</b></h4>
									</div>
									<div class='col-sm text-right text-muted pr-5'>
										<h4><b id='view_formDiploma_order_subtotal_receipt'></b></h4>
									</div>
								</div>
							</div>
						</div>
						

						
						
					</div>
				</form>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					<!-- <button type="button" class="btn btn-primary" data-dismiss="modal" onclick="GetFormDiplomaReceiptPDF();return false;"><i class="fa fa-download"></i> PDF</button> -->
					<a href="" class="btn btn-primary" id="btn_formDiploma_download_pdf" download><i class="fa fa-download"></i> PDF</a>
				</div>
			</div>

		</div>
	</div>
</div>
