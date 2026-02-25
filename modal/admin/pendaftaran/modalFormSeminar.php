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

// $id = $_POST['id'];
// $query_data_all = "SELECT * FROM form_seminar f JOIN seminar_dan_konser s ON(f.item_id = i.item_id) WHERE formSeminar_id = ?";
// $params = array("s" , $id);
// $data_formSeminar_detail = queryReadAll($query_data_all,$params);

// $data_item_list = query("SELECT * FROM item i LEFT JOIN side_menu s ON(i.item_category = s.side_menu_id) ORDER BY item_category ASC");


?>

<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_formSeminar" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog custom_modal_large" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Form Seminar/Konser</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewFormSeminar">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>ID Pendaftaran Seminar/Konser :</label>
							<label name="view_formSeminar_id" id="view_formSeminar_id" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Tanggal Registrasi :</label>
							<label name="view_formSeminar_date" id="view_formSeminar_date" class="form-control"></label>
						</div>
						
						<div class="form-group">
							<label>Kategori Seminar/Konser :</label>
							<label name="view_formSeminar_category" id="view_formSeminar_category" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Nama Seminar/Konser :</label>
							<label name="view_formSeminar_category_seminar" id="view_formSeminar_category_seminar" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Status :</label>
							<label name="view_formSeminar_status" id="view_formSeminar_status" class="form-control"></label>
						</div>	
						<hr class="my-5">
						<h5 class="modal-title">Data Pendaftar</h5>
						<hr>
						<div class="form-group">
							<label>Nama Pendaftar :</label>
							<label name="view_formSeminar_name" id="view_formSeminar_name" class="form-control"></label>
						</div>						
						<div class="form-group">
							<label>Email :</label>
							<label name="view_formSeminar_email" id="view_formSeminar_email" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>No.Telp :</label>
							<label name="view_formSeminar_phone" id="view_formSeminar_phone" class="form-control"></label>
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
