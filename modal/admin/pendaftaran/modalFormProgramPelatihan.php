<?php 
session_start();
include '../../../function/query.php';
include '../../../function/dbc.php';

// LOGIN CHECK
if( !isset($_SESSION["bypass"]))
{
	header("Location: ../.././admin/login.php");
	exit;
}

$kelas_khusus_cateogry = 30;
$klayanan_tambahan_cateogry = 31;

if(!isset($_POST["category"]))
{
	return false;
}

$id = $_POST['category'];


?>

<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_formProgramPelatihan" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog custom_modal_large" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Form Program Pelatihan</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewFormSeminar">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>ID Pendaftaran Program Pelatihan :</label>
							<label name="view_formProgramPelatihan_id" id="view_formProgramPelatihan_id" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Tanggal Registrasi :</label>
							<label name="view_formProgramPelatihan_date" id="view_formProgramPelatihan_date" class="form-control"></label>
						</div>
						
						<div class="form-group">
							<label>Kategori Program Pelatihan :</label>
							<label name="view_formProgramPelatihan_category" id="view_formProgramPelatihan_category" class="form-control"></label>
						</div>

						<div <?php if($id != 31) { echo 'hidden'; } ?> class="form-group">
							<label>Nama Layanan :</label>
							<label name="view_formProgramPelatihan_layanan" id="view_formProgramPelatihan_layanan" class="form-control"></label>
						</div>
						<div  <?php if($id != 30) { echo 'hidden'; } ?> class="form-group">
							<label>Nama Genre :</label>
							<label name="view_formProgramPelatihan_genre" id="view_formProgramPelatihan_genre" class="form-control"></label>
						</div>
						<div  <?php if($id != 30) { echo 'hidden'; } ?> class="form-group">
							<label>Nama Instrument :</label>
							<label name="view_formProgramPelatihan_instrument" id="view_formProgramPelatihan_instrument" class="form-control"></label>
						</div>
						<div  <?php if($id != 30) { echo 'hidden'; } ?> class="form-group">
							<label>Nama Grade :</label>
							<label name="view_formProgramPelatihan_grade" id="view_formProgramPelatihan_grade" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Status :</label>
							<label name="view_formProgramPelatihan_status" id="view_formProgramPelatihan_status" class="form-control"></label>
						</div>	
						<hr class="my-5">
						<h5 class="modal-title">Data Pendaftar</h5>
						<hr>
						<div class="form-group">
							<label>Nama Pendaftar :</label>
							<label name="view_formProgramPelatihan_name" id="view_formProgramPelatihan_name" class="form-control"></label>
						</div>						
						<div class="form-group">
							<label>Email :</label>
							<label name="view_formProgramPelatihan_email" id="view_formProgramPelatihan_email" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>No.Telp :</label>
							<label name="view_formProgramPelatihan_phone" id="view_formProgramPelatihan_phone" class="form-control"></label>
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
