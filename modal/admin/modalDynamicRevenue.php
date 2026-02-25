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


$page_data = query("SELECT * FROM revenue WHERE revenue_id > 5 ORDER BY position");


?>

<div class="modals">
	<div class="modal fade" id="sort_modal_dynamicRevenue" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Content Data Order</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<div class="modal-body">
					<!-- RECORD TABLE -->
					<small class="text-muted">
						(Click & Drag table row to arrange the order)
					</small>
					<div id="table_dynamicRevenue_order"></div>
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
	<div class="modal fade" id="view_modal_dynamicRevenue" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
		<!-- MODAL DIALOG -->
		<div class="modal-dialog" role="document">
			<!-- MODAL CONTENT -->
			<div class="modal-content">
				<!-- MODAL HEADER -->
				<div class="modal-header">
					<h4 class="modal-title" id="myModalLabel">Detail Data Konten Dinamis</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
				</div>
				<!-- MODAL BODY -->
				<form action="" method="" id="modalFormViewDynamicRevenue">
					<div class="modal-body">
						<!-- SETUP -->
						<!-- <h3 class="modal-title">View data</h3> -->
						<br>
						<div class="form-group">
							<label>Nama Halaman :</label>
							<label name="view_dynamic_revenue_page" id="view_dynamic_revenue_page" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Judul Konten :</label>
							<label name="view_dynamic_revenue_title" id="view_dynamic_revenue_title" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Isi Konten :</label>
							<textarea disabled name="view_dynamic_revenue_content" id="view_dynamic_revenue_content" rows="4" style="resize: vertical;" class="form-control"></textarea>
						</div>
						<div class="form-group">
							<label>Status : </label>
							<label name="view_dynamic_revenue_status" id="view_dynamic_revenue_status" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Tanggal Aktif : </label>
							<label name="view_dynamic_revenue_active_date" id="view_dynamic_revenue_active_date" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>Tanggal Expire : </label>
							<label name="view_dynamic_revenue_expire_date" id="view_dynamic_revenue_expire_date" class="form-control"></label>
						</div>
						<hr class="my-5">
						<h5 class="modal-title">Detail data</h5>
						<hr>
						<div class="form-group">
							<label>User Create : </label>
							<label name="view_dynamic_revenue_user_create" id="view_dynamic_revenue_user_create" class="form-control"></label>
						</div>
						<div class="form-group">
							<label>User Create Date : </label>
							<label name="view_dynamic_revenue_user_create_date" id="view_dynamic_revenue_user_create_date" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label>User Update : </label>
							<label name="view_dynamic_revenue_user_update" id="view_dynamic_revenue_user_update" class="form-control"></label>
						</div>
						<div class="form-group">	
							<label>User Update Date : </label>
							<label name="view_dynamic_revenue_user_update_date" id="view_dynamic_revenue_user_update_date" class="form-control"></label>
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
<div class="modal fade" id="update_modal_dynamicRevenue" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Update Data Konten Dinamis</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form action="" method="POST" id="modalFormUpdateDynamicRevenue">
				<div class="modal-body">
					<div class="form-group">
						<label for="update_dynamic_revenue_page">Nama Halaman :</label>
						<select class="form-control" name="update_dynamic_revenue_page" id="update_dynamic_revenue_page">
							<option hidden value = "">-- PILIH HALAMAN --</option>

							<?php 
							foreach ($page_data as $row): ?>
								<option value = "<?=  $row['revenue_id'] ?>"><?=  $row['revenue_name'] ?></option>
							<?php endforeach ?> 
						</select>
					</div>
					<div class="form-group">
						<label for="update_dynamic_revenue_title">Judul Konten :</label>
						<input type="text" name="update_dynamic_revenue_title" id="update_dynamic_revenue_title" placeholder="Masukkan judul konten" maxlength="255" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="update_dynamic_revenue_content">Isi Konten :</label>
						<div id="update_dynamic_revenue_content_box"><textarea  name="update_dynamic_revenue_content" id="update_dynamic_revenue_content" rows="4" style="resize: vertical;" class="form-control"></textarea></div>
					</div>
					<div class="form-group">
						<label for="update_dynamic_revenue_status">Status :</label>
						<select class="form-control" name="update_dynamic_revenue_status" id="update_dynamic_revenue_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					<div class="form-group">
						<label for="update_dynamic_revenue_active_date">Tanggal Aktif :</label>
						<input type="date" name="update_dynamic_revenue_active_date" id="update_dynamic_revenue_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="update_dynamic_revenue_expire_date">Tanggal Expire :</label>
						<input type="date" name="update_dynamic_revenue_expire_date" id="update_dynamic_revenue_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>

					<hr class="my-5">
					<div class="form-group">
						<input type="hidden" name="update_dynamic_revenue_id" id="update_dynamic_revenue_id" class="form-control">
					</div>
				</div>
			</form>	
			<div class="modal-footer">
				<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="UpdateDynamicRevenueDetails(id)">Save Changes</button>
			</div>

		</div>
	</div>
