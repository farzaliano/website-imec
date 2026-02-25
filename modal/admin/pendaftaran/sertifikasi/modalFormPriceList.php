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


?>
<div class="modals">
	<div class="modal fade" id="sort_modal_formPriceList" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Data Order</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<div class="modal-body">
					<!-- RECORD TABLE -->
					<small class="text-muted">
						(Click & Drag table row to arrange the order)
					</small>
					<div id="table_formPriceList_order"></div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Done</button>
				</div>
			</div>
		</div>
	</div>
</div>

<!-- MODAL VIEW -->
<div class="modals">
	<div class="modal fade" id="view_modal_formPriceList" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data 'Nilai Harga'</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewFormPriceList">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>Nilai Harga :</label>
							<label name="view_formPriceList_value" id="view_formPriceList_value" class="form-control"></label>
						</div>

						<div class="form-group">
							<label>Status : </label>
							<label name="view_formPriceList_status" id="view_formPriceList_status" class="form-control"></label>
						</div>
						
					<!-- 	<hr class="my-5">
						<h5 class="modal-title">Detail data</h5>
						<hr>
						<div class="form-group">
							<label>User Create : </label>
							<label name="view_formPriceList_user_create" id="view_formPriceList_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>User Create Date : </label>
							<label name="view_formPriceList_user_create_date" id="view_formPriceList_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label>User Update : </label>
							<label name="view_formPriceList_user_update" id="view_formPriceList_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label>User Update Date : </label>
							<label name="view_formPriceList_user_update_date" id="view_formPriceList_user_update_date" class="form-control"></label>
						</div>
 -->
					</div>
				</form>
				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				</div>
			</div>

		</div>
	</div>
</div>

<!-- MODAL - UPDATE -->
<div class="modal fade" id="update_modal_formPriceList" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Data 'Nilai Harga'</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateFormPriceList">
				<div class="modal-body">
					<!-- <div class="form-group">
						<label for="update_formPriceList_value">Nama 'Nilai Harga' :</label>
						<input type="text" name="update_formPriceList_value" id="update_formPriceList_value" placeholder="Masukkan nilai harga" maxlength="150" required class="form-control" >
					</div>	 -->
					<!-- <div class="form-group">
						<label for="update_formPriceList_value">Nilai Harga :</label>
						<input type="number" name="update_formPriceList_value" id="update_formPriceList_value" onkeydown="javascript: return event.keyCode !== 69" placeholder="Masukkan nilai harga" maxlength="15" required class="form-control" >
					</div> -->
					<div class="form-group">
						<label for="update_formPriceList_value">Nilai Harga :</label>
						<input type="number" name="update_formPriceList_value"  min="0" id="update_formPriceList_value" onkeydown="javascript: if(!((event.keyCode > 95 && event.keyCode < 106) || (event.keyCode > 47 && event.keyCode < 58) || event.keyCode == 8)) {return false }; " placeholder="Masukkan nilai harga" maxlength="15" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_formPriceList_status">status :</label>
						<select class="form-control" name="update_formPriceList_status" id="update_formPriceList_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					<div class="form-group">
						<input type="hidden" name="update_formPriceList_id" id="update_formPriceList_id" class="form-control">
					</div>
				</div>
			</form>	
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateFormPriceListDetails()">Save Changes</button>
			</div>

		</div>
	</div>
</div>


<!-- MODAL ADD -->
<div class="modal fade" id="add_modal_formPriceList" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah Data 'Nilai Harga'</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddFormPriceList">
				<div class="modal-body">
					<!-- <div class="form-group">
						<label for="formPriceList_value">Nama 'Nilai Harga' :</label>
						<input type="text" name="formPriceList_value" id="formPriceList_value" placeholder="Masukkan nilai harga" maxlength="15" required class="form-control" >
					</div> -->
					<div class="form-group">
						<label for="formPriceList_value">Nilai Harga :</label>
						<!-- <input type="number" name="formPriceList_value" id="formPriceList_value" onkeydown="javascript: return event.keyCode !== 69" placeholder="Masukkan nilai harga" maxlength="15" required class="form-control" > -->
						<input type="number" name="formPriceList_value" id="formPriceList_value" min="0"  onkeydown="javascript: if(!((event.keyCode > 95 && event.keyCode < 106) || (event.keyCode > 47 && event.keyCode < 58) || event.keyCode == 8)) {return false }; " placeholder="Masukkan nilai harga" maxlength="15" required class="form-control" >
					</div>
					
					<div class="form-group">
						<label for="formPriceList_status">Status :</label>
						<select class="form-control" name="formPriceList_status" id="formPriceList_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
					<!-- <button type="submit" value="Submit">Submit</button> -->
					<button type="button" class="btn btn-primary" onclick="AddRecordFormPriceList()">Submit</button>
				</div>
			</form>
		</div>
	</div>
</div>
<script type="text/javascript">

	$("#formPriceList_value, #update_formPriceList_value").keypress(function (e) {

     // var maxlengthNumber = parseInt($('#quantity').attr('maxlength'));
     var inputValueLength = this.value.length + 1;
    //  if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
        
    //            return false;
    // }
    if(13 < inputValueLength) {
    	return false;
    }
   });
	$("#formPriceList_value, #update_formPriceList_value").change(function (e) {

     // var maxlengthNumber = parseInt($('#quantity').attr('maxlength'));
     var inputValueLength = this.value.length + 1;
    //  if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
        
    //            return false;
    // }
    if(13 < inputValueLength) {
    	return false;
    }
   });
</script>