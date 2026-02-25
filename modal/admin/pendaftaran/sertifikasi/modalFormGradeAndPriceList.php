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

if(!isset($_GET['form']))
{
	exit;
}

// $grade_and_price_genre = $_GET["genre"];
$grade_and_price_form = $_GET["form"];

?>
<div class="modals">
	<div class="modal fade" id="sort_modal_formGradeAndPriceList" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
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
					<div id="table_formGradeAndPriceList_order"></div>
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
	<div class="modal fade" id="view_modal_formGradeAndPriceList" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Grade dan Harga</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewFormGradeAndPriceList">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<!-- <br> -->
						<?php if($grade_and_price_form == "MDP" || $grade_and_price_form == "DCC") : ?>
							<div class="form-group">
								<label>Kategori :</label>
								<label name="view_formGradeAndPriceList_category" id="view_formGradeAndPriceList_category" class="form-control"></label>
							</div>
						<?php endif; ?>
						<div class="form-group">
							<label>Grade :</label>
							<label name="view_formGradeAndPriceList_grade" id="view_formGradeAndPriceList_grade" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Harga :</label>
							<label name="view_formGradeAndPriceList_price" id="view_formGradeAndPriceList_price" class="form-control"></label>
						</div>
						<?php if($grade_and_price_form != "TGE") : ?>
						<div class="form-group">
							<label>Harga Digital :</label>
							<label name="view_formGradeAndPriceList_price_digital" id="view_formGradeAndPriceList_price_digital" class="form-control"></label>
						</div>
                        <?php endif; ?>

						
					<!-- 	<hr class="my-5">
						<h5 class="modal-title">Detail data</h5>
						<hr>
						<div class="form-group">
							<label>User Create : </label>
							<label name="view_formGradeAndPriceList_user_create" id="view_formGradeAndPriceList_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>User Create Date : </label>
							<label name="view_formGradeAndPriceList_user_create_date" id="view_formGradeAndPriceList_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label>User Update : </label>
							<label name="view_formGradeAndPriceList_user_update" id="view_formGradeAndPriceList_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label>User Update Date : </label>
							<label name="view_formGradeAndPriceList_user_update_date" id="view_formGradeAndPriceList_user_update_date" class="form-control"></label>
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
<div class="modal fade" id="update_modal_formGradeAndPriceList" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Data Grade dan Harga</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateFormGradeAndPriceList">
				<div class="modal-body">
					<?php if($grade_and_price_form == "MDP" || $grade_and_price_form == "DCC") : ?>
						<div class="form-group">
							<label>Kategori :</label>
							<label name="update_formGradeAndPriceList_category" id="update_formGradeAndPriceList_category" class="form-control" style="background-color:#f2f2f2;"></label>
						</div>
					<?php endif; ?>
					<div class="form-group">
						<label for="update_formGradeAndPriceList_grade">Grade :</label>
						<input type="text" name="update_formGradeAndPriceList_grade" id="update_formGradeAndPriceList_grade" placeholder="Masukkan grade" maxlength="150" required class="form-control" >
					</div>	
					<div class="form-group">
						<label for="update_formGradeAndPriceList_price">Harga :</label>
						<input type="number" name="update_formGradeAndPriceList_price"  min="0" id="update_formGradeAndPriceList_price" onkeydown="javascript: if(!((event.keyCode > 95 && event.keyCode < 106) || (event.keyCode > 47 && event.keyCode < 58) || event.keyCode == 8)) {return false }; " placeholder="Masukkan harga" maxlength="15" required class="form-control" >
					</div>
					<?php if($grade_and_price_form != "TGE") : ?>
					<div class="form-group">
						<label for="update_formGradeAndPriceList_price_digital">Harga Digital :</label>
						<input type="number" name="update_formGradeAndPriceList_price_digital"  min="0" id="update_formGradeAndPriceList_price_digital" onkeydown="javascript: if(!((event.keyCode > 95 && event.keyCode < 106) || (event.keyCode > 47 && event.keyCode < 58) || event.keyCode == 8)) {return false }; " placeholder="Masukkan harga" maxlength="15" required class="form-control" >
					</div>
					<?php endif; ?>
					<div class="form-group">
						<input type="hidden" name="update_formGradeAndPriceList_id" id="update_formGradeAndPriceList_id" class="form-control">
						<input type="hidden" name="update_formGradeAndPriceList_form" id="update_formGradeAndPriceList_form" class="form-control">
					</div>
				</div>
			</form>	
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateFormGradeAndPriceListDetails()">Save Changes</button>
			</div>

		</div>
	</div>
