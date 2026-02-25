
<div class="modals">
	<div class="modal fade" id="sort_modal_membershipType" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Tipe Membership Data Order</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<div class="modal-body">
					<!-- RECORD TABLE -->
					<small class="text-muted">
						(Click & Drag table row to arrange the order)
					</small>
					<div id="table_membershipType_order"></div>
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
	<div class="modal fade" id="view_modal_membershipType" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Tipe Membership</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewMembershipType">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>Nama Tipe Membership :</label>
							<label name="view_membershipType_name" id="view_membershipType_name" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Biaya Tipe Membership (dalam rupiah) :</label>
							<label name="view_membershipType_fee" id="view_membershipType_fee" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Info Tipe Membership :</label>
							<textarea disabled name="view_membershipType_info" id="view_membershipType_info" rows="4" cols="50" style="resize: none;" class="form-control"></textarea>
						</div>

						<br>
						<h5 class="modal-title">Detail data</h5>
						<hr>
						<div class="form-group">
							<label for="view_membershipType_status">Status : </label>
							<label name="view_membershipType_status" id="view_membershipType_status" class="form-control"></label>
						</div>
						<div class="form-group">
							<label >User Create : </label>
							<label name="view_membershipType_user_create" id="view_membershipType_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>User Create Date : </label>
							<label name="view_membershipType_user_create_date" id="view_membershipType_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label>User Update : </label>
							<label name="view_membershipType_user_update" id="view_membershipType_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label>User Update Date : </label>
							<label name="view_membershipType_user_update_date" id="view_membershipType_user_update_date" class="form-control"></label>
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

<!-- MODAL - UPDATE -->
<div class="modal fade" id="update_modal_membershipType" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Tipe Membership</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateMembershipType">
				<div class="modal-body">

					<div class="form-group">
						<label for="update_membershipType_name">Nama Tipe Membership :</label>
						<input type="text" name="update_membershipType_name" id="update_membershipType_name" placeholder="Enter name of membershipType" maxlength="50" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_membershipType_fee">Biaya Tipe Membership (dalam rupiah) :</label>
						<input type="text" name="update_membershipType_fee" id="update_membershipType_fee" placeholder="Enter text for membershipType's button" maxlength="20" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_membershipType_info">Info Tipe Membership :</label>
						<textarea name="update_membershipType_info" id="update_membershipType_info" placeholder="Enter membershipType information" rows="4" cols="50" required style="resize: none;" class="form-control" ></textarea>
					</div>
					<div class="form-group">
						<label for="update_membershipType_status">status :</label>
						<select class="form-control" name="update_membershipType_status" id="update_membershipType_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					<div class="form-group">
						<input type="hidden" name="update_membershipType_id" id="update_membershipType_id" class="form-control">
                        <input type="hidden" name="update_membershipType_side_menu_id" id="update_membershipType_side_menu_id" class="form-control">

					</div>
				</div>
			</form>	
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateMembershipTypeDetails(id)">Save Changes</button>
			</div>

		</div>
	</div>
</div>


<!-- MODAL ADD -->
<div class="modal fade" id="add_modal_membershipType" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah Tipe Membership</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddMembershipType">
				<div class="modal-body">
					<div class="form-group">
						<label for="membershipType_name">Nama Tipe Membership :</label>
						<input type="text" name="membershipType_name" id="membershipType_name" placeholder="Enter name of membershipType" maxlength="50" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="membershipType_fee">Biaya Tipe Membership (dalam rupiah) :</label>
						<input type="text" name="membershipType_fee" id="membershipType_fee" placeholder="Enter fee of membershipType" maxlength="255" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="membershipType_info">Info Tipe Membership :</label>
						<textarea name="membershipType_info" id="membershipType_info" placeholder="Enter membershipType information" rows="4" cols="50" required style="resize: none;" class="form-control" ></textarea>
					</div>
					<div class="form-group">
						<label for="membershipType_status">status :</label>
						<select class="form-control" name="membershipType_status" id="membershipType_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
				</div>
			</form>
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="AddRecordMembershipType()">Submit</button>
			</div>

		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function()
	{ 
		// APPLY CKEDITOR TO TEXTAREA
		CKEDITOR.replace('membershipType_info', {
			// language: 'id',
			uiColor: '#9AB8F3',
		});
		CKEDITOR.replace('update_membershipType_info', {
			// language: 'id',
			uiColor: '#9AB8F3',
		});
		CKEDITOR.replace('view_membershipType_info', {
			// language: 'id',
		});

		// APPLY INPUT TEXT POSITIVE NUMBER ONLY
		setInputFilter(document.getElementById("membershipType_fee"), function(value) {
			return /^\d*$/.test(value);
		});

		setInputFilter(document.getElementById("update_membershipType_fee"), function(value) {
			return /^\d*$/.test(value);
		});
	});

	// FUNCTION POSITIVE NUMBER INPUT VALIDATION
	function setInputFilter(textbox, inputFilter) {
		["input", "keydown", "keyup", "mousedown", "mouseup", "select", "contextmenu", "drop"].forEach(function(event) {
			textbox.addEventListener(event, function() {
				if (inputFilter(this.value)) {
					this.oldValue = this.value;
					this.oldSelectionStart = this.selectionStart;
					this.oldSelectionEnd = this.selectionEnd;
				} else if (this.hasOwnProperty("oldValue")) {
					this.value = this.oldValue;
					this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);
				}
			});
		});
	}

    $("#membershipType_fee, #update_membershipType_fee").keypress(function (e) {
		var inputValueLength = this.value.length + 1;

		if(13 < inputValueLength) {
			return false;
		}
	});
	$("#membershipType_fee, #update_membershipType_fee").change(function (e) {
		var inputValueLength = this.value.length + 1;
		
		if(13 < inputValueLength) {
			return false;
		}
	});

	

</script>