</div>

<!-- MODAL ADD -->
<div class="modal fade" id="add_modal_dynamicRevenue" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
	<!-- MODAL DIALOG -->
	<div class="modal-dialog" role="document">
		<!-- MODAL CONTENT -->
		<div class="modal-content">
			<!-- MODAL HEADER -->
			<div class="modal-header">
				<h4 class="modal-title" id="myModalLabel">Tambah Data Konten Dinamis</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color:red; font-weight: bold;">x</span></button>
			</div>
			<!-- MODAL BODY -->
			<form enctype="multipart/form-data" action="" method="POST" id="modalFormAddDynamicRevenue">
				<div class="modal-body">
					<div class="form-group">
					<label for="dynamic_revenue_page">Nama Halaman :</label>
					<select class="form-control" name="dynamic_revenue_page" id="dynamic_revenue_page">
						<option hidden value = "">-- PILIH HALAMAN --</option>
							<?php 
							foreach ($page_data as $row): ?>
								<option value = "<?=  $row['revenue_id'] ?>"><?=  $row['revenue_name'] ?></option>
							<?php endforeach ?> 
						</select>
					</div>
					<div class="form-group">
						<label for="dynamic_revenue_title">Judul Konten :</label>
						<input type="text" name="dynamic_revenue_title" id="dynamic_revenue_title" placeholder="Masukkan judul konten" maxlength="255" required class="form-control" >
					</div>
					<div class="form-group">
						<label for="dynamic_revenue_content">Isi Konten :</label>
						<div id="dynamic_revenue_content_box"><textarea  name="dynamic_revenue_content" id="dynamic_revenue_content" rows="4" style="resize: vertical;" class="form-control"></textarea></div>
					</div>
					<div class="form-group">
						<label for="dynamic_revenue_status">Status :</label>
						<select class="form-control" name="dynamic_revenue_status" id="dynamic_revenue_status">
							<option value = "0">Tidak Aktif</option>
							<option value = "1">Aktif</option>
						</select>
					</div>
					<div class="form-group">
						<label for="dynamic_revenue_active_date">Tanggal Aktif :</label>
						<input type="date" name="dynamic_revenue_active_date" id="dynamic_revenue_active_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>
					<div class="form-group">
						<label for="dynamic_revenue_expire_date">Tanggal Expire :</label>
						<input type="date" name="dynamic_revenue_expire_date" id="dynamic_revenue_expire_date" class="form-control" value="<?php echo date("Y-m-d"); ?>">
					</div>

				</div>

				<div class="modal-footer">
					<button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
					<!-- <button type="submit" value="Submit">Submit</button> -->
					<button type="button" class="btn btn-primary" onclick="AddRecordDynamicRevenue()">Submit</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function()
	{ 
		CKEDITOR.replace('dynamic_revenue_content', {
			// language: 'id',
			uiColor: '#9AB8F3',
		});

		CKEDITOR.replace('update_dynamic_revenue_content', {
			// language: 'id',
			uiColor: '#9AB8F3',
		});


		CKEDITOR.replace('view_dynamic_revenue_content', {
			// language: 'id',
		});


	});

</script>



