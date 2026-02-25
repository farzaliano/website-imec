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
	<div class="modal fade" id="sort_modal_formProductList" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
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
					<div id="table_formProductList_order"></div>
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
	<div class="modal fade" id="view_modal_formProductList" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Produk</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewFormProductList">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>Nama Produk :</label>
							<label name="view_formProductList_name" id="view_formProductList_name" class="form-control"></label>
						</div>

						<div class="form-group">
							<label>Status : </label>
							<label name="view_formProductList_status" id="view_formProductList_status" class="form-control"></label>
						</div>
						<!-- 
						<hr class="my-5">
						<h5 class="modal-title">Detail data</h5>
						<hr>
						<div class="form-group">
							<label>User Create : </label>
							<label name="view_formProductList_user_create" id="view_formProductList_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>User Create Date : </label>
							<label name="view_formProductList_user_create_date" id="view_formProductList_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label>User Update : </label>
							<label name="view_formProductList_user_update" id="view_formProductList_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label>User Update Date : </label>
							<label name="view_formProductList_user_update_date" id="view_formProductList_user_update_date" class="form-control"></label>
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
<div class="modal fade" id="update_modal_formProductList" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Data Produk</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateFormProductList">
				<div class="modal-body">
					<div class="form-group">
						<label for="update_formProductList_name">Nama Produk :</label>
						<input type="text" name="update_formProductList_name" id="update_formProductList_name" placeholder="Masukkan nama produk" maxlength="150" required class="form-control" >
					</div>	
					<!-- <div class="form-group">
						<label for="update_formProductList_name">Nama Produk :</label>
						<input type="number" name="update_formProductList_name" id="update_formProductList_name" onkeydown="javascript: return event.keyCode !== 69" placeholder="Masukkan nama produk" maxlength="15" required class="form-control" >
					</div> -->
					<div class="form-group">
						<label for="update_formProductList_status">status :</label>
						<select class="form-control" name="update_formProductList_status" id="update_formProductList_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					<div class="form-group">
						<input type="hidden" name="update_formProductList_id" id="update_formProductList_id" class="form-control">
					</div>
				</div>
			</form>	
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateFormProductListDetails()">Save Changes</button>
			</div>

		</div>
	</div>
</div>


<!-- MODAL ADD -->
<div class="modal fade" id="add_modal_formProductList" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah Data Produk</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddFormProductList">
				<div class="modal-body">
					<div class="form-group">
						<label for="formProductList_name">Nama Produk :</label>
						<input type="text" name="formProductList_name" id="formProductList_name" placeholder="Masukkan nama produk" maxlength="150" required class="form-control" >
					</div>
					<!-- <div class="form-group">
						<label for="formProductList_name">Nama Produk :</label>
						<input type="number" name="formProductList_name" id="formProductList_name" onkeydown="javascript: return event.keyCode !== 69" placeholder="Masukkan nama produk" maxlength="15" required class="form-control" >
						<input type="number" name="formProductList_name" id="formProductList_name" min="0"  onkeydown="javascript: if(!((event.keyCode > 95 && event.keyCode < 106) || (event.keyCode > 47 && event.keyCode < 58) || event.keyCode == 8)) {return false }; " placeholder="Masukkan nama produk" maxlength="15" required class="form-control" >
					</div> -->
					
					<div class="form-group">
						<label for="formProductList_status">Status :</label>
						<select class="form-control" name="formProductList_status" id="formProductList_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
					<!-- <button type="submit" value="Submit">Submit</button> -->
					<button type="button" class="btn btn-primary" onclick="AddRecordFormProductList()">Submit</button>
				</div>
			</form>
		</div>
	</div>
</div>
<script type="text/javascript">

	$("#formProductList_name, #update_formProductList_name").keypress(function (e) {

     // var maxlengthNumber = parseInt($('#quantity').attr('maxlength'));
     var inputValueLength = this.value.length + 1;
    //  if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {
        
    //            return false;
    // }
    if(13 < inputValueLength) {
    	return false;
    }
   });
	$("#formProductList_name, #update_formProductList_name").change(function (e) {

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