</div>


<!-- MODAL ADD -->
<div class="modal fade" id="add_modal_formGradeAndPriceList" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah Data Grade dan Harga</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddFormGradeAndPriceList">
				<div class="modal-body">
					<?php if($grade_and_price_form == "MDP") : ?>
						<div class="form-group">
							<label for="formGradeAndPriceList_category">Kategori :</label>
							<select class="form-control" name="formGradeAndPriceList_category" id="formGradeAndPriceList_category">
								<option hidden value = "">- - PILIH KATEGORI - -</option>
								<option value = "Performance Recital">Performance Recital</option>
								<option value = "Instrumental/Vocal Teaching">Instrumental/Vocal Teaching</option>
								<option value = "Music Teaching">Music Teaching</option>
								<option value = "Music Theory">Music Theory</option>
							</select>
						</div>
					<?php endif; ?>
					<?php if($grade_and_price_form == "DCC") : ?>
						<div class="form-group">
							<label for="formGradeAndPriceList_category">Kategori :</label>
							<select class="form-control" name="formGradeAndPriceList_category" id="formGradeAndPriceList_category">
								<option hidden value = "">- - PILIH KATEGORI - -</option>
								<option value = "Duet">Duet</option>
								<option value = "Choral">Choral</option>
							</select>
						</div>
					<?php endif; ?>
					<div class="form-group">
						<label for="formGradeAndPriceList_grade">Grade :</label>
						<input type="text" name="formGradeAndPriceList_grade" id="formGradeAndPriceList_grade" placeholder="Masukkan grade" maxlength="150" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="formGradeAndPriceList_price">Harga :</label>
						<input type="number" name="formGradeAndPriceList_price" id="formGradeAndPriceList_price" min="0"  onkeydown="javascript: if(!((event.keyCode > 95 && event.keyCode < 106) || (event.keyCode > 47 && event.keyCode < 58) || event.keyCode == 8)) {return false }; " placeholder="Masukkan harga" maxlength="15" required class="form-control" >
					</div>
					<?php if($grade_and_price_form != "TGE") : ?>
					<div class="form-group">
						<label for="formGradeAndPriceList_price_digital">Harga Digital :</label>
						<input type="number" name="formGradeAndPriceList_price_digital" id="formGradeAndPriceList_price_digital" min="0"  onkeydown="javascript: if(!((event.keyCode > 95 && event.keyCode < 106) || (event.keyCode > 47 && event.keyCode < 58) || event.keyCode == 8)) {return false }; " placeholder="Masukkan harga" maxlength="15" required class="form-control" >
					</div>
					<?php endif; ?>
					<div class="form-group">
						<input type="hidden" name="formGradeAndPriceList_genre" id="formGradeAndPriceList_genre" class="form-control">
						<input type="hidden" name="formGradeAndPriceList_form" id="formGradeAndPriceList_form" class="form-control">
					</div>
					
				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
					<button type="button" class="btn btn-primary" onclick="AddRecordFormGradeAndPriceList()">Submit</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script type="text/javascript">

	$("#formGradeAndPriceList_price, #formGradeAndPriceList_price_digital, #update_formGradeAndPriceList_price, #update_formGradeAndPriceList_price_digital").keypress(function (e) {

     // var maxlengthNumber = parseInt($('#quantity').attr('maxlength'));
     var inputValueLength = this.value.length + 1;
    //  if (e.which != 8 && e.which != 0 && (e.which < 48 || e.which > 57)) {

    //            return false;
    // }
    if(13 < inputValueLength) {
    	return false;
    }
});
	$("#formGradeAndPriceList_price, #formGradeAndPriceList_price_digital, #update_formGradeAndPriceList_price, #update_formGradeAndPriceList_price_digital").change(function (e) {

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